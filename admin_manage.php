<?php
require_once 'user_auth.php';
require_once 'db_connection.php';

// Check if user is logged in and is an admin
if (getUserLevel() !== 'admin') {
    header("Location: login.php");
    exit();
}

$message = '';

// Handle user archiving
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['archive_user'])) {
    $user_id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
    if ($user_id) {
        $stmt = $pdo->prepare("UPDATE users SET archived = 1 WHERE id = ?");
        if ($stmt->execute([$user_id])) {
            $message = 'User archived successfully.';
        } else {
            $message = 'Error archiving user.';
        }
    }
}

// Handle user unarchiving
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['unarchive_user'])) {
    $user_id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
    if ($user_id) {
        $stmt = $pdo->prepare("UPDATE users SET archived = 0 WHERE id = ?");
        if ($stmt->execute([$user_id])) {
            $message = 'User unarchived successfully.';
        } else {
            $message = 'Error unarchiving user.';
        }
    }
}

// Fetch all non-archived users
$stmt = $pdo->query("SELECT u.*, ul.level_name FROM users u JOIN user_levels ul ON u.user_level_id = ul.id WHERE u.archived = 0 ORDER BY u.created_at DESC");
$active_users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all archived users
$stmt = $pdo->query("SELECT u.*, ul.level_name FROM users u JOIN user_levels ul ON u.user_level_id = ul.id WHERE u.archived = 1 ORDER BY u.created_at DESC");
$archived_users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin</title>
    <?php require('inc/links.php'); ?>
    <style>
        .manage-users-container {
            max-width: 100%;
            margin: 1rem auto;
            padding: 1rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: 1px solid black;
            overflow-x: auto;
        }
        .user-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
            margin-bottom: 2rem;
        }
        .user-table th, .user-table td {
            padding: 0.75rem;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        .user-table th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        .btn-archive, .btn-unarchive {
            padding: 0.25rem 0.5rem;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .btn-archive {
            background-color: #ffc107;
            color: black;
        }
        .btn-archive:hover {
            background-color: #e0a800;
        }
        .btn-unarchive {
            background-color: #28a745;
        }
        .btn-unarchive:hover {
            background-color: #218838;
        }
        .message {
            margin-bottom: 1rem;
            padding: 0.5rem;
            border-radius: 4px;
            text-align: center;
        }
        .message.success { background-color: #d4edda; color: #155724; }
        .message.error { background-color: #f8d7da; color: #721c24; }
        .user-row {
            opacity: 1;
            transition: opacity 0.3s ease-out;
        }
        .user-row.fade-out {
            opacity: 0;
        }
        @media (max-width: 768px) {
            .manage-users-container {
                padding: 0.5rem;
                margin: 0.5rem;
            }
            .user-table {
                font-size: 0.9rem;
            }
            .user-table th, .user-table td {
                padding: 0.5rem;
            }
            .btn-archive, .btn-unarchive {
                padding: 0.2rem 0.4rem;
                font-size: 0.8rem;
            }
        }
        @media (max-width: 480px) {
            .user-table {
                font-size: 0.8rem;
            }
            .user-table th, .user-table td {
                padding: 0.3rem;
            }
            .btn-archive, .btn-unarchive {
                padding: 0.1rem 0.3rem;
                font-size: 0.7rem;
            }
        }
    </style>
</head>
<body>
    <?php require(getAppropriateHeader()); ?>

    <div class="manage-users-container">
        <h2 class="text-center mb-4">Manage Users</h2>
        <?php if ($message): ?>
            <div class="message <?php echo strpos($message, 'successfully') !== false ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <h3>Active Users</h3>
        <div class="table-responsive">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>User Level</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($active_users as $user): ?>
                        <tr class="user-row" id="user-<?php echo $user['id']; ?>">
                            <td><?php echo $user['id']; ?></td>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['level_name']); ?></td>
                            <td><?php echo $user['created_at']; ?></td>
                            <td>
                                <form action="" method="POST" onsubmit="return confirmArchive(<?php echo $user['id']; ?>)">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <button type="submit" name="archive_user" class="btn-archive">Archive</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <h3>Archived Users</h3>
        <div class="table-responsive">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>User Level</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($archived_users as $user): ?>
                        <tr class="user-row" id="archived-user-<?php echo $user['id']; ?>">
                            <td><?php echo $user['id']; ?></td>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['level_name']); ?></td>
                            <td><?php echo $user['created_at']; ?></td>
                            <td>
                                <form action="" method="POST" onsubmit="return confirmUnarchive(<?php echo $user['id']; ?>)">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <button type="submit" name="unarchive_user" class="btn-unarchive">Unarchive</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function confirmArchive(userId) {
            if (confirm('Are you sure you want to archive this user?')) {
                document.getElementById('user-' + userId).classList.add('fade-out');
                return true;
            }
            return false;
        }

        function confirmUnarchive(userId) {
            if (confirm('Are you sure you want to unarchive this user?')) {
                document.getElementById('archived-user-' + userId).classList.add('fade-out');
                return true;
            }
            return false;
        }
    </script>
</body>
</html>
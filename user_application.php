<?php
require_once 'user_auth.php';
require_once 'db_connection.php';

// Check if user is logged in
if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

// Get the logged-in user's ID
$user_id = $_SESSION['user_id'];

// Fetch applications for the logged-in user
$sql = "SELECT a.*, p.model_name FROM applications a 
        LEFT JOIN products p ON a.car_choice = p.id 
        WHERE a.user_id = :user_id
        ORDER BY a.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute(['user_id' => $user_id]);
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch user information
$user_sql = "SELECT * FROM users WHERE id = :user_id";
$user_stmt = $pdo->prepare($user_sql);
$user_stmt->execute(['user_id' => $user_id]);
$user = $user_stmt->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Applications - Toyota</title>
    <?php 
        require('inc/links.php');
    ?>
<style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        h1, h2 {
            color: #333;
        }
        .user-info {
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .table-container {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .status-pending { color: orange; }
        .status-approved { color: green; }
        .status-rejected { color: red; }
        .btn {
            display: inline-block;
            padding: 8px 12px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        @media screen and (max-width: 768px) {
            table {
                font-size: 14px;
            }
            th, td {
                padding: 8px;
            }
            th:nth-child(1), td:nth-child(1),
            th:nth-child(3), td:nth-child(3),
            th:nth-child(4), td:nth-child(4),
            th:nth-child(6), td:nth-child(6) {
                display: none;
            }
        }
    </style>
</head>
<body>
<?php require(getAppropriateHeader()); ?>

<div class="container mt-4">
    <h1 class="text-center">My Application History</h1>
    
    <div class="user-info">
        <h2>User Information</h2>
        <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
    </div>

    <h2>Application History</h2>
    <?php if (!empty($applications)): ?>
        <table>
            <thead >
                <tr>
                    <th class="text-center">Name</th>
                    <th class="text-center">Car Model</th>
                    <th class="text-center">Address</th>
                    <th class="text-center">Payment Option</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Application Date</th>
                    <th class="text-center">Delivery Date</th>
                </tr>
            </thead>
            <tbody class="text-center">
                <?php foreach ($applications as $app): ?>
                    <tr>
                        <td class="text-center"><?php echo htmlspecialchars($app['first_name'] . ' ' . $app['last_name']); ?></td>
                        <td class="text-center"><?php echo htmlspecialchars($app['model_name']); ?></td>
                        <td class="text-center"><?php echo htmlspecialchars($app['address']); ?></td>
                        <td class="text-center"><?php echo htmlspecialchars($app['payment_option']); ?></td>
                        <td class="text-center status-<?php echo strtolower($app['status']); ?>"><?php echo htmlspecialchars($app['status']); ?></td>
                        <td class="text-center"><?php echo htmlspecialchars(date('F j, Y', strtotime($app['created_at']))); ?></td>
                        <td class="text-center"><?php echo htmlspecialchars(date('F j, Y', strtotime($app['schedule_date']))); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>You haven't submitted any applications yet.</p>
    <?php endif; ?>
</div>

</body>
</html>


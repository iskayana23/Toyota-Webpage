<?php
require_once 'user_auth.php';

// Check if user is logged in and is an admin
if (getUserLevel() !== 'admin') {
    header("Location: login.php");
    exit();
}

require_once 'db_connection.php';

// Fetch all applications
$sql = "SELECT a.*, p.model_name FROM applications a 
        LEFT JOIN products p ON a.car_choice = p.id 
        ORDER BY a.created_at DESC";
$stmt = $pdo->query($sql);
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Applications - Toyota</title>
    <?php 
        require('inc/links.php');
    ?>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
        }
        .table-container {
            overflow-x: auto;
            margin-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .status-pending { color: orange; }
        .status-approved { color: green; }
        .status-rejected { color: red; }

        @media screen and (max-width: 600px) {
            table {
                font-size: 14px;
            }
            th, td {
                padding: 5px;
            }

        }
    </style>
</head>
<body>
<?php require(getAppropriateHeader()); ?>
<br>
<h1 class="text-center">Customer Applications</h1>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th class="text-center">ID</th>
                <th class="text-center">Name</th>
                <th class="text-center">Email</th>
                <th class="text-center">Phone</th>
                <th class="text-center">Job</th>
                <th class="text-center">Car Choice</th>
                <th class="text-center">Payment Option</th>
                <th class="text-center">Status</th>
                <th class="text-center">Created At</th>
                <th class="text-center">Delivered On</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($applications as $app): ?>
                <tr>
                    <td class="text-center"><?php echo htmlspecialchars($app['id']); ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($app['first_name'] . ' ' . $app['last_name']); ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($app['email']); ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($app['phone']); ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($app['job']); ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($app['model_name']); ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($app['payment_option']); ?></td>
                    <td class="text-center status-<?php echo strtolower($app['status']); ?>">
                        <form action="update_status.php" method="post">
                            <input type="hidden" name="id" value="<?php echo $app['id']; ?>">
                            <select name="status" onchange="this.form.submit()">
                                <option value="Pending" <?php echo $app['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="Approved" <?php echo $app['status'] == 'Approved' ? 'selected' : ''; ?>>Approved</option>
                                <option value="Rejected" <?php echo $app['status'] == 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                            </select>
                        </form>
                    </td>
                    <td class="text-center"><?php echo htmlspecialchars($app['created_at']); ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($app['schedule_date']); ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($applications)): ?>
                <tr><td colspan="10">No applications found</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body> 
</html>
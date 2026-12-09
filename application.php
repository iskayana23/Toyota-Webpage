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

// Fetch car choices from products table
$stmt = $pdo->query("SELECT id, model_name FROM products ORDER BY model_name");
$cars = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toyota Application Form</title>
    <?php 
        require('inc/links.php');
    ?>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f5f5f5;
            min-height: 100vh;
        }

        .application-container {
            max-width: 600px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .form-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-header h1 {
            font-size: 1.5rem;
            color: #333;
        }

        .form-header p {
            color: #666;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: #f8f8f8;
            font-size: 1rem;
        }

        .form-control:focus {
            outline: none;
            border-color: #eb0a1e;
            background-color: #fff;
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%23333' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            padding-right: 2.5rem;
        }

        .submit-btn {
            width: 100%;
            padding: 1rem;
            background-color: #eb0a1e;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .submit-btn:hover {
            background-color: #cc0919;
        }

        .signup-link {
            text-align: center;
            margin-top: 1rem;
        }

        .signup-link a {
            color: #eb0a1e;
            text-decoration: none;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }

        .error {
            color: #eb0a1e;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
    </style>
</head>
<body>
    <?php require('inc/header.php'); ?>

    <div class="application-container">
        <div class="form-header">
            <h1>Application</h1>
            <p>buying details</p>
        </div>

        <form action="process_application.php" method="POST" id="applicationForm">
            <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
            
            <div class="form-group">
                <label for="first_name">First Name</label>
                <input type="text" id="first_name" name="first_name" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="last_name">Last Name</label>
                <input type="text" id="last_name" name="last_name" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="address">Address</label>
                <textarea id="address" name="address" class="form-control" rows="3" required></textarea>
            </div>

            <div class="form-group">
                <label for="job">Job</label>
                <input type="text" id="job" name="job" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="salary">Salary</label>
                <input type="number" id="salary" name="salary" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="annual_income">Annual Income</label>
                <input type="number" id="annual_income" name="annual_income" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="gender">Gender</label>
                <select id="gender" name="gender" class="form-control" required>
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="form-group">
                <label for="payment_option">Payment Option</label>
                <select id="payment_option" name="payment_option" class="form-control" required>
                    <option value="">Select Payment Option</option>
                    <option value="Cash">Cash</option>
                    <option value="Bank Financing">Bank Financing</option>
                    <option value="Toyota Financial Services">Toyota Financial Services</option>
                </select>
            </div>

            <div class="form-group">
                <label for="car_choice">Car Choice</label>
                <select id="car_choice" name="car_choice" class="form-control" required>
                    <option value="">Select Car</option>
                    <?php foreach($cars as $car): ?>
                        <option value="<?php echo htmlspecialchars($car['id']); ?>">
                            <?php echo htmlspecialchars($car['model_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="schedule_date">Enter date for onsite schedule</label>
                <input type="date" id="schedule_date" name="schedule_date" class="form-control" required>
            </div>

            <button type="submit" class="submit-btn">Submit</button>
        </form>
    </div>

    <script>
        // Form validation
        document.getElementById('applicationForm').addEventListener('submit', function(e) {
            const phone = document.getElementById('phone').value;
            const salary = document.getElementById('salary').value;
            const annualIncome = document.getElementById('annual_income').value;
            const scheduleDate = new Date(document.getElementById('schedule_date').value);
            const today = new Date();
            
            let isValid = true;
            let errorMessage = '';

            // Phone validation
            if (!/^\+?[\d\s-]{10,}$/.test(phone)) {
                errorMessage += 'Please enter a valid phone number\n';
                isValid = false;
            }

            // Salary validation
            if (salary <= 0) {
                errorMessage += 'Salary must be greater than 0\n';
                isValid = false;
            }

            // Annual income validation
            if (annualIncome <= 0) {
                errorMessage += 'Annual income must be greater than 0\n';
                isValid = false;
            }

            // Schedule date validation
            if (scheduleDate <= today) {
                errorMessage += 'Schedule date must be in the future\n';
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
                alert(errorMessage);
            }
        });
    </script>
</body>
</html>
<?php
require_once 'user_auth.php';
require_once 'db_connection.php';

// Check if user is logged in
if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the logged-in user's ID
    $user_id = $_SESSION['user_id'];

    // Collect and sanitize input data
    $first_name = filter_input(INPUT_POST, 'first_name', FILTER_SANITIZE_STRING);
    $last_name = filter_input(INPUT_POST, 'last_name', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
    $address = filter_input(INPUT_POST, 'address', FILTER_SANITIZE_STRING);
    $job = filter_input(INPUT_POST, 'job', FILTER_SANITIZE_STRING);
    $salary = filter_input(INPUT_POST, 'salary', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $annual_income = filter_input(INPUT_POST, 'annual_income', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $gender = filter_input(INPUT_POST, 'gender', FILTER_SANITIZE_STRING);
    $payment_option = filter_input(INPUT_POST, 'payment_option', FILTER_SANITIZE_STRING);
    $car_choice = filter_input(INPUT_POST, 'car_choice', FILTER_SANITIZE_NUMBER_INT);
    $schedule_date = filter_input(INPUT_POST, 'schedule_date', FILTER_SANITIZE_STRING);

    // Prepare SQL statement
    $sql = "INSERT INTO applications (user_id, first_name, last_name, email, phone, address, job, salary, annual_income, gender, payment_option, car_choice, schedule_date) 
            VALUES (:user_id, :first_name, :last_name, :email, :phone, :address, :job, :salary, :annual_income, :gender, :payment_option, :car_choice, :schedule_date)";

    $stmt = $pdo->prepare($sql);

    // Execute the statement with the data
    $result = $stmt->execute([
        'user_id' => $user_id,
        'first_name' => $first_name,
        'last_name' => $last_name,
        'email' => $email,
        'phone' => $phone,
        'address' => $address,
        'job' => $job,
        'salary' => $salary,
        'annual_income' => $annual_income,
        'gender' => $gender,
        'payment_option' => $payment_option,
        'car_choice' => $car_choice,
        'schedule_date' => $schedule_date
    ]);

    if ($result) {
        // Redirect to the user's applications page
        header("Location: user_applications.php");
        exit();
    } else {
        // Handle error
        echo "Error submitting application. Please try again.";
    }
}


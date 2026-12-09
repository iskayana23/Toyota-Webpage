<?php
session_start();
require_once 'user_auth.php';
require_once 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isLoggedIn()) {
    header('Location: application.php');
    exit();
}

try {
    // Start a transaction
    $pdo->beginTransaction();

    // Validate and sanitize inputs
    $user_id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
    $first_name = filter_input(INPUT_POST, 'first_name', FILTER_SANITIZE_STRING);
    $last_name = filter_input(INPUT_POST, 'last_name', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
    $address = filter_input(INPUT_POST, 'address', FILTER_SANITIZE_STRING);
    $job = filter_input(INPUT_POST, 'job', FILTER_SANITIZE_STRING);
    $salary = filter_input(INPUT_POST, 'salary', FILTER_VALIDATE_FLOAT);
    $annual_income = filter_input(INPUT_POST, 'annual_income', FILTER_VALIDATE_FLOAT);
    $gender = filter_input(INPUT_POST, 'gender', FILTER_SANITIZE_STRING);
    $payment_option = filter_input(INPUT_POST, 'payment_option', FILTER_SANITIZE_STRING);
    $car_choice = filter_input(INPUT_POST, 'car_choice', FILTER_VALIDATE_INT);
    $schedule_date = filter_input(INPUT_POST, 'schedule_date', FILTER_SANITIZE_STRING);

    // Additional validation
    if (!$user_id || $user_id != $_SESSION['user_id']) {
        throw new Exception('Invalid user ID');
    }

    if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Invalid email address');
    }

    if (!$salary || $salary <= 0) {
        throw new Exception('Invalid salary amount');
    }

    if (!$annual_income || $annual_income <= 0) {
        throw new Exception('Invalid annual income amount');
    }

    // Check if the selected car is in stock
    $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ?");
    $stmt->execute([$car_choice]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product || $product['stock'] <= 0) {
        throw new Exception('Selected car is out of stock');
    }

    // Insert the application
    $stmt = $pdo->prepare("
        INSERT INTO applications (
            user_id, first_name, last_name, email, phone, address, job,
            salary, annual_income, gender, payment_option,
            car_choice, schedule_date
        ) VALUES (
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
        )
    ");

    $stmt->execute([
        $user_id, $first_name, $last_name, $email, $phone, $address, $job,
        $salary, $annual_income, $gender, $payment_option,
        $car_choice, $schedule_date
    ]);

    // Decrement the stock
    $stmt = $pdo->prepare("UPDATE products SET stock = stock - 1 WHERE id = ?");
    $stmt->execute([$car_choice]);

    // Commit the transaction
    $pdo->commit();

    // Set success message and redirect
    $_SESSION['success_message'] = 'Application submitted successfully! We will contact you soon.';
    header('Location: application.php');
    exit();

} catch (Exception $e) {
    // Rollback the transaction in case of any error
    $pdo->rollBack();

    $_SESSION['error_message'] = 'Error submitting application: ' . $e->getMessage();
    header('Location: application.php');
    exit();
}
?>
<?php
require_once 'user_auth.php';
require_once 'db_connection.php';

// Check if user is logged in and is an admin
if (getUserLevel() !== 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $status = $_POST['status'];

    // Update the status in the database
    $sql = "UPDATE applications SET status = :status WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['status' => $status, 'id' => $id]);

    // Redirect back to the applications page
    header("Location: application-admin.php");
    exit();
}


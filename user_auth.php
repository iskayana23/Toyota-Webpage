<?php
session_start();
require_once 'db_connection.php';

function getUserLevel() {
    global $pdo;
    
    if (!isset($_SESSION['user_id'])) {
        return 'guest';
    }

    $stmt = $pdo->prepare("SELECT user_level_id FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && $user['user_level_id'] == 2) {
        return 'admin';
    } else {
        return 'user';
    }
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}


function getAppropriateHeader() {
    $userLevel = getUserLevel();
    
    switch ($userLevel) {
        case 'admin':
            return 'inc/admin_header.php';
        case 'user':
            return 'inc/header.php';
        default:
            return 'inc/guest_header.php';
    }
}
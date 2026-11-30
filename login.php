<?php
include 'includes/DatabaseConnection.php';
include 'includes/DatabaseFunctions.php';
include_once 'includes/Auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $user = findUserByUsername($pdo, $username);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header('location: pets.php');
        exit();
    } else {
        $error = 'Invalid username or password.';
    }
}

$title = 'Admin Login';
ob_start();
include 'templates/login.html.php';
$output = ob_get_clean();
include 'templates/layout.html.php';
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isAdmin() {
    return isset($_SESSION['user_id']) &&$_SESSION['role'] === 'admin';
}

function requireAdmin() {
    if (!isAdmin()) {
        header('location: login.php');
        exit();
    }
}
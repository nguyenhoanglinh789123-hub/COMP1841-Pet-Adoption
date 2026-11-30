<?php
include_once 'includes/Auth.php';
requireAdmin();

try {
    include 'includes/DatabaseConnection.php';
    include 'includes/DatabaseFunctions.php';

    delete($pdo, 'pets', 'id', $_POST['id']);
    header('location: pets.php');
    exit();
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Unable to delete pet: ' . $e->getMessage();
    include 'templates/layout.html.php';
}
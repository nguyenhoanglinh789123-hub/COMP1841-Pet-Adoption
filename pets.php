<?php
try {
    include 'includes/DatabaseConnection.php';
    include 'includes/DatabaseFunctions.php';
    include_once 'includes/Auth.php';

    $keyword = trim($_GET['keyword'] ?? '');
    $shelter_id = $_GET['shelter_id'] ?? '';

    $pets = searchPets($pdo, $keyword, $shelter_id);
    $shelters = findAll($pdo, 'shelters');
    $title = 'Available Pets for Adoption';

    ob_start();
    include 'templates/pets.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}
include 'templates/layout.html.php';
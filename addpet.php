<?php
include_once 'includes/Auth.php';
requireAdmin();

include 'includes/DatabaseConnection.php';
include 'includes/DatabaseFunctions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pet_name = trim($_POST['pet_name'] ?? '');
    $species = trim($_POST['species'] ?? '');
    $age = (int)($_POST['age'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $shelter_id = (int)($_POST['shelter_id'] ?? 0);

    if ($pet_name === '' || $species === '' || $description === '' || $age < 0) {
        $error = 'Please fill in all required fields with valid values.';
    } else {
        $imageName = '1.jpg';
        if (!empty($_FILES['image']['name'])) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
            if (in_array($_FILES['image']['type'], $allowedTypes)) {
                $imageName = time() . '_' . basename($_FILES['image']['name']);
                move_uploaded_file($_FILES['image']['tmp_name'], 'images/' . $imageName);
            } else {
                $error = 'Only JPG, PNG, and WEBP images are allowed.';
            }
        }

        if ($error === '') {
            try {
                insert($pdo, 'pets', [
                    'pet_name' => $pet_name,
                    'species' => $species,
                    'age' => $age,
                    'description' => $description,
                    'image' => $imageName,
                    'created_at' => date('Y-m-d'),
                    'shelter_id' => $shelter_id
                ]);
                header('location: pets.php');
                exit();
            } catch (PDOException $e) {
                $error = 'Database error: ' . $e->getMessage();
            }
        }
    }
}

$shelters = findAll($pdo, 'shelters');
$title = 'Add a New Pet';
ob_start();
include 'templates/addpet.html.php';
$output = ob_get_clean();
include 'templates/layout.html.php';
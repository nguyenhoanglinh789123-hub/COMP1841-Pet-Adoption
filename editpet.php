<?php
include_once 'includes/Auth.php';
requireAdmin();

include 'includes/DatabaseConnection.php';
include 'includes/DatabaseFunctions.php';

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $fields = [
            'id' => $_POST['id'],
            'pet_name' => trim($_POST['pet_name']),
            'species' => trim($_POST['species']),
            'age' => (int)$_POST['age'],
            'description' => trim($_POST['description']),
            'shelter_id' => (int)$_POST['shelter_id']
        ];

        if (!empty($_FILES['image']['name'])) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
            if (in_array($_FILES['image']['type'], $allowedTypes)) {
                $imageName = time() . '_' . basename($_FILES['image']['name']);
                move_uploaded_file($_FILES['image']['tmp_name'], 'images/' . $imageName);
                $fields['image'] = $imageName;
            }
        }

        update($pdo, 'pets', 'id', $fields);
        header('location: pets.php');
        exit();
    } else {
        $pet = findById($pdo, 'pets', 'id', $_GET['id']);
        $shelters = findAll($pdo, 'shelters');
        $title = 'Edit Pet';

        ob_start();
        include 'templates/editpet.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Error editing pet: ' . $e->getMessage();
}
include 'templates/layout.html.php';
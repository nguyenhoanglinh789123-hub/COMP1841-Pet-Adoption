<?php
include_once 'includes/Auth.php';

$title = 'Contact Admin';
$statusMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '') {
        $statusMessage = '<div class="alert alert-danger">Please enter a valid name, email, and message.</div>';
    } else {
        $to = 'admin@greenwich.ac.uk';
        $subject = 'Pet Adoption Board Inquiry from ' . $name;
        $headers = 'From: ' . $email;

        @mail($to, $subject, $message, $headers);
        $statusMessage = '<div class="alert alert-success">Thank you! Your message has been sent to the system administrator.</div>';
    }
}

ob_start();
include 'templates/contact.html.php';
$output = ob_get_clean();
include 'templates/layout.html.php';
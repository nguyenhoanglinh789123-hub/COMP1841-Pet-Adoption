<?php
include_once 'includes/Auth.php';

$title = 'Pet Adoption Board - Home';
ob_start();
include 'templates/home.html.php';
$output = ob_get_clean();
include 'templates/layout.html.php';
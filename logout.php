<?php
include_once 'includes/Auth.php';
session_destroy();
header('location: index.php');
exit();
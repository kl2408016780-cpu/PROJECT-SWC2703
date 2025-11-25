<?php
session_start();
header('Content-Type: application/json');

if(isset($_SESSION['email'])){
    echo json_encode([
        "logged_in" => true,
        "name" => $_SESSION['name'] ?? '',
        "email" => $_SESSION['email'],
        "role" => $_SESSION['role'] ?? 'user',
        "user_id" => $_SESSION['user_id'] ?? 0
    ]);
} else {
    echo json_encode(["logged_in" => false]);
}
?>


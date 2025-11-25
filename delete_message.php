<?php
session_start();
include "db_connection.php";

if (!isset($_SESSION['email']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'staff')) {
    header("Location: login.html");
    exit();
}

$id = $_GET['id'];

$conn->query("DELETE FROM contact_messages WHERE id=$id");

echo "<script>alert('Message deleted!'); window.location.href='view_messages.php';</script>";
?>

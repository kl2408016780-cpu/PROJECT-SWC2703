<?php
include "db_connection.php";

$id = intval($_POST['id']);
$name = $_POST['name'];
$email = $_POST['email'];
$role = $_POST['role'];

$query = "UPDATE users SET name='$name', email='$email', role='$role' WHERE id=$id";
mysqli_query($conn, $query);

header("Location: view_users.php");
exit();
?>

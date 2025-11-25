<?php
// delete_product.php
include 'db_connection.php';

if (!isset($_GET['id'])) {
  header("Location: view_products.php");
  exit;
}
$id = (int)$_GET['id'];
if ($id <= 0) {
  header("Location: view_products.php");
  exit;
}

$stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: view_products.php");
exit;
?>

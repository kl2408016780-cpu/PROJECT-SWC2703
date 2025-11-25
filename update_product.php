<?php
// update_product.php
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location: view_products.php");
  exit;
}

$id = (int)($_POST['id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$price = (float)($_POST['price'] ?? 0);
$stock = (int)($_POST['stock'] ?? 0);
$desc = trim($_POST['description'] ?? '');

if ($id <= 0 || $name === '') {
  header("Location: view_products.php");
  exit;
}

$stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, stock = ?, description = ? WHERE id = ?");
$stmt->bind_param("sdisi", $name, $price, $stock, $desc, $id);
$stmt->execute();
$stmt->close();

header("Location: view_products.php");
exit;
?>

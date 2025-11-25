<?php
include 'db_connection.php';

// Bila form submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['name'];
  $description = $_POST['description'];
  $price = $_POST['price'];
  $stock = $_POST['stock'];

  $sql = "INSERT INTO products (name, price, stock, created_at)
          VALUES ('$name', '$price', '$stock', NOW())";

  if (mysqli_query($conn, $sql)) {
    echo "<script>alert('✅ Product added successfully!'); window.location.href='view_products.php';</script>";
  } else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add New Product | Bloome</title>
<style>
body {
  font-family: 'Poppins', sans-serif;
  background-color: #fdfaf7;
  margin: 0;
  padding: 0;
  text-align: center;
}
header {
  background-color: #b8c7b3;
  padding: 20px;
  font-size: 22px;
  font-weight: bold;
  color: #37493f;
}
.container {
  background-color: #fff;
  width: 400px;
  margin: 60px auto;
  padding: 25px;
  border-radius: 15px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
h2 {
  color: #5b7760;
}
input[type="text"], input[type="number"] {
  width: 90%;
  padding: 10px;
  margin: 8px 0;
  border-radius: 8px;
  border: 1px solid #ccc;
  height: 80px;
  
}
button {
  background-color: #9fb7a8;
  color: white;
  border: none;
  padding: 10px 18px;
  border-radius: 8px;
  cursor: pointer;
  margin-top: 15px;
  transition: all 0.2s ease-in-out;
}
button:hover {
  background-color: #7e9c8b;
  transform: scale(1.05);
}
</style>
</head>
<body>

<header> Bloome Admin Dashboard </header>

<div class="container">
  <h2>Add New Product</h2>
  <form action="" method="POST">
  <input type="text" name="name" placeholder="Product Name" required><br>
  <input type="number" name="price" placeholder="Price (RM)" step="0.01" required><br>
  <input type="number" name="stock" placeholder="Stock Quantity" required><br>
  <button type="submit">Add Product</button>
</form>

  <button onclick="window.location.href='admin_dashboard.html'">⬅ Back to Dashboard</button>
</div>

</body>
</html>

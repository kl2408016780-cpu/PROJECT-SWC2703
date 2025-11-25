<?php
session_start();

// hanya admin & staff boleh masuk dashboard
if (!isset($_SESSION['email']) || 
   ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'staff')) {
    header("Location: login.html");
    exit();
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Bloomé Admin Dashboard</title>
<style>
body {
  font-family: 'Poppins', sans-serif;
  background-color: #eef2ec;
  margin: 0;
  padding: 0;
  color: #333;
}

.sidebar {
  width: 220px;
  height: 100vh;
  background-color: #b8c7b3;
  position: fixed;
  padding-top: 30px;
}

.sidebar h2 {
  text-align: center;
  color: #37493f;
}

.sidebar a {
  display: block;
  padding: 14px 25px;
  font-size: 15px;
  color: #37493f;
  text-decoration: none;
  margin: 4px 0;
}

.sidebar a:hover {
  background-color: #9fb7a8;
  color: white;
  border-radius: 6px;
}

.logout {
  background-color: #d08c8c !important;
  color: white;
  border-radius: 6px;
}

.logout:hover {
  background-color: #b56c6c !important;
}

.main {
  margin-left: 240px;
  padding: 30px;
}

.cards {
  display: flex;
  gap: 25px;
  margin-bottom: 30px;
}

.card {
  background: white;
  padding: 25px;
  flex: 1;
  border-radius: 15px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.12);
  text-align: center;
  cursor: pointer;
  transition: 0.3s;
}

.card:hover {
  transform: scale(1.05);
}

.card h3 {
  margin-bottom: 10px;
  color: #49614f;
  font-size: 18px;
}

.card p {
  font-size: 26px;
  font-weight: 600;
  color: #37493f;
}

table {
  width: 90%;
  border-collapse: collapse;
  margin-top: 15px;
}

th, td {
  padding: 12px;
  border-bottom: 1px solid #ccc;
  text-align: left;
}

th {
  background-color: #e8d9d6;
}
</style>
</head>

<body>

<div class="sidebar">
  <h2>Bloome Admin</h2>
  <a href="#">Dashboard</a>
  <a href="view_users.php">View Users</a>
  <a href="add_product.php">Add Product</a>
  <a href="view_products.php">View Products</a>
  <a href="add_report.php">Add Report</a>	
  <a href="view_reports.php">View Reports</a>
  <a href="view_messages.php">View Messages</a>
  <a class="logout" href="login.html">Logout</a>
  	
</div>

<div class="main">
  <h1>Welcome, Admin!</h1>

  <!-- DASHBOARD CARDS -->
  <div class="cards">
    <div class="card">
      <h3>Total Products</h3>
      <p>48</p>
    </div>

    <div class="card">
      <h3>Pending Orders</h3>
      <p>6</p>
    </div>

    <div class="card">
      <h3>Low Stock Items</h3>
      <p>3</p>
    </div>

    <div class="card">
      <h3>Total Customers</h3>
      <p>120</p>
    </div>
  </div>


  <p style="text-align: center; padding: 20px; margin-top:80px; font-size: 0.9em; color:#777;"></p>

</div>

</body>
</html>

<?php include('db_connection.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Product Reports - Bloome</title>

<style>
  body {
    background-color: #f5f1ee;
    font-family: 'Poppins', sans-serif;
    margin: 0;
  }

  .container {
    width: 85%;
    margin: 40px auto;
    background: #ffffff;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.1);
  }

  h2 {
    text-align: center;
    color: #5b6f5a;
    background: #e4f0e8;
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 30px;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
  }

  th, td {
    padding: 12px;
    border-bottom: 1px solid #eee;
    text-align: center;
  }

  th {
    background: #ffd9d9;
    color: #444;
  }

  tr:hover {
    background-color: #fafafa;
  }

  .back-btn {
    margin-top: 25px;
    display: inline-block;
    background: #88b8a9;
    padding: 10px 18px;
    color: white;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 500;
  }

  .back-btn:hover {
    background: #6c9d8e;
  }
</style>
</head>

<body>

<div class="container">
  <h2> Product Inventory Report</h2>

  <table>
    <tr>
      <th>ID</th>
      <th>Product Name</th>
      <th>Price (RM)</th>
      <th>Stock</th>
    </tr>

    <?php
    $res = mysqli_query($conn, "SELECT * FROM products");
    while($r = mysqli_fetch_assoc($res)){
      echo "<tr>
              <td>{$r['id']}</td>
              <td>{$r['name']}</td>
              <td>{$r['price']}</td>
              <td>{$r['stock']}</td>
            </tr>";
    }
    ?>
  </table>

  <a href="admin_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
</div>

</body>
</html>

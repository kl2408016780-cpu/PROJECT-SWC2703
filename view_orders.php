<?php
session_start();
include 'db_connection.php';

if(!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit;
}

// Find user ID
$user_id = $_SESSION['user_id'] ?? null;
if(!$user_id){
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $_SESSION['email']);
    $stmt->execute();
    $res = $stmt->get_result();
    if($r = $res->fetch_assoc()) $user_id = $r['id'];
    $stmt->close();

    if(!$user_id){
        echo "User not found.";
        exit;
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>My Orders — Bloomé</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>
  body{font-family:'Poppins',sans-serif;background:#F2EFE4;  margin:0;color:#333}
  .wrap{max-width:1000px;margin:40px auto;background:#fff;padding:24px;border-radius:12px;box-shadow:0 8px 20px rgba(0,0,0,.06)}
  h1{text-align:center;color:#58725d}
  .order{border:1px solid #eee;padding:12px;margin-bottom:12px;border-radius:8px}
  .meta{display:flex;justify-content:space-between;align-items:center}
  table{width:100%;border-collapse:collapse;margin-top:8px}
  th,td{padding:8px;border-bottom:1px solid #f1f1f1;text-align:left}
  .btn-back{display:inline-block;margin-top:12px;padding:8px 14px;border-radius:8px;background:#8aa79e; color:#fff;text-decoration:none}
  .status{padding:6px 10px;border-radius:6px;color:#fff}
  .Pending{background:#B1A9A9}
  .Processing{background:#f7b05d}
  .Shipped{background:#6aa84f}
  .Delivered{background:#4b8bde}
</style>
</head>

<body>
<div class="wrap">
  <h1>My Orders</h1>

  <?php
  $stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
  $stmt->bind_param("i", $user_id);
  $stmt->execute();
  $res = $stmt->get_result();

  if($res->num_rows === 0){
      echo "<p style='text-align:center;color:#666'>No orders yet.</p>";
  } else {

    while($o = $res->fetch_assoc()){

      $oid      = $o['order_id'];
      $created  = $o['created_at'];
      $status   = $o['status'];
      $discount = number_format($o['discount'], 2);
      $total    = number_format($o['total_amount'], 2);
      $final    = number_format($o['final_amount'], 2);

      echo "<div class='order'>";

      echo "<div class='meta'>
              <div><strong>Order #$oid</strong> — <small>$created</small></div>
              <div><span class='status {$status}'>{$status}</span></div>
            </div>";

      echo "<div style='margin-top:8px'>Address: ".htmlspecialchars($o['address'])."</div>";

      echo "<div style='margin-top:12px'><strong>Items:</strong></div>";

      // ITEMS
      $s2 = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
      $s2->bind_param("i",$oid);
      $s2->execute();
      $r2 = $s2->get_result();

      echo "<table>
            <thead>
              <tr><th>Product</th><th>Price</th><th>Qty</th></tr>
            </thead>
            <tbody>";

      while($it = $r2->fetch_assoc()){
        echo "<tr>
                <td>".htmlspecialchars($it['product_name'])."</td>
                <td>RM".number_format($it['price'], 2)."</td>
                <td>{$it['quantity']}</td>
              </tr>";
      }

      echo "</tbody></table>";
      $s2->close();

      // SUMMARY
      echo "<div style='margin-top:10px'>
              Discount: RM{$discount} &nbsp;&nbsp; 
              Final Amount: <strong>RM{$final}</strong>
            </div>";

      echo "</div>"; // close order box
    }
  }

  $stmt->close();
  ?>

  <div style="text-align:center">
    <a href='user_dashboard.php' class='btn-back'>Back to Dashboard</a>
  </div>
</div>

</body>
</html>
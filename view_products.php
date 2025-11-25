<?php
// view_products.php
include 'db_connection.php'; // make sure this file connects $conn to database 'bloome'
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Bloome Product List</title>
<style>
  body { font-family: 'Poppins', sans-serif; background: #faf4f1; margin:0; color:#333; }
  .wrap { width:85%; margin:40px auto; background:#fff; padding:25px; border-radius:15px; box-shadow:0 6px 16px rgba(0,0,0,0.08); }
  h1 { text-align:center; color:#58725d; margin-top:0; padding:18px; background:#eaf2eb; border-radius:10px; }
  .controls { display:flex; gap:12px; align-items:center; margin:18px 0; }
  .controls input[type="text"], .controls select { padding:10px; border-radius:8px; border:1px solid #ddd; font-size:14px; }
  .controls .btn { padding:10px 14px; border-radius:8px; border:none; cursor:pointer; background:#38752C ; }
  .controls .btn.reset { background:#C04547; }
  table { width:100%; border-collapse:collapse; margin-top:10px; }
	.controls button.btn {
    color: white !important;
}

.controls a.btn {
    color: white !important;
}
	.controls a.btn {
    display: inline-block;
    color: #fff !important;
    text-decoration: none;
    padding: 10px 14px;
    border-radius: 8px;
    cursor: pointer;
}
	.controls button.btn {
    color: #fff !important;
}



  th, td { padding:12px; border-bottom:1px solid #eee; text-align:left; }
  th { background:#f7d9d7; }
  tr:hover { background:#fbfbfb; }
  .actions a { text-decoration:none; color:#fff; padding:6px 10px; border-radius:6px; font-size:14px; margin-right:6px; }
  .actions .edit { background:#8A8181; }
  .actions .delete { background:#A32628; }
  .back { display:block; width:fit-content; margin:18px auto 0; padding:8px 16px; background:#5b7760; color:#fff; border-radius:8px; text-decoration:none; }
  .lowstock { margin-left:6px; }
</style>
</head>

<body>
<div class="wrap">
  <h1>Bloome Product List</h1>

  <!-- filter/search form -->
  <form method="GET" style="margin-bottom:8px;">
    <div class="controls">
      <input type="text" name="q" placeholder="Search product name..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">

      <select name="sort">
        <option value="">Sort by</option>
        <option value="name_asc" <?= (($_GET['sort'] ?? '')=='name_asc')?'selected':'' ?>>Name A → Z</option>
        <option value="price_asc" <?= (($_GET['sort'] ?? '')=='price_asc')?'selected':'' ?>>Price Low → High</option>
        <option value="price_desc" <?= (($_GET['sort'] ?? '')=='price_desc')?'selected':'' ?>>Price High → Low</option>
        <option value="stock_asc" <?= (($_GET['sort'] ?? '')=='stock_asc')?'selected':'' ?>>Stock Low → High</option>
        <option value="newest" <?= (($_GET['sort'] ?? '')=='newest')?'selected':'' ?>>Newest</option>
      </select>

      

      <button class="btn" type="submit">Apply</button>
      <a class="btn reset" href="view_products.php" style="text-decoration:none;">Reset</a>

    </div>
  </form>

<?php
// Build query
$sql = "SELECT * FROM products WHERE 1=1";

// search filter
if (!empty($_GET['q'])) {
    $q = $conn->real_escape_string($_GET['q']);
    $sql .= " AND name LIKE '%$q%'";
}

// low stock filter
if (!empty($_GET['low']) && $_GET['low']=='1') {
    $sql .= " AND stock < 5";
}

// sorting options
$sort = $_GET['sort'] ?? '';
if ($sort == 'name_asc') $sql .= " ORDER BY name ASC";
elseif ($sort == 'price_asc') $sql .= " ORDER BY price ASC";
elseif ($sort == 'price_desc') $sql .= " ORDER BY price DESC";
elseif ($sort == 'stock_asc') $sql .= " ORDER BY stock ASC";
elseif ($sort == 'newest') $sql .= " ORDER BY created_at DESC";
else $sql .= " ORDER BY id ASC";

$res = $conn->query($sql);

if (!$res) {
    echo "<p>Error loading products: " . $conn->error . "</p>";
} else {
    if ($res->num_rows === 0) {
        echo "<p style='padding:20px; text-align:center;'>No products found.</p>";
    } else {
        echo "<table>";
        echo "<tr><th>ID</th><th>Name</th><th>Price (RM)</th><th>Stock</th><th>Created At</th><th>Actions</th></tr>";

        while ($r = $res->fetch_assoc()) {
            $id = (int)$r['id'];
            $name = htmlspecialchars($r['name']);
            $price = number_format($r['price'], 2);
            $stock = (int)$r['stock'];
            $created = $r['created_at'];

            echo "<tr>
                    <td>{$id}</td>
                    <td>{$name}</td>
                    <td>{$price}</td>
                    <td>{$stock}</td>
                    <td>{$created}</td>
                    <td class='actions'>
                      <a class='edit' href='edit_product.php?id={$id}'>Edit</a>
                      <a class='delete' href='delete_product.php?id={$id}' onclick=\"return confirm('Delete this product?');\">Delete</a>
                    </td>
                  </tr>";
        }

        echo "</table>";
    }
}

$conn->close();
?>

<a href="admin_dashboard.html" class="back">Back to Dashboard</a>

</div>
</body>
</html>

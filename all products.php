<?php
session_start();

// add to cart handler
if (isset($_GET['action']) && $_GET['action'] == "add") {
    $item = [
        "name"  => $_GET['name'],
        "price" => $_GET['price'],
        "img"   => $_GET['img']
    ];

    $_SESSION['cart'][] = $item;
    header("Location: all_products.php?added=1");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All Products | Bloomé</title>

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #fafafa;
      margin: 0;
      color: #2d3e34;
    }

    header {
      background-color: #c8d5cb;
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    nav a {
      text-decoration: none;
      color: #2d3e34;
      margin-left: 1rem;
      font-weight: 500;
    }

    nav a:hover {
      color: #4b7158;
    }

    h2 {
      text-align: center;
      margin-top: 2rem;
      font-size: 2rem;
      color: #2d3e34;
    }

    .product-grid {
      max-width: 1200px;
      margin: 2rem auto;
      padding: 10px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
      gap: 1.5rem;
    }

    .product-card {
      background: white;
      padding: 1rem;
      border-radius: 15px;
      text-align: center;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
      transition: 0.2s ease;
    }
    .product-card:hover {
      transform: translateY(-5px);
    }

    .product-card img {
      width: 180px;
      height: 180px;
      object-fit: cover;
      border-radius: 10px;
    }

    .old-price {
      text-decoration: line-through;
      color: #b24d57;
      font-size: 0.9rem;
    }

    .new-price {
      color: #2d7f47;
      font-weight: 600;
      font-size: 1.1rem;
    }

    button {
      margin-top: 10px;
      background: #4b7158;
      color: white;
      border: none;
      padding: 8px 14px;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.2s ease;
    }

    button:hover {
      background: #2d3e34;
    }

    footer {
      margin-top: 3rem;
      background: #c8d5cb;
      padding: 1rem;
      text-align: center;
    }

    .alert {
      text-align:center;
      padding:10px;
      background:#d4edda;
      color:#155724;
      width:300px;
      margin:15px auto;
      border-radius:8px;
    }
  </style>

  <script>
    function addToCart(name, price, img) {
        window.location.href =
          `all_products.php?action=add&name=${encodeURIComponent(name)}&price=${price}&img=${encodeURIComponent(img)}`;
    }
  </script>

</head>

<body>

<?php if(isset($_GET['added'])) { ?>
    <div class="alert">Item added to cart!</div>
<?php } ?>

<!-- HEADER -->
<header>
    <h1>Bloomé</h1>
    <nav>
      <a href="index.php">Home</a>
      <a href="sale.php">Sale</a>
      <a href="categories.php">Categories</a>
      <a href="cart.php">My Cart (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)</a>
      <a href="contact.php">Contact</a>
    </nav>
</header>

<h2>All Products</h2>

<div class="product-grid">

  <!-- Contoh Product -->
  <div class="product-card">
      <img src="img/Adidas Campus 00s.jpg" alt="">
      <h4>Adidas Campus 00s</h4>
      <p class="old-price">RM289</p>
      <p class="new-price">RM230</p>
      <button onclick="addToCart('Adidas Campus 00s',230,'img/Adidas Campus 00s.jpg')">Add to Cart</button>
  </div>

  <!-- Kau sambung semua product lain macam asal -->
  <!-- COPY PASTE semua product-card yang kau dah buat sebelum ni -->
  
</div>

<footer>
    <p>&copy; 2025 Bloomé — All Rights Reserved.</p>
</footer>

</body>
</html>

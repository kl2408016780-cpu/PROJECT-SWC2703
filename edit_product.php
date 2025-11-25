<?php
include 'db_connection.php';

// --- STEP 1: Dapatkan ID dari URL ---
if (!isset($_GET['id'])) {
    die("Product ID not provided.");
}

$id = $_GET['id'];

// --- STEP 2: Fetch product data based on ID ---
$sql = "SELECT * FROM products WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Product not found.");
}

$product = $result->fetch_assoc();

// --- STEP 3: Update data if form is submitted ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $update = "UPDATE products 
               SET name='$name', price='$price', stock='$stock'
               WHERE id=$id";

    if ($conn->query($update)) {
        header("Location: view_products.php");
        exit();
    } else {
        echo "Error updating product.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <style>
        body {
            font-family: Poppins, sans-serif;
            background: #fffaf6;
            margin: 0;
            padding: 0;
        }

        .form-container {
            width: 420px;
            background: white;
            padding: 30px;
            margin: 50px auto;
            border-radius: 18px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            font-weight: 600;
            color: #333;
        }

        label {
            display: block;
            text-align: left;
            margin-top: 15px;
            font-size: 14px;
            color: #666;
            font-weight: 500;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            border-radius: 10px;
            border: 1px solid #ddd;
            font-size: 14px;
            transition: 0.2s;
        }

        input:focus {
            border-color: #7fb77e;
            box-shadow: 0 0 5px rgba(127,183,126,0.3);
            outline: none;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .update {
            background: #74b65e;
            color: white;
            border: none;
        }

        .update:hover {
            background: #5f9e4b;
        }

        .back {
            background: #c3cfc2;
            color: white;
        }

        .back:hover {
            background: #aebbb0;
        }
    </style>
</head>

<body>

<div class="form-container">
    <h2>Edit Product</h2>

    <form action="" method="POST">

        <label for="name">Product Name</label>
        <input 
            type="text" 
            id="name" 
            name="name" 
            placeholder="Enter product name"
            value="<?= $product['name']; ?>"
            required
        >

        <label for="price">Price (RM)</label>
        <input 
            type="text" 
            id="price" 
            name="price" 
            placeholder="Enter price"
            value="<?= $product['price']; ?>"
            required
        >

        <label for="stock">Stock Quantity</label>
        <input 
            type="number" 
            id="stock" 
            name="stock" 
            placeholder="Enter stock quantity"
            value="<?= $product['stock']; ?>"
            required
        >

        <button class="btn update" type="submit">Update Product</button>

        <a href="view_products.php" class="btn back">Back</a>

    </form>
</div>

</body>
</html>

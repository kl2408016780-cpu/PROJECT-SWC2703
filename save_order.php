<?php
session_start();
header('Content-Type: application/json');

error_reporting(0);
ini_set('display_errors', 0);

include 'db_connection.php';

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if(!$data){
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
    exit;
}

if(!isset($_SESSION['email']) || !isset($_SESSION['user_id'])){
    echo json_encode(['success'=>false, 'error'=>'You must be logged in']);
    exit;
}

$user_id = intval($_SESSION['user_id']);
$user_email = $_SESSION['email'];

// receive data from checkout
$name     = trim($data['name'] ?? '');
$phone    = trim($data['phone'] ?? '');
$address  = trim($data['address'] ?? '');

$region        = trim($data['region'] ?? 'west'); // west/east
$shipping_fee  = floatval($data['shipping_fee'] ?? 8);
$subtotal      = floatval($data['subtotal'] ?? 0);
$discount      = floatval($data['discount'] ?? 0);
$final_total   = floatval($data['final_total'] ?? 0);

$payment = trim($data['payment'] ?? 'COD');
$voucher = trim($data['voucher'] ?? '');

$cart = $data['cart'] ?? [];

if(!$name || !$phone || !$address){
    echo json_encode(['success'=>false, 'error'=>'Missing fields']);
    exit;
}

if(!is_array($cart) || count($cart) === 0){
    echo json_encode(['success'=>false, 'error'=>'Cart is empty']);
    exit;
}

$conn->begin_transaction();

try {

    // INSERT ORDER
    $stmt = $conn->prepare("INSERT INTO orders 
        (user_id, subtotal, shipping_fee, discount, final_amount, address, phone, payment_method, region, voucher_code, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')");

    $stmt->bind_param("idddssssss",
        $user_id,
        $subtotal,
        $shipping_fee,
        $discount,
        $final_total,
        $address,
        $phone,
        $payment,
        $region,
        $voucher
    );

    if(!$stmt->execute()){ 
        throw new Exception("Order creation failed: " . $stmt->error); 
    }

    $order_id = $stmt->insert_id;
    $stmt->close();

    // INSERT ITEMS
    $ins = $conn->prepare("INSERT INTO order_items 
        (order_id, product_id, product_name, price, quantity)
        VALUES (?, ?, ?, ?, ?)");

    foreach($cart as $item){

        $pid   = intval($item['product_id']);
        $pname = $item['name'];
        $pprice= floatval($item['price']);
        $pqty  = intval($item['quantity']);

        $ins->bind_param("iisdi", $order_id, $pid, $pname, $pprice, $pqty);

        if(!$ins->execute()){
            throw new Exception("Item insert failed: " . $ins->error);
        }
    }

    $ins->close();

    // DONE
    $conn->commit();
    echo json_encode(['success'=>true, 'order_id'=>$order_id]);
    exit;

} catch(Exception $e){
    $conn->rollback();
    echo json_encode(['success'=>false, 'error'=>$e->getMessage()]);
    exit;
}
?>

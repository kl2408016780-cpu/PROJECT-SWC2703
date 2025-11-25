<?php
// apply_voucher.php
session_start();
$conn = new mysqli("localhost","root","","bloome");
if ($conn->connect_error) die("Connection failed: ".$conn->connect_error);

// total from cart (contoh)
$total = floatval($_POST['total'] ?? 0);

// get user email - dari session kalau login, else dari form
$email = '';
if (!empty($_SESSION['email'])) {
    $email = $_SESSION['email'];
} else {
    $email = trim($_POST['email'] ?? '');
}

// voucher code from form
$voucher = trim($_POST['voucher'] ?? '');

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Please enter a valid email at checkout.";
    exit;
}

$discount = 0;

// Only allow NEW20
if (strtoupper($voucher) === 'NEW20') {
    // check if subscriber exists and whether used_voucher = 0
    $stmt = $conn->prepare("SELECT used_voucher FROM newsletter WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 0) {
        // email not subscribed -> not eligible (depending on logic you might still allow if you want)
        echo "This voucher is for subscribed new users only. Please subscribe first.";
        exit;
    }

    $row = $res->fetch_assoc();
    if (intval($row['used_voucher']) === 1) {
        echo "Voucher already used.";
        exit;
    }

    // eligible -> apply discount
    $discount = 20.00;

    // update used_voucher = 1 to prevent future use
    $update = $conn->prepare("UPDATE newsletter SET used_voucher = 1 WHERE email = ?");
    $update->bind_param("s", $email);
    $update->execute();
}

// final total
$final_total = max(0, $total - $discount);

// Show summary or proceed to payment
echo "Discount: RM" . number_format($discount,2) . "<br>";
echo "Final total: RM" . number_format($final_total,2);

// optionally: redirect to payment page with final total in session
$_SESSION['order_total'] = $final_total;
?>

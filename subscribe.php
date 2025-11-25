<?php
// subscribe.php
$conn = new mysqli("localhost","root","","bloome");
if ($conn->connect_error) die("Connection failed: ".$conn->connect_error);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email";
        exit;
    }

    // check if exists
    $stmt = $conn->prepare("SELECT used_voucher FROM newsletter WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        // already subscribed
        echo "<script>alert('You are already subscribed.'); window.location='index.html';</script>";
        exit;
    }

    // insert new subscriber
    $stmt = $conn->prepare("INSERT INTO newsletter (email) VALUES (?)");
    $stmt->bind_param("s", $email);
    if ($stmt->execute()) {
        // give coupon (display code or email it)
        echo "<script>alert('Thanks! You received RM20 coupon. Use code: NEW20'); window.location='index.html';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>

<?php
session_start();

// Only admin can access
if (!isset($_SESSION['email']) || 
   ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'staff')) {
    header("Location: login.html");
    exit();
}

$success = "";
$error = "";

// Submit form
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if ($title == "" || $content == "") {
        $error = "All fields are required!";
    } else {

        // DB Connection
        $conn = new mysqli("localhost", "root", "", "bloome");

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $stmt = $conn->prepare("INSERT INTO reports (title, content, created_at) VALUES (?, ?, NOW())");
        $stmt->bind_param("ss", $title, $content);

        if ($stmt->execute()) {
    // redirect terus ke page view_reports
    header("Location: view_reports.php");
    exit();
} else {
    $error = "Failed to add report.";
}

        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add New Report — Bloomé</title>

<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #eef2ec;
        margin: 0;
        padding: 0;
        color: #333;
		justify-content: center;
		align-items: center
	}

    header {
        background: #c8d5cb;
        padding: 22px;
        text-align: center;
        font-size: 26px;
        font-weight: 600;
    }

    .container {
        width: 400px;
        margin: 60px auto;
        background: #fff;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    h2 {
        text-align: center;
        color: #6b9080;
        margin-bottom: 25px;
        font-size: 22px;
    }

    label {
        font-weight: 500;
        display: block;
        margin-top: 14px;
    }

    input, textarea {
        width: 90%;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #d8e4db;
        margin-top: 6px;
        height: 80px;
		margin: 8px 0;
    }

    textarea {
        height: 130px;
        resize: none;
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

    .back-btn {
        background: #9fb7a8;
        margin-top: 12px;
    }
	
	.back-btn:hover {
  background-color: #7e9c8b;
  transform: scale(1.05);
	}

    .success {
        background: #dff2e1;
        color: #3b7a3a;
        padding: 12px;
        border-radius: 10px;
        text-align: center;
        margin-bottom: 15px;
    }

    .error {
        background: #ffdede;
        color: #a94442;
        padding: 12px;
        border-radius: 10px;
        text-align: center;
        margin-bottom: 15px;
    }

    .button-group {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    margin-top: 20px;
}

</style>
</head>

<body>

<header>Bloome Admin Dashboard</header>

<div class="container">

<h2>Add Report</h2>

    <?php if ($success): ?>
        <div class="success"><?= $success ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form action="" method="POST">
    <input type="text" name="title" placeholder="Enter report title" required><br>
    <input type="text" name="content" placeholder="Write report details" required><br>

    <div class="button-group">
        <button class="btn" type="submit">Add Report</button>
    </div>
</form>

<div class="button-group">
    <button class="btn back-btn" onclick="window.location.href='admin_dashboard.php'">Back to Dashboard
    </button>
</div>

	



</body>
</html>

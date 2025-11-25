<?php
session_start();

// Redirect kalau user tak login
if (!isset($_SESSION['email'])) {
    header("Location: login.html");
    exit();
}

// Extract first name
$firstName = explode(' ', $_SESSION['name'])[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Dashboard - Bloomé</title>

  <style>
	  html, body {
	  height: 100%;
	  }
    body {
      font-family: 'Poppins', sans-serif;
      background: #fafafa;
      margin: 0;
      padding: 0;
      color: #333;
	  display: flex;
	  flex-direction: column;	
    }

    header {
      background-color: #b3c8bf;
      color: #2e3b36;
      padding: 20px;
      text-align: center;
      font-weight: 600;
      font-size: 24px;
    }

    .container {
      max-width: 850px;
      margin: 50px auto;
      background: #ffffff;
      border-radius: 16px;
      box-shadow: 0 8px 28px rgba(0,0,0,0.08);
      padding: 30px 40px;
      text-align: center;
    }

    h2 {
      color: #6b9080;
      font-size: 26px;
      margin-bottom: 20px;
    }

    .profile {
      background-color: #DADAC5;
      border-radius: 12px;
      padding: 20px;
      margin-bottom: 25px;
    }

    .profile p {
      margin: 6px 0;
      font-size: 17px;
    }

    .btn {
      background: #8aa79e;
      color: white;
      padding: 12px 18px;
      border: none;
      border-radius: 10px;
      font-size: 14px;
      cursor: pointer;
      margin: 10px;
      transition: 0.2s ease;
      font-weight: 500;
    }

    .btn:hover {
      background: #7a988e;
      transform: translateY(-2px);
    }

    .btn-logout {
      background: #984F4F;
      color: #FBFBFB;
    }

    .btn-logout:hover {
      background: #9E3C3C;
    }

    footer {
      text-align: center;
      margin-top: auto;
      color: #777;
	  padding: 1rem;
	  background-color: #C8D5CB;
	  font-weight: 500;  
    }
  </style>
</head>

<body>
  <header>Bloomé User Dashboard </header>

  <div class="container">

    <h2>Welcome, <?php echo htmlspecialchars($firstName); ?>! </h2>

    <div class="profile">
      <p><strong>Name:</strong> <?php echo htmlspecialchars($_SESSION['name']); ?></p>
      <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['email']); ?></p>
      <p><strong>Role:</strong> <?php echo htmlspecialchars($_SESSION['role']); ?></p>
    </div>

    <button class="btn" onclick="window.location.href='index.html'">Shop Now </button>
    <button class="btn" onclick="window.location.href='view_orders.php'">View My Orders</button>
    <button class="btn btn-logout" onclick="window.location.href='logout.php'">Logout</button>

  </div>
	


  <footer>© 2025 Bloomé. All rights reserved.</footer>

</body>
</html>

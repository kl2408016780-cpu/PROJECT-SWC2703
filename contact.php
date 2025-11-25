<?php
include "db_connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $message = $_POST['message'];

    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, phone, message, created_at) VALUES (?,?,?,?, NOW())");
    $stmt->bind_param("ssss", $name, $email, $phone, $message);

    if ($stmt->execute()) {
        echo "<script>alert('Message sent successfully!'); window.location.href='contact.html';</script>";
    } else {
        echo "<script>alert('Failed to send message!'); window.location.href='contact.html';</script>";
    }
}
?>












<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us — Bloomé</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #fafafa;
            color: #2d3e34;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ⭐ NAVBAR (Same as other pages) */
        .navbar {
            background-color: #c8d5cb;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar .logo {
            font-size: 24px;
            font-weight: 500;
        }

        .nav-links {
            display: flex;
            gap: 25px;
        }

        .nav-links a {
            text-decoration: none;
            color: #2d3e34;
            transition: 0.2s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: #5f7d6a;
        }

        main {
            flex: 1;
            width: 60%;
            margin: 60px auto;
            text-align: center;
        }

        h1 {
            font-size: 34px;
            margin-bottom: 10px;
            color: #6b9080;
        }

        .subtext {
            font-size: 15px;
            color: #5b6d62;
            margin-bottom: 40px;
        }

        /* ⭐ FORM BOX */
        .form-box {
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
            text-align: left;
        }

        label {
            font-weight: 500;
            margin-bottom: 6px;
            display: block;
            color: #2d3e34;
        }

        input, textarea {
            width: 100%;
            padding: 14px;
            border: 1.5px solid #d8e4db;
            border-radius: 10px;
            font-size: 15px;
            margin-bottom: 20px;
            outline: none;
            transition: 0.2s;
            background: #fdfdfd;
        }

        input:focus,
        textarea:focus {
            border-color: #8da997;
            box-shadow: 0 0 0 3px rgba(141, 169, 151, 0.2);
        }

        textarea {
            height: 120px;
            resize: none;
        }

        .btn {
            display: inline-block;
            background: #6b9080;
            color: white;
            border: none;
            padding: 12px 26px;
            font-size: 15px;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn:hover {
            background: #577a6f;
			transform: translateY(-2px)
        }

        /* ⭐ INFO BOX BELOW FORM */
        .info-box {
            margin-top: 35px;
            background: #e6efe8;
            padding: 25px;
            border-radius: 14px;
            text-align: left;
            font-size: 15px;
            color: #3d5143;
        }

        .info-box p {
            margin: 6px 0;
        }

        /* ⭐ FOOTER */
        footer {
            background-color: #c8d5cb;
            padding: 1rem;
            text-align: center;
            margin-top: auto;
            color: #475a50;
        }

    </style>
</head>
<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="logo">Bloomé</div>
        <nav class="nav-links">
            <a href="index.html">Home</a>
            <a href="sale.html">Sale</a>
            <a href="categories.html">Categories</a>
            <a href="login.html">My Account</a>
            <a href="About_us.html">About Us</a>
            <a href="contact.html" class="active">Contact</a>
        </nav>
    </header>

    <main>
        <h1>Contact Us</h1>
        <p class="subtext">
            We'd love to hear from you! Whether you have questions, feedback, or need help, feel free to reach out. 
        </p>
        <form action="send_message.php" method="POST">
    <div class="form-box">
        <label>Your Name</label>
        <input type="text" name="name" placeholder="Enter your name" required>

        <label>Email Address</label>
        <input type="email" name="email" placeholder="Enter your email" required>

        <label>Your Message</label>
        <textarea name="message" rows="5" placeholder="Write your message here..." required></textarea>

        <button type="submit" class="btn">Send Message</button>
    </div>
</form>


        <div class="info-box">
            <p><b>Email :</b> support@bloome.com</p>
            <p><b>Customer Service Hours:</b> Mon – Sat : 10:00AM – 18:00PM</p>
            <p><b>Address:</b> Lot 23A, Bloomé Boutique, Jalan Bukit Bintang,

55100 Kuala Lumpur, Malaysia</p>
        </div>
    </main>

    <footer>
        © 2025 Bloomé — All rights reserved.
    </footer>
	
	
	
	
	
	
	

</body>
</html>

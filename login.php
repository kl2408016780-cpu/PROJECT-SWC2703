<?php
include('db_connection.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    // select user by email only
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

        // verify hashed password
        if (password_verify($password, $row['password'])) {

            session_start();
            $_SESSION['name'] = $row['name']; // pakai column username
            $_SESSION['email'] = $row['email'];
            $_SESSION['role'] = $row['role'];
			$_SESSION['user_id'] = $row['id'];

            // redirect ikut role
            if ($row['role'] == 'admin' || $row['role'] == 'staff') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: user_dashboard.php");
            }
            exit();

        } else {
            echo "Invalid email or password!";
        }

    } else {
        echo "Invalid email or password!";
    }
}
?>

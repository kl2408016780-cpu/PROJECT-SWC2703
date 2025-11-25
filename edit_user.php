<?php
include('db_connection.php');
session_start();

$id = $_GET['id'];
$query = "SELECT * FROM users WHERE id='$id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    $update = "UPDATE users SET name='$name', email='$email', role='$role' WHERE id='$id'";
    mysqli_query($conn, $update);

    header("Location: view_users.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit User</title>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #faf7f5;
        margin: 0;
    }
    header {
        background-color: #c7d8c6;
        padding: 20px;
        font-size: 25px;
        font-weight: bold;
        color: #3f4a3c;
        text-align: center;
        letter-spacing: 1px;
    }
    .container {
        background-color: white;
        width: 45%;
        margin: 50px auto;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
        color: #58725d;
        margin-bottom: 20px;
    }
    label {
        font-size: 16px;
        color: #555;
        font-weight: 500;
    }
    input, select {
        width: 100%;
        padding: 12px;
        margin: 10px 0 20px;
        border-radius: 10px;
        border: 1px solid #dcdcdc;
        font-size: 15px;
    }
   .btn-group {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 25px;
}

.btn {
    flex: 1;
    text-align: center;
    padding: 12px 0;
    border-radius: 10px;
    font-size: 16px;
    cursor: pointer;
    border: none;
    text-decoration: none; /* untuk <a> */
    display: inline-block;
}

	.btn.update {
    background-color: #7AAE56/* pastel green */
    color: white;
}

.btn.update:hover {
    background-color: #8fae8a;
}

.btn.cancel {
    background-color: #C20101;  /* soft pastel red */
    color: white;
}

.btn.cancel:hover {
    background-color: #D12323;
}

</style>
</head>

<body>

<header> Bloome Admin Dashboard</header>

<div class="container">
    <h2>Edit User Details</h2>

    <form method="POST">
        <label>Name:</label>
        <input type="text" name="name" value="<?= $user['name']; ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?= $user['email']; ?>" required>

        <label>Role:</label>
        <select name="role">
            <option value="staff" <?= $user['role']=='staff'?'selected':''; ?>>Staff</option>
          <option value="user" <?= $user['role']=='user'?'selected':''; ?>>User</option>
        </select>

        <div class="btn-group">
          <button class="btn update" type="submit" name="update">Update</button>
			
            <a href="view_users.php"
                class="btn cancel">Cancel</button>
            </a>
        </div>
    </form>
</div>

</body>
</html>

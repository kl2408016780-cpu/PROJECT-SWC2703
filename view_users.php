<?php
include 'db_connection.php';

// Ambil semua data user dari table users
$sql = "SELECT id, name, email, role FROM users";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View All Users | Bloome</title>

<style>
body {
  font-family: 'Poppins', sans-serif;
  background-color: #fdfaf7;
  margin: 0;
  padding: 0;
}

header {
  background-color: #b8c7b3;
  padding: 20px;
  font-size: 22px;
  font-weight: bold;
  text-align: center;
  color: #37493f;
}

.container {
  background-color: #fff;
  width: 90%;
  margin: 40px auto;
  padding: 25px;
  border-radius: 15px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

h2 {
  color: #5b7760;
  text-align: center;
}

table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
}

th, td {
  padding: 14px;
  border-bottom: 1px solid #e5e5e5;
  text-align: left;
}

th {
  background-color: #f4e1df;
  color: #3e4e45;
}

tr:nth-child(even) {
  background-color: #faf6f5;
}

tr:hover {
  background-color: #f6f6f6;
  transition: 0.2s;
}

.action-btn {
  padding: 6px 12px;
  border-radius: 6px;
  font-size: 14px;
  text-decoration: none;
  margin-right: 5px;
}

.edit {
  background-color: #8A8181;
  color: white;
}

.edit:hover {
  background-color: #7e9c8b;
}

.delete {
  background-color: #A32628;
  color: white;
}

.delete:hover {
  background-color: #c1645c;
}

.back-btn {
  display: inline-block;
  margin-top: 25px ;
  padding: 10px 18px;
  background-color: #5b7760;
  color: white;
  border-radius: 8px;
  text-decoration: none;
  transition: 0.2s ease-in-out;
}

.back-btn:hover {
  background-color: #7e9c8b;
  transform: scale(1.05);
}
</style>
</head>
<body>

<header>Bloome Admin Dashboard</header>

<div class="container">
  <h2>All Registered Users</h2>

  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Role</th>
      <th>Actions</th>
    </tr>

    <?php
    if (mysqli_num_rows($result) > 0) {
      while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['name'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "<td>" . $row['role'] . "</td>";
        echo "<td>
                <a class='action-btn edit' href='edit_user.php?id=" . $row['id'] . "'>Edit</a>
                <a class='action-btn delete' href='delete_user.php?id=" . $row['id'] . "' onclick='return confirm(\"Are you sure?\");'>Delete</a>
              </td>";
        echo "</tr>";
      }
    } else {
      echo "<tr><td colspan='5' style='text-align:center;'>No users found.</td></tr>";
    }
    ?>
  </table>

  <a href="admin_dashboard.html" class="back-btn"> Back to Dashboard</a>
</div>

</body>
</html>

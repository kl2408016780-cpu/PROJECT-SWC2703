<?php
include "db_connection.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    $query = "DELETE FROM users WHERE id = $id";
    mysqli_query($conn, $query);

    header("Location: view_users.php");
    exit();
} else {
    echo "Invalid user ID.";
}
?>

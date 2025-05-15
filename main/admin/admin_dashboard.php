<?php

    include ("../conn.php");
    session_start();

    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header('Location: admin_login.php');
        exit();
    }

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Dashboard</title>
        <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
    </head>
    <body>
        <?php
            echo "<h1>WELCOME, ADMIN ".$_SESSION['admin_username']."</h1>";
        ?>
        <a href = "manage_products.php">Manage Products</a><br>
        <a href = "../logout.php">Logout</a><br>
        <a href = "admin_view_users.php">View Client Users</a><br>
        <a href = "admin_view_transactions.php">View User Transactions</a>

        <script src="assets/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
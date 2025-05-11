<?php

    include ("../conn.php");
    session_start();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['login'])) {
            $username = filter_var($_POST['username'], FILTER_SANITIZE_SPECIAL_CHARS);
            $password = filter_var($_POST['password'], FILTER_SANITIZE_SPECIAL_CHARS);
        
            // SQL QUERY
            $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ? LIMIT 1");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
        
            // check if the user exists
            if ($result->num_rows > 0) {
                $admin = $result->fetch_assoc();
        
                // password verification 
                if ($password === $admin['password']) {
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['admin_username'] = $admin['username'];
                    echo "<script>alert('Log in Successful');</script>";
                    echo "<script>window.location.href='admin_dashboard.php';</script>";
                    exit();
                } 
                else {
                    // If password is incorrect
                    echo "<script>alert('Username/Password is Incorrect');</script>";
                    echo "<script>window.location.href='admin_login.php';</script>";
                    exit();
                }
            }
             else {
                // If user does not exist
                echo "<script>alert('Username/Password is Incorrect');</script>";
                echo "<script>window.location.href='admin_login.php';</script>";
                exit();
            }
        }
    }
    $conn->close();

?>

<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Login</title>
        <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
    </head>
    <body>
        <h1>ADMIN LOGIN</h1>
        <form action = "admin_login.php" method = "POST">
            <input type = "text" placeholder = "username" name = "username" id = "username" value = ""/><br>
            <input type = "text" placeholder = "password" name = "password" id = "password" value = ""/><br>
            <button type="submit" name="login">Login</button>
        </form>
        <script src="assets/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
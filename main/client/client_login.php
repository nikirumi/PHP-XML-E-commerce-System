<?php

    include ("../conn.php");
    session_start();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['login'])) {
            $username = filter_var($_POST['username'], FILTER_SANITIZE_SPECIAL_CHARS);
            $password = filter_var($_POST['password'], FILTER_SANITIZE_SPECIAL_CHARS);
        
            // SQL QUERY
            $stmt = $conn->prepare("SELECT * FROM client WHERE username = ? LIMIT 1");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
        
            // check if the user exists
            if ($result->num_rows > 0) {
                $client = $result->fetch_assoc();
        
                // password verification 
                if (password_verify($password, $client['password'])) {
                    $_SESSION['client_logged_in'] = true;
                    $_SESSION['client_username'] = $client['username'];
                    echo "<script>alert('Log in Successful');</script>";
                    echo "<script>window.location.href='main_menu.php';</script>";
                    exit();
                } 
                else {
                    // If password is incorrect
                    echo "<script>alert('Username/Password is Incorrect');</script>";
                    echo "<script>window.location.href='client_login.php';</script>";
                    exit();
                }
            }
             else {
                // If user does not exist
                echo "<script>alert('Username/Password is Incorrect');</script>";
                echo "<script>window.location.href='client_login.php';</script>";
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
        <title>Client Login</title>
        <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="../../assets/js/bootstrap.bundle.min.js"></script>
    </head>
    <body>
        <h1>CLIENT (USER) LOGIN</h1>
        <form action="client_login.php" method="POST">
            <input type="text" placeholder="username" name="username" id="username" value=""/><br>
            <input type="password" placeholder="password" name="password" id="password" value="" autocomplete="new-password"/><br>
            <button type="submit" name="login">Login</button><br>
            <a href="javascript:void(0);" id="forgotPasswordLink">Forgot Password?</a><br>
            <a href="registration.php">No account yet? Click here to register.</a>
        </form>

        <script src="assets/js/bootstrap.bundle.min.js"></script>
        <script>
            $(document).ready(function() {
        
                $('#forgotPasswordLink').on('click', function(e) {
                    e.preventDefault();

                    $.ajax({
                        url: '../modals/email_modal.php',  
                        type: 'GET',
                        success: function(response) {
                            $('body').append(response);

                            $('#otpModal').modal('show');
                        },
                        error: function() {
                            alert('Error loading OTP form!');
                        }
                    });
                });
            });
        </script>
    </body>
</html>

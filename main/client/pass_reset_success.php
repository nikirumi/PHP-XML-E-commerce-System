<?php

    include('../conn.php');
    session_start();

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Password Reset Successful</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
        <link rel="stylesheet" href="../../assets/css/main.css">

    </head>
    <body id = "pass-reset-success">

    <div class="container d-flex justify-content-center">
        <div class="card success-card shadow" style = "max-width: 500px; margin-top: 100px;">
            <div class="card-body text-center">
                <div class="mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="green" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM6.97 11.03a.75.75 0 0 0 1.07 0l4.243-4.243a.75.75 0 1 0-1.06-1.06L7.5 9.439 5.78 7.72a.75.75 0 0 0-1.06 1.06l2.25 2.25z"/>
                    </svg>
                </div>
                <h3 class="card-title mb-3">Password Reset Successful</h3>
                <p class="card-text mb-4">You can now log in using your new password.</p>
                <a href="client_login.php" class="btn btn-success">Back to Login</a>
            </div>
        </div>
    </div>

    <script src="../../assets/js/bootstrap.bundle.min.js"></script>
    </body>
</html>

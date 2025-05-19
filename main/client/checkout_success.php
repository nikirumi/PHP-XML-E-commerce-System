<?php
    session_start();
    if (!isset($_SESSION['client_username'])) {
        header("Location: client_login.php");
        exit;
    }

    $username = htmlspecialchars($_SESSION['client_username']);
?>

<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Order Success</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    </head>
    <body class="bg-light">
        <div class="container mt-5 text-center">
            <div class="card shadow p-5">
                <h1 class="text-success mb-4"><i class="bi bi-check-circle-fill"></i> Order Confirmed!</h1>
                <p class="lead">Thank you, <strong><?= $username ?></strong>, your order has been successfully placed.</p>
                <p class="mb-4">You will receive an update once your order is ready for delivery or pickup.</p>
                <div class="d-flex justify-content-center gap-2 mt-3">
                    <a href="main_menu.php" class="btn btn-warning">Continue Shopping</a>
                    <a href="my_account.php" class="btn btn-outline-secondary">View Order History</a>
                </div>
            </div>
        </div>

        <!-- Bootstrap Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    </body>
</html>

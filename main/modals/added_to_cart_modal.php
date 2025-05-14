<?php

    session_start();

    if (!isset($_SESSION['client_logged_in']) || $_SESSION['client_logged_in'] !== true) {
        header('Location: client_login.php');
        exit();
    }

    $productName = isset($_SESSION['product_name']) ? $_SESSION['product_name'] : 'Unknown Product';

    unset($_SESSION['product_name']);

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Added to Cart</title>
        <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
        <link rel="stylesheet" href="../../assets/css/main.css">
    </head>
    <body>
        <div class="custom-modal-overlay">
            <div class="custom-modal-box">
                <button type="button" class="btn-close" aria-label="Close"
                        onclick="this.closest('.custom-modal-overlay').remove();"></button>
                <h5 class="mb-3 text-success">Added to Cart</h5>
                <p><strong><?= $productName ?></strong> has been added to your cart.</p>
                <a href="../client/cart.php" class="btn btn-outline-primary btn-sm me-2">Go to Cart</a>
                <button type="button" class="btn btn-secondary btn-sm" onclick="window.location.href = '../client/main_menu.php';">Continue Shopping</button>
            </div>
        </div>
        <script src="../../assets/js/bootstrap.bundle.min.js"></script>
    </body>
</html>

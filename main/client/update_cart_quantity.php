<?php
session_start();

if (!isset($_SESSION['client_logged_in']) || $_SESSION['client_logged_in'] !== true) {
    http_response_code(403);
    echo "Unauthorized";
    exit();
}

$username = $_SESSION['client_username'];

if (isset($_POST['product_id']) && isset($_POST['quantity'])) {
    $productId = $_POST['product_id'];
    $newQuantity = intval($_POST['quantity']);

    $xml = new DOMDocument();
    $xml->load("../../data/xml/cart.xml");

    $carts = $xml->getElementsByTagName("cart");

    foreach ($carts as $cart) {
        if ($cart->getAttribute("id") === $username) {
            $products = $cart->getElementsByTagName("product");

            foreach ($products as $product) {
                $idNode = $product->getElementsByTagName("id")[0];
                if ($idNode->nodeValue == $productId) {
                    $qtyNode = $product->getElementsByTagName("quantity")[0];
                    $qtyNode->nodeValue = $newQuantity;
                    break;
                }
            }
        }
    }

    $xml->save("../../data/xml/cart.xml");
} else {
    http_response_code(400);
    echo "Invalid data";
}

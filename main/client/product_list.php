<?php

    include ("../conn.php");
    session_start();

    if (!isset($_SESSION['client_logged_in']) || $_SESSION['client_logged_in'] !== true) {
        header('Location: client-login.php');
        exit();
    }

    $xml = new DOMDocument();
    $xml->load("../../data/xml/products.xml");

    $root = $xml->getElementsByTagName("products")->item(0);
    $product = $xml->getElementsByTagName("product");

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        
    </body>
</html>
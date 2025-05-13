<?php

    include ("../conn.php");
    session_start();

    if (!isset($_SESSION['client_logged_in']) || $_SESSION['client_logged_in'] !== true) {
        header('Location: client_login.php');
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
        <title>Main Menu</title>
        <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
    </head>
    <body>
        <div class="container mt-5 text-center">
            <h1 class="text-primary">Hello, what are you shopping for today?</h1>
            <?php
            
                $temp = "";
                $categories = array();

                foreach($product as $p) {

                    $isDuplicated = false;

                    $temp = $p -> getAttribute("category");
                    //echo $temp." ";

                    foreach ($categories as $c) {

                        if ($c == $temp) {
                            $isDuplicated = true;
                        }
                        
                    }

                    if ($isDuplicated == false) array_push($categories, $temp);
                    else continue;

                    $temp = "";

                }

                //OUTPUT MGA CATEGORIES
                foreach ($categories as $c) {
                    $encodedCategory = urlencode($c);
                    echo "<a href='product_list.php?category={$encodedCategory}'>" . htmlspecialchars($c) . "</a><br>";
                }

            ?>
        </div>
        <script src="../../assets/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
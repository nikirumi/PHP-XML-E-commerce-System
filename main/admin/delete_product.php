<?php

    include ("../conn.php");
    session_start();

    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header('Location: admin_login.php');
        exit();
    }

    $xml = new DOMDocument();
    $xml->load("../../data/xml/products.xml");

    if (isset($_GET["id"])) {
        $id = $_GET["id"];

        $root = $xml->getElementsByTagName("products")->item(0);
        $products = $xml->getElementsByTagName("product");

        $productDeleted = false;
        foreach ($products as $p) {
            $productId = $p->getElementsByTagName("id")[0]->nodeValue;

            if ($productId == $id) {
                $root->removeChild($p);
                $productDeleted = true;
                break;
            }
        }

        if ($productDeleted) {
            $xml->save("../../data/xml/products.xml");
            echo "Product Deleted Successfully!";
        } 
        else {
            echo "Product not found!";
        }
    } else {
        echo "No ID specified!";
    }

    echo "<br><a href='manage_products.php'>View Product List</a><br>";
    echo "<a href='admin_dashboard.php'>Home</a><br>";
    
?>

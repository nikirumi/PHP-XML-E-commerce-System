<?php

    include ("../conn.php");
    session_start();

    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header('Location: admin-login.php');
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
        <title>Manage Products Admin</title>
        <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
    </head>
    <body>
        <h1>MANAGE PRODUCTS</h1>
        <a href = "admin_dashboard.php">Home</a><br>
        <a href = "add_product.php">Add product</a>
        <form action="manage_products.php" method="post">
            <input id="search" type = "text" placeholder="Search product name or ID..." name="search"/>
            <input type = "submit" value = "Search"> <br><br>
        </form>
        <table class = "table">
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Tags</th>
                <th>Category</th>
                <th>Action</th>
            </tr>
            <?php

                if (!empty($_POST["search"])) {
                    $search = $_POST["search"];
                }

                if (empty($search)) {

                    foreach ($product as $p) {
                        $id = "";
                        $category = $p->getAttribute("category"); 

                        echo "<tr>";

                        foreach ($p->childNodes as $child) {
                            if ($child->nodeType == XML_TEXT_NODE && trim($child->nodeValue) === '') {
                                continue;
                            }

                            if ($child->nodeName == "id") {
                                $id = $child->nodeValue;
                            }

                            if ($child->nodeName == "img") {
                                echo "<td><img src='" . htmlspecialchars($child->nodeValue) . "' alt='Product Image' style='width: 80px; height: auto;'></td>";
                            } 
                            else {
                                echo "<td>" . htmlspecialchars($child->nodeValue) . "</td>";
                            }
                        }

                        echo "<td>" . htmlspecialchars($category) . "</td>";

                        echo "<td>
                                <a href='edit_product.php?id=$id'>Edit</a>
                                <a href='delete_product.php?id=$id'>Delete</a>
                            </td>";
                        echo "</tr>";
                    }

                } 
                
                else {

                    foreach ($product as $p) {
                        $id = $p->getElementsByTagName("id")->item(0)->nodeValue;
                        $name = $p->getElementsByTagName("name")->item(0)->nodeValue;

                        if ($search == $name || $search == $id) {
                            $category = $p->getAttribute("category"); 

                            echo "<tr>";

                            foreach ($p->childNodes as $child) {
                                if ($child->nodeType == XML_TEXT_NODE && trim($child->nodeValue) === '') {
                                    continue;
                                }

                                if ($child->nodeName == "id") {
                                    $id = $child->nodeValue;
                                }

                                if ($child->nodeName == "img") {
                                    echo "<td><img src='" . htmlspecialchars($child->nodeValue) . "' alt='Product Image' style='width: 80px; height: auto;'></td>";
                                } 
                                else {
                                    echo "<td>" . htmlspecialchars($child->nodeValue) . "</td>";
                                }
                            }

                            echo "<td>" . htmlspecialchars($category) . "</td>";

                            echo "<td>
                                    <a href='edit_product.php?id=$id'>Edit</a>
                                    <a href='delete_product.php?id=$id'>Delete</a>
                                </td>";
                            echo "</tr>";
                        }
                    }

                }
            ?>

        </table><br>
        <script src="assets/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
<?php

    include ("../conn.php");
    session_start();

    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header('Location: admin-login.php');
        exit();
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $uploadDir = "../../assets/images/";
        $uploadedFile = $_FILES['img'];

        if ($uploadedFile['error'] === UPLOAD_ERR_OK) {
            $filename = basename($uploadedFile['name']);
            $targetPath = $uploadDir . $filename;
            $relativePath = '../../assets/images/' . $filename;

            if (move_uploaded_file($uploadedFile['tmp_name'], $targetPath)) {

                $xml = new DOMDocument();
                $xml->load("../../data/xml/products.xml");
                $xml->formatOutput = true;

                $products = $xml->getElementsByTagName("products")->item(0);
                if (!$products) {
                    $products = $xml->createElement("products");
                    $xml->appendChild($products);
                }

                $id = $_POST["id"];
                $name = $_POST["name"];
                $description = $_POST["description"];
                $price = $_POST["price"];
                $quantity = $_POST["quantity"];
                $tags = $_POST["tags"];
                $category = $_POST["category"];

                $product = $xml->createElement("product");
                $product->setAttribute("category", $category);

                $product->appendChild($xml->createElement("id", $id));
                $product->appendChild($xml->createElement("img", $relativePath));
                $product->appendChild($xml->createElement("name", $name));
                $product->appendChild($xml->createElement("description", $description));
                $product->appendChild($xml->createElement("price", $price));
                $product->appendChild($xml->createElement("quantity", $quantity));
                $product->appendChild($xml->createElement("tags", $tags));

                $products->appendChild($product);
                $xml->save("../../data/xml/products.xml");

                echo "Product added successfully!<br>";
                echo "<a href='manage_products.php'>View Product List</a><br>";
                echo "<a href='admin_dashboard.php'>Home</a><br><br>";
            }
        }
    }

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Add Product</title>
        <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
    </head>
    <body>
        <h2>Add Product</h2>
        <form action="add_product.php" method="post" enctype="multipart/form-data">
            <label for="id">Product ID:</label><br>
            <input type="text" name="id" id="id" required><br><br>

            <label for="img">Upload Image:</label><br>
            <input type="file" name="img" id="img" accept="image/*" required><br><br>

            <label for="name">Name:</label><br>
            <input type="text" name="name" id="name" required><br><br>

            <label for="description">Description:</label><br>
            <textarea name="description" id="description" rows="4" cols="50"></textarea><br><br>

            <label for="price">Price:</label><br>
            <input type="number" name="price" id="price" step="0.01" required><br><br>

            <label for="quantity">Quantity:</label><br>
            <input type="number" name="quantity" id="quantity" required><br><br>

            <label for="tags">Tags (comma-separated):</label><br>
            <input type="text" name="tags" id="tags"><br><br>

            <label for="category">Category:</label><br>
            <input type="text" name="category" id="category" required><br><br>

            <input type="submit" value="Add Product">
        </form>
        <script src="assets/js/bootstrap.bundle.min.js"></script>
    </body>
</html>

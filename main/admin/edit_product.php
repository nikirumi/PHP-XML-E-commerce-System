<!DOCTYPE html>
<html lang="en">
    
    <?php

        include ("../conn.php");
        session_start();

        if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
            header('Location: admin_login.php');
            exit();
        }

        $xml = new DOMDocument();
        $xml->load("../../data/xml/products.xml");

        $id = $_GET['id'];

        $product = null;
        $products = $xml->getElementsByTagName("product");
        foreach ($products as $p) {
            $productId = $p->getElementsByTagName("id")->item(0)->nodeValue;
            if ($productId == $id) {
                $product = $p;
                break;
            }
        }

        if ($product) {
            $name = $product->getElementsByTagName("name")->item(0)->nodeValue ?? '';
            $img = $product->getElementsByTagName("img")->item(0)->nodeValue ?? '';
            $description = $product->getElementsByTagName("description")->item(0)->nodeValue ?? '';
            $price = $product->getElementsByTagName("price")->item(0)->nodeValue ?? '';
            $quantity = $product->getElementsByTagName("quantity")->item(0)->nodeValue ?? '';
            $tags = $product->getElementsByTagName("tags")->item(0)->nodeValue ?? '';
            $category = $product->getAttribute("category") ?? '';
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            
            $id = $_POST["id"];
            $name = $_POST["name"];
            $description = $_POST["description"];
            $price = $_POST["price"];
            $quantity = $_POST["quantity"];
            $tags = $_POST["tags"];
            $category = $_POST["category"];

            if (isset($_FILES['img']) && $_FILES['img']['error'] === 0) {
                $img = "../../assets/images/" . basename($_FILES['img']['name']);
                move_uploaded_file($_FILES['img']['tmp_name'], $img);
            } 
            else {
                $img = $product->getElementsByTagName("img")->item(0)->nodeValue;
            }

            foreach ($products as $p) {
                $productId = $p->getElementsByTagName("id")->item(0)->nodeValue;
                if ($productId == $id) {
                    $newProduct = $xml->createElement("product");
                    $newProduct->setAttribute("category", $category);

                    $newProduct->appendChild($xml->createElement("id", $id));
                    $newProduct->appendChild($xml->createElement("img", $img));
                    $newProduct->appendChild($xml->createElement("name", $name));
                    $newProduct->appendChild($xml->createElement("description", $description));
                    $newProduct->appendChild($xml->createElement("price", $price));
                    $newProduct->appendChild($xml->createElement("quantity", $quantity));
                    $newProduct->appendChild($xml->createElement("tags", $tags));

                    $xml->getElementsByTagName("products")->item(0)->replaceChild($newProduct, $p);

                    $xml->save("../../data/xml/products.xml");

                    echo "Product edited successfully!";
                    echo "<br><a href='manage_products.php'>View Product List</a><br>";
                    echo "<a href='admin_dashboard.php'>Home</a><br><br>";
                    break;
                }
            }
        }

    ?>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Edit Product</title>
        <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
    </head>
    <body>
        <h2>Edit Product</h2>
        <form action="edit_product.php?id=<?php echo htmlspecialchars($id); ?>" method="post" enctype="multipart/form-data">
            <label for="id">Product ID:</label><br>
            <input type="text" name="id" value="<?php echo htmlspecialchars($id); ?>" readonly><br><br>

            <label for="img">Image Path:</label><br>
            <input type="file" name="img" id="img"><br><br>
            <small>Current Image: <?php echo htmlspecialchars($img); ?></small><br><br>

            <label for="name">Name:</label><br>
            <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>"><br><br>

            <label for="description">Description:</label><br>
            <textarea name="description" id="description" rows="4" cols="50"><?php echo htmlspecialchars($description); ?></textarea><br><br>

            <label for="price">Price:</label><br>
            <input type="number" name="price" value="<?php echo htmlspecialchars($price); ?>" step="0.01"><br><br>

            <label for="quantity">Quantity:</label><br>
            <input type="number" name="quantity" value="<?php echo htmlspecialchars($quantity); ?>"><br><br>

            <label for="tags">Tags (comma-separated):</label><br>
            <input type="text" name="tags" value="<?php echo htmlspecialchars($tags); ?>"><br><br>

            <label for="category">Category:</label><br>
            <input type="text" name="category" value="<?php echo htmlspecialchars($category); ?>"><br><br>

            <input type="submit" value="Confirm Edit">
        </form>
        <script src="assets/js/bootstrap.bundle.min.js"></script>
    </body>
</html>

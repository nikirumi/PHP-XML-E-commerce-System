<!DOCTYPE html>
<html lang="en">
<?php
include("../conn.php");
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
    } else {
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

            echo "<script>alert('Product updated successfully!'); window.location.href='manage_products.php';</script>";
            break;
        }
    }
}
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link href="../../assets/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
        }

        .container-box {
            max-width: 700px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.07);
            padding: 40px;
        }

        h2 {
            font-size: 28px;
            font-weight: 700;
            color: #0c3c78;
            margin-bottom: 30px;
        }

        label {
            font-weight: 600;
            margin-bottom: 6px;
        }

        .form-control {
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 16px;
        }

        .btn-primary {
            background-color: #0c3c78;
            border: none;
            padding: 10px 28px;
            font-weight: 600;
            border-radius: 8px;
        }

        .btn-primary:hover {
            background-color: #092f5d;
        }

        .text-muted {
            font-size: 13px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-row {
            display: flex;
            gap: 20px;
        }

        .form-row .form-group {
            flex: 1;
        }

        .back-links {
            margin-bottom: 25px;
        }

        .back-links a {
            text-decoration: none;
            color: #0c3c78;
            font-weight: 500;
            margin-right: 16px;
        }

        .back-links a:hover {
            text-decoration: underline;
        }

        @media (max-width: 576px) {
            .form-row {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <div class="container-box">
        <h2>Edit Product</h2>
        <div class="back-links">
            <a href="admin_dashboard.php">← Back to Dashboard</a>
            <a href="manage_products.php">← View Product List</a>
        </div>
        <form action="edit_product.php?id=<?php echo htmlspecialchars($id); ?>" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="id">Product ID</label>
                <input type="text" class="form-control" name="id" id="id" value="<?php echo htmlspecialchars($id); ?>" readonly>
            </div>

           <div class="form-group">
                <label for="img">Product Image (optional)</label>
                <input type="file" class="form-control-file" name="img" id="img" accept="image/*">
            </div>


            <div class="form-group">
                <label for="name">Product Name</label>
                <input type="text" class="form-control" name="name" id="name" value="<?php echo htmlspecialchars($name); ?>" required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea class="form-control" name="description" id="description" rows="4"><?php echo htmlspecialchars($description); ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="price">Price (₱)</label>
                    <input type="number" class="form-control" name="price" id="price" step="0.01" value="<?php echo htmlspecialchars($price); ?>" required>
                </div>
                <div class="form-group">
                    <label for="quantity">Quantity</label>
                    <input type="number" class="form-control" name="quantity" id="quantity" value="<?php echo htmlspecialchars($quantity); ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label for="tags">Tags (comma-separated)</label>
                <input type="text" class="form-control" name="tags" id="tags" value="<?php echo htmlspecialchars($tags); ?>">
            </div>

            <div class="form-group">
                <label for="category">Product Category</label>
                <input type="text" class="form-control" name="category" id="category" value="<?php echo htmlspecialchars($category); ?>" required>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
    <script src="../../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>

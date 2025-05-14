<?php

    include('../conn.php');
    session_start();

    if (!isset($_SESSION['client_logged_in']) || $_SESSION['client_logged_in'] !== true) {
        header('Location: client_login.php');
        exit();
    }

    $productName = isset($_POST['name']) ? htmlspecialchars($_POST['name']) : 'Unknown Product';
    $productId = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $productQuantity = isset($_POST['quantity']) ? htmlspecialchars($_POST['quantity']) : 'No Stock';
    $username = isset($_SESSION['client_username']) ? $_SESSION['client_username'] : '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quantity'])) {
        $quantity = (int) $_POST['quantity'];

        $xmlFile = '../../data/xml/cart.xml';

        if (!file_exists($xmlFile)) {
            $carts = new SimpleXMLElement('<carts></carts>');
        } 
        else {
            $carts = simplexml_load_file($xmlFile);
        }

        $userCart = null;
        foreach ($carts->cart as $cart) {
            if ((string)$cart['id'] === $username) {
                $userCart = $cart;
                break;
            }
        }

        if (!$userCart) {
            $userCart = $carts->addChild('cart');
            $userCart->addAttribute('id', $username);
        }

        $productExists = false;
        foreach ($userCart->product as $product) {
            if ((int)$product->id === $productId) {
                $product->quantity = (int)$product->quantity + $quantity;
                $productExists = true;
                break;
            }
        }

        if (!$productExists) {
            $newProduct = $userCart->addChild('product');
            $newProduct->addChild('id', $productId);
            $newProduct->addChild('quantity', $quantity);
        }

        if ($carts->asXML($xmlFile)) {
            $_SESSION['product_name'] = $productName;
            header('Location: added_to_cart_modal.php');
            exit;
        } 
        else {
            echo "Error saving cart.";
        }
    }

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
        <title>Add to Cart</title>
        <link rel="stylesheet" href="../../assets/css/bootstrap.min.css" />
        <link rel="stylesheet" href="../../assets/css/main.css">
    </head>
    <body>
    <div class="custom-modal-overlay">
        <div class="custom-modal-box">
            <button type="button" class="btn-close" aria-label="Close"
                    onclick="this.closest('.custom-modal-overlay').remove();"></button>
            <h5 class="mb-3 text-primary">Add to Cart</h5>
            <p><strong><?= $productName ?></strong></p>

            <form action="../modals/add_to_cart_modal.php" method="post">
                <input type="hidden" name="id" value="<?= $productId ?>" />
                <input type="hidden" name="name" value="<?= $productName ?>" />

                <div class="mb-3">
                    <label for="quantity" class="form-label">Quantity</label>
                    <?php 
                        $xml = new DOMDocument();
                        $xml->load("../../data/xml/products.xml");

                        $root = $xml->getElementsByTagName("products")->item(0);
                        $products = $xml->getElementsByTagName("product");

                        foreach ($products as $product){
                            $searchProductId = $product->getElementsByTagName("id")[0]->nodeValue;
                            if ((int)$searchProductId === $productId) $maxQ = $product->getElementsByTagName("quantity")[0]->nodeValue;
                        }
                    ?>
                    <input type="number" class="form-control text-center" name="quantity" id="quantity" value="1" min="1" max="<?php echo $maxQ?>" required />
                </div>

                <div class="d-flex justify-content-center gap-2">
                    <button type="submit" class="btn btn-success btn-sm">Add to Cart</button>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="this.closest('.custom-modal-overlay').remove();">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    <script src="../../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>

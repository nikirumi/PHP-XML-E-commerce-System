<?php

    include ("../conn.php");
    session_start();

    if (!isset($_SESSION['client_logged_in']) || $_SESSION['client_logged_in'] !== true) {
        header('Location: client_login.php');
        exit();
    }

    if (!isset($_GET['id'])) {
        echo "<h2>Product not found.</h2>";
        exit(); 
    }

    $xml = new DOMDocument();
    $xml->load("../../data/xml/products.xml");

    $root = $xml->getElementsByTagName("products")->item(0);
    $product = $xml->getElementsByTagName("product");

    $username = $_SESSION['client_username'];

    $xmlUsers = new DOMDocument();
    $xmlUsers->load("../../data/xml/users.xml");

    $rootUsers = $xmlUsers->getElementsByTagName("users")->item(0);
    $user = $xmlUsers->getElementsByTagName("user");

    $fname = "";
    $mname = "";
    $lname = "";
    $email = "";

    foreach ($user as $u) {
        if ($u->getAttribute('id') == $username) {
            $fname = $u->getElementsByTagName("fname")[0]->nodeValue;
            $mname = $u->getElementsByTagName("mname")[0]->nodeValue;
            $lname = $u->getElementsByTagName("lname")[0]->nodeValue;
            $email = $u->getElementsByTagName("email")[0]->nodeValue;
            break;
        }
    }

?>
<!DOCTYPE html>
<html lang="en">
    <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
        background-color: #f8f9fa;
        }
        .product-img {
        width: 100px;
        height: auto;
        }
        :root {
        --bs-primary: #FFB300;
        }

        .btn-primary {
            background-color: #FFB300;
            border-color: #FFB300;
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background-color: #e6a000;
            border-color: #e6a000;
        }

        .text-primary {
            color: #FFB300 !important;
        }

        .bg-primary {
            background-color: #FFB300 !important;
        }

        .badge.bg-primary {
            background-color: #FFB300 !important;
        }
    </style>
    </head>
    <body>
    <div class="container py-5">
        <div class="row">
        <!-- Checkout Form -->
        <div class="col-md-7">
            <h4 class="mb-3">Billing Information</h4>
            <form action="clicked_place_order.php" method="POST">
                <div class="row g-3">
                    <div class="col-sm-6">
                    <label for="firstName" class="form-label">First name</label>
                    <input type="text" name = "firstName" class="form-control" id="firstName" value="<?= htmlspecialchars($fname) ?>" readonly>
                    </div>

                    <div class="col-sm-6">
                    <label for="lastName" class="form-label">Last name</label>
                    <input type="text" name = "lastName" class="form-control" id="lastName" value="<?= htmlspecialchars($lname) ?>" readonly>
                    </div>

                    <div class="col-12">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name = "email" class="form-control" id="email" value="<?= htmlspecialchars($email) ?>" readonly>
                    </div>

                    <div class="col-12">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" name = "address" class="form-control" id="address" placeholder="1234 Main St" required>
                    </div>

                    <div class="col-md-5">
                    <label for="country" class="form-label">Country</label>
                    <select name = "country" class="form-select" id="country" required>
                        <option value="">Choose...</option>
                        <option>Philippines</option>
                    </select>
                    </div>

                    <div class="col-md-4">
                    <label for="state" class="form-label">Province</label>
                    <input type="text" name = "state" class="form-control" id="state" required>
                    </div>

                    <div class="col-md-3">
                    <label for="zip" class="form-label">Zip</label>
                    <input type="text" name = "zip" class="form-control" id="zip" required>
                    </div>
                </div>

                <hr class="my-4">

                <h5 class="mb-3">Payment Method</h5>

                <div class="form-check">
                    <input id="cod" name="paymentMethod" type="radio" class="form-check-input" value="cod" checked required>
                    <label class="form-check-label" for="cod">Cash on Delivery (COD)</label>
                </div>

                <div class="form-check">
                    <input id="paypal" name="paymentMethod" type="radio" class="form-check-input" value="paypal" required>
                    <label class="form-check-label" for="paypal">Pay via PayPal</label>
                </div>

                <hr class="my-4">

                <!--
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="save-info">
                    <label class="form-check-label" for="save-info">Save this information for next time</label>
                </div>

                <hr class="my-4">
                -->

                <button class="btn btn-primary btn-lg w-100" type="submit">Place Order</button>
                <?php
                    if (isset($_GET['id']) && is_array($_GET['id'])) {
                        foreach ($_GET['id'] as $productId => $quantity) {
                            $productId = htmlspecialchars($productId);
                            $quantity = (int)$quantity;
                            echo '<input type="hidden" name="products[' . $productId . ']" value="' . $quantity . '">';
                        }
                    }
                ?>
            </form><br>
            <button class="btn btn-primary btn-lg w-100" onclick="window.location.href='product_list.php'">Cancel</button>
        </div>

        <!-- Product Summary -->
        <?php
            if (isset($_GET['id']) && is_array($_GET['id']) && count($_GET['id']) > 0) {
                $selectedProducts = $_GET['id']; 

                $productsXML = new DOMDocument();
                $productsXML->load("../../data/xml/products.xml");
                $products = $productsXML->getElementsByTagName("product");

                $total = 0;
                $cartItemsHTML = '';

                foreach ($selectedProducts as $productId => $quantity) {
                    $productId = htmlspecialchars($productId);
                    $quantity = (int)$quantity;
                    if ($quantity < 1) $quantity = 1;

                    foreach ($products as $product) {
                        $id = $product->getElementsByTagName("id")[0]->nodeValue;
                        if ($id == $productId) {
                            $productName = $product->getElementsByTagName("name")[0]->nodeValue;
                            $price = (float)$product->getElementsByTagName("price")[0]->nodeValue;
                            $subtotal = $price * $quantity;
                            $total += $subtotal;

                            $image = $product->getElementsByTagName("img")[0]->nodeValue;
                            $imagePath = "../../assets/images/" . $image;

                            $cartItemsHTML .= '
                                <li class="list-group-item d-flex justify-content-between lh-sm align-items-center">
                                    <img src="'.htmlspecialchars($imagePath).'" alt="'.htmlspecialchars($productName).'" class="img-thumbnail me-3" style="max-width: 60px; max-height: 60px;">
                                    <div class="flex-grow-1">
                                        <h6 class="my-0">' . htmlspecialchars($productName) . '</h6>
                                        <div class="input-group input-group-sm w-50">
                                            <span class="input-group-text">Qty</span>
                                            <input 
                                                type="number" 
                                                name="quantity[' . htmlspecialchars($productId) . ']" 
                                                value="' . $quantity . '" 
                                                min="1" 
                                                class="form-control"
                                                onchange="updateTotal()"
                                            >
                                        </div>
                                    </div>
                                    <span class="text-muted" id="subtotal-' . htmlspecialchars($productId) . '">₱' . number_format($subtotal, 2) . '</span>
                                </li>
                            ';
                            break;
                        }
                    }
                }

                echo '
                    <div class="col-md-5">
                        <h4 class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-primary">Your cart</span>
                            <span class="badge bg-primary rounded-pill">' . count($selectedProducts) . '</span>
                        </h4>
                        <ul class="list-group mb-3">
                            ' . $cartItemsHTML . '
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Total (PHP)</span>
                                <strong id="total-amount">₱' . number_format($total, 2) . '</strong>
                            </li>
                        </ul>
                    </div>
                ';
            } 
            else {
                echo "Error. No products selected.";
            }
            ?>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updateTotal() {
            let total = 0;
            <?php
            $jsPrices = [];
            foreach ($selectedProducts as $productId => $quantity) {
                foreach ($products as $product) {
                    $id = $product->getElementsByTagName("id")[0]->nodeValue;
                    if ($id == $productId) {
                        $price = (float)$product->getElementsByTagName("price")[0]->nodeValue;
                        $jsPrices[$productId] = $price;
                        break;
                    }
                }
            }
            echo "const prices = " . json_encode($jsPrices) . ";\n";
            ?>

            for (const productId in prices) {
                const qtyInput = document.querySelector('input[name="quantity[' + productId + ']"]');
                const qty = qtyInput ? parseInt(qtyInput.value) : 1;
                const subtotal = prices[productId] * qty;
                total += subtotal;

                const subtotalElem = document.getElementById('subtotal-' + productId);
                if (subtotalElem) {
                    subtotalElem.textContent = '₱' + subtotal.toFixed(2);
                }
            }
        
            const totalElem = document.getElementById('total-amount');
            if (totalElem) {
                totalElem.textContent = '₱' + total.toFixed(2);
            }
        }
    </script>
    </body>
</html>

<?php

    include ("../conn.php");
    session_start();

    if (!isset($_SESSION['client_logged_in']) || $_SESSION['client_logged_in'] !== true) {
        header('Location: client_login.php');
        exit();
    }

    $username = isset($_SESSION['client_username']) ? $_SESSION['client_username'] : '';

    $xml = new DOMDocument();
    $xml->load("../../data/xml/cart.xml");

    $root = $xml->getElementsByTagName("carts")->item(0);
    $carts = $xml->getElementsByTagName("cart");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        .cart-container {
            max-width: 900px;
            margin: auto;
            padding: 2rem;
        }
        .cart-item {
            border-bottom: 1px solid #ccc;
            padding: 1rem 0;
        }
        .cart-total {
            font-size: 1.2rem;
            font-weight: bold;
        }
        input[type=number]::-webkit-inner-spin-button {
            opacity: 1;
        }
    </style>
</head>
<body>
    <div id="cart-content">
        <div class="container cart-container">
            <h2 class="mb-4 text-primary">Your Cart</h2>

        <!-- Headers -->
            <div class="row fw-bold border-bottom pb-2">
                <div class="col-md-2"></div>
                
                <div class="col-md-3">Product</div>
                <div class="col-md-2 text-center">Price</div>
                <div class="col-md-2 text-center">Quantity</div>
                <div class="col-md-2 text-end">Subtotal</div>
                
            </div>
            <form action="checkout.php" method="get">
            <?php 
                $productsXML = new DOMDocument();
                $productsXML->load("../../data/xml/products.xml");
                $products = $productsXML->getElementsByTagName("product");

                foreach ($carts as $cart) {
                    if ($cart->getAttribute("id") === $username) {
                        foreach ($cart->getElementsByTagName("product") as $productInCart) {
                            $productId = $productInCart->getElementsByTagName("id")[0]->nodeValue;
                            $quantity = $productInCart->getElementsByTagName("quantity")[0]->nodeValue;

                            foreach ($products as $product) {
                                $id = $product->getElementsByTagName("id")[0]->nodeValue;
                                if ($id == $productId) {
                                    $image = $product->getElementsByTagName("img")[0]->nodeValue;
                                    $imagePath = "../../assets/images/" . $image;
                                    $productName = $product->getElementsByTagName("name")[0]->nodeValue;
                                    $price = $product->getElementsByTagName("price")[0]->nodeValue;
                                    $subtotal = $price * $quantity;
                                
                                echo '
                                    <div class="row cart-item align-items-center mb-3">
                                        <div class="col-md-1 text-center">
                                            <input type="checkbox" class="form-check-input product-checkbox" name="selected[]" value="'.$productId.'">
                                        </div>
                                        <div class="col-md-2">
                                            <img src="'.htmlspecialchars($imagePath).'" alt="'.htmlspecialchars($productName).'" class="img-fluid" style="max-height: 80px;">
                                        </div>
                                        <div class="col-md-3">'.htmlspecialchars($productName).'</div>
                                        <div class="col-md-2 text-center">₱'.number_format($price, 2).'</div>
                                        <div class="col-md-2 text-center">
                                            <input type="number" class="form-control text-center quantity-input" value="'.$quantity.'" min="1" max="99" data-price="'.$price.'"  data-id="'.$productId.'">
                                        </div>
                                        <div class="col-md-1 text-end subtotal">₱'.number_format($subtotal, 2).'</div>
                                        <div class="col-md-1 text-end">
                                            <button class="btn btn-danger btn-sm delete-btn" type="button" data-id="'.$productId.'">Delete</button>
                                        </div>
                                    </div>';
                                    break;
                                }
                            }
                        }
                    }
                }
            ?>
            <!-- Total -->
            <div class="row justify-content-end mt-4">
                <div class="col-md-4 text-end cart-total">
                    <div class="d-flex justify-content-between align-items-center">
                        <strong>Cart Total: <span id="cart-total">₱500.00</span></strong>
                        <a href="#" id="checkout-btn" class="btn btn-primary ms-3">Checkout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function updateTotals() {
            let total = 0;
            document.querySelectorAll('.quantity-input').forEach(input => {
                const quantity = parseInt(input.value);
                const price = parseFloat(input.getAttribute('data-price'));
                const subtotal = quantity * price;
                const productId = input.getAttribute('data-id');

                input.closest('.cart-item').querySelector('.subtotal').textContent = `₱${subtotal.toFixed(2)}`;
                total += subtotal;

                $.ajax({
                    url: 'update_cart_quantity.php',
                    type: 'POST',
                    data: {
                        product_id: productId,
                        quantity: quantity
                    },
                    success: function(response) {
                        $('body').append(response);
                    },
                    error: function() {
                        alert('Error loading modal.');
                    }
                });
            });
            document.getElementById('cart-total').textContent = `₱${total.toFixed(2)}`;
        }

        $(document).ready(function() {
            $('.delete-btn').on('click', function() {
                var productId = $(this).data('id');
                
                if (confirm('Are you sure you want to delete this item from your cart?')) {
                    $.ajax({
                        url: 'delete_cart_product.php',
                        type: 'POST',
                        data: {
                            product_id: productId,
                        },
                        success: function(response) {
                                location.reload();
                        },
                        error: function() {
                            alert('Error loading modal.');
                        }
                    });
                }
            });
        });


        document.querySelectorAll('.quantity-input').forEach(input => {
            input.addEventListener('change', updateTotals);
        });

        updateTotals(); // initial

        document.getElementById('checkout-btn').addEventListener('click', function (e) {
            e.preventDefault();

            const checkedBoxes = document.querySelectorAll('.product-checkbox:checked');
            if (checkedBoxes.length === 0) {
                alert('Please select at least one product to checkout.');
                return;
            }

            const params = new URLSearchParams();

            checkedBoxes.forEach(checkbox => {
                const productId = checkbox.value;
                const quantityInput = document.querySelector(`input.quantity-input[data-id="${productId}"]`);
                const quantity = quantityInput ? quantityInput.value : 1;

                params.append(`id[${productId}]`, quantity);
            });

            window.location.href = `checkout.php?${params.toString()}`;
        });

    </script>

</body>
</html>


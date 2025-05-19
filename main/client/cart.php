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
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		 <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->

		<title>BuyBuzz - Main Menu</title>

 		<!-- Google font -->
 		<link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,700" rel="stylesheet">

 		<!-- Bootstrap -->
 		<link type="text/css" rel="stylesheet" href="../../assets/css/bootstrap.min.css"/>

 		<!-- Slick -->
 		<link type="text/css" rel="stylesheet" href="../../assets/css/slick.css"/>
 		<link type="text/css" rel="stylesheet" href="../../assets/css/slick-theme.css"/>

 		<!-- nouislider -->
 		<link type="text/css" rel="stylesheet" href="../../assets/css/nouislider.min.css"/>

 		<!-- Font Awesome Icon -->
 		<link rel="stylesheet" href="../../assets/css/font-awesome.min.css">

 		<!-- Custom stlylesheet -->
 		<link type="text/css" rel="stylesheet" href="../../assets/css/style.css"/>

    </head>
	<body>
		<!-- HEADER -->
		<header>
			<!-- TOP HEADER -->
			<div id="top-header">
				<div class="container">
					<ul class="header-links pull-left">
						<li><a href="#"><i class="fa fa-phone"></i> +63 939 012 6794</a></li>
						<li><a href="#"><i class="fa fa-envelope-o"></i> buybuzz@gmail.com</a></li>
						<li><a href="#"><i class="fa fa-map-marker"></i> Guinhawa, Malolos, Bulacan</a></li>
					</ul>
					<ul class="header-links pull-right">
						<li><a href="my_account.php"><i class="fa fa-user-o"></i> <?php echo $_SESSION['client_username']; ?></a></li>
					</ul>
				</div>
			</div>
			<!-- /TOP HEADER -->

			<!-- MAIN HEADER -->
			<div id="header">
				<!-- container -->
				<div class="container">
					<!-- row -->
					<div class="row">
						<!-- LOGO -->
						<div class="col-md-3">
							<div class="header-logo">
								<a href="#" class="logo">
									<img src="../../assets/images/logo.png" style="margin-top: 10px;" alt="">
								</a>
							</div>
						</div>
						<!-- /LOGO -->

						<!-- SEARCH BAR -->
                        <div class="col-md-6">
                            <div class="header-search">
                                <form method="GET" action="product_list.php">
                                    <select class="input-select" name="category">
                                        <option value="0">All Categories</option>
                                        <?php
                                            $categories = [];

                                            foreach($product as $p) {
                                                $temp = $p->getAttribute("category");
                                                if (!in_array($temp, $categories)) {
                                                    $categories[] = $temp;
                                                }
                                            }

                                            foreach ($categories as $c) {
                                                // Use htmlspecialchars for safe output
                                                $safeCategory = htmlspecialchars($c, ENT_QUOTES, 'UTF-8');
                                                echo "<option value='{$safeCategory}'>{$safeCategory}</option>";
                                            }
                                        ?>
                                    </select>
                                    <input class="input" name="search" placeholder="Search here">
                                    <button type="submit" class="search-btn">Search</button>
                                </form>
                            </div>
                        </div>
                        <!-- /SEARCH BAR -->


						<!-- ACCOUNT -->
						<div class="col-md-3 clearfix">
							<div class="header-ctn">

								<!-- Cart -->
								<?php
                                    // Current username for the cart
                                    $currentUser = $_SESSION['client_username'];

                                    // Load XML files
                                    $cartXml = simplexml_load_file('../../data/xml/cart.xml');
                                    $productsXml = simplexml_load_file('../../data/xml/products.xml');

                                    // Find current user's cart
                                    $cart = null;
                                    foreach ($cartXml->cart as $c) {
                                        if ((string)$c['id'] === $currentUser) {
                                            $cart = $c;
                                            break;
                                        }
                                    }

                                    if ($cart === null) {
                                        echo '<div class="dropdown">
                                                <a class="dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
                                                    <i class="fa fa-shopping-cart"></i>
                                                    <span>Your Cart</span>
                                                    <div class="qty">0</div>
                                                </a>
                                                <div class="cart-dropdown">
                                                    <div class="cart-list">
                                                        <p>Your cart is empty.</p>
                                                    </div>
                                                </div>
                                            </div>';
                                        exit;
                                    }

                                    // Map products by ID for quick access
                                    $productsMap = [];
                                    foreach ($productsXml->product as $p) {
                                        $id = (string)$p->id;
                                        $productsMap[$id] = [
                                            'name' => (string)$p->name,
                                            'price' => (float)$p->price,
                                            'img' => (string)$p->img,
                                        ];
                                    }

                                    // Count total quantity & subtotal
                                    $totalItems = 0;
                                    $subtotal = 0.0;

                                    // Start output of the cart dropdown
                                    ?>
                                    <div class="dropdown">
                                        <a class="dropdown-toggle" data-toggle="dropdown" aria-expanded="true" href="#">
                                            <i class="fa fa-shopping-cart"></i>
                                            <span>Your Cart</span>
                                            <div class="qty"><?= 0 ?></div>
                                        </a>
                                        <div class="cart-dropdown">
                                            <div class="cart-list">
                                                <?php
                                                foreach ($cart->product as $cartProduct) {
                                                    $productId = (string)$cartProduct->id;
                                                    $quantity = (int)$cartProduct->quantity;

                                                    if (!isset($productsMap[$productId])) continue;

                                                    $product = $productsMap[$productId];
                                                    $totalPrice = $product['price'] * $quantity;

                                                    $totalItems += $quantity;
                                                    $subtotal += $totalPrice;
                                                    ?>
                                                    <div class="product-widget">
                                                        <div class="product-img">
                                                            <img src="<?= htmlspecialchars($product['img']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                                                        </div>
                                                        <div class="product-body">
                                                            <h3 class="product-name"><a href="#"><?= htmlspecialchars($product['name']) ?></a></h3>
                                                            <h4 class="product-price"><span class="qty"><?= $quantity ?>x</span>₱<?= number_format($totalPrice, 2) ?></h4>
                                                        </div>
                                                        <button class="delete"><i class="fa fa-close"></i></button>
                                                    </div>
                                                <?php } ?>

                                                <?php if ($totalItems === 0): ?>
                                                    <p>Your cart is empty.</p>
                                                <?php endif; ?>
                                            </div>
                                            <div class="cart-summary">
                                                <small><?= $totalItems ?> Item(s) selected</small>
                                                <h5>SUBTOTAL: ₱<?= number_format($subtotal, 2) ?></h5>
                                            </div>
                                            <div class="cart-btns">
                                                <a href="cart.php" style="width:100%;">View Cart</a>
                                            </div>
                                        </div>
                                    </div>
									<div class="logout">
										<a href="logout.php" class="dropdown-toggle" onclick="return confirmLogout();">
											<i class="fa fa-sign-out"></i> Logout
										</a>
									</div>

									<script>
									function confirmLogout() {
										return confirm("Are you sure you want to logout?");
									}
									</script>
									

                                    <script>
                                    // Update cart quantity badge dynamically
                                    document.querySelector('.dropdown .qty').textContent = <?= $totalItems ?>;
                                    </script>
                                    <?php
                                    ?>

								<!-- /Cart -->

								<!-- Menu Toogle -->
								<div class="menu-toggle">
									<a href="#">
										<i class="fa fa-bars"></i>
										<span>Menu</span>
									</a>
								</div>
								<!-- /Menu Toogle -->
							</div>
						</div>
						<!-- /ACCOUNT -->
					</div>
					<!-- row -->
				</div>
				<!-- container -->
			</div>
			<!-- /MAIN HEADER -->
		</header>
		<!-- /HEADER -->

		<!-- NAVIGATION -->
		<nav id="navigation">
			<!-- container -->
			<div class="container">
				<!-- responsive-nav -->
				<div id="responsive-nav">
					<!-- NAV -->
					<ul class="main-nav nav navbar-nav">
						<li ><a href="main_menu.php">Home</a></li>
                        <li><a href="about_us.php">About us</a></li>
                        <li><a href="product_list.php">Products</a></li>
						<li class="active"><a href="cart.php">Cart</a></li>
						<li><a href="my_account.php">My Account</a></li>
					</ul>
					<!-- /NAV -->
				</div>
				<!-- /responsive-nav -->
			</div>
			<!-- /container -->
		</nav>
		<!-- /NAVIGATION -->

        <!-- SECTION -->
		<div class="section">
			<!-- container -->
			<div class="container">
				<!-- row -->
				<div class="row">
					<!-- section title -->
					<div class="col-md-12">
						<div class="section-title">
							<h3 class="title">Cart</h3>
						</div>
					</div>
					<!-- /section title -->

					<div id="cart-content">
                    <div class="container cart-container">

        <!-- Headers -->

            <form action="checkout.php" method="get">
                <?php 
                    $productsXML = new DOMDocument();
                    $productsXML->load("../../data/xml/products.xml");

                    $products = $productsXML->getElementsByTagName("product");

                    // Table header
                    echo '
                    <table class="table align-middle mb-3">
                        <thead>
                            <tr>
                                <th class="text-center"><input type="checkbox" id="select-all"></th>
                                <th>Image</th>
                                <th>Product Name</th>
                                <th class="text-center">Price</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-end">Subtotal</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                    ';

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
                                        <tr>
                                            <td class="text-center">
                                                <input type="checkbox" class="form-check-input product-checkbox" name="selected[]" value="'.$productId.'">
                                            </td>
                                            <td>
                                                <img src="'.htmlspecialchars($imagePath).'" alt="'.htmlspecialchars($productName).'" class="img-fluid" style="max-height: 80px;">
                                            </td>
                                            <td>'.htmlspecialchars($productName).'</td>
                                            <td class="text-center">₱'.number_format($price, 2).'</td>
                                            <td class="text-center">
                                                <input type="number" class="form-control text-center quantity-input" name="quantity['.$productId.']" value="'.$quantity.'" min="1" max="99" data-price="'.$price.'" data-id="'.$productId.'">
                                            </td>
                                            <td class="text-end subtotal">₱'.number_format($subtotal, 2).'</td>
                                            <td class="text-end">
                                                <button class="btn btn-danger btn-sm delete-btn" type="button" data-id="'.$productId.'">Delete</button>
                                            </td>
                                        </tr>
                                        ';
                                        break;
                                    }
                                }
                            }
                        }
                    }

                    echo '
                        </tbody>
                    </table>
                    ';
                ?>
        </form>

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
				</div>
				<!-- /row -->
			</div>
			<!-- /container -->
		</div>
		<!-- /SECTION -->


		<!-- SECTION -->
		<div class="section">
			<!-- container -->
			<div class="container">
				<!-- row -->
				<div class="row">
				</div>
				<!-- /row -->
			</div>
			<!-- /container -->
		</div>
		<!-- /SECTION -->

		<!-- FOOTER -->
		<footer id="footer">
			<!-- top footer -->
			<div class="section">
				<!-- container -->
				<div class="container">
					<!-- row -->
					<div class="row">
						<div class="col-md-3 col-xs-6">
							<div class="footer">
								<h3 class="footer-title">About Us</h3>
								<p>Your go-to online marketplace for the best deals.</p>
								<ul class="footer-links">
									<li><a href="#"><i class="fa fa-map-marker"></i>Guinhawa, Malolos, Bulacan</a></li>
									<li><a href="#"><i class="fa fa-phone"></i>+63 939 012 6794</a></li>
									<li><a href="#"><i class="fa fa-envelope-o"></i>buybuzz@gmail.com</a></li>
								</ul>
							</div>
						</div>

						<div class="col-md-3 col-xs-6">
                            <div class="footer">
                                <h3 class="footer-title">Categories</h3>
                                <ul class="footer-links">
                                    <?php foreach ($categories as $cat): ?>
                                        <li><a href="#"><?= htmlspecialchars($cat) ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>

						<div class="clearfix visible-xs"></div>

						<div class="col-md-3 col-xs-6">
							<div class="footer">
								<h3 class="footer-title">Information</h3>
								<ul class="footer-links">
									<li><a href="#">About Us</a></li>
									<li><a href="#">Contact Us</a></li>
									<li><a href="#">Privacy Policy</a></li>
									<li><a href="#">Orders and Returns</a></li>
									<li><a href="#">Terms & Conditions</a></li>
								</ul>
							</div>
						</div>

						<div class="col-md-3 col-xs-6">
							<div class="footer">
								<h3 class="footer-title">Service</h3>
								<ul class="footer-links">
									<li><a href="my_account.php">My Account</a></li>
									<li><a href="cart.php">View Cart</a></li>
                                    <li><a href="logout.php">Logout</a></li>
								</ul>
							</div>
						</div>
					</div>
					<!-- /row -->
				</div>
				<!-- /container -->
			</div>
			<!-- /top footer -->

			<!-- bottom footer -->
			<div id="bottom-footer" class="section">
				<div class="container">
					<!-- row -->
					<div class="row">
						<div class="col-md-12 text-center">
							<ul class="footer-payments">
								<li><a href="#"><i class="fa fa-cc-paypal"></i></a></li>
							</ul>
							<span class="copyright">
								Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved
							</span>


						</div>
					</div>
						<!-- /row -->
				</div>
				<!-- /container -->
			</div>
			<!-- /bottom footer -->
		</footer>
		<!-- /FOOTER -->

		<!-- jQuery Plugins -->
		<script src="../../assets/js/jquery.min.js"></script>
		<script src="../../assets/js/bootstrap.min.js"></script>
		<script src="../../assets/js/slick.min.js"></script>
		<script src="../../assets/js/nouislider.min.js"></script>
		<script src="../../assets/js/jquery.zoom.min.js"></script>
		<script src="../../assets/js/main.js"></script>

        <script>
        function updateTotals() {
            let total = 0;
            document.querySelectorAll('.quantity-input').forEach(input => {
                const quantity = parseInt(input.value);
                const price = parseFloat(input.getAttribute('data-price'));
                const subtotal = quantity * price;
                const productId = input.getAttribute('data-id');

                input.closest('tr').querySelector('.subtotal').textContent = `₱${subtotal.toFixed(2)}`;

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

        document.addEventListener('DOMContentLoaded', function() {
        const selectAllCheckbox = document.getElementById('select-all');
        const productCheckboxes = document.querySelectorAll('.product-checkbox');

        selectAllCheckbox.addEventListener('change', function() {
            productCheckboxes.forEach(checkbox => {
            checkbox.checked = selectAllCheckbox.checked;
            });
        });

        // Optional: if you want the "select all" checkbox to uncheck when any product checkbox is unchecked
        productCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
            if (!this.checked) {
                selectAllCheckbox.checked = false;
            } else {
                // If all checkboxes are checked, also check the select-all
                const allChecked = Array.from(productCheckboxes).every(cb => cb.checked);
                selectAllCheckbox.checked = allChecked;
            }
            });
        });
        });

    </script>

	</body>
</html>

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

    if (!isset($_GET['id'])) {
        die('No product ID provided.');
    }

    $productId = $_GET['id'];

    $foundProduct = null;
    foreach ($product as $p) {
        if ($p->getElementsByTagName('id')->item(0)->nodeValue == $productId) {
            $foundProduct = $p;
            break;
        }
    }

    if (!$foundProduct) {
        die('Product not found.');
    }

    $tagsString = $foundProduct->getElementsByTagName('tags')->item(0)->nodeValue ?? '';
    $tags = array_filter(array_map('trim', explode(',', $tagsString)));


    $username = $_SESSION['client_username'];

    $name = $foundProduct->getElementsByTagName('name')->item(0)->nodeValue;
    $price = $foundProduct->getElementsByTagName('price')->item(0)->nodeValue;
    $quantity = $foundProduct->getElementsByTagName('quantity')->item(0)->nodeValue;
    $image = $foundProduct->getElementsByTagName('img')->item(0)->nodeValue;
    $description = $foundProduct->getElementsByTagName('description')->item(0)->nodeValue;
    $category = $foundProduct->getAttribute('category');

     if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
        $qtyToAdd = (int)$_POST['quantity'];
        if ($qtyToAdd < 1) $qtyToAdd = 1;

        $cartXml = new DOMDocument();
        $cartXml->load("../../data/xml/cart.xml");

        $carts = $cartXml->getElementsByTagName('cart');
        $userCart = null;

        foreach ($carts as $cart) {
            if ($cart->getAttribute('id') == $username) {
                $userCart = $cart;
                break;
            }
        }

        if (!$userCart) {
            $userCart = $cartXml->createElement('cart');
            $userCart->setAttribute('id', $username);
            $cartXml->documentElement->appendChild($userCart);
        }

        $productNodes = $userCart->getElementsByTagName('product');
        $existingProduct = null;

        foreach ($productNodes as $prod) {
            if ($prod->getElementsByTagName('id')->item(0)->nodeValue == $productId) {
                $existingProduct = $prod;
                break;
            }
        }

        if ($existingProduct) {
            $currentQty = (int)$existingProduct->getElementsByTagName('quantity')->item(0)->nodeValue;
            $existingProduct->getElementsByTagName('quantity')->item(0)->nodeValue = $currentQty + $qtyToAdd;
        } else {
            $newProduct = $cartXml->createElement('product');

            $idElement = $cartXml->createElement('id', $productId);
            $quantityElement = $cartXml->createElement('quantity', $qtyToAdd);

            $newProduct->appendChild($idElement);
            $newProduct->appendChild($quantityElement);
            $userCart->appendChild($newProduct);
        }

        $cartXml->formatOutput = true;
        $cartXml->save("../../data/xml/cart.xml");

        echo "<script>alert('Added to cart!'); window.location.href = 'product.php?id=" . htmlspecialchars($productId) . "';</script>";
        exit();
    }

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
						<li><a href="main_menu.php">Home</a></li>
                        <li><a href="about_us.php">About us</a></li>
                        <li class="active"><a href="product_list.php">Products</a></li>
						<li><a href="cart.php">Cart</a></li>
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
		<!-- Product main img -->
        <div class="col-md-5 offset-md-1">
            <div id="product-main-img">
                <div class="product-preview">
                    <img src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($name) ?>" class="img-fluid" style="width:300px; height:300px; object-fit:cover; margin-left: 250px; margin-top: 25px;">
                </div>
            </div>
        </div>
        <!-- /Product main img -->

        <!-- Product details -->
        <div class="col-md-5" style = "margin-top:25px;">
            <div class="product-details">
                <h2 class="product-name"><?= htmlspecialchars($name) ?></h2>
                <div>
                    <div class="product-rating">
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star-o"></i>
                    </div>
                </div>
                <div>
                    <h3 class="product-price">₱<?= htmlspecialchars($price) ?></h3>
                    <span class="product-available"><?= $quantity > 0 ? 'In Stock' : 'Out of Stock' ?></span>
                </div>
                <p><?= htmlspecialchars($description) ?></p>

                <div class="add-to-cart mt-3">
                    <div class="qty-label">
                        Qty
                        <div class="input-number">
                        <input type="number" id="cartQty" value="1" max="<?= $quantity ?>" min="1">
                        <span class="qty-up">+</span>
                        <span class="qty-down">-</span>
                        </div>
                    </div>

                    <form method="post" id="addToCartForm" style="display:inline;">
                        <input type="hidden" name="quantity" id="hiddenQty" value="1">
                        <button type="submit" name="add_to_cart" class="add-to-cart-btn mt-2">
                        <i class="fa fa-shopping-cart"></i> add to cart
                        </button>
                    </form>

                    <button id="placeOrderBtn" class="add-to-cart-btn mt-2">
                        <i class="fa fa-shopping-cart"></i> Place Order
                    </button>
                    </div>

                    <script>
                        document.addEventListener('DOMContentLoaded', () => {
                        const upBtn = document.querySelector('.qty-up');
                        const downBtn = document.querySelector('.qty-down');
                        const input = document.getElementById('cartQty');
                        const hiddenQty = document.getElementById('hiddenQty');
                        const placeOrderBtn = document.getElementById('placeOrderBtn');
                        const productId = <?= json_encode($productId) ?>;

                        if (!upBtn || !downBtn || !input || !hiddenQty || !placeOrderBtn) return;

                        // Remove any previously attached handlers (optional, just in case)
                        upBtn.replaceWith(upBtn.cloneNode(true));
                        downBtn.replaceWith(downBtn.cloneNode(true));

                        // Re-query buttons after clone
                        const newUpBtn = document.querySelector('.qty-up');
                        const newDownBtn = document.querySelector('.qty-down');

                        newUpBtn.addEventListener('click', e => {
                            e.preventDefault();
                            let current = parseInt(input.value) || 1;
                            const max = parseInt(input.max) || 100;
                            if (current < max) input.value = current + 1;
                        });

                        newDownBtn.addEventListener('click', e => {
                            e.preventDefault();
                            let current = parseInt(input.value) || 1;
                            const min = parseInt(input.min) || 1;
                            if (current > min) input.value = current - 1;
                        });

                        document.getElementById('addToCartForm').addEventListener('submit', e => {
                            hiddenQty.value = input.value;
                        });

                        placeOrderBtn.addEventListener('click', () => {
                            const quantity = parseInt(input.value) || 1;
                            const params = new URLSearchParams();
                            params.append(`id[${productId}]`, quantity);
                            window.location.href = `checkout.php?${params.toString()}`;
                        });
                        });
                    </script>


                <ul class="product-links mt-3">
                    <li>Category:</li>
                    <li><a href="#"><?= htmlspecialchars($category) ?></a></li>
                </ul>

                <ul class="product-links mt-3">
                    <li>TAGS:</li>
                    <?php foreach ($tags as $tag): ?>
                        <li><a href="#"><?= htmlspecialchars($tag) ?></a></li>
                    <?php endforeach; ?>
                </ul>

            </div>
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
        


	</body>
</html>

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
						<li><a href="#"><i class="fa fa-user-o"></i> My Account</a></li>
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
                                    $currentUser = 'Lebron';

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
                                                            <h4 class="product-price"><span class="qty"><?= $quantity ?>x</span>$<?= number_format($totalPrice, 2) ?></h4>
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
                                                <h5>SUBTOTAL: $<?= number_format($subtotal, 2) ?></h5>
                                            </div>
                                            <div class="cart-btns">
                                                <a href="#">View Cart</a>
                                                <a href="#">Checkout  <i class="fa fa-arrow-circle-right"></i></a>
                                            </div>
                                        </div>
                                    </div>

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
						<li class="active"><a href="#">Home</a></li>
                        <li><a href="#">About us</a></li>
                        <li><a href="#">Products</a></li>
						<li><a href="#">Cart</a></li>
						<li><a href="#">My Account</a></li>
					</ul>
					<!-- /NAV -->
				</div>
				<!-- /responsive-nav -->
			</div>
			<!-- /container -->
		</nav>
		<!-- /NAVIGATION -->

		<!-- BREADCRUMB -->
		<div id="breadcrumb" class="section">
			<!-- container -->
			<div class="container">
				<!-- row -->
				<div class="row">
					<div class="col-md-12">
						<h3 class="breadcrumb-header">HOME</h3>
						<ul class="breadcrumb-tree">
							<li><a href="#">Home</a></li>
							<li class="active">Blank</li>
						</ul>
					</div>
				</div>
				<!-- /row -->
			</div>
			<!-- /container -->
		</div>
		<!-- /BREADCRUMB -->

        <!-- SECTION -->
<div class="section">
    <!-- container -->
    <div class="container">
        <!-- row -->
        <div class="row">
            <!-- section title -->
            <div class="col-md-12">
                <div class="section-title">
                    <h3 class="title">Shop by Category</h3>
                </div>
            </div>
            <!-- /section title -->

            <!-- Categories slider -->
            <div class="col-md-12">
                <div class="row">
                    <div class="products-tabs">
                        <!-- tab -->
                        <div id="tab-category" class="tab-pane active">
                            <div class="products-slick" data-nav="#slick-nav-category">
                                <?php
                                    
                                    foreach ($categories as $c) {
                                        $encodedCategory = urlencode($c);
                                        echo "
                                            <div class='product'>
                                                <div class='product-img'>
                                                    <img src='../../assets/images/alden.png' alt=''>
                                                </div>
                                                <div class='product-body text-center'>
                                                    <h3 class='product-name'>
                                                        <a href='product_list.php?category={$encodedCategory}'>" . htmlspecialchars($c) . "</a>
                                                    </h3>
                                                </div>
                                                <div class='add-to-cart'>
                                                    <a href='product_list.php?category={$encodedCategory}' class='add-to-cart-btn'>
                                                        <i class='fa fa-search'></i> View Products
                                                    </a>
                                                </div>
                                            </div>
                                        ";
                                    }
                                ?>
                            </div>
                            <div id="slick-nav-category" class="products-slick-nav"></div>
                        </div>
                        <!-- /tab -->
                    </div>
                </div>
            </div>
            <!-- /Categories slider -->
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
								<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut.</p>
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
									<li><a href="#">Hot deals</a></li>
									<li><a href="#">Laptops</a></li>
									<li><a href="#">Smartphones</a></li>
									<li><a href="#">Cameras</a></li>
									<li><a href="#">Accessories</a></li>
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
									<li><a href="#">My Account</a></li>
									<li><a href="#">View Cart</a></li>
									<li><a href="#">Wishlist</a></li>
									<li><a href="#">Track My Order</a></li>
									<li><a href="#">Help</a></li>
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

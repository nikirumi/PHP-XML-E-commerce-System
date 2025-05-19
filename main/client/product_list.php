<?php
    include ("../conn.php");
    session_start();

    if (!isset($_SESSION['client_logged_in']) || $_SESSION['client_logged_in'] !== true) {
        header('Location: client_login.php');
        exit();
    }

    $xml = new DOMDocument();
    $xml->load('../../data/xml/products.xml'); 

    $product = $xml->getElementsByTagName('product');

    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    $category = isset($_GET['category']) ? $_GET['category'] : '';

    $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
    $productsPerPage = 6;

    $filteredProducts = [];
    foreach ($product as $p) {
        if (!($p instanceof DOMElement)) continue;

        $productCategory = $p->getAttribute('category');
        $productName = $p->getElementsByTagName('name')->item(0)->textContent ?? '';
        $productTags = $p->getElementsByTagName('tags')->item(0)->textContent ?? '';

        $searchLower = strtolower($search);
        $nameLower = strtolower($productName);
        $tagsLower = strtolower($productTags);

        $categoryMatch = empty($category) || strtolower($category) === 'all' || $productCategory === $category;

        $searchMatch = empty($search) ||
                       strpos($nameLower, $searchLower) !== false ||
                       strpos($tagsLower, $searchLower) !== false;

        if ($categoryMatch && $searchMatch) {
            $filteredProducts[] = $p;
        }
    }

    $totalFiltered = count($filteredProducts);
    $totalPages = max(1, ceil($totalFiltered / $productsPerPage));
    if ($page > $totalPages) $page = $totalPages;
    $startIndex = ($page - 1) * $productsPerPage;

    $productsToShow = array_slice($filteredProducts, $startIndex, $productsPerPage);

    $defaultImage = '../../assets/images/alden.png';
?>


<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		 <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->

		<title>BuyBuzz - List of Products</title>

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
        <div class="section">
            <div class="container">
                <div class="row">
                    <!-- ASIDE: Category Filters (optional, can be removed if redundant with header select) -->
                   <?php

                    $selectedCategory = strtolower($category ?? 'all');
                    $searchQuery = urlencode($search ?? '');
                    ?>

                    <div id="aside" class="col-md-3">
                        <div class="aside">
                            <h3 class="aside-title">Categories</h3>
                            <div class="radio-filter">
                                <div class="input-radio" style="margin-bottom: 10px;">
                                    <input 
                                        type="radio" 
                                        name="category" 
                                        id="category-all" 
                                        onclick="location.href='?category=all&search=<?= $searchQuery ?>'" 
                                        <?= (empty($category) || $selectedCategory === 'all') ? 'checked' : '' ?>
                                    >
                                    <label for="category-all"><span></span>All Categories</label>
                                </div>

                                <?php foreach ($categories as $cat): 
                                    $catLower = strtolower($cat);
                                    $checked = ($catLower === $selectedCategory) ? 'checked' : '';
                                ?>
                                    <div class="input-radio" style="margin-bottom: 10px;">
                                        <input 
                                            type="radio" 
                                            name="category" 
                                            id="category-<?= htmlspecialchars($catLower) ?>" 
                                            onclick="location.href='?category=<?= htmlspecialchars($cat) ?>&search=<?= $searchQuery ?>'" 
                                            <?= $checked ?>
                                        >
                                        <label for="category-<?= htmlspecialchars($catLower) ?>">
                                            <span></span><?= htmlspecialchars($cat) ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- STORE PRODUCTS -->
                    <div id="store" class="col-md-9">
                        <div class="row">
                            <?php if ($totalFiltered === 0): ?>
                                <p>No products found<?= $category && strtolower($category) !== 'all' ? " in category '" . htmlspecialchars($category) . "'" : "" ?><?= $search ? " matching '" . htmlspecialchars($search) . "'" : "" ?>.</p>
                            <?php else: ?>
                                <?php foreach ($productsToShow as $p):
                                    $imgNode = $p->getElementsByTagName('img')->item(0);
                                    $imagePathFromXML = ($imgNode && trim($imgNode->textContent) !== '') ? trim($imgNode->textContent) : '';
                                    
                                    $serverImagePath = realpath(__DIR__ . '/' . $imagePathFromXML);
                                    if (!$serverImagePath || !file_exists($serverImagePath)) {
                                        $image = $defaultImage;
                                    } else {
                                        $image = $imagePathFromXML;
                                    }

                                    $name = $p->getElementsByTagName('name')->item(0)->nodeValue ?? 'Unnamed Product';
                                    $price = $p->getElementsByTagName('price')->item(0)->nodeValue ?? '0.00';
                                    $quantity = $p->getElementsByTagName('quantity')->item(0)->nodeValue ?? '0';
                                    $id = $p->getElementsByTagName('id')->item(0)->nodeValue ?? '';
                                    ?>
                                    <div class="col-md-4 col-xs-6">
                                        <div class="product">
                                            <div class="product-img" onclick="window.location.href='product.php?id=<?= htmlspecialchars($id) ?>'">
                                                <img src="<?= htmlspecialchars($image) ?>" alt="">
                                                <div class="product-label">
                                                    <span class="new">NEW</span>
                                                </div>
                                            </div>
                                            <div class="product-body" onclick="window.location.href='product.php?id=<?= htmlspecialchars($id) ?>'">
                                                <p class="product-category"><?= htmlspecialchars($category ?: 'All Products') ?></p>
                                                <h3 class="product-name"><a href="#"><?= htmlspecialchars($name) ?></a></h3>
                                                <h4 class="product-price">₱<?= htmlspecialchars($price) ?></h4>
                                            </div>
                                            <div class="add-to-cart">
                                                <button class="add-to-cart-btn" data-id="<?= htmlspecialchars($id) ?>"
                                                        data-name="<?= htmlspecialchars($name) ?>" data-price="<?= htmlspecialchars($price) ?>"
                                                        data-quantity="<?= htmlspecialchars($quantity) ?>">
                                                    <i class="fa fa-shopping-cart"></i> add to cart
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <!-- STORE PRODUCTS -->

                    <!-- Pagination -->
                    <div class="store-filter clearfix">
                        <ul class="store-pagination">
                            <?php
                            for ($i = 1; $i <= $totalPages; $i++) {
                                $isActive = $i == $page ? 'active' : '';
                                $queryString = "?page=$i&category=" . urlencode($category) . "&search=" . urlencode($search);
                                echo "<li class='$isActive'><a href='$queryString'>$i</a></li>";
                            }
                            ?>
                        </ul>
                    </div>
                    <!-- Pagination -->
                </div>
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
        <script src="../../assets/js/bootstrap.bundle.min.js"></script>
		<script src="../../assets/js/slick.min.js"></script>
		<script src="../../assets/js/nouislider.min.js"></script>
		<script src="../../assets/js/jquery.zoom.min.js"></script>
		<script src="../../assets/js/main.js"></script>        
        <script>
        
        $(document).on('click', '.add-to-cart-btn', function(e) {
            e.stopPropagation(); // so clicking the button won't trigger the card click
        });

        $('.add-to-cart-btn').on('click', function() {
            var productId = $(this).data('id');
            var productName = $(this).data('name');
            var productPrice = $(this).data('price');

            $.ajax({
                url: '../modals/add_to_cart_modal.php',
                type: 'POST',
                data: {
                    id: productId,
                    name: productName
                    // NO quantity here for modal load!
                },
                success: function(response) {
                    $('#customAddToCartModal').remove();
                    $('body').append(response);
                    $('#customAddToCartModal').fadeIn();
                },
                error: function() {
                    alert('Error loading add to cart modal.');
                }
            });
        });

        </script>

	</body>
</html>

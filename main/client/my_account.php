<?php

    include ("../conn.php");
    session_start();

    if (!isset($_SESSION['client_logged_in']) || $_SESSION['client_logged_in'] !== true) {
        header('Location: client_login.php');
        exit();
    }

    $xml = simplexml_load_file("../../data/xml/users.xml");

    $userId = $_SESSION['client_username'];

	$user = null;
	foreach ($xml->user as $u) {
		if ((string)$u['id'] === $userId) {
			$user = $u;
			break;
		}
	}

	if (!$user) {
		echo "User not found.";
		exit;
	}

	$transactionsXML = simplexml_load_file('../../data/xml/transactions.xml');
	$allUserTransactions = [];
	foreach ($transactionsXML->transaction as $tx) {
		if ((string)$tx->username === $userId) {
			$allUserTransactions[] = $tx;
		}
	}

	$productListXML = simplexml_load_file('../../data/xml/products.xml');
	$productsById = [];
	foreach ($productListXML->product as $p) {
		$productsById[(string)$p->id] = (string)$p->name;
	}

	// Pagination
	$rowsPerPage = 10;
	$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
	$totalPages = ceil(count($allUserTransactions) / $rowsPerPage);
	$startIndex = ($page - 1) * $rowsPerPage;
	$paginatedTransactions = array_slice($allUserTransactions, $startIndex, $rowsPerPage);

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

		<style>
			.pagination .page-link {
				background-color: #FFB300;
				color: white;
				border: none;
				margin: 0 2px;
			}

			.pagination .page-link:hover {
				background-color: #e0a800;
				color: white;
			}

			.pagination .active .page-link {
				background-color: #FFB300;
				color: white;
			}
		</style>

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
                        <li><a href="product_list.php">Products</a></li>
						<li><a href="cart.php">Cart</a></li>
						<li class="active"><a href="my_account.php">My Account</a></li>
					</ul>
					<!-- /NAV -->
				</div>
				<!-- /responsive-nav -->
			</div>
			<!-- /container -->
		</nav>
		<!-- /NAVIGATION -->

        <!-- SECTION -->
		 <div class = "section">
			<div class="container mt-5">
				<h2><i class="fa fa-user-circle" style="margin-bottom: 10px;"></i> My Account</h2>
				<div class="card mt-4">
					<div class="card-body">
						<h5 class="card-title"><strong>Username: </strong><?= htmlspecialchars($user['id']) ?></h5>
						<p><strong>Full Name:</strong> <?= htmlspecialchars($user->fname) ?> <?= htmlspecialchars($user->mname) ?> <?= htmlspecialchars($user->lname) ?></p>
						<p><strong>Email:</strong> <?= htmlspecialchars($user->email) ?></p>
						<p><strong>Address:</strong> <?= htmlspecialchars($user->address) ?></p>
						<a href="logout.php" class="btn btn-danger" onclick="return confirm('Are you sure you want to logout?')" style="margin-top: 7px;">
							<i class="fa fa-sign-out-alt"></i> Logout
						</a>
					</div>
				</div>

				<div class="row" style="margin: 10px 0px 10px 0px;">
				</div>

				<!-- Transactions Table -->
				<div class="card mt-5">
					<div class="card-header" style="margin-bottom: 20px;">
						<h5><i class="fa fa-list"></i> Transaction History</h5>
					</div>
					<div class="card-body table-responsive">
						<?php if (count($paginatedTransactions) === 0): ?>
							<p class="text-muted">No transactions found.</p>
						<?php else: ?>
						<table class="table table-striped table-bordered">
							<thead>
								<tr>
									<th>#</th>
									<th>Transaction ID</th>
									<th>Date/Time</th>
									<th>Products</th>
									<th>Total</th>
									<th>Method</th>
									<th>Actions</th> <!-- Added header -->
								</tr>
							</thead>
							<tbody>
							<?php foreach ($paginatedTransactions as $i => $tx): ?>
								<tr>
									<td><?= $startIndex + $i + 1 ?></td>
									<td><?= htmlspecialchars($tx['id']) ?></td>
									<td><?= htmlspecialchars($tx->datetime) ?></td>
									<td>
										<table class="table table-sm table-bordered nested-table">
											<thead>
												<tr class="bg-light">
													<th>Product Name</th>
													<th>Quantity</th>
													<th>Price (₱)</th>
												</tr>
											</thead>
											<tbody>
											<?php foreach ($tx->product as $p): 
												$prodId = (string)$p->id;
												$prodName = $productsById[$prodId] ?? "Unknown Product";
											?>
												<tr>
													<td><?= htmlspecialchars($prodName) ?> (ID: <?= $prodId ?>)</td>
													<td><?= htmlspecialchars($p->quantity) ?></td>
													<td><?= number_format((float)$p->price, 2) ?></td>
												</tr>
											<?php endforeach; ?>
											</tbody>
										</table>
									</td>
									<td>₱<?= number_format((float)$tx->total, 2) ?></td>
									<td><?= htmlspecialchars($tx->method) ?></td>
									<td>
										<form action="../generate_pdf_transactions.php" method="POST" target="_blank" style="display:inline;">
											<input type="hidden" name="id" value="<?= htmlspecialchars($tx['id']) ?>">
											<button type="submit" class="btn btn-sm btn-primary" title="View PDF">
												<i class="bi bi-file-earmark-pdf"></i> View PDF
											</button>
										</form>
									</td>
								</tr>
							<?php endforeach; ?>
							</tbody>
						</table>

						<!-- Pagination -->
						<nav>
							<ul class="pagination justify-content-center">
								<?php for ($p = 1; $p <= $totalPages; $p++): ?>
									<li class="page-item <?= $p === $page ? 'active' : '' ?>">
										<a class="page-link" href="?page=<?= $p ?>"><?= $p ?></a>
									</li>
								<?php endfor; ?>
							</ul>
						</nav>
						<?php endif; ?>
					</div>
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
		<script src="../../assets/js/slick.min.js"></script>
		<script src="../../assets/js/nouislider.min.js"></script>
		<script src="../../assets/js/jquery.zoom.min.js"></script>
		<script src="../../assets/js/main.js"></script>

	</body>
</html>

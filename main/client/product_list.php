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

    $category = "";

    //$category = $_GET['category'];

    if (isset($_GET['category'])) $category = $_GET['category'];
    else echo "no category, must display all items";

    //echo $category;

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>List of Products</title>
        <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
    </head>
    <body>
       <div class="container mt-5 text-center">
            <h1 class="text-primary"><?php echo $category; ?></h1>
            <a href = "main_menu.php">Main Menu</a>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <?php

                    function displayProducts($p) {

                        $imageNode = $p->getElementsByTagName("img")->item(0);
                        $nameNode = $p->getElementsByTagName("name")->item(0);
                        $priceNode = $p->getElementsByTagName("price")->item(0);
                        $quantityNode = $p->getElementsByTagName("quantity")->item(0);

                        $image = $imageNode ? $imageNode->nodeValue : '../../assets/images/default.png'; // fallback image
                        $name = $nameNode ? $nameNode->nodeValue : 'Unnamed Product';
                        $price = $priceNode ? $priceNode->nodeValue : '0.00';
                        $quantity = $quantityNode ? $quantityNode->nodeValue : '0';

                        echo '
                        <div class="card" style="width: 18rem;">
                            <img src="' . $image . '" class="card-img-top" alt="Product Image">
                            <div class="card-body">
                                <h5 class="card-title">' . $name . '</h5>
                                <p class="card-text">₱' . $price . '</p>
                                <p class="card-text">' . $quantity . " left".'</p>
                                <button class="btn btn-primary add-to-cart-btn" data-id="' . $p->getElementsByTagName("id")->item(0)->nodeValue . '" data-name="' . $name . '" data-price="' . $price . '">Add to Cart</button>
                                <a href="checkout.php?id[' . $p->getElementsByTagName("id")->item(0)->nodeValue . ']=1" class="btn btn-primary">Check Out</a>
                            </div>
                        </div>';

                    }

                    $productsPerPage = 6;
                    $totalProducts = $product->length;

                    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                    if ($page < 1) $page = 1;


                    $startIndex = ($page - 1) * $productsPerPage;
                    $endIndex = $startIndex + $productsPerPage;

                    $currentIndex = 0;
                    $shownCount = 0;

                    foreach ($product as $p) {

                        if ( empty($category) || $p->getAttribute("category") == $category) {

                            if ($currentIndex >= $startIndex && $shownCount < $productsPerPage) {

                                displayProducts($p);
                                $shownCount++;

                            }

                            $currentIndex++;
                        }

                    }

                ?>
            </div>

            <!-- Pagination -->
            <nav aria-label="Page navigation" class="mt-4">
                <ul class="pagination justify-content-center">
                    <?php

                        $filteredCount = 0;
                        foreach ($product as $p) {

                            if (empty($category) || $p->getAttribute("category") == $category) $filteredCount++;

                        }

                        $totalPages = ceil($filteredCount / $productsPerPage);

                        for ($i = 1; $i <= $totalPages; $i++) {

                            $isActive = $i == $page ? 'active' : ''; //highglights the active page number
                            $queryString = "?page=$i" . (!empty($category) ? "&category=" . urlencode($category) : ''); // i
                            echo "<li class='page-item $isActive'><a class='page-link' href='$queryString'>$i</a></li>";

                        }

                    ?>
                </ul>
            </nav>
        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        
        <script>
            $(document).ready(function() {
                $('.add-to-cart-btn').on('click', function() {
                    var productId = $(this).data('id');
                    var productName = $(this).data('name');
                    var productPrice = $(this).data('price');
                    var productQuantity = $(this).data('quantity');

                    console.log("Product ID:", productId);  
                    console.log("Product Name:", productName);
                    console.log("Product Price:", productPrice);
                    console.log("Product Quantity:", productQuantity);

                    $.ajax({
                        url: '../modals/add_to_cart_modal.php', 
                        type: 'POST',
                        data: {
                            id: productId,
                            name: productName,
                            price: productPrice,
                            quantity:productQuantity
                        },
                        success: function(response) {
                            $('body').append(response);
                        },
                        error: function() {
                            alert('Error loading modal.');
                        }
                    });
                });
            });
        </script>

        <script src="../../assets/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
<?php
    session_start();

    if (!isset($_SESSION['client_username'])) {
        die("Unauthorized access.");
    }

    $username = $_SESSION['client_username'];

    $address = trim($_POST['address'] ?? '');
    $province = trim($_POST['state'] ?? '');
    $zip = trim($_POST['zip'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $method = isset($_POST['paymentMethod']) && $_POST['paymentMethod'] === 'paypal' ? 'PayPal' : 'Cash on Delivery';
    $fullAddress = "$address, $province, $zip, $country";

    if (!isset($_POST['products']) || !is_array($_POST['products'])) {
        die("No products selected.");
    }

    $selectedProducts = $_POST['products'];

    $productsXML = new DOMDocument();
    $productsXML->load("../../data/xml/products.xml");
    $productsList = $productsXML->getElementsByTagName("product");

    $total = 0;
    $productsToSave = [];

    foreach ($selectedProducts as $productId => $quantity) {
        foreach ($productsList as $product) {
            $id = $product->getElementsByTagName("id")[0]->nodeValue;
            if ($id == $productId) {
                $price = (float)$product->getElementsByTagName("price")[0]->nodeValue;
                $productsToSave[] = [
                    'id' => $productId,
                    'quantity' => (int)$quantity,
                    'price' => $price
                ];
                $total += $price * (int)$quantity;
                break;
            }
        }
    }

    $xmlFile = "../../data/xml/transactions.xml";
    $xml = new DOMDocument('1.0', 'UTF-8');
    $xml->formatOutput = true;

    if (file_exists($xmlFile)) {
        $xml->load($xmlFile);
        $transactionsRoot = $xml->getElementsByTagName("transactions")->item(0);
    } 
    else {
        $transactionsRoot = $xml->createElement("transactions");
        $xml->appendChild($transactionsRoot);
    }

    $transactions = $xml->getElementsByTagName("transaction");
    $maxIdNum = 0;
    foreach ($transactions as $tran) {
        $idAttr = $tran->getAttribute("id"); 
        if (preg_match('/T-(\d+)/', $idAttr, $matches)) {
            $num = (int)$matches[1];
            if ($num > $maxIdNum) {
                $maxIdNum = $num;
            }
        }
    }

    $newIdNum = $maxIdNum + 1;
    $newIdStr = 'T-' . str_pad($newIdNum, 5, '0', STR_PAD_LEFT);

    $transaction = $xml->createElement("transaction");
    $transaction->setAttribute("id", $newIdStr);

    $usernameNode = $xml->createElement("username", htmlspecialchars($username));
    $transaction->appendChild($usernameNode);

    foreach ($productsToSave as $prod) {
        $productNode = $xml->createElement("product");

        $idNode = $xml->createElement("id", $prod['id']);
        $quantityNode = $xml->createElement("quantity", $prod['quantity']);
        $priceNode = $xml->createElement("price", $prod['price']);

        $productNode->appendChild($idNode);
        $productNode->appendChild($quantityNode);
        $productNode->appendChild($priceNode);

        $transaction->appendChild($productNode);
    }

    $addressNode = $xml->createElement("address", htmlspecialchars($fullAddress));
    $methodNode = $xml->createElement("method", $method);
    $totalNode = $xml->createElement("total", number_format($total, 2, '.', ''));

    date_default_timezone_set('Asia/Manila');
    $dateTimeNode = $xml->createElement("datetime", date("Y-m-d H:i:s"));

    $transaction->appendChild($addressNode);
    $transaction->appendChild($methodNode);
    $transaction->appendChild($totalNode);
    $transaction->appendChild($dateTimeNode);

    $transactionsRoot->appendChild($transaction);
    $xml->save($xmlFile);

//remove product sa cart pag nagcheckout
$cartsFile = "../../data/xml/cart.xml";
$cartsXML = new DOMDocument();
$cartsXML->preserveWhiteSpace = false;
$cartsXML->formatOutput = true;
$cartsXML->load($cartsFile);

$carts = $cartsXML->getElementsByTagName("cart");

foreach ($carts as $cart) {
    $cartUsername = $cart->getAttribute("id");

    if ($cartUsername === $username) {
        $productNodes = [];
        foreach ($cart->childNodes as $child) {
            if ($child instanceof DOMElement && $child->nodeName === "product") {
                $productNodes[] = $child;
            }
        }

        foreach ($productNodes as $productNode) {
            $prodIdNode = $productNode->getElementsByTagName("id")->item(0);
            if ($prodIdNode) {
                $prodId = $prodIdNode->nodeValue;
                if (isset($selectedProducts[$prodId])) {
                    $cart->removeChild($productNode);
                }
            }
        }

        
    }
}

$cartsXML->save($cartsFile);


//update quantity pagnagcheckout
$productsFile = "../../data/xml/products.xml";
$productsXML = new DOMDocument();
$productsXML->preserveWhiteSpace = false;
$productsXML->formatOutput = true;
$productsXML->load($productsFile);

$productNodes = $productsXML->getElementsByTagName("product");

foreach ($productNodes as $productNode) {
    $idNode = $productNode->getElementsByTagName("id")->item(0);
    $quantityNode = $productNode->getElementsByTagName("quantity")->item(0);

    if ($idNode && $quantityNode) {
        $productId = $idNode->nodeValue;
        if (isset($selectedProducts[$productId])) {
            $currentQty = (int)$quantityNode->nodeValue;
            $purchasedQty = (int)$selectedProducts[$productId];

            $newQty = max(0, $currentQty - $purchasedQty);
            $quantityNode->nodeValue = $newQty;
        }
    }
}

// Save updated products XML
$productsXML->save($productsFile);


    header("Location: checkout_success.php");
    exit;
?>

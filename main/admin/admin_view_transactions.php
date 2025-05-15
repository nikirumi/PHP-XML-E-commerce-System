<?php

    include ("../conn.php");
    session_start();

    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header('Location: admin_login.php');
        exit();
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1">
        <tr>
            <th>Transaction ID</th>
            <th>Username</th>
            <th>Products</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Address</th>
            <th>Payment Method</th>
            <th>Total Amount</th>
            <th>Transaction Date</th>
            <th></th>
            <!-- <th>Active Status</th> -->
        </tr>

        <?php
                $xml = new DOMDocument();
                $xml->load('../../data/xml/transactions.xml');
                $transactions = $xml->getElementsByTagName('transaction');

                $productsXML = new DOMDocument();
                $productsXML->load("../../data/xml/products.xml");
                $p_products = $productsXML->getElementsByTagName("product");
        ?>

        <?php foreach ($transactions as $transaction): ?>
            <?php
                $t_products = $transaction->getElementsByTagName("product");
                $rowspan = $t_products->length;
                $transactionId = $transaction->getAttribute("id");
                $username = $transaction->getElementsByTagName("username")[0]->nodeValue;
                $address = $transaction->getElementsByTagName("address")[0]->nodeValue;
                $method = $transaction->getElementsByTagName("method")[0]->nodeValue;
                $total = $transaction->getElementsByTagName("total")[0]->nodeValue;
                $datetime = $transaction->getElementsByTagName("datetime")[0]->nodeValue;
                $firstRow = true;
            ?>

            <?php foreach ($t_products as $t_product): ?>
                <?php
                    $t_productID = $t_product->getElementsByTagName('id')[0]->nodeValue;
                    $quantity = $t_product->getElementsByTagName('quantity')[0]->nodeValue;

                    $productName = "Product x";
                    foreach ($p_products as $p_product) {
                        $p_productID = $p_product->getElementsByTagName('id')[0]->nodeValue;
                        if ($t_productID === $p_productID) {
                            $productName = $p_product->getElementsByTagName('name')[0]->nodeValue;
                            $price = $p_product->getElementsByTagName('price')[0]->nodeValue;
                            break;
                        }
                    }
                ?>

                <tr>
                    <?php if ($firstRow): ?>
                        <td rowspan="<?= $rowspan; ?>"><?= $transactionId; ?></td>
                        <td rowspan="<?= $rowspan; ?>"><?= $username; ?></td>
                    <?php endif; ?>

                    <td><?= $productName; ?></td>
                    <td> ₱ <?= $price; ?></td>
                    <td><?= $quantity; ?></td>

                    <?php if ($firstRow): ?>
                        <td rowspan="<?= $rowspan; ?>" > <?= $address; ?></td>
                        <td rowspan="<?= $rowspan; ?>" > <?= $method; ?></td>
                        <td rowspan="<?= $rowspan; ?>" > <?= $total; ?></td>
                        <td rowspan="<?= $rowspan; ?>" > <?= $datetime; ?></td>
                        <td rowspan="<?= $rowspan; ?>" >
                            <form action="delete_users.php" method="POST" onsubmit="return confirm('Are you sure you want to remove this User?')">
                                <input type="hidden" name="id" value="<?= $transactionId; ?>">
                                <input type="submit" name="delete" value="Delete">
                            </form>
                        </td>
                    <?php endif; ?>
                </tr>

                <?php $firstRow = false; ?>
            <?php endforeach; ?>
        <?php endforeach; //end foreach transaction?> 


    </table>
</body>
</html>

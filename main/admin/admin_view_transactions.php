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
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>View Transactions - BuyBuzz Admin</title>
  <link rel="stylesheet" href="../../assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <style>
    body {
      background-color: #f0f2f5;
      font-family: 'Segoe UI', sans-serif;
      color: #333;
      margin: 0;
      padding: 0;
    }

    .main-content {
      padding: 40px 60px;
      background-color: #fff;
      margin: 30px auto;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.06);
      max-width: 95%;
    }

    h1 {
      color: #000;
      font-weight: 700;
      font-size: 28px;
      margin-bottom: 20px;
    }

    .top-links {
      margin-bottom: 25px;
    }

    .top-links a {
      display: inline-block;
      margin-right: 16px;
      color: #000;
      font-weight: 600;
      text-decoration: none;
    }

    .top-links a:hover {
      text-decoration: underline;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    .table thead th {
      background-color:rgb(0, 0, 0);
      color: #fff;
      text-align: center;
      font-size: 14px;
      vertical-align: middle;
    }

    .table tbody td {
      vertical-align: middle;
      font-size: 14px;
      text-align: center;
    }

    .table td form {
      margin: 0;
    }

    .table td input[type="submit"] {
      background-color: #dc3545;
      color: white;
      border: none;
      padding: 6px 12px;
      border-radius: 6px;
      font-weight: 600;
      cursor: pointer;
    }

    .table td input[type="submit"]:hover {
      background-color: #c82333;
    }

    @media (max-width: 768px) {
      .main-content {
        padding: 20px;
      }

      h1 {
        font-size: 22px;
      }
    }
  </style>
</head>
<body>
  <div class="main-content">
    <h1>View Transactions</h1>

    <div class="top-links">
      <a href="admin_dashboard.php">← Back to Dashboard</a>
    </div>

    <table class="table table-bordered table-hover">
      <thead>
        <tr>
          <th>Transaction ID</th>
          <th>Username</th>
          <th>Product</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Address</th>
          <th>Payment Method</th>
          <th>Total Amount</th>
          <th>Date</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $xml = new DOMDocument();
          $xml->load('../../data/xml/transactions.xml');
          $transactions = $xml->getElementsByTagName('transaction');

          $productsXML = new DOMDocument();
          $productsXML->load("../../data/xml/products.xml");
          $p_products = $productsXML->getElementsByTagName("product");

          foreach ($transactions as $transaction):
              $t_products = $transaction->getElementsByTagName("product");
              $rowspan = $t_products->length;
              $transactionId = $transaction->getAttribute("id");
              $username = $transaction->getElementsByTagName("username")[0]->nodeValue;
              $address = $transaction->getElementsByTagName("address")[0]->nodeValue;
              $method = $transaction->getElementsByTagName("method")[0]->nodeValue;
              $total = $transaction->getElementsByTagName("total")[0]->nodeValue;
              $datetime = $transaction->getElementsByTagName("datetime")[0]->nodeValue;
              $firstRow = true;

              foreach ($t_products as $t_product):
                  $t_productID = $t_product->getElementsByTagName('id')[0]->nodeValue;
                  $quantity = $t_product->getElementsByTagName('quantity')[0]->nodeValue;
                  $productName = "Product x";
                  $price = 0;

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
          <td>₱ <?= number_format($price, 2); ?></td>
          <td><?= $quantity; ?></td>

          <?php if ($firstRow): ?>
            <td rowspan="<?= $rowspan; ?>"><?= $address; ?></td>
            <td rowspan="<?= $rowspan; ?>"><?= $method; ?></td>
            <td rowspan="<?= $rowspan; ?>">₱ <?= number_format($total, 2); ?></td>
            <td rowspan="<?= $rowspan; ?>"><?= $datetime; ?></td>
            <td rowspan="<?= $rowspan; ?>" style="display: flex; flex-direction:horizontal;">
              <form action="delete_users.php" method="POST" onsubmit="return confirm('Are you sure you want to remove this transaction?')">
                <input type="hidden" name="id" value="<?= $transactionId; ?>">
                <button type="submit" class="btn btn-sm btn-danger" title="Delete Transaction">
                    <i class="bi bi-trash"></i> Delete
                </button>
              </form>
              <form action="../generate_pdf_transactions.php" method="POST" style="margin-left: 5px;">
                  <input type="hidden" name="id" value="<?= $transactionId; ?>">
                  <button type="submit" class="btn btn-sm btn-primary" title="Download PDF">
                      <i class="bi bi-file-earmark-pdf"></i> PDF
                  </button>
              </form>

            </td>
          <?php endif; ?>
        </tr>
        <?php $firstRow = false; endforeach; endforeach; ?>
      </tbody>
    </table>
  </div>

  <script src="../../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>

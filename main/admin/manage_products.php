<?php
    include ("../conn.php");
    session_start();

    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header('Location: admin_login.php');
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
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Manage Products - BuyBuzz Admin</title>
  <link rel="stylesheet" href="../../assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />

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
      color: rgb(0, 0, 0);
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
      color: rgb(0, 0, 0);
      font-weight: 600;
      text-decoration: none;
    }

    .top-links a:hover {
      text-decoration: underline;
    }

    .search-form {
      display: flex;
      gap: 10px;
      margin-bottom: 30px;
    }

    .search-form input[type="text"] {
      flex: 1;
      padding: 10px;
      border: 1px solid #ced4da;
      border-radius: 6px;
    }

    .search-form input[type="submit"] {
      background-color: #0c3c78;
      color: #fff;
      border: none;
      padding: 10px 20px;
      border-radius: 6px;
      font-weight: 600;
      cursor: pointer;
    }

    .search-form input[type="submit"]:hover {
      background-color: #0a305f;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    .table thead th {
      background-color: rgb(0, 0, 0);
      color: #fff;
      text-align: center;
      font-size: 14px;
      vertical-align: middle;
    }

    .table tbody td {
      vertical-align: middle;
      font-size: 14px;
    }

    .table img {
      width: 60px;
      height: auto;
      border-radius: 4px;
    }

    .action-links a {
      margin-right: 10px;
      color: #0c3c78;
      font-weight: 500;
      text-decoration: none;
    }

    .action-links a:hover {
      text-decoration: underline;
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
    <h1>Manage Products</h1>

    <div class="top-links">
      <a href="admin_dashboard.php">← Back to Dashboard</a>
      <a href="add_product.php">+ Add New Product</a>
      <div style="width: 100%; text-align: right;">
        <form action="../generate_pdf_products.php" method="POST" style="display: inline-block;">
            <button type="submit" class="btn btn-sm btn-primary" title="Download PDF">
                <i class="bi bi-file-earmark-pdf"></i> PDF
            </button>
        </form>
    </div>
    </div>

    <form action="manage_products.php" method="post" class="search-form">
      <input id="search" type="text" placeholder="Search by product name or ID..." name="search" />
      <input type="submit" value="Search" />
    </form>

    <table class="table table-bordered table-hover">
      <thead>
        <tr>
          <th>ID</th>
          <th>Image</th>
          <th>Name</th>
          <th>Description</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Tags</th>
          <th>Category</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $search = '';
          if (!empty($_POST["search"])) {
              $search = trim($_POST["search"]);
          }

          if ($search === '') {
              //didisplay lahat
              foreach ($product as $p) {
                  $id = "";
                  $category = $p->getAttribute("category");

                  echo "<tr>";

                  foreach ($p->childNodes as $child) {
                      if ($child->nodeType == XML_TEXT_NODE && trim($child->nodeValue) === '') {
                          continue;
                      }

                      if ($child->nodeName == "id") {
                          $id = $child->nodeValue;
                      }

                      if ($child->nodeName == "img") {
                          echo "<td><img src='" . htmlspecialchars($child->nodeValue) . "' alt='Product Image' style='width: 80px; height: auto;'></td>";
                      } else {
                          echo "<td>" . htmlspecialchars($child->nodeValue) . "</td>";
                      }
                  }

                  echo "<td>" . htmlspecialchars($category) . "</td>";

                  echo "<td class='text-center'>
                          <a href='edit_product.php?id=$id' class='btn btn-sm btn-primary me-1' title='Edit Product'>
                              <i class='bi bi-pencil-square'></i> Edit
                          </a>
                          <a href='delete_product.php?id=$id' class='btn btn-sm btn-danger' onclick=\"return confirm('Are you sure you want to delete this product?');\" title='Delete Product'>
                              <i class='bi bi-trash'></i> Delete
                          </a>
                        </td>";

                  echo "</tr>";
              }
          } 
          else {
            $found = false;
              foreach ($product as $p) {
                $id = $p->getElementsByTagName("id")->item(0)->nodeValue;
                $name = $p->getElementsByTagName("name")->item(0)->nodeValue;
                $category = $p->getAttribute("category");

                

                // Skip product if search is active and doesn't match
                if ($search !== '') {
                    $matchId = stripos($id, $search) !== false; 
                    $matchName = stripos($name, $search) !== false;

                    if (!$matchId && !$matchName) {
                        continue;
                    }
                }

                $found = true;

                echo "<tr>";

                foreach ($p->childNodes as $child) {
                    if ($child->nodeType == XML_TEXT_NODE && trim($child->nodeValue) === '') {
                        continue;
                    }

                    if ($child->nodeName == "id") {
                        $id = $child->nodeValue;
                    }

                    if ($child->nodeName == "img") {
                        echo "<td><img src='" . htmlspecialchars($child->nodeValue) . "' alt='Product Image' style='width: 80px; height: auto;'></td>";
                    } else {
                        echo "<td>" . htmlspecialchars($child->nodeValue) . "</td>";
                    }
                }

                echo "<td>" . htmlspecialchars($category) . "</td>";

                echo "<td class='text-center'>
                        <a href='edit_product.php?id=$id' class='btn btn-sm btn-primary me-1' title='Edit Product'>
                            <i class='bi bi-pencil-square'></i> Edit
                        </a>
                        <a href='delete_product.php?id=$id' class='btn btn-sm btn-danger' onclick=\"return confirm('Are you sure you want to delete this product?');\" title='Delete Product'>
                            <i class='bi bi-trash'></i> Delete
                        </a>
                      </td>";

                echo "</tr>";
              }
              if (!$found) {
                  echo "<tr><td colspan='9'>No products found matching your search.</td></tr>";
              }
            }
        ?>
      </tbody>
    </table>
    <div style="width: 100%; text-align: right;">
        <form action="../generate_pdf_products.php" method="POST" style="display: inline-block;">
            <button type="submit" class="btn btn-sm btn-primary" title="Download PDF">
                <i class="bi bi-file-earmark-pdf"></i> PDF
            </button>
        </form>
    </div>
  </div>

  <script src="../../assets/js/bootstrap.bundle.min.js"></script>
</body>

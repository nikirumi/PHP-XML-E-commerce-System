<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Add Product - BuyBuzz Admin</title>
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
      max-width: 700px;
    }

    h2 {
      color: #000;
      font-weight: 700;
      font-size: 26px;
      margin-bottom: 20px;
    }

    label {
      font-weight: 600;
      margin-bottom: 6px;
    }

    .form-control {
      border-radius: 6px;
    }

    .btn-primary {
      background-color: #0c3c78;
      border: none;
      font-weight: 600;
    }

    .btn-primary:hover {
      background-color: #0a305f;
    }

    .top-links {
      margin-bottom: 25px;
    }

    .top-links a {
      display: inline-block;
      margin-right: 16px;
      color: #0c3c78;
      font-weight: 600;
      text-decoration: none;
    }

    .top-links a:hover {
      text-decoration: underline;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .row .col-md-6 {
      margin-bottom: 20px;
    }

    @media (max-width: 768px) {
      .main-content {
        padding: 20px;
      }

      h2 {
        font-size: 22px;
      }
    }
  </style>
</head>
<body>
  <div class="main-content">
    <h2>Add New Product</h2>

    <div class="top-links">
      <a href="admin_dashboard.php">← Back to Dashboard</a>
      <a href="manage_products.php">← View Product List</a>
    </div>

    <form action="add_product.php" method="post" enctype="multipart/form-data">
      <div class="form-group">
        <label for="id">Product ID</label>
        <input type="text" class="form-control" name="id" id="id" required />
      </div>

      <div class="form-group">
        <label for="img">Upload Image</label>
        <input type="file" class="form-control-file" name="img" id="img" accept="image/*" required />
      </div>

      <div class="form-group">
        <label for="name">Product Name</label>
        <input type="text" class="form-control" name="name" id="name" required />
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea class="form-control" name="description" id="description" rows="4"></textarea>
      </div>

      <div class="row">
        <div class="col-md-6">
          <label for="price">Price</label>
          <input type="number" step="0.01" class="form-control" name="price" id="price" required />
        </div>
        <div class="col-md-6">
          <label for="quantity">Quantity</label>
          <input type="number" class="form-control" name="quantity" id="quantity" required />
        </div>
      </div>

      <div class="form-group">
        <label for="tags">Tags (comma-separated)</label>
        <input type="text" class="form-control" name="tags" id="tags" />
      </div>

      <div class="form-group">
        <label for="category">Category</label>
        <input type="text" class="form-control" name="category" id="category" required />
      </div>

      <div class="text-end">
        <input type="submit" class="btn btn-primary px-4" value="Add Product" />
      </div>
    </form>
  </div>

  <script src="../../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>

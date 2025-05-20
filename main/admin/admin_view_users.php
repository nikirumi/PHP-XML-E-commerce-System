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
  <title>View Client Users - BuyBuzz Admin</title>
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
      margin-bottom: 12px;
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

    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 14px;
    }

    thead th {
      background-color: rgb(0, 0, 0);
      color: #fff;
      text-align: left;
      padding: 10px 15px;
      vertical-align: middle;
    }

    tbody td {
      padding: 10px 15px;
      vertical-align: middle;
      border-bottom: 1px solid #ddd;
    }

    tbody tr:hover {
      background-color: #f5f5f5;
    }

    .btn-delete {
      background-color: #dc3545;
      color: white;
      border: none;
      padding: 6px 12px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
      transition: background-color 0.3s ease;
    }

    .btn-delete:hover {
      background-color: #b02a37;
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
    <h1>View Client Users</h1>

    <div class="top-links">
      <a href="admin_dashboard.php">← Back to Dashboard</a>
    </div>

    <table class="table table-bordered table-hover">
      <thead>
        <tr>
          <th>ID / Username</th>
          <th>Name</th>
          <th>Email</th>
          <th>Address</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $xml = new DOMDocument();
          $xml->load('../../data/xml/users.xml');
          $users = $xml->getElementsByTagName('user');

          foreach ($users as $user) {
            $mname = $user->getElementsByTagName("mname")[0]->nodeValue;
            $middleInitial = substr($mname, 0, 1);
            $id = htmlspecialchars($user->getAttribute("id"));
            $fname = htmlspecialchars($user->getElementsByTagName("fname")[0]->nodeValue);
            $lname = htmlspecialchars($user->getElementsByTagName("lname")[0]->nodeValue);
            $email = htmlspecialchars($user->getElementsByTagName("email")[0]->nodeValue);
            $address = htmlspecialchars($user->getElementsByTagName("address")[0]->nodeValue);
        ?>
          <tr>
            <td><?= $id ?></td>
            <td><?= "$fname $middleInitial. $lname" ?></td>
            <td><?= $email ?></td>
            <td><?= $address ?></td>
            <td>
              <form action="delete_users.php" method="POST" style="display:inline" onsubmit="return confirm('Are you sure you want to remove this User?');">
                <input type="hidden" name="id" value="<?= $id ?>">
                <button type="submit" name="delete" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to remove this User?');" title="Delete User">
                    <i class="bi bi-trash"></i> Delete
                </button>


              </form>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
    <div style="width: 100%; text-align: right;">
        <form action="../generate_pdf_users.php" method="POST" style="display: inline-block;">
            <button type="submit" class="btn btn-sm btn-primary" title="Download PDF">
                <i class="bi bi-file-earmark-pdf"></i> PDF
            </button>
        </form>
    </div>
  </div>

  <script src="../../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>

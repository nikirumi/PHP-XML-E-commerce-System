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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="../../assets/js/bootstrap.min.js"></script> <!-- Should be Bootstrap 4 version -->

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
          <th>Username</th>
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
              <button type="button" class="btn btn-sm btn-danger"
                      data-toggle="modal" 
                      data-target="#confirmDeleteModal"
                      onclick="document.getElementById('deleteUserId').value='<?= $id ?>';">
                <i class="bi bi-trash"></i> Delete
              </button>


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

<!-- Password Confirmation Modal -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <form id="modalDeleteForm" method="POST" action="delete_users.php">
        <div class="modal-header">
          <h5 class="modal-title">Confirm Deletion</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <p>Enter your admin password to delete this user:</p>
          <input type="password" class="form-control" name="admin_password" required>
          <input type="hidden" name="id" id="deleteUserId">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          <button type="submit" name="delete" class="btn btn-danger">Confirm Delete</button>
        </div>
      </form>
    </div>
  </div>
</div>



  <script src="../../assets/js/bootstrap.bundle.min.js"></script>

  <script>
    function openConfirmModal(userId) {
      document.getElementById("deleteUserId").value = userId;
      const modal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
      modal.show();
    }
  </script>




</body>
</html>

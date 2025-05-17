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
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="../../assets/css/bootstrap.min.css" />
  <style>
    body, html {
      height: 100%;
      margin: 0;
      background-color: #121212;
      color: #fff;
      font-family: 'Segoe UI', sans-serif;
    }

    .dashboard-section {
      display: flex;
      height: 100vh;
    }

    .left-panel {
      width: 60%;
      background: linear-gradient(to right, #008080, #005f5f);
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
      padding: 40px;
      color: #fff;
      user-select: none;
      box-shadow: inset 0 0 40px rgba(0, 0, 0, 0.3);
    }

    .left-panel h1 {
      font-size: 48px;
      font-weight: bold;
      margin-bottom: 10px;
    }

    .left-panel p {
      font-size: 1.25rem;
      max-width: 400px;
      text-align: center;
    }

    .right-panel {
      width: 40%;
      background-color: #1e1e1e;
      display: flex;
      flex-direction: column;
      padding: 40px 30px;
      color: #e0e0e0;
      box-shadow: inset 10px 0 30px -10px rgba(0, 128, 128, 0.4);
      overflow-y: auto;
      user-select: none;
      border-radius: 0 8px 8px 0;
    }

    .right-panel h1 {
      font-weight: 900;
      font-size: 2.5rem;
      margin-bottom: 30px;
      color: #00bfbf;
      user-select: text;
    }

    .nav-link {
      display: block;
      width: 100%;
      padding: 14px 25px;
      margin-bottom: 18px;
      color: #b0b0b0;
      font-weight: 600;
      text-decoration: none;
      border-radius: 12px;
      transition: background-color 0.3s ease, color 0.3s ease;
      box-shadow: inset 0 0 0 0 #008080;
      user-select: text;
      cursor: pointer;
    }

    .nav-link:hover {
      background-color: #008080;
      color: #ffffff;
      box-shadow: inset 0 0 10px 3px #00bfbf;
    }

    .nav-link.active {
      background-color: #00bfbf;
      color: #121212;
      font-weight: 700;
      box-shadow: none;
      cursor: default;
    }

    .nav-link.logout {
        margin-top: auto;
        background-color: #990000; /* darker red */
        color: #fff;
        font-weight: 700;
        padding: 10px 18px; /* smaller padding */
        font-size: 0.9rem;  /* slightly smaller font */
        box-shadow: 0 0 5px 1px #990000; /* subtler glow */
        border-radius: 12px;
        }

        .nav-link.logout:hover {
        background-color: #7a0000; /* even darker on hover */
        box-shadow: 0 0 8px 2px #7a0000;
        cursor: pointer;
        }


    /* Scrollbar styling for right panel */
    .right-panel::-webkit-scrollbar {
      width: 8px;
    }
    .right-panel::-webkit-scrollbar-track {
      background: #1e1e1e;
    }
    .right-panel::-webkit-scrollbar-thumb {
      background-color: #008080;
      border-radius: 20px;
    }

    /* Responsive for smaller screens */
    @media (max-width: 768px) {
      .dashboard-section {
        flex-direction: column;
      }
      .left-panel, .right-panel {
        width: 100%;
        border-radius: 0;
      }
      .left-panel {
        padding: 30px 20px;
      }
      .right-panel {
        padding: 20px 15px;
      }
      .right-panel h1 {
        font-size: 2rem;
      }
      .nav-link {
        margin-bottom: 12px;
        padding: 12px 20px;
        font-size: 0.9rem;
      }
      .nav-link.logout {
        margin-top: 15px;
      }
    }
  </style>
</head>
<body>

  <div class="dashboard-section">
    <div class="left-panel" aria-label="BuyBuzz Welcome Panel">
      <h1>Welcome, Admin!</h1>
      <p>Manage BuyBuzz smoothly and efficiently.</p>
    </div>

    <div class="right-panel" role="navigation" aria-label="Admin Sidebar Navigation">
      <h1>
        <span style="color: #008080;">Hello,</span>
        <span style="color: #FFD700; font-weight: 700;">
            <?= htmlspecialchars($_SESSION['admin_username']) ?>
        </span>
    </h1>

      <a href="manage_products.php" class="nav-link" aria-current="page">Manage Products</a>
      <a href="admin_view_users.php" class="nav-link">View Client Users</a>
      <a href="admin_view_transactions.php" class="nav-link">View Transactions</a>
      <a href="../logout.php" class="nav-link logout">Logout</a>
    </div>
  </div>

  <script src="../../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>

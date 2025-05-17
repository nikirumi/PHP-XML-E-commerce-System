<?php

    include ("../conn.php");
    session_start();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['login'])) {
            $username = filter_var($_POST['username'], FILTER_SANITIZE_SPECIAL_CHARS);
            $password = filter_var($_POST['password'], FILTER_SANITIZE_SPECIAL_CHARS);
        
            // SQL QUERY
            $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ? LIMIT 1");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
        
            // check if the user exists
            if ($result->num_rows > 0) {
                $admin = $result->fetch_assoc();
        
                // password verification 
                if ($password === $admin['password']) {
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['admin_username'] = $admin['username'];
                    echo "<script>alert('Log in Successful');</script>";
                    echo "<script>window.location.href='admin_dashboard.php';</script>";
                    exit();
                } 
                else {
                    // If password is incorrect
                    echo "<script>alert('Username/Password is Incorrect');</script>";
                    echo "<script>window.location.href='admin_login.php';</script>";
                    exit();
                }
            }
             else {
                // If user does not exist
                echo "<script>alert('Username/Password is Incorrect');</script>";
                echo "<script>window.location.href='admin_login.php';</script>";
                exit();
            }
        }
    }
    $conn->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Login</title>
  <link rel="stylesheet" href="../../assets/css/bootstrap.min.css" />
  <style>
    body, html {
      height: 100%;
      margin: 0;
      background-color: #121212;
      color: #fff;
      font-family: 'Segoe UI', sans-serif;
    }

    .login-section {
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
    }

    .left-panel h1 {
      font-size: 48px;
      font-weight: bold;
    }

    .right-panel {
      width: 40%;
      background-color: #1e1e1e;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px;
    }

    .login-box {
      width: 100%;
      max-width: 400px;
    }

    .form-control {
      background-color: #2c2c2c;
      color: #fff;
      border: 1px solid #444;
      margin-bottom: 20px;
    }

    .form-control::placeholder {
      color: #aaa;
    }

    .form-control:focus {
      background-color: #2c2c2c;
      border-color: #FFD700;
      box-shadow: none;
    }

    .btn-login {
      background-color: #FFD700;
      color: #000;
      border: none;
      width: 100%;
      padding: 12px;
      font-weight: bold;
    }

    .btn-login:hover {
      background-color: #e6c200;
    }
  </style>
</head>
<body>

  <div class="login-section">
    <div class="left-panel">
      <h1>Welcome, Admin!</h1>
      <p>Manage BuyBuzz smoothly and efficiently.</p>
    </div>
    <div class="right-panel">
      <div class="login-box">
        <h3 class="text-center mb-4">
          <span style="color: #008080;">Buy</span><span style="color: #FFD700;">Buzz</span> Admin Login
        </h3>
        <form action="admin_login.php" method="POST">
          <input type="text" placeholder="Username" name="username" id="username" class="form-control" />
          <input type="password" placeholder="Password" name="password" id="password" class="form-control" />
          <button type="submit" name="login" class="btn btn-login mt-3">Login</button>
        </form>
      </div>
    </div>
  </div>

  <script src="../../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>

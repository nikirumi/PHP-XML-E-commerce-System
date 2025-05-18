<?php
include("../conn.php");
session_start();

$xml = new DOMDocument("1.0");
$xml->preserveWhiteSpace = false;
$xml->formatOutput = true;

$xmlFilePath = "../../data/xml/users.xml";
$xml->load($xmlFilePath);

$cartxml = new DOMDocument();
$cartxml->load("../../data/xml/cart.xml");

$root2 = $cartxml->getElementsByTagName("carts")->item(0);
$carts = $cartxml->getElementsByTagName("cart");

$root = $xml->getElementsByTagName("users")[0];

if (isset($_POST["register"])) {
    $fname = trim($_POST["fname"]);
    $mname = trim($_POST["mname"]);
    $lname = trim($_POST["lname"]);
    $email = trim($_POST["email"]);
    $address = trim($_POST["address"]);
    $username = trim($_POST["uname"]);
    $pass1 = $_POST["pass1"];
    $pass2 = $_POST["pass2"];

    if ($pass1 !== $pass2) {
            echo "<script>alert('❌ Passwords do not match'); window.location.href='registration.php';</script>";
        exit;
    }

    $users = $xml->getElementsByTagName("user");
    foreach ($users as $user) {
        if ($user->getAttribute("id") === $username) {
            echo "<script>alert('❌ Username already exists'); window.location.href='registration.php';</script>";
            exit;
        }
    }


    $cart = $cartxml->createElement("cart");
    $cart->setAttribute("id", $username); 
    $root2->appendChild($cart);
    $cartxml->save("../../data/xml/cart.xml");


    $user = $xml->createElement("user");
    $user->setAttribute("id", $username); 
    $user->appendChild($xml->createElement("fname", $fname));
    $user->appendChild($xml->createElement("mname", $mname));
    $user->appendChild($xml->createElement("lname", $lname));
    $user->appendChild($xml->createElement("email", $email));
    $user->appendChild($xml->createElement("address", $address));

    $root->appendChild($user);
    $xml->save($xmlFilePath);

    $hashedPass = password_hash($pass1, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO client (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $hashedPass);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('✅ Registration successful!'); window.location.href='client_login.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Client Registration</title>
  <link rel="stylesheet" href="../../assets/css/bootstrap.min.css" />
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="../../assets/js/bootstrap.bundle.min.js"></script>
  <style>
    body {
      background-color: #121212;
      color: #fff;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .register-container {
      background-color: #1e1e1e;
      padding: 50px 60px;
      border-radius: 20px;
      width: 100%;
      max-width: 650px;
      box-shadow: 0 0 20px rgba(0,0,0,0.3);
    }

    .register-container h3 {
      text-align: center;
      margin-bottom: 30px;
    }

    .form-control {
      background-color: #2c2c2c;
      color: #fff;
      border: 1px solid #444;
      margin-bottom: 20px;
    }

    .form-control::placeholder {
      color: #bbb;
    }

    .form-control:focus {
      background-color: #2c2c2c;
      border-color: #FFD700;
      box-shadow: none;
    }

    .btn-register {
      background-color: #FFD700;
      color: #000;
      width: 100%;
      font-weight: bold;
    }

    .btn-register:hover {
      background-color: #e6c200;
    }

    .links {
      text-align: center;
      margin-top: 15px;
    }

    .links a {
      color: #008080;
      text-decoration: none;
    }

    .links a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="register-container">
    <h3>
      <span style="color: #008080;">Buy</span><span style="color: #FFD700;">Buzz</span> Client Registration
    </h3>
    <form method="post" action="registration.php">
      <input type="text" class="form-control" name="fname" placeholder="First Name" required>
      <input type="text" class="form-control" name="mname" placeholder="Middle Name">
      <input type="text" class="form-control" name="lname" placeholder="Last Name" required>
      <input type="email" class="form-control" name="email" placeholder="Email" required>
      <input type="text" class="form-control" name="address" placeholder="Address" required>
      <input type="text" class="form-control" name="uname" placeholder="Username" required>
      <input type="password" class="form-control" name="pass1" placeholder="Password" required>
      <input type="password" class="form-control" name="pass2" placeholder="Re-type Password" required>

      <button type="submit" name="register" class="btn btn-register">Register</button>
      <div class="links">
        <a href="client_login.php">Already have an account? Login here</a>
      </div>
    </form>
  </div>
</body>
</html>

<?php
include ("../conn.php");
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login'])) {

        // Check if the CAPTCHA response exists
        $recaptcha_response = $_POST['g-recaptcha-response'] ?? '';

        if (empty($recaptcha_response)) {
            echo "<script>alert('Please complete the CAPTCHA.');</script>";
            echo "<script>window.location.href='client_login.php';</script>";
            exit();
        }

        // Verify the captcha response from Google
        $recaptcha_secret = '6LdT-D0rAAAAAOMIZ3aLwBOeDfZTVEfp8luYgq8g'; // Replace with your secret key
        $verify_response = file_get_contents(
            "https://www.google.com/recaptcha/api/siteverify?secret={$recaptcha_secret}&response={$recaptcha_response}"
        );
        $response_data = json_decode($verify_response);

        if (!$response_data->success) {
            echo "<script>alert('CAPTCHA verification failed. Please try again.');</script>";
            echo "<script>window.location.href='client_login.php';</script>";
            exit();
        }

        // CAPTCHA passed, now validate username and password
        $username = filter_var($_POST['username'], FILTER_SANITIZE_SPECIAL_CHARS);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_SPECIAL_CHARS);

        $stmt = $conn->prepare("SELECT * FROM client WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $client = $result->fetch_assoc();

            if (password_verify($password, $client['password'])) {

                // Check if email is verified
                if ($client['verified'] == 1) {
                    $_SESSION['client_logged_in'] = true;
                    $_SESSION['client_username'] = $client['username'];
                    echo "<script>alert('Log in Successful');</script>";
                    echo "<script>window.location.href='main_menu.php';</script>";
                    exit();
                } else {
                    // Email not verified yet
                    echo "<script>alert('❌ Please verify your email before logging in.');</script>";
                    echo "<script>window.location.href='client_login.php';</script>";
                    exit();
                }

            } else {
                echo "<script>alert('Username/Password is Incorrect');</script>";
                echo "<script>window.location.href='client_login.php';</script>";
                exit();
            }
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
  <title>Client Login</title>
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

    .login-container {
      background-color: #1e1e1e;
      padding: 40px 50px;
      border-radius: 16px;
      width: 100%;
      max-width: 500px;
      box-shadow: 0 0 20px rgba(0,0,0,0.3);
    }

    .login-container h3 {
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

    .btn-login {
      background-color: #FFD700;
      color: #000;
      width: 100%;
      font-weight: bold;
    }

    .btn-login:hover {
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

    .g-recaptcha {
        margin: 20px 0;
        width: 100%; /* 20px top and bottom margin */
    }

  </style>
</head>
<body>

  <body>

  <div class="login-container">
    <h3>
      <span style="color: #008080;">Buy</span><span style="color: #FFD700;">Buzz</span> Client Login
    </h3>
    <form action="client_login.php" method="POST">
      <input type="text" placeholder="Username" name="username" id="username" class="form-control" />


      <input type="password" placeholder="Password" name="password" id="password" class="form-control" autocomplete="new-password"/>
      <div class="g-recaptcha" data-sitekey="6LdT-D0rAAAAANCj-vK_jBLSGBDG4a4Sz-RP8TFE" style="margin: 20px 0;"></div>

      
      <button type="submit" name="login" class="btn btn-login">Login</button>
      <div class="links">
        <a href="javascript:void(0);" id="forgotPasswordLink">Forgot Password?</a><br>
        <a href="registration.php">No account yet? Click here to register.</a>
      </div>
    </form>
  </div>

  <script src="https://www.google.com/recaptcha/api.js" async defer></script>

  <script>
    
    $(document).ready(function () {
    $('#forgotPasswordLink').on('click', function (e) {
      e.preventDefault();

      $.ajax({
        url: '../modals/email_modal.php',
        type: 'GET',
        success: function (response) {
          if ($('#otpModal').length === 0) {
            $('body').append(response);
          }
          const modalElement = document.getElementById('otpModal');
          const modal = new bootstrap.Modal(modalElement);
          modal.show();
        },
        error: function () {
          alert('Error loading OTP form!');
        }
      });
    });
  });
  </script>

</body>
</html>


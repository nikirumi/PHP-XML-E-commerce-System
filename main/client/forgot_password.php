<?php
    include('../conn.php');
    session_start();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $newPassword = $_POST['new_password'];
        $confirmPassword = $_POST['confirm_password'];

        if ($newPassword !== $confirmPassword) {
            echo "Passwords do not match.";
            exit();
        }

        if (!isset($_SESSION['otp_email'])) {
            echo "User identity missing. Cannot reset password.";
            exit();
        }

        $userEmail = $_SESSION['otp_email'];
        $username = null;

        $xml = simplexml_load_file("../../data/xml/users.xml");

        foreach ($xml->user as $user) {
            if ((string)$user->email === $userEmail) {
                $username = (string)$user['id'];
                break;
            }
        }

        if (!$username) {
            echo "Email not found in user records.";
            exit();
        }

        // Hash
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE client SET password = ? WHERE username = ?");
        $stmt->bind_param("ss", $hashedPassword, $username);

        if ($stmt->execute()) {
            session_unset();
            session_destroy();
            $_SESSION['isResetSuccessful'] = true;
            header("Location: pass_reset_success.php");
            exit();
        } 
        else {
            echo "Failed to update password.";
        }

        $stmt->close();
        $conn->close();
    }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Reset Password</title>
        <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
    </head>
    <body class="bg-light">

    <div class="container mt-5">
        <?php
        if (isset($_SESSION['isOtpVerified']) && $_SESSION['isOtpVerified'] == true) {
            ?>
            <div class="card mx-auto" style="max-width: 500px;">
                <div class="card-body">
                    <h4 class="card-title mb-4">Reset Password</h4>
                    <form action="forgot_password.php" method="POST">
                        <div class="mb-3">
                            <label for="newPassword" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="newPassword" name="new_password" required>
                        </div>
                        <div class="mb-3">
                            <label for="confirmPassword" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" id="confirmPassword" name="confirm_password" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Reset Password</button>
                    </form>
                </div>
            </div>
            <?php
        } 
        else {
            echo '<div class="alert alert-warning">You should request an OTP from the login page to access this page.</div>';
            echo '<a href="client_login.php" class="btn btn-secondary">Back to login</a>';
        }
        ?>
    </div>
        <script src="assets/js/bootstrap.bundle.min.js"></script>
    </body>
</html>

<?php
    session_start();

    if (!isset($_SESSION['otp'], $_SESSION['otp_email'], $_SESSION['otp_expiration'])) {
        echo "No OTP session found. Please request an OTP first.";
        exit;
    }

    if (time() > $_SESSION['otp_expiration']) {
        //session_unset();
        echo "OTP has expired. Please request a new OTP.";
        exit;
    }

    if (empty($_POST['otp_input'])) {
        echo "OTP input is required.";
        exit;
    }

    $inputOtp = trim($_POST['otp_input']);

    if ($inputOtp == $_SESSION['otp']) {
        echo "OTP verified successfully!";
        //session_unset();
    } 
    else {
        echo "Incorrect OTP. Please try again.";
    }
?>

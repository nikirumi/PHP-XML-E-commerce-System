<?php
    session_start();
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    require '../../vendor/autoload.php';

    if (isset($_POST['email'])) {
        $email = trim($_POST['email']);
        $xmlFile = '../../data/xml/users.xml';

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "Invalid email format.";
            exit;
        }

        if (!file_exists($xmlFile)) {
            echo "User data not found.";
            exit;
        }

        $xml = simplexml_load_file($xmlFile);
        $emailExists = false;

        foreach ($xml->user as $user) {
            if ((string)$user->email === $email) {
                $emailExists = true;
                break;
            }
        }

        if (!$emailExists) {
            echo "Email not found.";
            exit;
        }

        $otp = rand(100000, 999999);
        $_SESSION['otp'] = $otp;
        $_SESSION['otp_email'] = $email;
        $_SESSION['otp_expiration'] = time() + 300;

        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'cherubim.of.heaven.2024@gmail.com';
            $mail->Password = 'noicohwcwuizfooq';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('no-reply@example.com', 'OTP System');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Your OTP Code';
            $mail->Body = "Your OTP is <strong>$otp</strong>. It expires in 5 minutes.";

            $mail->send();
            echo "OTP has been sent to your email.";
        } 
        catch (Exception $e) {
            echo "Mailer error: " . $mail->ErrorInfo;
        }
    } 
    else {
        echo "Email is required.";
    }
?>

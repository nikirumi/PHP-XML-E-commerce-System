<?php
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require '../../vendor/autoload.php';

    $xmlFile = '../../data/xml/users.xml';

    if (isset($_POST['email'])) {
        $email = $_POST['email'];

        if (file_exists($xmlFile)) {
            $xml = simplexml_load_file($xmlFile);
            $emailExists = false;

            foreach ($xml->user as $user) {
                if ((string)$user->email == $email) {
                    $emailExists = true;
                    break;
                }
            }

            if ($emailExists) {
                $otp = rand(100000, 999999);

                try {
                    $mail = new PHPMailer(true);
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'cherubim.of.heaven.2024@gmail.com';
                    $mail->Password = 'noicohwcwuizfooq';
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;

                    $mail->setFrom('no-reply@example.com', 'OTP Service');
                    $mail->addAddress($email);

                    $mail->isHTML(true);
                    $mail->Subject = 'Your OTP Code';
                    $mail->Body    = 'Your OTP code is: ' . $otp;

                    $mail->send();
                    echo "OTP has been sent to your email.";
                } 
                catch (Exception $e) {
                    echo "Failed to send OTP. Error: {$mail->ErrorInfo}";
                }
            } 
            else {
                echo "Email not found. Please check the email and try again.";
            }
        } 
        else {
            echo "Error loading XML file.";
        }
    } 
    else {
        echo "Email address is required.";
    }
?>

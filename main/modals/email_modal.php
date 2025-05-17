<?php

    session_start();

?>
<!DOCTYPE html>
<html lang="en">
    <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Email Input Modal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/main.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    </head>
    <style>
        .modal {
  z-index: 2000 !important;
  display: block !important; /* only for testing */
  opacity: 1 !important;
  background: none;
}

.modal-backdrop {
  z-index: 1500 !important;
}

.modal-content {
  background-color: #1e1e1e; /* dark background for your theme */
  color: #fff;
}
    </style>
    <body class="custom-modal-overlay">

    <!-- Email Modal -->
    <div class="modal fade" id="otpModal" tabindex="-1" aria-labelledby="otpModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
            <h5 class="modal-title" id="otpModalLabel">Enter Your Email</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
            <!-- Email Form -->
            <div id="emailFormContainer">
                <p class="mb-3">Please enter your email address to receive a one-time password (OTP):</p>
                <form id="emailForm">
                <div class="mb-3">
                    <label for="emailInput" class="form-label">Email</label>
                    <input type="email" class="form-control" id="emailInput" placeholder="Enter your email" required>
                </div>
                <button type="submit" class="btn btn-primary w-100" id="sendOtpButton">Send OTP</button>
                </form>
                <div id="emailMessage" class="mt-3" style="display: none;"></div>
            </div>

            <!-- OTP Form (hidden initially) -->
            <div id="otpFormContainer" style="display: none;">
                <p class="mb-3">An OTP has been sent to your email. Please enter it below:</p>
                <form id="otpForm">
                <div class="mb-3">
                    <label for="otpInput" class="form-label">OTP</label>
                    <input type="text" class="form-control" id="otpInput" name="otpInput" placeholder="Enter OTP" required>
                </div>
                <button type="submit" class="btn btn-success w-100" id="verifyOtpButton">Verify OTP</button>
                </form>
                <div id="otpMessage" class="mt-3" style="display: none;"></div>
            </div>

            </div>

        </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function () {
            let sendingOtp = false; // Flag to ensure only one OTP request at a time

            // Email form submit handler
            $('#emailForm').on('submit', function (e) {
                e.preventDefault(); // Prevent default form submit behavior to avoid double submissions

                if (sendingOtp) return; // Don't process if already sending OTP

                sendingOtp = true; // Set the flag to prevent further submissions

                let email = $('#emailInput').val().trim();

                if (!email) {
                    $('#emailMessage').text('Please enter a valid email address.').show();
                    sendingOtp = false;
                    return;
                }

                $('#sendOtpButton').prop('disabled', true).text('Sending...'); // Disable the button to prevent further clicks

                $.ajax({
                    url: '../client/send_otp.php',
                    type: 'POST',
                    data: { email: email },
                    success: function (response) {
                        $('#emailMessage').text(response).show();
                        if (response.includes("OTP has been sent")) {
                            $('#emailFormContainer').hide();
                            $('#otpFormContainer').show();
                        }
                    },
                    error: function () {
                        $('#emailMessage').text('Error sending OTP. Please try again.').show();
                    },
                    complete: function () {
                        $('#sendOtpButton').prop('disabled', false).text('Send OTP'); // Enable button back
                        sendingOtp = false; // Reset the flag after the request is complete
                    }
                });
            });

            // OTP form submit handler
            $('#otpForm').on('submit', function (e) {
                e.preventDefault();

                var otp = $('#otpInput').val().trim();

                if (!otp) {
                    $('#otpMessage').text('Please enter the OTP').show();
                    return;
                }

                $.ajax({
                    url: '../client/verify_otp.php',
                    type: 'POST',
                    data: { otp_input: otp },
                    success: function (response) {
                        if (response.trim() === "OTP verified successfully!") {
                            window.location.href = 'forgot_password.php'; // Redirect user
                        } else {
                            $('#otpMessage').text(response).show(); // Show error
                        }
                    },
                    error: function () {
                        $('#otpMessage').text('Error verifying OTP. Please try again.').show();
                    }
                });
            });
        });
        </script>
    </body>
</html>

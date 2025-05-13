<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Email Input Modal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/main.css">
  </head>
  <body class="custom-modal-overlay">

    <div class="modal fade" id="otpModal" tabindex="-1" aria-labelledby="otpModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">

          <div class="modal-header">
            <h5 class="modal-title" id="otpModalLabel">Enter Your Email</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <div class="modal-body">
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

        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
    // When the "Send OTP" button is clicked
    $('#sendOtpButton').on('click', function(e) {
        e.preventDefault(); // Prevent the default form submission

        var email = $('#emailInput').val(); // Get the email input value

        // Validate the email
        if (!email) {
            $('#emailMessage').text('Please enter a valid email address').show();
            return;
        }

        // Send the email to the backend using AJAX
        $.ajax({
            url: '../client/send_otp.php',  // Backend PHP file to handle OTP sending
            type: 'POST',
            data: { email: email },
            success: function(response) {
                // Handle the response from the backend
                $('#emailMessage').text(response).show(); // Show success or error message
                if (response.includes("OTP has been sent")) {
                    $('#otpModal').modal('hide'); // Hide the modal if OTP is sent
                }
            },
            error: function() {
                // Handle error
                $('#emailMessage').text('Error sending OTP. Please try again.').show();
            }
        });
    });
});
    </script>
  </body>
</html>

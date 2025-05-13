<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>OTP Modal Popup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/main.css">
  </head>
  <body class="custom-modal-overlay">

    <div class="modal fade" id="otpModal" tabindex="-1" aria-labelledby="otpModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">

          <div class="modal-header">
            <h5 class="modal-title" id="otpModalLabel">OTP Verification</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <div class="modal-body">
            <p class="mb-3">A one-time password was sent to your email. Please enter it below:</p>
            <form id="otpForm">
              <div class="mb-3">
                <label for="otpInput" class="form-label">OTP</label>
                <input type="text" class="form-control" id="otpInput" placeholder="Enter 6-digit OTP" maxlength="6" required>
              </div>
              <button type="submit" class="btn btn-primary w-100">Verify OTP</button>
            </form>
            <div id="otpMessage" class="mt-3" style="display: none;"></div>
          </div>

        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

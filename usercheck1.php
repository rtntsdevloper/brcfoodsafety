<?php
session_start();
include "connection.php";
if (!isset($_SESSION['user']) || $_SESSION['user'] == "") {
?>
  <script>
    window.open('index.php', '_self');
  </script>
  <?php
} else {
  $username = $_SESSION['user'];
  $access = $_SESSION['access'];
  $userid = $_SESSION['uid'];
  $remember = $_SESSION['remember'];
  $emailx = $_SESSION['email'];
}


$datet = date('Y-m-d H:i:s');
// $userv = mysqli_query($con, "SELECT * FROM `tbllogin` WHERE id='$userid'");
// $uservu = mysqli_fetch_array($userv);
// $useremail = $uservu['email'];
$otp = $_SESSION['myotp'];



if (isset($_POST['verifybtn'])) {
  $userotp = $_POST['otp'];
  if (
    isset($otp) &&
    time() <= $_SESSION['otp_expiry'] &&
    password_verify($userotp, $otp)
  ) {

    //get user ip
    function getClientIP(): string
    {
      // 1. Check for Cloudflare (Most common CDN)
      if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
        $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
      }
      // 2. Check for standard Proxies / Load Balancers
      elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        // X-Forwarded-For can contain multiple IPs: client, proxy1, proxy2
        // We only want the first one (the original client)
        $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        $ip = trim($ips[0]);
      }
      // 3. Fallback to direct connection
      else {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
      }

      // 4. STRICT VALIDATION (Crucial for security)
      // Validates both IPv4 and IPv6. If the header was spoofed with garbage data, 
      // this fails and falls back to the secure REMOTE_ADDR.
      if (filter_var($ip, FILTER_VALIDATE_IP)) {
        return $ip;
      }

      // Final fallback if validation fails
      return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    // Usage:
    $userIp = getClientIP();

    $conlog = mysqli_query($con, "INSERT INTO `login_stat`( `username`, `clocktime`, `userip`, `type`) VALUES ('$username','$datet','$userIp','Verified')");

    if ($_SESSION['remember'] == 1) {
      $token  = bin2hex(random_bytes(32));
      $hash   = hash('sha256', $token);
      $expiry = date('Y-m-d H:i:s', strtotime('+6 days'));
      $browser = $_SERVER['HTTP_USER_AGENT'];

      $stmt = mysqli_query(
        $con,
        "INSERT INTO trusted_devices (user_id, token, expiry_date,browser,ip) VALUES ('$userid', '$hash', '$expiry','$browser','$userIp')"
      );


      setcookie("supplier_token", $token, [
        'expires'  => time() + (6 * 24 * 60 * 60),
        'path'     => '/',
        'secure'   => true,   // set false only on http://localhost
        'httponly' => true,
        'samesite' => 'Lax'
      ]);
    }
  ?>
    <script>
      window.location.href = 'admin.php?id=1';
    </script>

  <?php
  } else {
  ?>
    <script>
      window.location.href = 'verify.php?s=2';
    </script>
<?php
  }
}



?>



<?php
if (isset($_GET['s'])) {

  if ($_GET['s'] == '1') {
?>
    <div class="otp-toast-alert" id="otpSentToast" role="alert">
      <div class="otp-toast-icon">
        <i class="fa fa-envelope-o"></i>
      </div>
      <div class="otp-toast-body">
        <span class="otp-toast-title">OTP Sent</span>
        <span class="otp-toast-text">A 6-digit code was sent to <strong id="maskedEmail"><?= $emailx ?></strong></span>
      </div>
      <button type="button" class="otp-toast-close" onclick="closeOtpToast()" aria-label="Close">
        <i class="fa fa-times"></i>
      </button>
    </div>
  <?php
  } else {
  ?>
    <div class="otp-toast-alert" id="otpSentToast" role="alert">
      <div class="otp-toast-icon">
        <i class="fa fa-exclamation-triangle"></i>
      </div>
      <div class="otp-toast-body">
        <span class="otp-toast-title">Invalid Otp</span>
        <span class="otp-toast-text">Please check the code and try again.</strong></span>
      </div>
      <button type="button" class="otp-toast-close" onclick="closeOtpToast()" aria-label="Close">
        <i class="fa fa-times"></i>
      </button>
    </div>
  <?php
  }
  ?>
  <!-- Bootstrap 4 Toast-style Alert: OTP Sent -->

  <script>
    // Show toast on page load
    (function() {
      const toast = document.getElementById('otpSentToast');
      if (!toast) return;

      // Show with slight delay for smooth entrance
      setTimeout(function() {
        toast.classList.add('show');
      }, 400);

      // Auto-hide after 6 seconds
      setTimeout(function() {
        const url = new URL(window.location.href);
        url.searchParams.delete('s');
        window.history.replaceState({}, '', url);
        closeOtpToast();
      }, 6400);
    })();
  </script>
<?php
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>RTNTS · OTP Verification</title>
  <link rel="shortcut icon" href="logo2.png">

  <!-- Google Fonts (same as original) -->
  <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,400i,600,700,800,900" rel="stylesheet">
  <!-- Main theme CSS (lite-purple) -->
  <link href="dist-assets/css/themes/lite-purple.min.css" rel="stylesheet">
  <!-- Font Awesome 4.7 (original, not latest) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <!-- jQuery (original) -->
  <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js" type="text/javascript"></script>

  <style>
    /* ----- original media queries for #hmpage (logo container) ----- */
    @media (min-width: 300px) {
      #hmpage {
        margin: auto;
        width: 50%;
        padding: 2px;
      }
    }

    @media (min-width: 576px) {
      #hmpage {
        margin: auto;
        width: 50%;
        padding: 2px;
      }
    }

    @media (min-width: 768px) {
      #hmpage {
        margin: auto;
        width: 50%;
        padding: 2px;
      }
    }

    @media (min-width: 992px) {
      #hmpage {
        margin: auto;
        width: 50%;
        padding: 2px;
      }
    }

    @media (min-width: 1200px) {
      #hmpage {
        margin: auto;
        width: 100%;
        padding: 2px;
      }
    }

    /* fake fields – hidden for autofill suppression */
    .fake-fields {
      display: none;
    }

    /* ----- OTP page styling: attractive single-card design ----- */
    .auth-layout-wrap {
      background-size: cover;
      background-position: center;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      background-color: #f5f6fa;
    }

    .auth-content {
      width: 100%;
    }

    /* Card – single centered column with gradient accent */
    .otp-card {
      border: none;
      border-radius: 28px;
      box-shadow: 0 20px 60px rgba(98, 0, 234, 0.15), 0 8px 24px rgba(0, 0, 0, 0.08);
      overflow: hidden;
      background: #ffffff;
      max-width: 460px;
      margin: 0 auto;
      position: relative;
    }

    /* Gradient top accent bar */
    .otp-card::before {
      content: '';
      display: block;
      height: 6px;
      width: 100%;
      background: linear-gradient(90deg, #6200ea 0%, #b388ff 50%, #6200ea 100%);
    }

    /* Decorative background shapes inside card */
    .otp-card-inner {
      position: relative;
      padding: 2.4rem 2rem 1.8rem;
      z-index: 1;
    }

    .otp-card-inner::before {
      content: '';
      position: absolute;
      top: -80px;
      right: -80px;
      width: 200px;
      height: 200px;
      background: radial-gradient(circle, rgba(98, 0, 234, 0.06) 0%, rgba(98, 0, 234, 0) 70%);
      border-radius: 50%;
      z-index: -1;
    }

    .otp-card-inner::after {
      content: '';
      position: absolute;
      bottom: -60px;
      left: -60px;
      width: 160px;
      height: 160px;
      background: radial-gradient(circle, rgba(179, 136, 255, 0.08) 0%, rgba(179, 136, 255, 0) 70%);
      border-radius: 50%;
      z-index: -1;
    }

    /* Logo circle – replaces the fa icon */
    .otp-logo-circle {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      background: #ffffff;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 8px 24px rgba(98, 0, 234, 0.20), 0 2px 8px rgba(0, 0, 0, 0.06);
      margin-bottom: 1rem;
      border: 2px solid #f0edff;
      overflow: hidden;
    }

    .otp-logo-circle img {
      width: 60px;
      height: 60px;
      object-fit: contain;
    }

    /* Title + subtitle */
    .otp-title {
      font-size: 1.5rem;
      font-weight: 800;
      color: #2c2c2c;
      margin-bottom: 0.25rem;
      letter-spacing: -0.5px;
    }

    .otp-subtitle {
      font-size: 0.9rem;
      color: #888;
      margin-bottom: 1.6rem;
      line-height: 1.5;
    }

    /* OTP input – big, spaced, attractive */
    .otp-input {
      letter-spacing: 0.6rem;
      font-size: 2rem;
      text-align: center;
      font-weight: 700;
      border-radius: 16px !important;
      background: #faf8ff;
      border: 2px solid #e4e6fc;
      padding: 0.7rem 0.5rem;
      transition: all 0.25s ease;
      color: #2c2c2c;
      height: auto;
      line-height: 1.2;
    }

    .otp-input:focus {
      border-color: #6200ea;
      outline: none;
      box-shadow: 0 0 0 4px rgba(98, 0, 234, 0.12);
      background: #ffffff;
    }

    .otp-input::placeholder {
      color: #c5c5d8;
      letter-spacing: 0.5rem;
      font-weight: 400;
    }

    .otp-wrapper {
      background: #f4f2ff;
      border-radius: 20px;
      padding: 5px;
      border: 1px solid #ececf9;
      margin-bottom: 0.6rem;
    }

    /* Resend OTP area */
    .resend-container {
      display: flex;
      justify-content: center;
      align-items: center;
      margin-top: 1.4rem;
      font-size: 0.9rem;
      color: #777;
      flex-wrap: wrap;
      gap: 4px;
      padding: 0.6rem 0;
      border-top: 1px dashed #ececf9;
    }

    .resend-link {
      color: #6200ea;
      font-weight: 700;
      cursor: pointer;
      text-decoration: none;
      margin-left: 4px;
      border-bottom: 1.5px dashed #6200ea;
      transition: all 0.2s;
      padding-bottom: 1px;
    }

    .resend-link:hover {
      color: #3c0080;
      border-bottom-color: #3c0080;
    }

    /* Disabled resend state (timer running) */
    .resend-link.disabled {
      color: #b0b0b0 !important;
      border-bottom-color: #d0d0d0 !important;
      cursor: not-allowed !important;
      pointer-events: none;
      text-decoration: none;
    }

    /* timer text style */
    .resend-timer {
      font-weight: 700;
      color: #6200ea;
      margin-left: 4px;
      font-variant-numeric: tabular-nums;
      background: #f4f2ff;
      padding: 2px 8px;
      border-radius: 20px;
      font-size: 0.85rem;
    }

    /* hint below OTP */
    .otp-hint {
      font-size: 0.8rem;
      color: #999;
      text-align: center;
      margin-top: 10px;
    }

    .otp-hint i {
      color: #b388ff;
    }

    /* version label */
    .version-label {
      font-size: 12px;
      font-weight: 600;
      color: #c5c5d8;
      display: block;
      text-align: center;
      margin-top: 1.2rem;
      letter-spacing: 0.5px;
    }

    @media (max-width: 480px) {
      .otp-card-inner {
        padding: 1.8rem 1.2rem 1.4rem;
      }

      .otp-input {
        font-size: 1.6rem;
        letter-spacing: 0.4rem;
        padding: 0.6rem 0.2rem;
      }

      .otp-title {
        font-size: 1.3rem;
      }

      .resend-container {
        font-size: 0.82rem;
      }

      .otp-logo-circle {
        width: 68px;
        height: 68px;
      }

      .otp-logo-circle img {
        width: 50px;
        height: 50px;
      }
    }

    /* Toast container – fixed top-right */
    .otp-toast-alert {
      position: fixed;
      top: 24px;
      right: 24px;
      z-index: 9999;
      display: flex;
      align-items: flex-start;
      gap: 12px;
      min-width: 300px;
      max-width: 380px;
      padding: 14px 16px;
      background: #ffffff;
      border-radius: 14px;
      border-left: 5px solid #6200ea;
      box-shadow: 0 12px 32px rgba(98, 0, 234, 0.18), 0 4px 12px rgba(0, 0, 0, 0.08);
      font-family: 'Nunito', sans-serif;
      opacity: 0;
      transform: translateX(120%);
      transition: opacity 0.35s ease, transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
      pointer-events: none;
    }

    /* Visible state */
    .otp-toast-alert.show {
      opacity: 1;
      transform: translateX(0);
      pointer-events: auto;
    }

    /* Icon circle */
    .otp-toast-icon {
      width: 38px;
      height: 38px;
      border-radius: 50%;
      background: linear-gradient(135deg, #6200ea 0%, #9c4dff 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      box-shadow: 0 4px 10px rgba(98, 0, 234, 0.25);
    }

    .otp-toast-icon i {
      color: #fff;
      font-size: 1rem;
    }

    /* Body */
    .otp-toast-body {
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 2px;
      min-width: 0;
    }

    .otp-toast-title {
      font-size: 0.9rem;
      font-weight: 800;
      color: #2c2c2c;
      letter-spacing: -0.2px;
    }

    .otp-toast-text {
      font-size: 0.8rem;
      color: #777;
      line-height: 1.4;
    }

    .otp-toast-text strong {
      color: #3c0080;
      font-weight: 700;
      word-break: break-all;
    }

    /* Close button */
    .otp-toast-close {
      background: none;
      border: none;
      padding: 0;
      margin-left: 4px;
      color: #b0b0b0;
      font-size: 0.85rem;
      cursor: pointer;
      transition: color 0.2s;
      flex-shrink: 0;
    }

    .otp-toast-close:hover {
      color: #6200ea;
    }

    /* Responsive */
    @media (max-width: 480px) {
      .otp-toast-alert {
        top: 16px;
        right: 16px;
        left: 16px;
        min-width: auto;
        max-width: none;
      }
    }
  </style>
</head>

<body>

  <div class="auth-layout-wrap" style="background-image: url(images/newback1.png);">
    <!-- logo -->
    <div class="col-12" id="hmpage" style="margin-top:8px">
      <img src="images/rtnts.png" width="180" alt="RTNTS logo">
    </div>

    <div class="auth-content" style="margin-top:2px">
      <div class="card otp-card">
        <div class="otp-card-inner text-center">

          <!-- Logo circle (replaced fa icon) -->
          <div class="otp-logo-circle">
            <img src="images/rtnts.png" alt="RTNTS">
          </div>

          <!-- Title -->
          <h2 class="otp-title">OTP Verification</h2>
          <p class="otp-subtitle">
            Enter the 6-digit code sent to your<br>registered mobile or email
          </p>

          <form name="otpform" method="post" id="otpform" class="text-left">
            <!-- fake fields to prevent autofill interference -->
            <div class="fake-fields">
              <input type="text" name="fake_otp_hidden" autocomplete="off">
              <input type="password" name="fake_pwd_hidden" autocomplete="off">
            </div>

            <!-- OTP input -->
            <div class="form-group" style="margin-bottom: 0;">
              <div class="otp-wrapper">
                <input class="form-control otp-input"
                  id="otpCode" name="otp"
                  type="text" inputmode="numeric"
                  autocomplete="one-time-code"
                  placeholder="••••••"
                  maxlength="6"
                  pattern="\d{6}"
                  title="6-digit OTP"
                  required>
              </div>

              <div class="form-group">
                <button id="verifyBtn" type="submit" class="btn btn-primary w-100 btn-lg" name="verifybtn">Verify OTP</button>
              </div>
              <div class="otp-hint" id="otpHint">
                <i class="fa fa-clock-o"></i> OTP valid for 10 minutes
              </div>
              <?php
              if ($remember == 'keep') {
              ?>


                <div class="otp-hint">
                  <i class="fa fa-shield"></i> If you selected "Keep me signed", OTP verification will be skipped for the next 6 days.
                </div>
              <?php
              }
              ?>
            </div>



            <!-- Resend OTP with 10-minute countdown -->
            <div class="resend-container">
              <span>Didn't receive the code?</span>
              <a class="resend-link" id="resendOtpBtn"
                data-target="resend.php"
                aria-disabled="false">
                Resend OTP (<span id="cooltimer">60</span>s)
              </a>
             
              <span class="resend-timer" id="resendTimer"></span>
            </div>

            <div class="resend-container">
              
              <a href="recovery.php" class="resend-link" 
                aria-disabled="false">
               Use Recovery Key
              </a>
            </div>
          </form>


        </div>
      </div>
    </div>
  </div>
  <script>
    // ================= Settings =================
    const OTP_VALID_MS = 10 * 60 * 1000; // 10 minutes
    const RESEND_WAIT_MS = 60 * 1000; // 60 seconds

    const otpHint = document.getElementById("otpHint");
    const verifyBtn = document.getElementById("verifyBtn");
    const resendBtn = document.getElementById("resendOtpBtn");
    const otpInput = document.getElementById("otpCode");
    const otpForm = document.getElementById("otpform");

    // ================= Start timers on first visit =================
    if (!localStorage.getItem("otpExpiry")) {
      localStorage.setItem("otpExpiry", Date.now() + OTP_VALID_MS);
    }
    if (!localStorage.getItem("resendExpiry")) {
      localStorage.setItem("resendExpiry", Date.now() + RESEND_WAIT_MS);
    }

    function formatTime(sec) {
      return String(Math.floor(sec / 60)).padStart(2, "0") + ":" +
        String(sec % 60).padStart(2, "0");
    }

    // ================= OTP Expiry Timer (10 Minutes) =================
    function updateOtpTimer() {
      const expiry = parseInt(localStorage.getItem("otpExpiry"), 10);
      const remaining = Math.ceil((expiry - Date.now()) / 1000);

      if (isNaN(expiry) || remaining <= 0) {
        otpHint.innerHTML =
          '<i class="fa fa-exclamation-circle"></i> ' +
          '<span style="color:red;">OTP expired. Please resend again.</span>';
        verifyBtn.disabled = true;
        return;
      }

      verifyBtn.disabled = false;
      otpHint.innerHTML =
        '<i class="fa fa-clock-o"></i> OTP valid for ' + formatTime(remaining);
    }

    // ================= Resend Cooldown (60 Seconds) =================
    function updateCooldown() {
      const expiry = parseInt(localStorage.getItem("resendExpiry"), 10);
      const remaining = Math.ceil((expiry - Date.now()) / 1000);

      if (isNaN(expiry) || remaining <= 0) {
        resendBtn.classList.remove("disabled");
        resendBtn.setAttribute("aria-disabled", "false");
        resendBtn.textContent = "Resend OTP";
        return;
      }

      resendBtn.classList.add("disabled");
      resendBtn.setAttribute("aria-disabled", "true");
      resendBtn.innerHTML = 'Resend OTP (<span id="cooltimer">' + remaining + '</span>s)';
    }

    updateOtpTimer();
    updateCooldown();
    setInterval(updateOtpTimer, 1000);
    setInterval(updateCooldown, 1000);

    // ================= After Resend Click =================
    resendBtn.addEventListener("click", function(e) {
      e.preventDefault();
      if (resendBtn.classList.contains("disabled")) return;

      // Restart the OTP timer from 10:00 and the resend cooldown from 60s
      localStorage.setItem("otpExpiry", Date.now() + OTP_VALID_MS);
      localStorage.setItem("resendExpiry", Date.now() + RESEND_WAIT_MS);

      updateOtpTimer();
      updateCooldown();

      window.location.href = "userresend.php";
    });



    // ================= Input + Submit validation =================
    otpInput.addEventListener("input", function() {
      this.value = this.value.replace(/\D/g, "").slice(0, 6);
    });

    otpForm.addEventListener("submit", function(e) {
      if (!/^\d{6}$/.test(otpInput.value.trim())) {
        e.preventDefault();
        alert("Please enter a valid 6-digit OTP.");
      }
    });
    // Close toast
    function closeOtpToast() {
      const toast = document.getElementById('otpSentToast');
      if (toast) {
        toast.classList.remove('show');
        // Optional: remove from DOM after transition
        setTimeout(function() {
          if (toast.parentNode) {
            toast.parentNode.removeChild(toast);
          }
        }, 400);
      }
    }
  </script>

</body>

</html>
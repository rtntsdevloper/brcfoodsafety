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
    $role = $_SESSION['access'];
    $userid = $_SESSION['uid'];
    $remember = $_SESSION['remember'];
    $emailx = $_SESSION['email'];
}


if (isset($_POST['rbtn'])) {

    $rkey = trim($_POST['recovery_key']);
    $rkey = hash('sha256', $rkey);

    if ($role == 'Admin') {

        $rowuser = mysqli_query($con, "SELECT * FROM `tbladmin` WHERE id=' $userid'");
        $rowx = mysqli_fetch_assoc($rowuser);

        $rkeym = $rowx['recovery'];
    } else if ($role == 'Auditor') {
        $rowuser = mysqli_query($con, "SELECT * FROM `tblauditor` WHERE id=' $userid'");
        $rowx = mysqli_fetch_assoc($rowuser);
        $rkeym = $rowx['recovery'];
    } else if ($role == 'Auditee') {
        $rowuser = mysqli_query($con, "SELECT * FROM `tblauditee` WHERE id=' $userid'");
        $rowx = mysqli_fetch_assoc($rowuser);
        $rkeym = $rowx['recovery'];
    }


    if (hash_equals($rkeym, $rkey)) {
    ?>
        <script>
            window.open('admin.php?id=1', '_self');
        </script>
    <?php

    } else {
    ?>
 <script>
            window.open('recovery.php?s=1', '_self');
        </script>
    <?php

    }
}


?>

<?php
if (isset($_GET['s'])) {

?>
    <div class="otp-toast-alert" id="otpSentToast" role="alert">
      <div class="otp-toast-icon">
        <i class="fa fa-exclamation-triangle"></i>
      </div>
      <div class="otp-toast-body">
        <span class="otp-toast-title">Recovery Key Not match</span>
        <span class="otp-toast-text">Please check the Recovery Key and try again.</strong></span>
      </div>
      <button type="button" class="otp-toast-close" onclick="closeOtpToast()" aria-label="Close">
        <i class="fa fa-times"></i>
      </button>
    </div>
  <?php
  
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
    <title>RTNTS · Verify Recovery Key</title>
    <link rel="shortcut icon" href="logo2.png">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,400i,600,700,800,900" rel="stylesheet">
    <!-- Main theme CSS -->
    <link href="dist-assets/css/themes/lite-purple.min.css" rel="stylesheet">
    <!-- Font Awesome 4.7 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- jQuery -->
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js" type="text/javascript"></script>

    <style>
        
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

        /* ----- Recovery key verification page styling ----- */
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
        .verify-card {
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
        .verify-card::before {
            content: '';
            display: block;
            height: 6px;
            width: 100%;
            background: linear-gradient(90deg, #6200ea 0%, #b388ff 50%, #6200ea 100%);
        }

        /* Decorative background shapes */
        .verify-card-inner {
            position: relative;
            padding: 2.4rem 2rem 1.8rem;
            z-index: 1;
        }

        .verify-card-inner::before {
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

        .verify-card-inner::after {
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

        /* Logo circle */
        .verify-logo-circle {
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

        .verify-logo-circle img {
            width: 60px;
            height: 60px;
            object-fit: contain;
        }

        /* Title + subtitle */
        .verify-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: #2c2c2c;
            margin-bottom: 0.25rem;
            letter-spacing: -0.5px;
        }

        .verify-subtitle {
            font-size: 0.9rem;
            color: #888;
            margin-bottom: 1.6rem;
            line-height: 1.5;
        }

        /* Recovery key input – styled like OTP but monospace */
        .recovery-input-wrapper {
            background: #f4f2ff;
            border-radius: 20px;
            padding: 5px;
            border: 1px solid #ececf9;
            margin-bottom: 0.6rem;
        }

        .recovery-input {
            font-family: 'Courier New', 'SF Mono', 'Consolas', monospace;
            letter-spacing: 2px;
            font-size: 1.1rem;
            text-align: center;
            font-weight: 700;
            border-radius: 16px !important;
            background: #faf8ff;
            border: 2px solid #e4e6fc;
            padding: 0.9rem 0.5rem;
            transition: all 0.25s ease;
            color: #2c2c2c;
            height: auto;
            line-height: 1.4;
            text-transform: uppercase;
        }

        .recovery-input:focus {
            border-color: #6200ea;
            outline: none;
            box-shadow: 0 0 0 4px rgba(98, 0, 234, 0.12);
            background: #ffffff;
        }

        .recovery-input::placeholder {
            color: #c5c5d8;
            letter-spacing: 1.5px;
            font-weight: 400;
            font-size: 0.9rem;
        }

        /* Format hint */
        .recovery-format-hint {
            font-size: 0.8rem;
            color: #999;
            text-align: center;
            margin-top: 8px;
        }

        .recovery-format-hint i {
            color: #b388ff;
        }

        /* Verify button */
        .verify-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: linear-gradient(135deg, #6200ea 0%, #9c4dff 100%);
            color: #fff;
            border: none;
            border-radius: 30px;
            padding: 0.75rem 1.6rem;
            font-size: 0.95rem;
            font-weight: 700;
            letter-spacing: 0.3px;
            cursor: pointer;
            transition: all 0.25s ease;
            box-shadow: 0 6px 18px rgba(98, 0, 234, 0.30);
            width: 100%;
            margin-top: 1.2rem;
            margin-bottom: 0.8rem;
        }

        .verify-btn:hover {
            background: linear-gradient(135deg, #4a00b0 0%, #7a2ee0 100%);
            box-shadow: 0 8px 22px rgba(98, 0, 234, 0.40);
            transform: translateY(-1px);
        }

        .verify-btn:active {
            transform: translateY(0);
            box-shadow: 0 4px 12px rgba(98, 0, 234, 0.30);
        }

        .verify-btn i {
            font-size: 1rem;
        }

        /* Back link */
        .back-link {
            display: block;
            text-align: center;
            font-size: 0.85rem;
            color: #888;
            text-decoration: none;
            transition: color 0.2s;
            margin-top: 0.4rem;
        }

        .back-link:hover {
            color: #6200ea;
            text-decoration: none;
        }

        .back-link i {
            margin-right: 4px;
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
            .verify-card-inner {
                padding: 1.8rem 1.2rem 1.4rem;
            }

            .verify-title {
                font-size: 1.3rem;
            }

            .recovery-input {
                font-size: 0.95rem;
                padding: 0.7rem 0.3rem;
                letter-spacing: 1px;
            }

            .verify-logo-circle {
                width: 68px;
                height: 68px;
            }

            .verify-logo-circle img {
                width: 50px;
                height: 50px;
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
            <div class="card verify-card">
                <div class="verify-card-inner text-center">

                    <!-- Logo circle -->
                    <div class="verify-logo-circle">
                        <img src="images/rtnts.png" alt="RTNTS">
                    </div>

                    <!-- Title -->
                    <h2 class="verify-title">Verify Recovery Key</h2>
                    <p class="verify-subtitle">
                        Enter your recovery key to verify<br>and regain access to your account
                    </p>

                    <form name="recoveryform" method="post" id="recoveryform">
                        <!-- fake fields to prevent autofill interference -->
                        <div class="fake-fields">
                            <input type="text" name="fake_recovery_hidden" autocomplete="off">
                            <input type="password" name="fake_pwd_hidden" autocomplete="off">
                        </div>

                        <!-- Recovery key input -->
                        <div class="form-group" style="margin-bottom: 0;">
                            <div class="recovery-input-wrapper">
                                <input class="form-control recovery-input"
                                    id="recoveryKeyInput" name="recovery_key"
                                    type="text"
                                    autocomplete="off"
                                    placeholder="XXXX-XXXX-XXXX-XXXX"
                                    maxlength="40"
                                    title="Recovery key in format XXXX-XXXX-XXXX-XXXX"
                                    required
                                    onKeyUp="formatRecoveryKey(this)">
                            </div>
                            <div class="recovery-format-hint">
                                <i class="fa fa-info-circle"></i> Format: XXXX-XXXX-XXXX-XXXX
                            </div>
                        </div>

                        <!-- Verify button -->
                        <button type="submit" class="verify-btn" name="rbtn">
                            <i class="fa fa-shield"></i> Verify Key
                        </button>

                        <!-- Back link -->
                        <a href="login" class="back-link">
                            <i class="fa fa-arrow-left"></i> Back to Login
                        </a>
                    </form>

                    <span class="version-label">Version: 2.2</span>
                </div>
            </div>
        </div>
    </div>



</body>

</html>
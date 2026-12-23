<?php

session_start();


if (!isset($_SESSION['user']) || $_SESSION['user'] == "") {
?>
  <script>
    window.open('index.php', '_self');
  </script>
<?php
} else {
  $username = $_SESSION['user'];
  $access = $_SESSION['access'];
  $userid = $_SESSION['id'];
}
$emailx = $_SESSION['email'];
$myotp = random_int(1000, 9999) . random_int(10, 99);

$_SESSION['myotp'] = password_hash($myotp, PASSWORD_DEFAULT);
$_SESSION['otp_expiry'] = time() + 300;





 require_once('PHPMailer/class.phpmailer.php');

$mail = new PHPMailer();
$mail->CharSet = 'UTF-8';

$mail->Encoding = 'base64';

$body = '<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="x-apple-disable-message-reformatting">
  <title>Your verification code</title>
  <!--[if mso]>
  <noscript>
    <xml>
      <o:OfficeDocumentSettings>
        <o:PixelsPerInch>96</o:PixelsPerInch>
      </o:OfficeDocumentSettings>
    </xml>
  </noscript>
  <![endif]-->
  <style>
    body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
    table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
    img { -ms-interpolation-mode: bicubic; border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; }
    body { height: 100% !important; margin: 0 !important; padding: 0 !important; width: 100% !important; }
    a[x-apple-data-detectors] { color: inherit !important; text-decoration: none !important; font-size: inherit !important; font-family: inherit !important; font-weight: inherit !important; line-height: inherit !important; }
    .link-hover:hover { text-decoration: underline !important; color: #1e40af !important; }
  </style>
</head>
<body style="margin:0; padding:0; background-color:#F3F4F6; font-family:Plus Jakarta Sans, Segoe UI, Roboto, Helvetica, Arial, sans-serif; color:#1F2937;">

  <!-- Preview text -->
  <div style="display:none; max-height:0; overflow:hidden; opacity:0; mso-hide:all; font-size:1px; line-height:1px; color:#F3F4F6;">
    Your verification code is 482917. It expires in 10 minutes.
  </div>
  <div style="display:none; max-height:0; overflow:hidden; mso-hide:all; font-size:1px; line-height:1px; color:#F3F4F6;">
    &nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;
  </div>

  <!-- Outer wrapper -->
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#F3F4F6;">
    <tr>
      <td align="center" style="padding: 40px 16px;">

        <!-- Email container -->
        <table role="presentation" width="560" cellpadding="0" cellspacing="0" border="0" style="width:560px; max-width:100%; background-color:#ffffff; border-radius:12px; overflow:hidden; box-shadow:0 4px 24px -8px rgba(0,0,0,0.08);">

          <!-- ============ Header ============ -->
          <tr>
            <td style="background-color:#ffffff; padding:32px 40px 16px 40px; text-align:center; border-bottom:1px solid #F3F4F6;">
              <!-- LOGO PLACEHOLDER -->
              <a href="https://supplierportal.local" target="_blank" style="text-decoration:none;">
                <img src="assests/img/logo.png" 
                     alt="Supplier Portal Logo" 
                     width="140" 
                     height="40" 
                     style="display:block; margin:0 auto; max-width:140px; height:auto; border:0;" />
              </a>
            </td>
          </tr>

          <!-- ============ Body ============ -->
          <tr>
            <td style="padding:32px 40px 40px 40px; text-align:center;">

              <h1 style="margin:0 0 8px 0; font-size:22px; font-weight:700; color:#111827; letter-spacing:-0.01em;">Verify your sign-in</h1>
              <p style="margin:0 0 24px 0; font-size:15px; line-height:1.5; color:#6B7280;">
                Hi <strong style="color:#111827;">' . $username . '</strong>, use the code below to complete your sign-in.
              </p>

              <!-- OTP code block -->
              <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:0 auto 24px auto; background-color:#F8FAFC; border:1px solid #E2E8F0; border-radius:8px;">
                <tr>
                  <td style="padding:24px 48px; text-align:center;">
                    <p style="margin:0; font-size:40px; font-weight:800; color:#1E3A8A; letter-spacing:0.15em; font-family:SF Mono, Monaco, Inconsolata, monospace;">
                     ' . $myotp . '
                    </p>
                  </td>
                </tr>
              </table>

              <p style="margin:0 0 32px 0; font-size:13px; color:#64748B; font-weight:600;">
                Expires in 5 minutes &middot; Single use only
              </p>

              <!-- Divider -->
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:24px;">
                <tr><td style="border-top:1px solid #E5E7EB; font-size:0; line-height:0;">&nbsp;</td></tr>
              </table>

              <!-- Compact Security Note -->
              <p style="margin:0; font-size:13px; line-height:1.5; color:#6B7280;">
                <span style="color:#10B981; font-weight:700;">&#10003;</span> 
                We will never ask for this code. If you didn’t request this, please ignore this email.
              </p>

            </td>
          </tr>

          <!-- ============ Footer ============ -->
          <tr>
            <td style="background-color:#F9FAFB; padding:24px 40px; text-align:center; border-top:1px solid #E5E7EB;">
              <p style="margin:0 0 8px 0; font-size:12px; line-height:1.5; color:#6B7280;">
                Need help? <a href="#" style="color:#2563eb; text-decoration:none; font-weight:600;" class="link-hover">Contact Support</a>
              </p>
              <p style="margin:0; font-size:11px; line-height:1.5; color:#9CA3AF;">
                &copy; ' . date('Y') . ' RTNTS Supplier Portal. All rights reserved.<br>
                Automated message, please do not reply.
              </p>
            </td>
          </tr>

        </table>

       

      </td>
    </tr>
  </table>

</body>
</html>';

$mail->SetFrom("techsupport@rtnts.co.uk", "RTNTS");
$mail->AddAddress($emailx, $username); // to user


$mail->Subject = "🔐 Your Verification Code";

$mail->MsgHTML($body);

$mail->Send();

?>
<script>
  alert('<?= $myotp ?>');
  window.location.href = "usercheck1.php?s=1";
</script>
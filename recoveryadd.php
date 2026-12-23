<?php






$sql = mysqli_query($con, "SELECT * FROM `tbladmin` WHERE status ='Active' AND (recovery IS NULL OR recovery = '')");

while ($row = mysqli_fetch_assoc($sql)) {

  $strong = false;
  $bytes = openssl_random_pseudo_bytes(16, $strong);

  if ($bytes === false || !$strong) {
    die("Unable to generate secure recovery key.");
  }

  $key = implode('-', str_split(strtoupper(bin2hex($bytes)), 4));

  $rkey = hash('sha256', $key);

  mysqli_query($con, "
        UPDATE `tbladmin`
        SET recovery = '$rkey'
        WHERE id = '" . (int)$row['id'] . "'
        AND (recovery IS NULL OR recovery = '')
    ");
  $uid = $row['id'];
  $user = $row['name'];
  $datex = date('Y-m-d H:i:s');

  $emailx = $row['email'];
  mysqli_query($con, "INSERT INTO `tbl_rkey`( `uid`, `role`, `name`, `rkey`, `crated_on`) VALUES ('$uid','Admin','$user','$key','$datex')");



  // otherwise send OTP as usual<?php
  require_once('PHPMailer/class.phpmailer.php');

  $mail = new PHPMailer();
  $mail->CharSet  = 'UTF-8';
  $mail->Encoding = 'base64';


  $logo1path = 'images/1.png';
  $logo2path = 'images/rtnts.png';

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
  

  <!-- Outer wrapper -->
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#F3F4F6;">
    <tr>
      <td align="center" style="padding: 40px 16px;">

        <!-- Email container -->
        <table role="presentation" width="560" cellpadding="0" cellspacing="0" border="0" style="width:560px; max-width:100%; background-color:#ffffff; border-radius:12px; overflow:hidden; box-shadow:0 4px 24px -8px rgba(0,0,0,0.08);">

          <!-- ============ Header ============ -->
                  <!-- ============ Header ============ -->
          <tr>
            <td style="background-color:#ffffff; padding:28px 40px 20px 40px; text-align:center; border-bottom:1px solid #F3F4F6;">
              <table role="presentation" align="center" cellpadding="0" cellspacing="0" border="0" style="margin:0 auto;" width="100%">
                <tr>
                  <td align="center" valign="middle" style="padding:0 24px 0 0;" width="25%">
                    <img src="' . $logo1path . '" alt="Supplier Portal" height="40" style="display:block; height:40px; width:auto; max-width:140px; border:0;" />
                  </td>
                  <td align="center" valign="middle" style="padding:0 8px;" width="50%">
                    <h2 style="margin:0; font-size:18px; line-height:1.3; font-weight:700; color:#111827; letter-spacing:-0.01em;">RTNTS Prtal</h2>
                    <p style="margin:2px 0 0 0; font-size:11px; letter-spacing:0.08em; text-transform:uppercase; color:#9CA3AF;">Secure Sign-in</p>
                  </td>
                  <td align="center" valign="middle" style="padding:0 0 0 24px;" width="25%">
                   <img src="' . $logo2path . '" alt="Supplier Portal" height="40" style="display:block; height:40px; width:auto; max-width:140px; border:0;" />
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- ============ Body ============ -->
          <tr>
            <td style="padding:32px 40px 40px 40px; text-align:center;">

              <h1 style="margin:0 0 8px 0; font-size:22px; font-weight:700; color:#111827; letter-spacing:-0.01em;">Your Sufaan Portal Recovery Key</h1>
              <p style="margin:0 0 24px 0; font-size:15px; line-height:1.5; color:#6B7280;">
                Hi <strong style="color:#111827;">' . $user . '</strong>,For your <strong style="color:#111827;">Admin</strong> account security, please use your Recovery Key to complete your sign-in. Make sure to save it in a safe place.
              </p>

              <!-- OTP code block -->
              <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:0 auto 24px auto; background-color:#F8FAFC; border:1px solid #E2E8F0; border-radius:8px;">
                <tr>
                  <td style="padding:24px 48px; text-align:center;">
                    <p style="margin:0; font-size:40px; font-weight:800; color:#1E3A8A; letter-spacing:0.15em; font-family:SF Mono, Monaco, Inconsolata, monospace;">
                      ' . $key . '
                    </p>
                  </td>
                </tr>
              </table>

             

              <!-- Divider -->
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:24px;">
                <tr><td style="border-top:1px solid #E5E7EB; font-size:0; line-height:0;">&nbsp;</td></tr>
              </table>

              
              

            </td>
          </tr>

          <!-- ============ Footer ============ -->
          <tr>
            <td style="background-color:#F9FAFB; padding:24px 40px; text-align:center; border-top:1px solid #E5E7EB;">
              <p style="margin:0 0 8px 0; font-size:12px; line-height:1.5; color:#6B7280;">
                Need help? <a href="mailto:techsupport@rtnts.co.uk" style="color:#2563eb; text-decoration:none; font-weight:600;" class="link-hover">Contact Support</a>
              </p>
              <p style="margin:0; font-size:11px; line-height:1.5; color:#9CA3AF;">
                &copy; ' . date('Y') . ' RTNTS  Portal. All rights reserved.<br>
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
  $mail->SetFrom('techsupport@rtnts.co.uk', 'RTNTS');
  $mail->Sender = 'techsupport@rtnts.co.uk';
  $mail->AddAddress($emailx, $user);


  $mail->Subject = 'Your Recovery Key for Sufan Portal';
  $mail->MsgHTML($body);

  if (!$mail->Send()) {
    error_log('OTP mail failed: ' . $mail->ErrorInfo);
    echo 'failed';
  } else {
    echo 'sent';
  }
}




// $sql = mysqli_query($con, "SELECT * FROM `tblauditor` WHERE status ='Active' AND (recovery IS NULL OR recovery = '')");

// while ($row = mysqli_fetch_assoc($sql)) {

//     $strong = false;
//     $bytes = openssl_random_pseudo_bytes(16, $strong);

//     if ($bytes === false || !$strong) {
//         die("Unable to generate secure recovery key.");
//     }

//     $key = implode('-', str_split(strtoupper(bin2hex($bytes)), 4));

//     $rkey = hash('sha256', $key);

//     mysqli_query($con, "
//         UPDATE `tblauditor`
//         SET recovery = '$rkey'
//         WHERE id = '" . (int)$row['id'] . "'
//         AND (recovery IS NULL OR recovery = '')
//     ");
//     $uid = $row['id'];
//     $user = $row['name'];
//     $datex = date('Y-m-d H:i:s');
//     mysqli_query($con, "INSERT INTO `tbl_rkey`( `uid`, `role`, `name`, `rkey`, `crated_on`) VALUES ('$uid','Auditor','$user','$key','$datex')");







// }



// $sql = mysqli_query($con, "SELECT * FROM `tblauditee` WHERE status ='Active' AND (recovery IS NULL OR recovery = '')");

// while ($row = mysqli_fetch_assoc($sql)) {

//     $strong = false;
//     $bytes = openssl_random_pseudo_bytes(16, $strong);

//     if ($bytes === false || !$strong) {
//         die("Unable to generate secure recovery key.");
//     }

//     $key = implode('-', str_split(strtoupper(bin2hex($bytes)), 4));

//     $rkey = hash('sha256', $key);

//     mysqli_query($con, "
//         UPDATE `tblauditor`
//         SET recovery = '$rkey'
//         WHERE id = '" . (int)$row['id'] . "'
//         AND (recovery IS NULL OR recovery = '')
//     ");
//     $uid = $row['id'];
//     $user = $row['name'];
//     $datex = date('Y-m-d H:i:s');
//     mysqli_query($con, "INSERT INTO `tbl_rkey`( `uid`, `role`, `name`, `rkey`, `crated_on`) VALUES ('$uid','Auditor','$user','$key','$datex')");
// }

?>

<script>
  window.location.href = 'admin.php?id=recoveryview';
</script>
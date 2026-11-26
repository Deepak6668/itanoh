<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Notification</title>
  <link href="https://fonts.googleapis.com/css?family=Ubuntu+Condensed" rel="stylesheet">
</head>
<body style="margin:0; padding:0; background-color:#f8f9fa; font-family:'Ubuntu Condensed', sans-serif;">

  <table align="center" width="100%" cellpadding="0" cellspacing="0" style="max-width:650px; margin:auto; background:#ffffff; border:1px solid #e0e0e0; border-radius:8px; overflow:hidden;">
    <!-- Header -->
    <tr>
      <td style="background:#0d6efd; padding:20px; text-align:center; color:#fff;">
        <img src="<?= base_url(); ?>/assets/images/logo.png" alt="Logo" style="height:55px; margin-bottom:10px;"><br>
        <span style="font-size:20px; font-weight:bold;">Message d'information au client</span>
      </td>
    </tr>

    <!-- Subject -->
    <tr>
      <td style="padding:20px; text-align:center; font-size:22px; font-weight:bold; color:#333;">
        <?= esc($subject) ?>
      </td>
    </tr>

    <!-- Body -->
    <tr>
      <td style="padding:20px; font-size:16px; line-height:1.6; color:#555;">
        <?= $description ?> 
      </td>
    </tr>

    <!-- Divider -->
    <tr>
      <td style="border-top:1px solid #eee; padding:15px 20px; text-align:center; font-size:14px; color:#777;">
        A bientôt pour suivre des prières et des enseignements édifiants sur 
        <a href="https://itanoh.com/" style="color:#0d6efd; text-decoration:none;">itanoh.com</a>
      </td>
    </tr>

    <!-- Footer -->
    <tr>
      <td style="background:#f1f1f1; padding:15px 20px; text-align:center; font-size:14px; color:#444;">
        📲 Recevez des prières audio en nous écrivant sur WhatsApp au 
        <strong style="color:#0d6efd;">+1 438-995-4109</strong>
      </td>
    </tr>
  </table>

</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
</head>
<body style="font-family: Arial, sans-serif; background:#f4f6f8; padding:20px;">
    <div style="max-width:600px; margin:auto; background:#fff; padding:20px; border-radius:8px;">
        
        <h2 style="text-align:center;">Bienvenue sur ITANOH </h2>

        <p>Bonjour <?= esc($name) ?>,</p>

        <p>Merci de votre inscription. Votre compte a été créé avec succès.</p>

        <p><strong>Nom d'utilisateur :</strong> <?= esc($username) ?></p>
        <p><strong>Email :</strong> <?= esc($email) ?></p>

        <p>Vous pouvez maintenant vous connecter et commencer à utiliser nos services.</p>

        <p>Si vous n'êtes pas à l'origine de cette inscription, veuillez ignorer cet e-mail.</p>

        <br>

        <p>Cordialement,<br>
        <strong>Équipe ITANOH</strong></p>

        <hr>

        <p style="font-size:12px; color:#777;">
            Direction: +1 438-995-4109 (Canada)<br>
            Assistance: +33 620-232 408 (France)
        </p>

    </div>
</body>
</html>
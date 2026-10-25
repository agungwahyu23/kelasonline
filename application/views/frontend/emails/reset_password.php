<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
</head>

<body>

<h2>Halo <?= html_escape($name) ?></h2>

<p>Anda menerima email ini karena ada permintaan untuk mereset password akun Anda.</p>
<p>Untuk mereset password, silakan klik tombol berikut:</p>

<p>
    <a
        href="<?= $reset_url ?>"
        style="
            display: inline-block;
            padding: 12px 20px;
            background-color: #0d6efd;
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
        "
    >
        Reset Password
    </a>
</p>

<p>Atau buka link berikut:</p>

<p><?= $reset_url ?></p>

<p>Link reset password ini berlaku selama 24 jam.</p>

<p>Jika Anda tidak merasa meminta reset password, silakan abaikan email ini. Password Anda tidak akan berubah.</p>

</body>
</html>

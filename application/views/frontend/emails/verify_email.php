<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Verifikasi Email</title>
</head>

<body>

<h2>Halo <?= html_escape($name) ?></h2>

<p>Terima kasih telah melakukan registrasi.</p>
<p>Untuk mengaktifkan akun Anda, silakan klik tombol berikut:</p>

<p>
    <a
        href="<?= $verification_url ?>"
        style="
            display: inline-block;
            padding: 12px 20px;
            background-color: #0d6efd;
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
        "
    >
        Verifikasi Email
    </a>
</p>

<p>Atau buka link berikut:</p>

<p><?= $verification_url ?></p>

<p>Link verifikasi ini berlaku selama 24 jam.</p>

<p>Jika Anda tidak merasa melakukan registrasi, silakan abaikan email ini.</p>

</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sertifikat Kelas</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f9; font-family: Arial, Helvetica, sans-serif; color:#333;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f6f9; padding:24px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:10px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.08);">
                    <tr>
                        <td style="background:linear-gradient(135deg,#0d6efd,#0a58ca); padding:24px 32px; color:#ffffff;">
                            <h1 style="margin:0; font-size:22px; font-weight:700;">Kelasonline</h1>
                            <p style="margin:6px 0 0; font-size:14px; opacity:0.9;">Sertifikat Kelas Anda Telah Diterbitkan</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 16px; font-size:16px;">Halo <strong><?= html_escape($student_name) ?></strong>,</p>
                            <p style="margin:0 0 20px; font-size:15px; line-height:1.6;">
                                Selamat! Sertifikat untuk kelas <strong><?= html_escape($class_name) ?></strong> telah diterbitkan.
                                Silakan lihat dan unduh sertifikat Anda melalui tombol di bawah ini.
                            </p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f8f9fa; border-radius:8px; margin-bottom:24px;">
                                <tr>
                                    <td style="padding:20px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="padding:6px 0; font-size:14px; color:#6c757d; width:40%;">Nama Siswa</td>
                                                <td style="padding:6px 0; font-size:14px; font-weight:600;"><?= html_escape($student_name) ?></td>
                                            </tr>
                                            <tr>
                                                <td style="padding:6px 0; font-size:14px; color:#6c757d;">Kelas</td>
                                                <td style="padding:6px 0; font-size:14px; font-weight:600;"><?= html_escape($class_name) ?></td>
                                            </tr>
                                            <tr>
                                                <td style="padding:6px 0; font-size:14px; color:#6c757d;">Nilai</td>
                                                <td style="padding:6px 0; font-size:14px; font-weight:600;"><?= html_escape($score) ?>/100</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:6px 0; font-size:14px; color:#6c757d;">Nomor Sertifikat</td>
                                                <td style="padding:6px 0; font-size:14px; font-weight:600;"><?= html_escape($certificate_code) ?></td>
                                            </tr>
                                            <tr>
                                                <td style="padding:6px 0; font-size:14px; color:#6c757d;">Tanggal</td>
                                                <td style="padding:6px 0; font-size:14px; font-weight:600;"><?= html_escape($date) ?></td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <p style="text-align:center; margin:0 0 16px;">
                                <a href="<?= $link ?>" style="display:inline-block; padding:14px 28px; background-color:#0d6efd; color:#ffffff; text-decoration:none; border-radius:6px; font-size:16px; font-weight:600;">
                                    Lihat Sertifikat
                                </a>
                            </p>
                            <p style="margin:0 0 8px; font-size:13px; color:#6c757d; text-align:center;">
                                Atau buka link berikut:
                            </p>
                            <p style="margin:0 0 24px; font-size:13px; word-break:break-all; text-align:center;">
                                <a href="<?= $link ?>" style="color:#0d6efd;"><?= $link ?></a>
                            </p>

                            <p style="margin:0; font-size:13px; color:#6c757d; line-height:1.6;">
                                Jika Anda tidak merasa menerima email ini, silakan abaikan.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color:#f8f9fa; padding:16px 32px; text-align:center; font-size:12px; color:#9aa0a6;">
                            &copy; <?= date('Y') ?> Kelasonline. Semua hak dilindungi.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
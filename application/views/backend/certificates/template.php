<!DOCTYPE html>
<html>
<head>
    <style>
        body { margin: 0; padding: 0; font-family: 'Arial', sans-serif; }
        .page { width: 297mm; height: 210mm; padding: 20mm; border: 5px solid #333; margin: auto; text-align: center; background: #fff; }
        h1 { font-size: 50px; margin-top: 50px; }
        .content { margin-top: 30px; font-size: 20px; }
    </style>
</head>
<body>
    <div class="page" style="<?= $template ? 'background-image:url('.base_url('application/uploads/certificates/'.$template).'); background-size:contain;' : '' ?>">
        <h1>SERTIFIKAT KELULUSAN</h1>
        <div class="content">
            <p>Diberikan kepada:</p>
            <h2><?= $student_name ?></h2>
            <p>Atas keberhasilan menyelesaikan kelas:</p>
            <h3><?= $class_name ?></h3>
            <p>Dengan nilai: <strong><?= $score ?></strong></p>
        </div>
        <button onclick="window.print()" class="no-print">Cetak Sertifikat</button>
    </div>
</body>
</html>

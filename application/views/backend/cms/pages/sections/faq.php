<div class="form-group mb-2">
    <label>Subtitle (Kecil)</label>
    <input type="text" name="content[subtitle]" value="<?= $content['subtitle'] ?? 'FaQ' ?>" class="form-control form-control-sm">
</div>
<div class="form-group mb-2">
    <label>Judul Utama</label>
    <input type="text" name="content[title]" value="<?= $content['title'] ?? 'Yang Sering Ditanyakan' ?>" class="form-control form-control-sm">
</div>

<hr>
<h6>FAQ Items</h6>
<?php 
$defaults = [
    1 => [
        'q' => 'Apa itu Aksara Edu?',
        'a' => 'Aksara Edu adalah platform online course yang menyediakan berbagai kelas berkualitas untuk membantu kamu meningkatkan skill dan pengetahuan di berbagai bidang. Dengan bimbingan tentor ahli, materi yang up-to-date, serta akses belajar yang fleksibel dan dapat diakses kapan saja, Aksara Edu siap mendukung pengembangan karirmu secara optimal.'
    ],
    2 => [
        'q' => 'Bagaimana cara belajar di Aksara edu',
        'a' => "Berikut langkah-langkah belajar di Aksara Edu:\n1. Daftar: Buat akun baru.\n2. Login: Masuk ke akun Anda.\n3. Pilih Kelas: Jelajahi kelas.\n4. Pembayaran: Lakukan pembayaran.\n5. Mulai Belajar: Akses materi."
    ],
    3 => [
        'q' => 'Bagaimana jika terjadi kendala saat proses registrasi atau mengakses kelas?',
        'a' => 'Jika terjadi kendala anda dapat menghubungi admin melalui kontak whatsApp berikut Hubungi tim'
    ]
];
?>

<?php for($i=1; $i<=3; $i++): ?>
<div class="border p-2 mb-2 rounded bg-light">
    <div class="form-group mb-1">
        <label>Pertanyaan <?= $i ?></label>
        <input type="text" name="content[faq_<?= $i ?>_q]" value="<?= $content['faq_'.$i.'_q'] ?? $defaults[$i]['q'] ?>" class="form-control form-control-sm">
    </div>
    <div class="form-group mb-1">
        <label>Jawaban <?= $i ?></label>
        <textarea name="content[faq_<?= $i ?>_a]" class="form-control form-control-sm" rows="3"><?= $content['faq_'.$i.'_a'] ?? $defaults[$i]['a'] ?></textarea>
    </div>
</div>
<?php endfor; ?>

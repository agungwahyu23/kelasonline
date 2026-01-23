<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 md:p-12 rounded-lg shadow-xl text-center max-w-md w-full mx-4">

        <div class="mb-6">
           <img src="<?= base_url('assets/tambahan/qris.jpeg') ?>" style="height: 200px; width:auto;" class="mx-auto block" alt="" srcset="">
        </div>
        <p class="text-gray-600 mb-8 text-lg">Lakukan pembayaran menggunakan qris diatas dan konfirmasi melalui tombol dibawah ini</p>

        <?php
            $classText = implode(', ', array_column($class, 'title'));
            $pesan = urlencode("Saya sudah melakukan pembayaran kelas (".$classText.") atas nama ".$user['name']." dengan kode transaksi ".$transaction->code."");
        ?>
        <a href="https://wa.me/6287754314117?text=<?= $pesan ?>" target="_blank"
            class="inline-block bg-blue-600 text-white font-semibold py-3 px-6 rounded-full hover:bg-blue-700 transition duration-300 ease-in-out shadow-lg">
            Konfirmasi
        </a>

        <a href="<?= site_url('/') ?>"
            class="inline-block bg-blue-600 text-white font-semibold py-3 px-6 rounded-full hover:bg-blue-700 transition duration-300 ease-in-out shadow-lg">
            Kembali
        </a>
    </div>
</body>

</html>

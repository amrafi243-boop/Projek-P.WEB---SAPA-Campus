<?php
$pageTitle = 'Alur Pengaduan';
$activePage = 'alur';
$basePath = '../';
?>
<!DOCTYPE html>
<html lang="id">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>
   <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?> | SAPA Campus
  </title>
  <link href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8'); ?>assets/css/style.css" rel="stylesheet"/>
 </head>
 <body>
  <main class="page">
   <?php require __DIR__ . '/../includes/header.php'; ?>
   <section class="content">
    <span class="eyebrow">
     Panduan Pengguna
    </span>
    <h2>
     Alur Pengaduan
    </h2>
    <p class="sub">
     Empat langkah sederhana untuk mengirim dan memantau laporan Anda.
    </p>
    <div class="steps">
     <div class="step">
      <div class="num">
       1
      </div>
      <h3>
       Daftar / Login
      </h3>
      <p>
       Buat akun mahasiswa atau masuk ke akun yang sudah dimiliki.
      </p>
     </div>
     <div class="step">
      <div class="num">
       2
      </div>
      <h3>
       Buat Laporan
      </h3>
      <p>
       Pilih pengaduan atau aspirasi, kategori, judul, dan isi laporan.
      </p>
     </div>
     <div class="step">
      <div class="num">
       3
      </div>
      <h3>
       Pemeriksaan Admin
      </h3>
      <p>
       Admin memeriksa laporan dan memperbarui statusnya.
      </p>
     </div>
     <div class="step">
      <div class="num">
       4
      </div>
      <h3>
       Pantau Hasil
      </h3>
      <p>
       Lihat status laporan dan baca tanggapan dari admin.
      </p>
     </div>
    </div>
   </section>
   <section class="band">
    <div>
     <h2>
      Siap menyampaikan aspirasi?
     </h2>
     <p>
      Mulai dari akun mahasiswa Anda.
     </p>
    </div>
    <a class="btn">
     Login Mahasiswa
    </a>
   </section>
   <?php require __DIR__ . '/../includes/footer.php'; ?>
  </main>
 </body>
</html>

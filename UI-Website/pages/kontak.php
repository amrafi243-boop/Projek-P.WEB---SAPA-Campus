<?php
$pageTitle = 'Informasi dan Kontak';
$activePage = 'kontak';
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
     Hubungi Kami
    </span>
    <h2>
     Informasi dan Kontak
    </h2>
    <p class="sub">
     Informasi mengenai platform simulasi SAPA Campus dan referensi lokasi kampus.
    </p>
    <div class="contact">
     <div class="contactbox">
      <h3 style="color:var(--navy);margin-top:0">
       SAPA Campus
      </h3>
      <p style="color:var(--muted)">
       Sistem Aspirasi dan Pengaduan Akademik merupakan simulasi layanan untuk keperluan demonstrasi proyek akhir PPWeb.
      </p>
      <div class="contactrow">
       <b>
        ✉ Email
       </b>
       <span class="small">
        Kontak simulasi — akan ditentukan saat implementasi
       </span>
      </div>
      <div class="contactrow">
       <b>
        ☎ Telepon
       </b>
       <span class="small">
        Kontak simulasi — tidak menggunakan nomor resmi UNP
       </span>
      </div>
      <div class="contactrow">
       <b>
        ⌖ Referensi lokasi
       </b>
       <span class="small">
        Kawasan Universitas Negeri Padang, Air Tawar, Padang
       </span>
      </div>
     </div>
     <img alt="Suasana ruang kerja digital Perpustakaan Universitas Negeri Padang" class="photo" src="https://unp.ac.id/nfs-assets/article/800/9f26a1604fb99069e19f163bdfc6250a.jpg" style="height:330px"/>
    </div>
   </section>
   <?php require __DIR__ . '/../includes/footer.php'; ?>
  </main>
 </body>
</html>

<?php
$pageTitle = 'Kategori Laporan';
$activePage = 'kategori';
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
     Ruang Lingkup Laporan
    </span>
    <h2>
     Kategori Laporan
    </h2>
    <p class="sub">
     Pilih kategori yang paling sesuai dengan hal yang ingin Anda sampaikan. Kategori dikelola oleh admin.
    </p>
    <div class="category">
     <div class="cat">
      <div class="ico">
       📚
      </div>
      <h3>
       Pelayanan Akademik
      </h3>
      <p class="small">
       Informasi akademik dan layanan administrasi.
      </p>
     </div>
     <div class="cat">
      <div class="ico">
       🎓
      </div>
      <h3>
       Dosen &amp; Pembelajaran
      </h3>
      <p class="small">
       Proses pembelajaran dan kegiatan perkuliahan.
      </p>
     </div>
     <div class="cat">
      <div class="ico">
       🏢
      </div>
      <h3>
       Fasilitas Kampus
      </h3>
      <p class="small">
       Ruang kelas dan fasilitas penunjang.
      </p>
     </div>
     <div class="cat">
      <div class="ico">
       👥
      </div>
      <h3>
       Kemahasiswaan
      </h3>
      <p class="small">
       Layanan dan kegiatan kemahasiswaan.
      </p>
     </div>
     <div class="cat">
      <div class="ico">
       🛠
      </div>
      <h3>
       Sarana &amp; Prasarana
      </h3>
      <p class="small">
       Peralatan dan infrastruktur kampus.
      </p>
     </div>
     <div class="cat">
      <div class="ico">
       🌿
      </div>
      <h3>
       Lingkungan Kampus
      </h3>
      <p class="small">
       Kebersihan, kenyamanan, dan lingkungan.
      </p>
     </div>
    </div>
    <div class="pills">
     <span class="pill">
      Jenis: Pengaduan
     </span>
     <span class="pill">
      Jenis: Aspirasi
     </span>
    </div>
   </section>
   <?php require __DIR__ . '/../includes/footer.php'; ?>
  </main>
 </body>
</html>

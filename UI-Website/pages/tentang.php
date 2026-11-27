<?php
$pageTitle = 'Tentang Kami';
$activePage = 'tentang';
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
  <main class="page about-page">
   <?php require __DIR__ . '/../includes/header.php'; ?>
   <section class="about-hero">
    <span class="about-kicker">
     Cerita di balik SAPA Campus
    </span>
    <h2>
     Ruang untuk didengar.
     <br/>
     Langkah untuk perubahan.
    </h2>
    <p>
     Kami percaya lingkungan kampus yang lebih baik berawal dari komunikasi yang terbuka. SAPA Campus hadir sebagai media simulasi agar mahasiswa dapat menyampaikan pengaduan dan aspirasi secara lebih terarah.
    </p>
    <div class="about-quote">
     “Setiap masukan adalah kesempatan untuk memahami kebutuhan kampus dengan lebih baik.”
    </div>
   </section>
   <div class="about-photo-wrap">
    <img alt="Mahasiswa Universitas Negeri Padang di depan Gedung Rektorat" class="about-photo" src="https://static.promediateknologi.id/crop/0x0%3A0x0/0x0/webp/photo/p2/108/2026/04/21/UNP-Padang-UKT-2546733752.jpg"/>
    <p class="about-caption">
     Foto kegiatan kampus Universitas Negeri Padang sebagai referensi visual. Penggunaan foto mengikuti ketentuan pemiliknya.
    </p>
   </div>
   <section class="about-story">
    <div>
     <span class="story-label">
      Mengapa kami hadir
     </span>
     <h3>
      Mendekatkan suara mahasiswa dengan pengelolaan laporan.
     </h3>
    </div>
    <div>
     <p>
      SAPA Campus merupakan website simulasi untuk proyek akhir Pemrograman Web. Sistem ini menggambarkan proses penyampaian pengaduan dan aspirasi mahasiswa yang berkaitan dengan dosen, pelayanan akademik, fasilitas, serta lingkungan kampus. Melalui alur yang sederhana, mahasiswa dapat mengirim laporan, melihat statusnya, dan membaca tanggapan admin.
     </p>
    </div>
   </section>
   <section class="about-values">
    <div class="about-values-head">
     <h3>
      Prinsip yang kami bawa
     </h3>
     <p>
      Dirancang agar proses penyampaian masukan terasa jelas, tertata, dan mudah diikuti.
     </p>
    </div>
    <div class="value-grid">
     <div class="value-card">
      <span class="value-no">
       01 / TERBUKA
      </span>
      <h4>
       Memberi ruang untuk suara
      </h4>
      <p>
       Mahasiswa dapat menyampaikan pengaduan maupun ide perbaikan melalui satu platform.
      </p>
     </div>
     <div class="value-card">
      <span class="value-no">
       02 / TERARAH
      </span>
      <h4>
       Informasi lebih terstruktur
      </h4>
      <p>
       Laporan disusun berdasarkan jenis dan kategori agar mudah diperiksa.
      </p>
     </div>
     <div class="value-card">
      <span class="value-no">
       03 / TERPANTAU
      </span>
      <h4>
       Perkembangan dapat dilihat
      </h4>
      <p>
       Mahasiswa dapat memantau status laporan dan membaca tanggapan admin.
      </p>
     </div>
    </div>
   </section>
   <section class="band">
    <div>
     <h2>
      Mulai dari satu suara.
     </h2>
     <p>
      Sampaikan pengaduan atau aspirasi Anda melalui SAPA Campus.
     </p>
    </div>
    <a class="btn" href="#beranda">
     Jelajahi SAPA Campus
    </a>
   </section>
   <?php require __DIR__ . '/../includes/footer.php'; ?>
  </main>
 </body>
</html>

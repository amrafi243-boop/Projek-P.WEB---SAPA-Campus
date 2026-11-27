<?php
$pageTitle = 'FAQ';
$activePage = 'faq';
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
     Pusat Bantuan
    </span>
    <h2>
     Pertanyaan yang Sering Diajukan
    </h2>
    <p class="sub">
     Temukan jawaban singkat mengenai penggunaan SAPA Campus.
    </p>
    <div class="faq">
     <div class="q">
      Bagaimana cara membuat pengaduan?
      <span>
       ＋
      </span>
     </div>
     <div class="q">
      Apakah saya harus memiliki akun?
      <span>
       ＋
      </span>
     </div>
     <div class="q">
      Bagaimana cara melacak status laporan?
      <span>
       ＋
      </span>
     </div>
     <div class="q">
      Apa perbedaan pengaduan dan aspirasi?
      <span>
       ＋
      </span>
     </div>
     <div class="q">
      Siapa yang dapat melihat laporan saya?
      <span>
       ＋
      </span>
     </div>
    </div>
   </section>
   <?php require __DIR__ . '/../includes/footer.php'; ?>
  </main>
 </body>
</html>

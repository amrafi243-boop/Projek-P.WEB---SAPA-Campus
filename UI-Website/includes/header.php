<?php require_once __DIR__ . '/koneksi.php'; $u = user(); $P = BASE_URL . '/pages/'; ?>
<!DOCTYPE html>
<html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'SAPA Campus') ?> - SAPA Campus</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head><body>
<nav class="nav"><div class="wrap nav-in">
  <a class="brand" href="<?= BASE_URL ?>/index.php">SAPA Campus</a>
  <div class="links">
    <?php if ($u): ?>
      <a href="<?= $P ?>dashboard.php">Dashboard</a>
      <?php if ($u['role'] === 'mahasiswa'): ?><a href="<?= $P ?>pengaduan_baru.php">Buat Pengaduan</a><?php endif; ?>
      <?php if ($u['role'] === 'admin'): ?><a href="<?= $P ?>kategori.php">Kategori</a><?php endif; ?>
      <a href="<?= $P ?>logout.php">Keluar (<?= e($u['nama']) ?>)</a>
    <?php else: ?>
      <a href="<?= $P ?>login.php">Masuk</a><a href="<?= $P ?>register.php">Daftar</a>
    <?php endif; ?>
  </div>
</div></nav>
<main class="wrap">
<?php if ($m = flash()): ?><div class="alert"><?= e($m) ?></div><?php endif; ?>

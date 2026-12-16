<?php
/* Kepala halaman publik. Set $judul sebelum include. */
$judul = $judul ?? cfg('nama');
$aktif = $aktif ?? '';
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?= theme_head() ?>
<title><?= e($judul) ?> · <?= e(cfg('nama')) ?></title>
<meta name="description" content="<?= e(cfg('tagline')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
</head>
<body>
<header class="topbar"><div class="container topbar-in">
  <a class="brand" href="<?= url() ?>"><img class="brand-mark" src="<?= url('assets/img/logo.png') ?>" alt="" width="42" height="42"><?= brand_html() ?></a>
  <nav class="nav" data-nav>
    <a href="<?= url('#layanan') ?>">Layanan</a><a href="<?= url('#cara-kerja') ?>">Cara Kerja</a><a href="<?= url('#faq') ?>">FAQ</a>
    <a href="<?= url('lacak.php') ?>">Lacak Pesanan</a>
    <a class="btn btn-primary btn-sm" href="<?= url('order.php') ?>">Pesan Sekarang</a>
  </nav>
  <?= theme_button() ?>
  <button class="menu-btn" type="button" aria-label="Menu" data-menu>☰</button>
</div></header>

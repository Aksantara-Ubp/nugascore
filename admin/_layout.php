<?php
require_once __DIR__ . '/../includes/bootstrap.php';
function admin_head(string $judul, string $on = ''): void { ?><!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow"><?= theme_head() ?>
<title><?= e($judul) ?> · Admin <?= e(cfg('nama')) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>"></head><body>
<header class="admin-bar"><div class="container topbar-in">
  <a class="brand" href="<?= url('admin/') ?>"><img class="brand-mark" src="<?= url('assets/img/logo.png') ?>" alt="" width="36" height="36" style="width:36px;height:36px">Admin</a>
  <nav class="nav" style="display:flex">
    <a class="<?= $on === 'pesanan' ? 'on' : '' ?>" href="<?= url('admin/') ?>">Pesanan</a>
    <a class="<?= $on === 'layanan' ? 'on' : '' ?>" href="<?= url('admin/layanan.php') ?>">Layanan &amp; Harga</a>
    <a href="<?= url() ?>" target="_blank">Lihat situs ↗</a><a href="<?= url('admin/logout.php') ?>">Keluar</a>
  </nav><?= theme_button() ?></div></header>
<main class="container page"><?= flashes() ?><?php }
function admin_foot(): void { echo '</main><script src="' . asset('assets/js/app.js') . '"></script></body></html>'; }

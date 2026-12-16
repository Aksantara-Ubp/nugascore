<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!empty($_SESSION['admin'])) redirect('admin/');
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $u = (string)($_POST['u'] ?? ''); $pw = (string)($_POST['p'] ?? '');
    if (hash_equals(cfg('admin_user'), $u) && hash_equals(cfg('admin_pass'), $pw)) {
        session_regenerate_id(true); $_SESSION['admin'] = true; redirect('admin/');
    }
    sleep(1); $err = 'Username atau password salah.';
}
?><!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex"><?= theme_head() ?>
<title>Masuk Admin · <?= e(cfg('nama')) ?></title><link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>"></head><body>
<main class="login-box container"><div class="card stack"><img src="<?= url('assets/img/logo.png') ?>" alt="<?= e(cfg('nama')) ?>" width="72" height="72" style="width:72px;height:72px;border-radius:50%"><h1 style="font-size:1.6rem;margin:0">Masuk admin</h1>
<?php if ($err): ?><div class="alert a-err"><?= e($err) ?></div><?php endif; ?>
<?php if (cfg('admin_pass') === 'ganti-password-ini'): ?><div class="alert a-warn">Password masih bawaan. Ganti di <code>config.php</code> sebelum situs online.</div><?php endif; ?>
<form method="post" class="stack"><?= csrf_field() ?>
<div class="field"><label for="u">Username</label><input id="u" name="u" autocomplete="username" required autofocus></div>
<div class="field"><label for="p">Password</label><input id="p" name="p" type="password" autocomplete="current-password" required></div>
<button class="btn btn-primary btn-block" type="submit">Masuk</button></form></div></main></body></html>

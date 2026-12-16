<?php
require __DIR__ . '/_layout.php'; admin_wajib();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $d = [trim($_POST['nama'] ?? ''), trim($_POST['ikon'] ?? '') ?: '📄', trim($_POST['deskripsi'] ?? ''), max(0, (int)($_POST['harga'] ?? 0)),
          trim($_POST['satuan'] ?? '') ?: 'tugas', trim($_POST['estimasi'] ?? ''), (int)($_POST['urut'] ?? 0), !empty($_POST['aktif']) ? 1 : 0];
    if ($d[0] === '') flash('Nama layanan wajib diisi.', 'err');
    elseif (!empty($_POST['id'])) { db()->prepare('UPDATE layanan SET nama=?, ikon=?, deskripsi=?, harga=?, satuan=?, estimasi=?, urut=?, aktif=? WHERE id=?')->execute([...$d, (int)$_POST['id']]); flash('Layanan diperbarui.'); }
    else { db()->prepare('INSERT INTO layanan (nama, ikon, deskripsi, harga, satuan, estimasi, urut, aktif) VALUES (?,?,?,?,?,?,?,?)')->execute($d); flash('Layanan ditambahkan.'); }
    redirect('admin/layanan.php');
}
$rows = db()->query('SELECT * FROM layanan ORDER BY urut, id')->fetchAll();
admin_head('Layanan & Harga', 'layanan');
function form_layanan(array $r, string $tombol): void { ?>
<form method="post" class="card stack"><?= csrf_field() ?><?php if (!empty($r['id'])): ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><?php endif; ?>
  <div class="row2"><div class="field"><label>Nama layanan</label><input name="nama" value="<?= e($r['nama'] ?? '') ?>" required></div>
    <div class="field"><label>Ikon (emoji)</label><input name="ikon" value="<?= e($r['ikon'] ?? '📄') ?>" maxlength="4"></div></div>
  <div class="field"><label>Deskripsi</label><textarea name="deskripsi" style="min-height:70px"><?= e($r['deskripsi'] ?? '') ?></textarea></div>
  <div class="row2"><div class="field"><label>Harga dasar (Rp, 0 = sesuai kesepakatan)</label><input name="harga" type="number" min="0" step="1000" value="<?= (int)($r['harga'] ?? 0) ?>"></div>
    <div class="field"><label>Satuan (halaman, slide, tugas…)</label><input name="satuan" value="<?= e($r['satuan'] ?? 'tugas') ?>"></div></div>
  <div class="row2"><div class="field"><label>Estimasi waktu</label><input name="estimasi" value="<?= e($r['estimasi'] ?? '') ?>" placeholder="2–4 hari"></div>
    <div class="field"><label>Urutan</label><input name="urut" type="number" value="<?= (int)($r['urut'] ?? 0) ?>"></div></div>
  <label class="check"><input type="checkbox" name="aktif" value="1" <?= ($r['aktif'] ?? 1) ? 'checked' : '' ?>><span>Tampilkan di situs</span></label>
  <button class="btn btn-primary btn-sm" type="submit" style="align-self:flex-start"><?= e($tombol) ?></button></form><?php }
?>
<h1 style="font-size:1.7rem">Layanan &amp; harga</h1><p class="muted">Perubahan langsung tampil di halaman depan dan form order. Layanan yang pernah dipesan tidak dihapus, cukup disembunyikan.</p>
<div class="grid" style="grid-template-columns:repeat(2,1fr);gap:16px">
<?php foreach ($rows as $r) form_layanan($r, 'Simpan'); ?>
</div>
<h2 style="font-size:1.3rem;margin-top:30px">Tambah layanan baru</h2><div style="max-width:560px"><?php form_layanan([], 'Tambah layanan'); ?></div>
<?php admin_foot(); ?>

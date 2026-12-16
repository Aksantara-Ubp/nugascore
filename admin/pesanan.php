<?php
require __DIR__ . '/_layout.php'; admin_wajib();
$id = (int)($_GET['id'] ?? 0);
$sel = 'SELECT p.*, l.nama AS layanan, l.satuan FROM pesanan p JOIN layanan l ON l.id = p.id_layanan WHERE p.id = ?';
$st = db()->prepare($sel); $st->execute([$id]); $p = $st->fetch();
if (!$p) { http_response_code(404); redirect('admin/'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $status = (string)($_POST['status'] ?? ''); if (!isset(STATUS[$status])) $status = $p['status'];
    $hf = trim((string)($_POST['harga_final'] ?? '')); $hf = $hf === '' ? null : max(0, (int)$hf);
    $dibayar = !empty($_POST['dibayar']) ? 1 : 0;
    $cat = trim((string)($_POST['catatan_admin'] ?? ''));
    $lh = trim((string)($_POST['link_hasil'] ?? ''));
    if ($lh !== '' && !preg_match('#^https://\S+$#i', $lh)) { flash('Link hasil harus diawali https://', 'err'); redirect('admin/pesanan.php?id=' . $id); }
    db()->prepare('UPDATE pesanan SET status=?, harga_final=?, dibayar=?, catatan_admin=?, link_hasil=?, diubah=? WHERE id=?')
        ->execute([$status, $hf, $dibayar, $cat ?: null, $lh ?: null, date('Y-m-d H:i:s'), $id]);
    if ($status !== $p['status']) catat($id, $status, 'Status: ' . STATUS[$status][0] . '.');
    if ($hf !== ($p['harga_final'] !== null ? (int)$p['harga_final'] : null) && $hf !== null) catat($id, null, 'Harga final ditetapkan: ' . rupiah($hf) . '.');
    if ($dibayar && !$p['dibayar']) catat($id, null, 'Pembayaran diterima.');
    if ($cat !== (string)$p['catatan_admin'] && $cat !== '') catat($id, null, 'Catatan baru dari admin.');
    flash('Perubahan disimpan.'); redirect('admin/pesanan.php?id=' . $id);
}
$log = db()->query('SELECT * FROM riwayat WHERE id_pesanan = ' . $id . ' ORDER BY id DESC')->fetchAll();
$harga = $p['harga_final'] ?? $p['harga_estimasi'];
$pesanWa = "Halo {$p['nama']}, ini admin " . cfg('nama') . " terkait pesanan {$p['kode']} ({$p['judul']}). Harga: " . rupiah($harga) . ". Cek status: " . ((isset($_SERVER['HTTP_HOST']) ? (($_SERVER['HTTPS'] ?? '') ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] : '') . url('lacak.php'));
admin_head('Pesanan ' . $p['kode'], 'pesanan');
?>
<p><a href="<?= url('admin/') ?>">← Semua pesanan</a></p>
<div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;align-items:center;margin-bottom:18px"><h1 style="font-size:1.7rem;margin:0"><?= e($p['kode']) ?> <?= badge($p['status']) ?></h1>
  <a class="btn btn-wa btn-sm" target="_blank" rel="noopener" href="<?= e(wa_link($p['wa'], $pesanWa)) ?>">Chat klien via WhatsApp</a></div>
<div class="grid" style="grid-template-columns:1.1fr .9fr;gap:18px;align-items:start">
  <div class="stack">
    <div class="card"><h3>Pesanan</h3>
      <dl class="kv"><dt>Judul</dt><dd><b><?= e($p['judul']) ?></b></dd><dt>Layanan</dt><dd><?= e($p['layanan']) ?> · <?= (int)$p['jumlah'] ?> <?= e($p['satuan']) ?></dd>
        <dt>Deadline</dt><dd><?= e(tgl($p['deadline'])) ?></dd><dt>Link materi</dt><dd><?= $p['link_materi'] ? '<a href="' . e($p['link_materi']) . '" target="_blank" rel="noopener noreferrer">' . e($p['link_materi']) . '</a>' : '-' ?></dd>
        <dt>Instruksi</dt><dd><?= nl2br(e($p['instruksi'])) ?></dd></dl></div>
    <div class="card"><h3>Klien</h3>
      <dl class="kv"><dt>Nama</dt><dd><?= e($p['nama']) ?></dd><dt>WhatsApp</dt><dd>+<?= e($p['wa']) ?></dd><dt>Email</dt><dd><?= e($p['email'] ?: '-') ?></dd><dt>Dipesan</dt><dd><?= e(tgl($p['dibuat'])) ?></dd>
        <dt>Bukti bayar</dt><dd><?= $p['bukti_bayar'] ? '<a href="' . e(url('uploads/bukti/' . $p['bukti_bayar'])) . '" target="_blank" rel="noopener">Lihat bukti ↗</a>' : 'Belum ada' ?></dd></dl></div>
    <div class="card"><h3>Riwayat</h3><ul class="log"><?php foreach ($log as $r): ?><li><?= e($r['catatan'] ?: (STATUS[$r['status']][0] ?? '')) ?><time><?= e(tgl($r['waktu'])) ?></time></li><?php endforeach; ?></ul></div>
  </div>
  <form method="post" class="card stack sticky"><?= csrf_field() ?><h3 style="margin:0">Perbarui pesanan</h3>
    <div class="field"><label for="status">Status</label><select id="status" name="status"><?php foreach (STATUS as $k => $v): ?><option value="<?= e($k) ?>" <?= $p['status'] === $k ? 'selected' : '' ?>><?= e($v[0]) ?></option><?php endforeach; ?></select></div>
    <div class="field"><label for="harga_final">Harga final (Rp)</label><input id="harga_final" name="harga_final" type="number" min="0" step="1000" value="<?= e($p['harga_final'] ?? '') ?>" placeholder="Estimasi: <?= e(rupiah($p['harga_estimasi'])) ?>"></div>
    <label class="check"><input type="checkbox" name="dibayar" value="1" <?= $p['dibayar'] ? 'checked' : '' ?>><span>Pembayaran sudah diterima</span></label>
    <div class="field"><label for="catatan_admin">Catatan untuk klien <span class="muted">(tampil di halaman lacak)</span></label><textarea id="catatan_admin" name="catatan_admin" style="min-height:90px"><?= e($p['catatan_admin']) ?></textarea></div>
    <div class="field"><label for="link_hasil">Link hasil <span class="muted">(Google Drive, https://)</span></label><input id="link_hasil" name="link_hasil" type="url" value="<?= e($p['link_hasil']) ?>" placeholder="https://drive.google.com/…"><div class="hint">Tampil ke klien saat status Siap direview / Revisi / Selesai.</div></div>
    <button class="btn btn-primary btn-block" type="submit">Simpan perubahan</button>
  </form>
</div>
<?php admin_foot(); ?>

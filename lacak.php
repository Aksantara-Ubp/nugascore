<?php
require __DIR__ . '/includes/bootstrap.php';
$judul = 'Lacak Pesanan';
$kode = strtoupper(trim((string)($_REQUEST['kode'] ?? '')));
$wa4  = preg_replace('/\D+/', '', (string)($_REQUEST['wa4'] ?? ''));
$p = null; $err = '';

if ($kode !== '') {
    $st = db()->prepare('SELECT p.*, l.nama AS layanan, l.satuan FROM pesanan p JOIN layanan l ON l.id = p.id_layanan WHERE p.kode = ?');
    $st->execute([$kode]); $row = $st->fetch();
    $ok = $row && (!empty($_SESSION['lacak'][$kode]) || ($wa4 !== '' && hash_equals(substr($row['wa'], -4), $wa4)));
    if ($ok) { $p = $row; $_SESSION['lacak'][$kode] = true; }
    else { usleep(400000); $err = 'Kode atau 4 digit terakhir WhatsApp tidak cocok.'; }
}

/* unggah bukti pembayaran */
if ($p && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['bukti'])) {
    csrf_check();
    $f = $_FILES['bukti'];
    if ($f['error'] === UPLOAD_ERR_OK && $f['size'] > 0 && $f['size'] <= 3 * 1024 * 1024) {
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'application/pdf' => 'pdf'][$mime] ?? null;
        if ($ext) {
            $dir = __DIR__ . '/uploads/bukti'; if (!is_dir($dir)) mkdir($dir, 0775, true);
            $nama = $p['kode'] . '-' . bin2hex(random_bytes(5)) . '.' . $ext;
            if (move_uploaded_file($f['tmp_name'], $dir . '/' . $nama)) {
                db()->prepare('UPDATE pesanan SET bukti_bayar = ?, diubah = ? WHERE id = ?')->execute([$nama, date('Y-m-d H:i:s'), $p['id']]);
                catat((int)$p['id'], null, 'Bukti pembayaran diunggah, menunggu verifikasi.');
                flash('Bukti pembayaran terkirim. Kami akan memverifikasinya.');
            } else flash('Gagal menyimpan file.', 'err');
        } else flash('Format file harus JPG, PNG, WEBP, atau PDF.', 'err');
    } else flash('Pilih file bukti (maks. 3 MB).', 'err');
    redirect('lacak.php?kode=' . $p['kode']);
}
if ($p) { $p = db()->query('SELECT p.*, l.nama AS layanan, l.satuan FROM pesanan p JOIN layanan l ON l.id = p.id_layanan WHERE p.id = ' . (int)$p['id'])->fetch(); }
$log = $p ? db()->query('SELECT * FROM riwayat WHERE id_pesanan = ' . (int)$p['id'] . ' ORDER BY id DESC')->fetchAll() : [];
include __DIR__ . '/includes/header.php';
?>
<main class="container page" style="max-width:860px">
<?= flashes() ?>
<?php if (!$p): ?>
  <div class="page-head"><h1 style="font-size:2rem">Lacak pesanan</h1><p>Masukkan kode pesanan dan 4 digit terakhir nomor WhatsApp yang kamu pakai saat memesan.</p></div>
  <?php if ($err): ?><div class="alert a-err" role="alert"><?= e($err) ?></div><?php endif; ?>
  <form method="get" class="card stack" style="max-width:480px">
    <div class="field"><label for="kode">Kode pesanan</label><input id="kode" name="kode" value="<?= e($kode) ?>" placeholder="TGS-XXXXXX" required style="text-transform:uppercase"></div>
    <div class="field"><label for="wa4">4 digit terakhir WhatsApp</label><input id="wa4" name="wa4" inputmode="numeric" maxlength="4" placeholder="1234" required></div>
    <button class="btn btn-primary" type="submit">Cek Status</button>
  </form>
<?php else:
  $s = $p['status']; $info = STATUS[$s]; $harga = $p['harga_final'] ?? $p['harga_estimasi'];
  $idx = array_search($s === 'revisi' ? 'review' : $s, ALUR, true); if ($idx === false) $idx = -1;
  $labels = ['menunggu' => 'Diterima', 'konfirmasi' => 'Dikonfirmasi', 'dikerjakan' => 'Dikerjakan', 'review' => $s === 'revisi' ? 'Revisi' : 'Review', 'selesai' => 'Selesai'];
?>
  <?php if (!empty($_GET['baru'])): ?>
    <div class="alert a-ok"><b>Pesanan berhasil dikirim!</b> Simpan kode di bawah ini. Kami akan menghubungi lewat WhatsApp untuk konfirmasi harga.</div>
  <?php endif; ?>
  <div class="kode-box" style="margin-bottom:18px"><span class="muted small">Kode pesanan</span><b><?= e($p['kode']) ?></b><button class="btn btn-ghost btn-sm" type="button" data-copy="<?= e($p['kode']) ?>" style="margin-left:auto">Salin</button></div>

  <div class="card">
    <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;align-items:center"><h3 style="margin:0"><?= e($p['judul']) ?></h3><?= badge($s) ?></div>
    <p class="muted" style="margin:6px 0 0"><?= e($info[2]) ?></p>
    <?php if ($s === 'batal'): ?><?php else: ?>
    <ol class="timeline"><?php foreach (ALUR as $i => $k): ?><li class="<?= $i <= $idx ? 'done' : '' ?> <?= $i === $idx ? 'now' : '' ?>"><?= e($labels[$k]) ?></li><?php endforeach; ?></ol>
    <?php endif; ?>
    <?php if ($p['catatan_admin']): ?><div class="alert a-warn" style="margin:14px 0 0"><b>Catatan dari kami:</b><br><?= nl2br(e($p['catatan_admin'])) ?></div><?php endif; ?>
    <?php if ($p['link_hasil'] && in_array($s, ['review', 'revisi', 'selesai'], true)): ?>
      <p style="margin:16px 0 0"><a class="btn btn-primary" href="<?= e($p['link_hasil']) ?>" target="_blank" rel="noopener noreferrer">Buka hasil pekerjaan ↗</a></p>
    <?php endif; ?>
  </div>

  <?php if ($s === 'konfirmasi' && !$p['dibayar']): ?>
  <div class="card" style="margin-top:16px">
    <h3>Pembayaran</h3>
    <p>Total yang dibayar: <b style="font-size:1.2rem"><?= $harga ? rupiah($harga) : 'akan dikabari admin' ?></b></p>
    <?php foreach (cfg('rekening', []) as $r): ?><div class="sum-row"><span><b><?= e($r['bank']) ?></b> · <?= e($r['an']) ?></span><b><?= e($r['no']) ?></b></div><?php endforeach; ?>
    <form method="post" enctype="multipart/form-data" class="stack" style="margin-top:16px">
      <?= csrf_field() ?><input type="hidden" name="kode" value="<?= e($p['kode']) ?>">
      <div class="field"><label for="bukti">Unggah bukti transfer</label><input id="bukti" type="file" name="bukti" accept="image/*,application/pdf" required><div class="hint">JPG, PNG, WEBP, atau PDF, maksimal 3 MB.<?= $p['bukti_bayar'] ? ' Bukti sebelumnya sudah terkirim, mengunggah lagi akan menggantikannya.' : '' ?></div></div>
      <button class="btn btn-primary" type="submit">Kirim Bukti</button>
    </form>
  </div>
  <?php elseif ($p['dibayar']): ?><div class="alert a-ok" style="margin-top:16px">✓ Pembayaran sudah kami terima.</div><?php endif; ?>

  <div class="grid" style="grid-template-columns:1fr 1fr;gap:16px;margin-top:16px">
    <div class="card"><h3>Detail pesanan</h3>
      <dl class="kv"><dt>Layanan</dt><dd><?= e($p['layanan']) ?></dd><dt>Jumlah</dt><dd><?= (int)$p['jumlah'] ?> <?= e($p['satuan']) ?></dd>
        <dt>Deadline</dt><dd><?= e(tgl($p['deadline'])) ?></dd><dt><?= $p['harga_final'] !== null ? 'Harga final' : 'Estimasi harga' ?></dt><dd><b><?= $harga ? rupiah($harga) : 'Dikonfirmasi admin' ?></b></dd>
        <dt>Dipesan</dt><dd><?= e(tgl($p['dibuat'])) ?></dd></dl>
      <p style="margin:16px 0 0"><a class="btn btn-wa btn-sm" href="<?= e(wa_link(cfg('wa'), 'Halo, saya mau tanya pesanan ' . $p['kode'])) ?>" rel="noopener">Tanya via WhatsApp</a></p></div>
    <div class="card"><h3>Riwayat</h3><ul class="log"><?php foreach ($log as $r): ?><li><?= e($r['catatan'] ?: (STATUS[$r['status']][0] ?? '')) ?><time><?= e(tgl($r['waktu'])) ?></time></li><?php endforeach; ?></ul></div>
  </div>
<?php endif; ?>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>

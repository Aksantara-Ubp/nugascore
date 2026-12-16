<?php
require __DIR__ . '/includes/bootstrap.php';
$judul = 'Buat Pesanan';
$layanan = db()->query('SELECT * FROM layanan WHERE aktif = 1 ORDER BY urut, id')->fetchAll();
$byId = array_column($layanan, null, 'id');
$err = []; $old = [
    'id_layanan' => (int)($_GET['layanan'] ?? 0), 'jumlah' => 1, 'judul' => '', 'instruksi' => '', 'deadline' => '',
    'link_materi' => '', 'nama' => '', 'wa' => '', 'email' => '', 'setuju' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($old as $k => $_) $old[$k] = trim((string)($_POST[$k] ?? ''));
    $old['id_layanan'] = (int)$old['id_layanan'];

    if (!empty($_POST['website'])) { redirect(''); }                                   // honeypot
    if (time() - ($_SESSION['last_order'] ?? 0) < 15) $err[] = 'Tunggu beberapa detik sebelum mengirim lagi.';

    $l = $byId[$old['id_layanan']] ?? null;
    if (!$l) $err[] = 'Pilih jenis layanan.';
    $jumlah = (int)$old['jumlah']; if ($jumlah < 1 || $jumlah > 500) $err[] = 'Jumlah harus antara 1 dan 500.';
    if (mb_strlen($old['judul']) < 3 || mb_strlen($old['judul']) > 150) $err[] = 'Judul / topik tugas 3–150 karakter.';
    if (mb_strlen($old['instruksi']) < 10 || mb_strlen($old['instruksi']) > 4000) $err[] = 'Instruksi minimal 10 karakter (maks. 4000).';
    $dl = DateTime::createFromFormat('Y-m-d\TH:i', $old['deadline']);
    if (!$dl) $err[] = 'Isi deadline dengan benar.'; elseif ($dl->getTimestamp() < time() + 3600) $err[] = 'Deadline minimal 1 jam dari sekarang.';
    if ($old['link_materi'] !== '' && !preg_match('#^https://\S+$#i', $old['link_materi'])) $err[] = 'Link materi harus diawali https://';
    if (mb_strlen($old['nama']) < 2 || mb_strlen($old['nama']) > 80) $err[] = 'Isi nama (2–80 karakter).';
    $wa = norm_wa($old['wa']); if (strlen($wa) < 10 || strlen($wa) > 15) $err[] = 'Nomor WhatsApp tidak valid.';
    if ($old['email'] !== '' && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $err[] = 'Format email tidak valid.';
    if ($old['setuju'] !== '1') $err[] = 'Centang persetujuan ketentuan layanan.';

    if (!$err) {
        $est = $l['harga'] * $jumlah; $now = date('Y-m-d H:i:s');
        for ($try = 0; $try < 5; $try++) {
            try {
                $kode = kode_baru();
                db()->prepare('INSERT INTO pesanan (kode,id_layanan,nama,wa,email,judul,instruksi,jumlah,deadline,link_materi,harga_estimasi,dibuat,diubah)
                               VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)')
                    ->execute([$kode, $l['id'], $old['nama'], $wa, $old['email'] ?: null, $old['judul'], $old['instruksi'], $jumlah,
                               $dl->format('Y-m-d H:i'), $old['link_materi'] ?: null, $est, $now, $now]);
                break;
            } catch (PDOException $ex) { if ($try === 4) throw $ex; }
        }
        catat((int)db()->lastInsertId(), 'menunggu', 'Pesanan diterima.');
        $_SESSION['last_order'] = time(); $_SESSION['lacak'][$kode] = true;
        redirect('lacak.php?kode=' . $kode . '&baru=1');
    }
}
include __DIR__ . '/includes/header.php';
?>
<main class="container page">
  <div class="page-head"><h1 style="font-size:2rem">Buat pesanan</h1><p>Semakin jelas instruksinya, semakin cepat dan tepat hasilnya. Belum ada pembayaran di tahap ini.</p></div>
  <?php if ($err): ?><div class="alert a-err" role="alert"><b>Periksa lagi isian kamu:</b><ul><?php foreach ($err as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  <form method="post" class="form-grid" novalidate>
    <?= csrf_field() ?>
    <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
    <div class="stack">
      <div class="card stack">
        <h3 style="margin:0">1. Detail tugas</h3>
        <div class="row2">
          <div class="field"><label for="id_layanan">Jenis layanan</label>
            <select id="id_layanan" name="id_layanan" required>
              <option value="">— pilih layanan —</option>
              <?php foreach ($layanan as $l): ?><option value="<?= (int)$l['id'] ?>" data-harga="<?= (int)$l['harga'] ?>" data-satuan="<?= e($l['satuan']) ?>" data-estimasi="<?= e($l['estimasi']) ?>" data-nama="<?= e($l['nama']) ?>" <?= $old['id_layanan'] === (int)$l['id'] ? 'selected' : '' ?>><?= e($l['nama']) ?></option><?php endforeach; ?>
            </select></div>
          <div class="field"><label for="jumlah" id="lbl-jumlah">Jumlah</label><input id="jumlah" name="jumlah" type="number" min="1" max="500" value="<?= e($old['jumlah']) ?>" required></div>
        </div>
        <div class="field"><label for="judul">Judul / topik tugas</label><input id="judul" name="judul" maxlength="150" value="<?= e($old['judul']) ?>" placeholder="Mis. Dampak inflasi terhadap daya beli" required></div>
        <div class="field"><label for="instruksi">Instruksi lengkap</label><textarea id="instruksi" name="instruksi" maxlength="4000" required placeholder="Format (APA/IEEE), jumlah referensi, bahasa, ketentuan dosen/guru, dll."><?= e($old['instruksi']) ?></textarea></div>
        <div class="row2">
          <div class="field"><label for="deadline">Deadline</label><input id="deadline" name="deadline" type="datetime-local" value="<?= e($old['deadline']) ?>" min="<?= date('Y-m-d\TH:i', time() + 3600) ?>" required></div>
          <div class="field"><label for="link_materi">Link materi <span class="muted">(opsional)</span></label><input id="link_materi" name="link_materi" type="url" value="<?= e($old['link_materi']) ?>" placeholder="https://drive.google.com/…"><div class="hint">Taruh file panduan/soal di Google Drive lalu tempel linknya.</div></div>
        </div>
      </div>
      <div class="card stack">
        <h3 style="margin:0">2. Kontak kamu</h3>
        <div class="row2">
          <div class="field"><label for="nama">Nama</label><input id="nama" name="nama" maxlength="80" value="<?= e($old['nama']) ?>" required autocomplete="name"></div>
          <div class="field"><label for="wa">Nomor WhatsApp</label><input id="wa" name="wa" type="tel" value="<?= e($old['wa']) ?>" placeholder="0812xxxxxxx" required autocomplete="tel"><div class="hint">4 digit terakhir dipakai untuk membuka halaman lacak.</div></div>
        </div>
        <div class="field"><label for="email">Email <span class="muted">(opsional)</span></label><input id="email" name="email" type="email" value="<?= e($old['email']) ?>" autocomplete="email"></div>
        <label class="check"><input type="checkbox" name="setuju" value="1" <?= $old['setuju'] === '1' ? 'checked' : '' ?>><span>Saya sudah membaca FAQ dan memahami bahwa harga final dikonfirmasi setelah pesanan dicek. Penggunaan hasil pekerjaan menjadi tanggung jawab saya.</span></label>
      </div>
    </div>
    <aside class="card sticky">
      <h3>Ringkasan</h3>
      <div class="sum-row"><span class="muted">Layanan</span><b id="est-nama">—</b></div>
      <div class="sum-row"><span class="muted">Jumlah</span><b id="est-qty">—</b></div>
      <div class="sum-row"><span class="muted">Estimasi waktu</span><b id="est-waktu">—</b></div>
      <div style="padding:16px 0 6px"><span class="muted small">Estimasi harga</span><div class="sum-total" id="est-total">—</div><span class="hint small muted">Per <span id="est-satuan">…</span>. Harga final dikonfirmasi admin.</span></div>
      <button class="btn btn-primary btn-block" type="submit">Kirim Pesanan</button>
    </aside>
  </form>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>

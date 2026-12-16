<?php
require __DIR__ . '/includes/bootstrap.php';
$judul = 'Jasa Bantu Tugas';
$layanan = db()->query('SELECT * FROM layanan WHERE aktif = 1 ORDER BY urut, id')->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="cubes" aria-hidden="true">
    <div class="cube" style="--s:64px;left:43%;bottom:5%;--t:20s"><i></i><i></i><i></i><i></i><i></i><i></i></div>
    <div class="cube" style="--s:42px;left:47%;top:10%;--t:15s"><i></i><i></i><i></i><i></i><i></i><i></i></div>
    <div class="cube" style="--s:88px;right:-1%;bottom:2%;--t:26s"><i></i><i></i><i></i><i></i><i></i><i></i></div>
  </div>
<div class="container hero-grid">
  <div>
    <span class="eyebrow">● Terima pesanan setiap hari</span>
    <h1>Tugas menumpuk? Serahkan ke yang paham.</h1>
    <p class="lead">Makalah, laporan, coding, olah data, sampai presentasi. Isi form, dapatkan konfirmasi harga, lalu pantau progres pesananmu kapan saja.</p>
    <div class="hero-cta">
      <a class="btn btn-primary" href="<?= url('order.php') ?>">Pesan Sekarang →</a>
      <a class="btn btn-ghost" href="<?= url('lacak.php') ?>">Lacak Pesanan</a>
    </div>
    <ul class="ticks"><li>Status bisa dilacak online</li><li>Revisi sesuai kesepakatan</li><li>Data pesanan dirahasiakan</li></ul>
  </div>
  <div class="scene3d" aria-hidden="true">
    <div class="stack3d" data-stack>
      <div class="plate"></div>
      <div class="trackcard">
        <div class="row"><span class="muted small">Contoh tampilan pelacakan</span><span class="badge b-brand">Sedang dikerjakan</span></div>
        <div class="row"><code>TGS-7K2M9Q</code><span class="small muted">Deadline 3 hari lagi</span></div>
        <b>Makalah Ekonomi Makro · 12 halaman</b>
        <ol class="timeline" style="margin-top:22px">
          <li class="done">Diterima</li><li class="done">Dikonfirmasi</li><li class="done now">Dikerjakan</li><li>Review</li><li>Selesai</li>
        </ol>
      </div>
      <div class="doc"><div class="doc-top"><span class="doc-ic">📄</span><div><b>Makalah_Final.docx</b><span>12 halaman · siap review</span></div></div><i class="bar"><u></u></i></div>
      <div class="pill">✓ Pembayaran diterima</div>
      <div class="tile t1">📝</div><div class="tile t2">💻</div><div class="tile t3">📊</div><div class="tile t4">🎞️</div>
    </div>
  </div>
</div></section>

<section class="sec" id="layanan"><div class="container">
  <div class="sec-head"><h2>Layanan</h2><p>Pilih jenis tugasnya. Harga di bawah adalah harga mulai dari, dan total pastinya kami konfirmasi setelah melihat detail pesananmu.</p></div>
  <div class="grid g3">
    <?php foreach ($layanan as $l): ?>
    <article class="card svc">
      <div class="ic"><?= e($l['ikon']) ?></div>
      <h3><?= e($l['nama']) ?></h3>
      <p><?= e($l['deskripsi']) ?></p>
      <div class="meta"><span class="price"><?= e(satuan_harga($l)) ?></span><span class="chip">⏱ <?= e($l['estimasi']) ?></span></div>
      <a class="btn btn-ghost btn-sm" href="<?= url('order.php?layanan=' . (int)$l['id']) ?>">Pesan layanan ini</a>
    </article>
    <?php endforeach; ?>
  </div>
</div></section>

<section class="sec alt" id="cara-kerja"><div class="container">
  <div class="sec-head"><h2>Cara kerja</h2><p>Empat langkah, tanpa ribet.</p></div>
  <div class="grid g4">
    <div class="step"><div class="n">1</div><h3>Isi form pesanan</h3><p>Ceritakan tugasnya, jumlah, dan deadline. Estimasi harga langsung terlihat.</p></div>
    <div class="step"><div class="n">2</div><h3>Konfirmasi &amp; bayar</h3><p>Kami cek detailnya dan kabari harga final. Pengerjaan dimulai setelah pembayaran.</p></div>
    <div class="step"><div class="n">3</div><h3>Pantau progres</h3><p>Buka halaman Lacak Pesanan kapan saja dengan kode pesananmu.</p></div>
    <div class="step"><div class="n">4</div><h3>Terima &amp; revisi</h3><p>Cek hasilnya. Kalau ada yang kurang sesuai instruksi, kami revisi.</p></div>
  </div>
</div></section>

<section class="sec"><div class="container">
  <div class="sec-head"><h2>Kenapa pesan di sini</h2></div>
  <div class="grid g3">
    <div class="card why"><h3>🔒 Privasi terjaga</h3><p class="muted">Data dan isi tugasmu hanya dipakai untuk pengerjaan, tidak dibagikan ke pihak lain.</p></div>
    <div class="card why"><h3>⏰ Tepat waktu</h3><p class="muted">Deadline kamu jadi patokan. Kalau terlalu mepet, kami bilang di awal, bukan di akhir.</p></div>
    <div class="card why"><h3>💬 Komunikasi jelas</h3><p class="muted">Status, catatan, dan riwayat pesanan tercatat rapi di halaman lacak, plus bisa lanjut via WhatsApp.</p></div>
  </div>
</div></section>

<section class="sec alt" id="faq"><div class="container" style="max-width:780px">
  <div class="sec-head"><h2>Pertanyaan umum</h2></div>
  <details class="faq"><summary>Berapa lama pengerjaannya?</summary><p>Tergantung jenis dan jumlah tugas. Estimasi tiap layanan ada di daftar layanan, dan deadline yang kamu isi di form kami cek kesanggupannya saat konfirmasi.</p></details>
  <details class="faq"><summary>Bagaimana harga ditentukan?</summary><p>Form menampilkan estimasi dari harga dasar × jumlah. Harga final dikonfirmasi setelah kami melihat detail, tingkat kesulitan, dan deadline. Kamu bebas membatalkan jika tidak cocok.</p></details>
  <details class="faq"><summary>Bagaimana cara bayar?</summary><p>Transfer bank atau e-wallet setelah pesanan dikonfirmasi. Unggah bukti transfer di halaman Lacak Pesanan, nanti kami verifikasi.</p></details>
  <details class="faq"><summary>Apakah ada revisi?</summary><p>Ada. Revisi yang masih sesuai instruksi awal gratis selama masa review. Perubahan di luar instruksi awal dibicarakan terpisah.</p></details>
  <details class="faq"><summary>Apakah ada jaminan hasil pada pengecekan plagiasi atau AI?</summary><p>Pekerjaan dibuat dari nol dengan referensi yang jelas. Namun kami tidak menjanjikan angka tertentu pada aplikasi pendeteksi, karena standar tiap kampus dan alatnya berbeda.</p></details>
  <details class="faq"><summary>Hasilnya sebaiknya dipakai untuk apa?</summary><p>Kami menyarankan hasil dipakai sebagai referensi dan bahan belajar. Aturan akademik tiap institusi berbeda, dan penggunaan hasil pekerjaan menjadi tanggung jawab pemesan.</p></details>
</div></section>

<section class="sec"><div class="container">
  <div class="cta"><div><h2>Siap menyerahkan tugasmu?</h2><p>Isi form dulu, gratis, tanpa komitmen sampai kamu setuju dengan harganya.</p></div>
  <a class="btn btn-primary" href="<?= url('order.php') ?>">Buat Pesanan →</a></div>
</div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>

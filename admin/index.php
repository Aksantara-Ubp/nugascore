<?php
require __DIR__ . '/_layout.php'; admin_wajib();
$f = (string)($_GET['status'] ?? ''); $q = trim((string)($_GET['q'] ?? ''));
$where = []; $args = [];
if (isset(STATUS[$f])) { $where[] = 'p.status = ?'; $args[] = $f; }
if ($q !== '') { $where[] = '(p.kode LIKE ? OR p.nama LIKE ? OR p.judul LIKE ? OR p.wa LIKE ?)'; array_push($args, "%$q%", "%$q%", "%$q%", "%$q%"); }
$st = db()->prepare('SELECT p.*, l.nama AS layanan FROM pesanan p JOIN layanan l ON l.id = p.id_layanan' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY (p.status IN (\'selesai\',\'batal\')), p.deadline ASC LIMIT 300');
$st->execute($args); $rows = $st->fetchAll();
$c = db()->query("SELECT
  SUM(status='menunggu') AS baru, SUM(status IN ('dikerjakan','revisi')) AS proses, SUM(status='konfirmasi' AND dibayar=0) AS bayar,
  COALESCE(SUM(CASE WHEN dibayar=1 AND strftime('%Y-%m', diubah)=strftime('%Y-%m','now','localtime') THEN COALESCE(harga_final,harga_estimasi) END),0) AS omzet
  FROM pesanan")->fetch();
admin_head('Pesanan', 'pesanan');
?>
<div class="stats">
  <div class="card stat"><b><?= (int)$c['baru'] ?></b><span>Perlu konfirmasi</span></div>
  <div class="card stat"><b><?= (int)$c['bayar'] ?></b><span>Menunggu pembayaran</span></div>
  <div class="card stat"><b><?= (int)$c['proses'] ?></b><span>Sedang dikerjakan</span></div>
  <div class="card stat"><b><?= rupiah($c['omzet']) ?></b><span>Terbayar bulan ini</span></div>
</div>
<div class="filters"><a class="<?= $f === '' ? 'on' : '' ?>" href="?">Semua</a><?php foreach (STATUS as $k => $v): ?><a class="<?= $f === $k ? 'on' : '' ?>" href="?status=<?= e($k) ?>"><?= e($v[0]) ?></a><?php endforeach; ?></div>
<form method="get" style="margin-bottom:14px;display:flex;gap:8px;max-width:420px"><?php if ($f): ?><input type="hidden" name="status" value="<?= e($f) ?>"><?php endif; ?><input name="q" value="<?= e($q) ?>" placeholder="Cari kode, nama, judul, WA…"><button class="btn btn-ghost" type="submit">Cari</button></form>
<div class="tablewrap"><table>
  <thead><tr><th>Kode</th><th>Klien</th><th>Pesanan</th><th>Deadline</th><th>Harga</th><th>Status</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r):
    $sisa = strtotime($r['deadline']) - time(); $aktif = !in_array($r['status'], ['selesai', 'batal'], true);
    $urg = $aktif && $sisa < 86400; ?>
    <tr>
      <td><a href="<?= url('admin/pesanan.php?id=' . (int)$r['id']) ?>"><b><?= e($r['kode']) ?></b></a><br><span class="muted small"><?= e(tgl($r['dibuat'], false)) ?></span></td>
      <td><?= e($r['nama']) ?><br><span class="muted small">+<?= e($r['wa']) ?></span></td>
      <td><?= e(mb_strimwidth($r['judul'], 0, 46, '…')) ?><br><span class="muted small"><?= e($r['layanan']) ?> · <?= (int)$r['jumlah'] ?></span></td>
      <td class="<?= $urg ? 'urgent' : '' ?>"><?= e(tgl($r['deadline'])) ?><?= $urg ? '<br><span class="small">' . ($sisa < 0 ? 'Terlewat!' : '< 24 jam') . '</span>' : '' ?></td>
      <td><?= rupiah($r['harga_final'] ?? $r['harga_estimasi']) ?><?= $r['dibayar'] ? '<br><span class="badge b-ok">Lunas</span>' : ($r['bukti_bayar'] ? '<br><span class="badge b-info">Bukti masuk</span>' : '') ?></td>
      <td><?= badge($r['status']) ?></td>
    </tr>
  <?php endforeach; if (!$rows): ?><tr><td colspan="6" class="muted" style="text-align:center;padding:30px">Belum ada pesanan.</td></tr><?php endif; ?>
  </tbody></table></div>
<?php admin_foot(); ?>

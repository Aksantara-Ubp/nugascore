<?php
/* Bootstrap: sesi, helper, database SQLite (dibuat otomatis saat pertama dibuka). */
$CFG = require __DIR__ . '/../config.php';
date_default_timezone_set($CFG['timezone'] ?? 'Asia/Jakarta');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
if (session_status() === PHP_SESSION_NONE) session_start();

function cfg(string $k, $d = null) { global $CFG; return $CFG[$k] ?? $d; }
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

/* Nama brand dengan akhiran domain diwarnai, mis. Nugascore<span>.id</span> */
function brand_html(): string {
    $n = e(cfg('nama'));
    return '<span>' . preg_replace('/(\.[a-z]{2,}(?:\.[a-z]{2,})?)$/i', '<span class="dot-id">$1</span>', $n) . '</span>';
}
/* Tema: dipasang di <head> sebelum CSS agar tidak berkedip. Pilihan disimpan di localStorage. */
function theme_head(): string {
    return '<meta name="color-scheme" content="light dark">'
        . '<script>(function(){var d=document.documentElement,t;try{t=localStorage.getItem("theme")}catch(e){}'
        . 'if(t!=="dark"&&t!=="light")t=matchMedia("(prefers-color-scheme: dark)").matches?"dark":"light";'
        . 'd.dataset.theme=t;d.classList.add("js")})()</script>'
        . '<link rel="icon" type="image/png" href="' . url('assets/img/favicon.png') . '">'
        . '<link rel="apple-touch-icon" href="' . url('assets/img/apple-touch-icon.png') . '">';
}
function theme_button(): string {
    return '<button class="theme-btn" type="button" data-theme-toggle aria-label="Ganti mode terang/gelap" title="Mode terang/gelap">'
        . '<svg class="i-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>'
        . '<svg class="i-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="4.5"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>'
        . '</button>';
}

/* URL dasar otomatis (mis. /joki-tugas bila ditaruh di htdocs/joki-tugas) */
function base_url(): string {
    static $b = null;
    if ($b !== null) return $b;
    $root = str_replace('\\', '/', (string)realpath(__DIR__ . '/..'));
    $doc  = str_replace('\\', '/', (string)realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
    return $b = ($doc !== '' && str_starts_with($root, $doc)) ? substr($root, strlen($doc)) : '';
}
function url(string $p = ''): string { return base_url() . '/' . ltrim($p, '/'); }
/* URL aset + versi (waktu file diubah) supaya browser selalu memuat CSS/JS terbaru */
function asset(string $p): string { $f = __DIR__ . '/../' . ltrim($p, '/'); return url($p) . (is_file($f) ? '?v=' . filemtime($f) : ''); }
function redirect(string $p): never { header('Location: ' . (str_starts_with($p, 'http') ? $p : url($p))); exit; }

function rupiah($n): string { return 'Rp' . number_format((int)$n, 0, ',', '.'); }
function tgl(?string $s, bool $jam = true): string {
    if (!$s) return '-';
    $t = strtotime($s); if (!$t) return '-';
    $bln = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    return date('j', $t) . ' ' . $bln[(int)date('n', $t)] . ' ' . date('Y', $t) . ($jam ? ', ' . date('H:i', $t) : '');
}

/* ---------- status pesanan ---------- */
const STATUS = [
    'menunggu'   => ['Menunggu konfirmasi', 'warn',  'Pesananmu sudah masuk dan sedang kami cek.'],
    'konfirmasi' => ['Menunggu pembayaran', 'info',  'Pesanan dikonfirmasi. Selesaikan pembayaran agar pengerjaan dimulai.'],
    'dikerjakan' => ['Sedang dikerjakan',   'brand', 'Tim kami sedang mengerjakan pesananmu.'],
    'review'     => ['Siap direview',       'info',  'Hasil sudah siap. Cek lalu kabari kami jika ada yang perlu direvisi.'],
    'revisi'     => ['Dalam revisi',        'brand', 'Revisi sedang dikerjakan.'],
    'selesai'    => ['Selesai',             'ok',    'Pesanan selesai. Terima kasih sudah mempercayakan ke kami!'],
    'batal'      => ['Dibatalkan',          'bad',   'Pesanan ini dibatalkan.'],
];
const ALUR = ['menunggu', 'konfirmasi', 'dikerjakan', 'review', 'selesai'];
function badge(string $s): string { $x = STATUS[$s] ?? [$s, 'info', '']; return '<span class="badge b-' . $x[1] . '">' . e($x[0]) . '</span>'; }

/* ---------- keamanan ---------- */
function csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function csrf_field(): string { return '<input type="hidden" name="_t" value="' . csrf() . '">'; }
function csrf_check(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['_t'] ?? ''))) { http_response_code(419); exit('Sesi kedaluwarsa. Muat ulang halaman lalu coba lagi.'); }
}
function flash(string $m, string $t = 'ok'): void { $_SESSION['flash'][] = [$t, $m]; }
function flashes(): string {
    $o = ''; foreach ($_SESSION['flash'] ?? [] as [$t, $m]) $o .= '<div class="alert a-' . e($t) . '" role="status">' . e($m) . '</div>';
    unset($_SESSION['flash']); return $o;
}
function norm_wa(string $s): string {
    $d = preg_replace('/\D+/', '', $s);
    if (str_starts_with($d, '0')) $d = '62' . substr($d, 1);
    elseif (str_starts_with($d, '8')) $d = '62' . $d;
    return $d;
}
function wa_link(string $num, string $text = ''): string { return 'https://wa.me/' . $num . ($text !== '' ? '?text=' . rawurlencode($text) : ''); }
function kode_baru(): string {
    $a = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; $k = '';
    for ($i = 0; $i < 6; $i++) $k .= $a[random_int(0, strlen($a) - 1)];
    return 'TGS-' . $k;
}

/* ---------- database ---------- */
function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $dir = __DIR__ . '/../data';
    if (!is_dir($dir)) mkdir($dir, 0775, true);
    $pdo = new PDO('sqlite:' . $dir . '/joki.sqlite', null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON; PRAGMA journal_mode = WAL;');
    $pdo->exec("
    CREATE TABLE IF NOT EXISTS layanan (
        id INTEGER PRIMARY KEY AUTOINCREMENT, nama TEXT NOT NULL, ikon TEXT DEFAULT '📄', deskripsi TEXT,
        harga INTEGER NOT NULL DEFAULT 0, satuan TEXT DEFAULT 'tugas', estimasi TEXT, urut INTEGER DEFAULT 0, aktif INTEGER DEFAULT 1);
    CREATE TABLE IF NOT EXISTS pesanan (
        id INTEGER PRIMARY KEY AUTOINCREMENT, kode TEXT UNIQUE NOT NULL, id_layanan INTEGER NOT NULL REFERENCES layanan(id),
        nama TEXT NOT NULL, wa TEXT NOT NULL, email TEXT, judul TEXT NOT NULL, instruksi TEXT NOT NULL,
        jumlah INTEGER NOT NULL DEFAULT 1, deadline TEXT NOT NULL, link_materi TEXT,
        status TEXT NOT NULL DEFAULT 'menunggu', harga_estimasi INTEGER DEFAULT 0, harga_final INTEGER,
        dibayar INTEGER DEFAULT 0, bukti_bayar TEXT, catatan_admin TEXT, link_hasil TEXT,
        dibuat TEXT NOT NULL, diubah TEXT NOT NULL);
    CREATE TABLE IF NOT EXISTS riwayat (
        id INTEGER PRIMARY KEY AUTOINCREMENT, id_pesanan INTEGER NOT NULL REFERENCES pesanan(id) ON DELETE CASCADE,
        status TEXT, catatan TEXT, waktu TEXT NOT NULL);
    CREATE INDEX IF NOT EXISTS ix_pesanan_status ON pesanan(status);
    ");
    if ((int)$pdo->query('SELECT COUNT(*) FROM layanan')->fetchColumn() === 0) {
        $st = $pdo->prepare('INSERT INTO layanan (nama, ikon, deskripsi, harga, satuan, estimasi, urut) VALUES (?,?,?,?,?,?,?)');
        foreach ([
            ['Makalah & Esai',        '📝', 'Makalah, esai, paper, dan artikel ilmiah dengan struktur rapi serta referensi yang jelas.', 25000,  'halaman', '2–4 hari', 1],
            ['Laporan & Resume',      '📑', 'Laporan praktikum, laporan kegiatan, resume jurnal atau buku, dan ringkasan materi.',       20000,  'halaman', '1–3 hari', 2],
            ['Coding & Program',      '💻', 'Tugas pemrograman: Python, Java, C++, PHP, web dasar, database, dan algoritma.',            75000,  'tugas',   '2–5 hari', 3],
            ['Olah Data & Statistik', '📊', 'Pengolahan data dengan Excel, SPSS, atau Python, lengkap dengan interpretasi hasil.',       100000, 'paket data', '2–4 hari', 4],
            ['Presentasi (PPT)',      '🎞️', 'Slide presentasi yang bersih dan konsisten, siap dipakai untuk presentasi kelas.',          15000,  'slide',   '1–2 hari', 5],
            ['Desain Poster & Infografis', '🎨', 'Poster, infografis, banner, dan materi visual untuk tugas atau kegiatan kampus.',      50000,  'desain',  '1–3 hari', 6],
            ['Tugas Lainnya',         '🧩', 'Tugas di luar daftar di atas? Ceritakan kebutuhanmu, kami kabari kesanggupan dan harganya.', 0,    'tugas',   'Sesuai kesepakatan', 7],
        ] as $r) $st->execute($r);
    }
    return $pdo;
}
function catat(int $idPesanan, ?string $status, ?string $catatan): void {
    db()->prepare('INSERT INTO riwayat (id_pesanan, status, catatan, waktu) VALUES (?,?,?,?)')->execute([$idPesanan, $status, $catatan, date('Y-m-d H:i:s')]);
}
function satuan_harga(array $l): string { return $l['harga'] > 0 ? 'mulai ' . rupiah($l['harga']) . ' / ' . $l['satuan'] : 'Harga sesuai kesepakatan'; }

/* ---------- admin ---------- */
function admin_wajib(): void { if (empty($_SESSION['admin'])) redirect('admin/login.php'); }

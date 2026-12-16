# Nugascore.id — Situs Jasa Bantu Tugas

PHP + SQLite. **Tanpa setup database**: file database dibuat otomatis saat halaman pertama dibuka.

## Menjalankan
**XAMPP / Laragon:** salin folder ini ke `htdocs` (mis. `htdocs/joki-tugas`), start Apache, buka `http://localhost/joki-tugas/`.
**Tanpa XAMPP:** `php -S localhost:8000` di dalam folder ini, lalu buka `http://localhost:8000`.
Syarat: PHP 8.1+ dengan ekstensi `pdo_sqlite` (aktif secara bawaan di XAMPP).

## Sebelum online (WAJIB)
Buka `config.php`, lalu ganti:
- `admin_pass` (bawaannya `ganti-password-ini`) dan `admin_user`
- `wa` (format 62…), `email`, dan `rekening`
- `nama` dan `tagline` sesuai brand-mu

Panel admin: `/admin/` (daftar pesanan, update status, harga final, catatan, link hasil) dan `/admin/layanan.php` (ubah harga & layanan).

## Alur
Pelanggan isi form (`order.php`) → dapat kode `TGS-XXXXXX` → admin konfirmasi & set harga → pelanggan upload bukti bayar di `lacak.php` → admin tandai lunas, kerjakan, kirim link hasil → selesai.
Halaman lacak butuh kode + 4 digit terakhir WhatsApp.

## Folder penting
- `data/` database SQLite (cadangkan file ini!). `uploads/bukti/` bukti transfer.
- Di Apache, `.htaccess` sudah memblokir akses langsung ke `data/` dan eksekusi PHP di `uploads/`. Di Nginx, blokir keduanya manual.
- Pakai HTTPS saat online.

## Tampilan
- Palet ungu Nugas Core, ada **mode terang & gelap** (tombol bulan/matahari di kanan atas). Pilihan pengunjung disimpan di browser; kalau belum memilih, mengikuti pengaturan perangkat.
- Warna diatur lewat variabel CSS di awal `assets/css/style.css` (terang) dan blok `html[data-theme="dark"]` (gelap).
- Logo: `assets/img/logo.png`, favicon: `assets/img/favicon.png`.

<footer class="footer"><div class="container footer-in">
  <div><b class="brand" style="font-size:1.05rem"><?= brand_html() ?></b><br><?= e(cfg('tagline')) ?></div>
  <div><a href="<?= url('order.php') ?>">Pesan</a> · <a href="<?= url('lacak.php') ?>">Lacak</a> · <a href="<?= e(wa_link(cfg('wa'))) ?>" rel="noopener">WhatsApp</a><br>© <?= date('Y') ?> <?= e(cfg('nama')) ?></div>
</div></footer>
<a class="wa-fab" href="<?= e(wa_link(cfg('wa'), 'Halo ' . cfg('nama') . ', saya mau tanya soal layanan.')) ?>" rel="noopener" aria-label="Chat WhatsApp">💬</a>
<script src="<?= asset('assets/js/app.js') ?>"></script>
</body></html>

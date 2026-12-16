(() => {
  const $ = (s, r = document) => r.querySelector(s);
  // menu mobile
  const mb = $('[data-menu]'), nav = $('[data-nav]');
  if (mb && nav) mb.addEventListener('click', () => nav.classList.toggle('open'));

  // mode terang / gelap
  const root = document.documentElement;
  const simpanTema = t => { root.dataset.theme = t; try { localStorage.setItem('theme', t); } catch (e) {} };
  document.querySelectorAll('[data-theme-toggle]').forEach(b => {
    const sync = () => b.setAttribute('aria-pressed', root.dataset.theme === 'dark');
    sync();
    b.addEventListener('click', () => { simpanTema(root.dataset.theme === 'dark' ? 'light' : 'dark'); sync(); });
  });
  // ikuti pengaturan sistem selama pengunjung belum memilih sendiri
  const mq = matchMedia('(prefers-color-scheme: dark)');
  mq.addEventListener && mq.addEventListener('change', e => {
    let pilih = null; try { pilih = localStorage.getItem('theme'); } catch (x) {}
    if (!pilih) root.dataset.theme = e.matches ? 'dark' : 'light';
  });

  // estimasi harga di form order
  const sel = $('#id_layanan'), jml = $('#jumlah');
  if (sel && jml) {
    const out = $('#est-total'), sat = $('#est-satuan'), nm = $('#est-nama'), tm = $('#est-waktu'), qty = $('#est-qty');
    const rp = n => 'Rp' + Math.round(n).toLocaleString('id-ID');
    const hitung = () => {
      const o = sel.selectedOptions[0]; if (!o || !o.value) { out.textContent = '—'; return; }
      const h = +o.dataset.harga, j = Math.max(1, +jml.value || 1);
      nm.textContent = o.dataset.nama; tm.textContent = o.dataset.estimasi || '-';
      sat.textContent = o.dataset.satuan; qty.textContent = j + ' ' + o.dataset.satuan;
      out.textContent = h > 0 ? rp(h * j) : 'Sesuai kesepakatan';
      const lb = $('#lbl-jumlah'); if (lb) lb.textContent = 'Jumlah (' + o.dataset.satuan + ')';
    };
    sel.addEventListener('change', hitung); jml.addEventListener('input', hitung); hitung();
  }
  // salin kode pesanan
  const cp = $('[data-copy]');
  if (cp) cp.addEventListener('click', async () => {
    try { await navigator.clipboard.writeText(cp.dataset.copy); const t = cp.textContent; cp.textContent = 'Tersalin ✓'; setTimeout(() => cp.textContent = t, 1600); } catch (e) {}
  });

  /* ---------- efek 3D ---------- */
  const hemat = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const kursor = matchMedia('(hover: hover)').matches;
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];

  // muncul saat scroll
  const targets = $$('.sec .sec-head, .sec .svc, .sec .step, .sec .why, .sec details.faq, .sec .cta');
  if (hemat || !('IntersectionObserver' in window)) { /* biarkan terlihat */ }
  else {
    targets.forEach(el => {
      el.classList.add('rv');
      el.style.setProperty('--i', [...el.parentElement.children].indexOf(el) % 6);
    });
    const io = new IntersectionObserver(es => es.forEach(en => {
      if (!en.isIntersecting) return;
      const el = en.target; el.classList.add('in'); io.unobserve(el);
      setTimeout(() => el.classList.remove('rv', 'in'), 1400);
    }), { threshold: .14, rootMargin: '0px 0px -6% 0px' });
    targets.forEach(el => io.observe(el));
  }

  // hero berlapis: ikut kursor + sedikit berputar saat scroll
  const stack = $('[data-stack]'), hero = $('.hero');
  if (stack && hero && !hemat) {
    if (kursor) {
      hero.addEventListener('pointermove', e => {
        const r = hero.getBoundingClientRect();
        stack.style.setProperty('--rx', (((e.clientX - r.left) / r.width - .5) * 22).toFixed(2));
        stack.style.setProperty('--ry', (((e.clientY - r.top) / r.height - .5) * 16).toFixed(2));
      });
      hero.addEventListener('pointerleave', () => { stack.style.setProperty('--rx', 0); stack.style.setProperty('--ry', 0); });
    }
    let tg = false;
    addEventListener('scroll', () => { if (tg) return; tg = true; requestAnimationFrame(() => { stack.style.setProperty('--sc', Math.min(10, scrollY / 40).toFixed(2)); tg = false; }); }, { passive: true });
  }

  // kartu layanan miring 3D + kilau
  if (kursor && !hemat) {
    $$('.svc, .why').forEach(k => {
      k.addEventListener('pointermove', e => {
        if (e.pointerType !== 'mouse' || k.classList.contains('rv')) return;
        const r = k.getBoundingClientRect(), px = (e.clientX - r.left) / r.width, py = (e.clientY - r.top) / r.height;
        k.classList.add('tilting');
        k.style.transform = `perspective(900px) rotateX(${((.5 - py) * 10).toFixed(2)}deg) rotateY(${((px - .5) * 12).toFixed(2)}deg) translateY(-5px)`;
        k.style.setProperty('--gx', (px * 100).toFixed(1) + '%'); k.style.setProperty('--gy', (py * 100).toFixed(1) + '%');
      });
      k.addEventListener('pointerleave', () => { k.classList.remove('tilting'); k.style.transform = ''; });
    });
  }
})();

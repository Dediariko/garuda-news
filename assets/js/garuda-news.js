/* Garuda News 2.0 — JS minimal tanpa jQuery, dimuat defer:
   drawer, pencarian layar penuh, mode gelap, tab featured,
   daftar isi otomatis, bagikan, go-top, rotasi iklan SEO. */
(function () {
  'use strict';
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  /* Kunci scroll halaman belakang tanpa melompat: posisi
     disimpan, body dipaku fixed di posisi itu, dikembalikan
     persis saat kunci dilepas (drawer + pencarian berbagi). */
  var pageLocked = false, lockedScrollY = 0;
  function lockPage(on) {
    if (on === pageLocked) return;
    pageLocked = on;
    if (on) {
      lockedScrollY = window.scrollY || window.pageYOffset || 0;
      document.body.style.top = (-lockedScrollY) + 'px';
      document.documentElement.classList.add('gn-lock');
      document.body.classList.add('gn-lock');
    } else {
      document.documentElement.classList.remove('gn-lock');
      document.body.classList.remove('gn-lock');
      document.body.style.top = '';
      window.scrollTo(0, lockedScrollY);
    }
  }

  /* Drawer */
  var drawer = $('[data-gn-fly]'), overlay = $('[data-gn-overlay]');
  function setDrawer(open) {
    if (!drawer) return;
    drawer.classList.toggle('is-open', open);
    if (overlay) overlay.classList.toggle('is-on', open);
    $$('[data-gn-fly-open]').forEach(function (b) { b.setAttribute('aria-expanded', open ? 'true' : 'false'); });
    lockPage(open);
  }
  $$('[data-gn-fly-open]').forEach(function (b) { b.addEventListener('click', function () { setDrawer(true); }); });
  $$('[data-gn-fly-close]').forEach(function (b) { b.addEventListener('click', function () { setDrawer(false); }); });
  if (overlay) overlay.addEventListener('click', function () { setDrawer(false); });

  /* Sub menu drawer induk/sub: klik induk membuka/menutup
     sub menunya (akordeon, satu terbuka dalam satu waktu). */
  $$('[data-gn-sub-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var li = btn.parentNode, sub = document.getElementById(btn.getAttribute('aria-controls'));
      var open = btn.getAttribute('aria-expanded') === 'true';
      $$('[data-gn-sub-toggle]').forEach(function (b) {
        b.setAttribute('aria-expanded', 'false');
        if (b.parentNode) b.parentNode.classList.remove('is-open');
        var s2 = document.getElementById(b.getAttribute('aria-controls'));
        if (s2) s2.hidden = true;
      });
      if (!open) {
        btn.setAttribute('aria-expanded', 'true');
        if (li) li.classList.add('is-open');
        if (sub) sub.hidden = false;
      }
    });
  });

  /* Dropdown menu induk header desktop: hover CSS, klik untuk
     sentuh/keyboard; klik di luar menutup. */
  $$('[data-gn-top-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      var li = btn.parentNode, open = li.classList.contains('is-open');
      $$('[data-gn-top-toggle]').forEach(function (b) {
        b.setAttribute('aria-expanded', 'false');
        if (b.parentNode) b.parentNode.classList.remove('is-open');
      });
      if (!open) { li.classList.add('is-open'); btn.setAttribute('aria-expanded', 'true'); }
    });
  });
  document.addEventListener('click', function () {
    $$('[data-gn-top-toggle]').forEach(function (b) {
      b.setAttribute('aria-expanded', 'false');
      if (b.parentNode) b.parentNode.classList.remove('is-open');
    });
  });

  /* Pencarian layar penuh */
  var search = $('[data-gn-search]');
  function setSearch(open) {
    if (!search) return;
    search.hidden = !open;
    lockPage(open);
    if (open) { var i = $('input[type=search]', search); if (i) i.focus(); }
  }
  $$('[data-gn-search-open]').forEach(function (b) { b.addEventListener('click', function () { setSearch(true); }); });
  $$('[data-gn-search-close]').forEach(function (b) { b.addEventListener('click', function () { setSearch(false); }); });
  $$('[data-gn-chip]').forEach(function (chip) {
    chip.addEventListener('click', function () {
      var i = search && $('input[type=search]', search);
      if (!i) return;
      i.value = chip.textContent.trim();
      $$('[data-gn-chip]').forEach(function (c) { c.classList.toggle('is-active', c === chip); });
      i.focus();
    });
  });

  /* Mode gelap bertingkat (CSS variabel), tersimpan. */
  $$('[data-gn-dark]').forEach(function (b) {
    b.addEventListener('click', function () {
      var dark = document.documentElement.dataset.theme === 'dark';
      if (dark) { delete document.documentElement.dataset.theme; }
      else { document.documentElement.dataset.theme = 'dark'; }
      try { localStorage.setItem('gn-theme', dark ? 'light' : 'dark'); } catch (e) {}
    });
  });

  /* Tab Latest/Videos/Galleries */
  $$('[data-gn-tab]').forEach(function (tab) {
    tab.addEventListener('click', function () {
      $$('[data-gn-tab]').forEach(function (t) { t.setAttribute('aria-selected', t === tab ? 'true' : 'false'); });
      $$('[data-gn-panel]').forEach(function (p) { p.hidden = p.dataset.gnPanel !== tab.dataset.gnTab; });
    });
  });

  /* Bagikan: Web Share API, cadangan salin tautan. */
  $$('[data-gn-share]').forEach(function (b) {
    b.addEventListener('click', function () {
      var data = { title: document.title, url: location.href };
      if (navigator.share) { navigator.share(data).catch(function () {}); }
      else if (navigator.clipboard) { navigator.clipboard.writeText(location.href); }
    });
  });

  $$('[data-gn-top]').forEach(function (b) {
    b.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
  });

  /* Daftar isi otomatis dari H2 isi artikel. */
  var toc = $('[data-gn-toc]'), tocBtn = $('[data-gn-toc-open]'), entry = $('.gn-entry');
  if (toc && tocBtn && entry) {
    var heads = $$('h2', entry).filter(function (h) { return h.textContent.trim(); });
    if (!heads.length) { tocBtn.hidden = true; }
    var list = $('[data-gn-toc-list]', toc);
    heads.forEach(function (h, i) {
      if (!h.id) h.id = 'gn-h-' + (i + 1);
      var a = document.createElement('a');
      a.href = '#' + h.id;
      var n = document.createElement('span'); n.className = 'n'; n.textContent = i + 1;
      a.appendChild(n); a.appendChild(document.createTextNode(h.textContent.trim()));
      a.addEventListener('click', function () { setToc(false); });
      list.appendChild(a);
    });
    function setToc(open) {
      toc.hidden = !open;
      tocBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (open && 'IntersectionObserver' in window) {
        var links = $$('a', list);
        var io = new IntersectionObserver(function (entries) {
          entries.forEach(function (en) {
            if (en.isIntersecting) {
              links.forEach(function (a) { a.classList.toggle('is-active', a.hash === '#' + en.target.id); });
            }
          });
        }, { rootMargin: '-20% 0px -70% 0px' });
        heads.forEach(function (h) { io.observe(h); });
      }
    }
    tocBtn.addEventListener('click', function () { setToc(toc.hidden); });
    $$('[data-gn-toc-close]').forEach(function (b) { b.addEventListener('click', function () { setToc(false); }); });
  } else if (tocBtn) { tocBtn.hidden = true; }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { setDrawer(false); setSearch(false); if (toc) toc.hidden = true; $$('[data-gn-top-toggle]').forEach(function (b) { b.setAttribute('aria-expanded', 'false'); if (b.parentNode) b.parentNode.classList.remove('is-open'); }); }
  });

  /* Rotasi iklan SEO gaya Remotion; berhenti bila reduced-motion. */
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!reduce) {
    $$('[data-gn-rotator]').forEach(function (box) {
      var slides = $$('.gn-seo-slide', box);
      if (slides.length < 2) return;
      var idx = 0;
      setInterval(function () {
        slides[idx].classList.remove('is-on');
        idx = (idx + 1) % slides.length;
        slides[idx].classList.add('is-on');
      }, 4500);
    });
  }
})();

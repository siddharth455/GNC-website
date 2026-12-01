/* ==========================================================================
   GNC Homepage — 3D scroll story engine
   Lenis (smooth scroll) + GSAP ScrollTrigger + SplitText.
   Each section owns one choreography; all of them write transform/opacity
   only (the hero zoom also animates one clip-path).
   ========================================================================== */
(function () {
  'use strict';

  var html = document.documentElement;
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var clamp = function (v, a, b) { return Math.min(b, Math.max(a, v)); };
  var smooth = function (t) { return t * t * (3 - 2 * t); };
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  // Stable pseudo-random so the layout is identical on every visit.
  var rnd = function (i, k) { var x = Math.sin(i * 127.1 + k * 311.7) * 43758.5453; return x - Math.floor(x); };
  // Hold still around each whole step, move quickly between steps.
  var dwell = function (q) { var f = Math.floor(q), t = q - f; return f + smooth(clamp((t - 0.2) / 0.6, 0, 1)); };

  function goStatic() {
    html.classList.add('h3d-static', 'h3d-loaded');
    $$('[data-count]').forEach(function (el) { el.textContent = el.getAttribute('data-count'); });
  }
  if (reduceMotion || !window.gsap || !window.ScrollTrigger || !window.Lenis) { goStatic(); return; }

  gsap.registerPlugin(ScrollTrigger);
  var hasSplit = !!window.SplitText;
  if (hasSplit) gsap.registerPlugin(SplitText);

  if ('scrollRestoration' in history && !location.hash) {
    history.scrollRestoration = 'manual';
    window.scrollTo(0, 0);
  }

  var vw = window.innerWidth, vh = window.innerHeight;
  window.addEventListener('resize', function () { vw = window.innerWidth; vh = window.innerHeight; });
  var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

  /* ======================================================================
     Smooth scroll + header behaviour
     ====================================================================== */
  var lenis = new Lenis({ lerp: 0.085, smoothWheel: true });
  window.h3dLenis = lenis;
  lenis.on('scroll', ScrollTrigger.update);
  gsap.ticker.add(function (time) { lenis.raf(time * 1000); });
  gsap.ticker.lagSmoothing(0);

  var headerHidden = false;
  lenis.on('scroll', function (l) {
    var hide = headerHidden;
    if (l.scroll <= 240 || l.direction === -1) hide = false;
    else if (l.direction === 1) hide = true;
    if (hide !== headerHidden) { headerHidden = hide; html.classList.toggle('h3d-hide-header', hide); }
  });

  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a[href^="#"]');
    if (!a || a.getAttribute('href').length < 2) return;
    var target = document.querySelector(a.getAttribute('href'));
    if (!target) return;
    e.preventDefault();
    lenis.scrollTo(target, { offset: 0, duration: 1.6 });
  });

  /* ======================================================================
     Preloader — counts real hero-image loading, then lifts like a curtain
     ====================================================================== */
  var introTl = null;

  (function preloader() {
    var loader = $('.h3d-loader');
    var num = $('.h3d-loader__num');
    var bar = $('.h3d-loader__bar i');
    if (!loader) { html.classList.add('h3d-loaded'); return; }

    lenis.stop();
    var imgs = $$('.h3d-tile img, .h3d-hero__full > img');
    var total = imgs.length || 1, done = 0, shown = 0, finished = false;
    var start = performance.now();
    imgs.forEach(function (img) {
      if (img.complete) done++;
      else {
        img.addEventListener('load', function () { done++; }, { once: true });
        img.addEventListener('error', function () { done++; }, { once: true });
      }
    });

    function tick() {
      var elapsed = performance.now() - start;
      var goal = Math.min((done / total) * 100, elapsed / 9);   // at least ~0.9s
      if (elapsed > 4500) goal = 100;                             // never hold anyone hostage
      shown += (goal - shown) * 0.12;
      if (goal === 100 && shown > 99.4) shown = 100;
      num.textContent = Math.round(shown);
      bar.style.transform = 'scaleX(' + shown / 100 + ')';
      if (shown === 100 && !finished) finish();
    }
    gsap.ticker.add(tick);

    // Failsafe independent of animation frames: never leave scrolling locked.
    setTimeout(function () {
      if (html.classList.contains('h3d-loaded') && !lenis.isStopped) return;
      finished = true;
      gsap.ticker.remove(tick);
      gsap.set(loader, { yPercent: -100 });
      html.classList.add('h3d-loaded');
      lenis.start();
      if (introTl) introTl.progress(1);
      ScrollTrigger.refresh();
    }, 6500);

    function finish() {
      finished = true;
      gsap.ticker.remove(tick);
      gsap.timeline()
        .to(num, { yPercent: -30, opacity: 0, duration: 0.5, ease: 'power2.in' })
        .to(loader, { yPercent: -100, duration: 1.1, ease: 'expo.inOut' }, '-=0.15')
        .add(function () { if (introTl) introTl.play(); }, '-=0.75')
        .add(function () {
          html.classList.add('h3d-loaded');
          lenis.start();
          ScrollTrigger.refresh();
        });
    }
  })();

  /* ======================================================================
     1. HERO — 15 frames float in 3D, assemble into a wall, then the camera
        zooms through the centre frame until it fills the screen.
     ====================================================================== */
  (function hero() {
    var root = $('#h3dHero'); if (!root) return;
    var scene = $('.h3d-hero__scene', root);
    var grid = $('.h3d-hero__grid', root);
    var tiles = $$('.h3d-tile', root);
    var head = $('.h3d-hero__head', root);
    var veil = $('.h3d-hero__veil', root);
    var title = $('[data-hero-title]', root);
    var full = $('.h3d-hero__full', root);
    var fullImg = $('.h3d-hero__full > img', root);
    var reveals = $$('.h3d-reveal', root);
    var bar = $('.h3d-hero__bar', root);
    var hint = $('.h3d-hero__hint', root);
    var N = tiles.length, CENTER = Math.floor(N / 2);
    var L = { tw: 0, th: 0, g: [], s: [] };

    function layout() {
      var mobile = vw < 700;
      var cols = mobile ? 3 : 5, rows = Math.ceil(N / cols), gap = mobile ? 8 : 14;
      var tw = Math.min((vw * (mobile ? 0.94 : 0.86) - (cols - 1) * gap) / cols,
                        ((vh * (mobile ? 0.7 : 0.76) - (rows - 1) * gap) / rows) / 0.75);
      var th = tw * 0.75;
      L.tw = tw; L.th = th;
      grid.style.setProperty('--tw', tw + 'px');
      grid.style.setProperty('--th', th + 'px');
      for (var i = 0; i < N; i++) {
        var c = i % cols, r = Math.floor(i / cols);
        L.g[i] = { x: (c - (cols - 1) / 2) * (tw + gap), y: (r - (rows - 1) / 2) * (th + gap) };
        // Frames orbit the headline on a wide ellipse, pushed out to the edges
        // so the centre stays clear for the type.
        var ang = (i / N) * Math.PI * 2 + (rnd(i, 1) - 0.5) * 0.45;
        var rad = 0.9 + rnd(i, 2) * 0.35;
        var side = Math.abs(Math.cos(ang)) > 0.55;   // only side frames come forward
        L.s[i] = {
          x: Math.cos(ang) * vw * (mobile ? 0.4 : 0.47) * rad,
          y: Math.sin(ang) * vh * (mobile ? 0.46 : 0.44) * rad,
          z: side && i % 3 === 0 ? 80 + rnd(i, 3) * 140 : -300 - rnd(i, 3) * 1200,
          rx: (rnd(i, 4) - 0.5) * 44,
          ry: (rnd(i, 5) - 0.5) * 60 - Math.cos(ang) * 18,
          rz: (rnd(i, 6) - 0.5) * 26,
          s: 0.55 + rnd(i, 7) * 0.4
        };
      }
    }
    layout();
    ScrollTrigger.addEventListener('refreshInit', layout);

    var insetFrom = function () {
      var t = (vh - L.th) / 2, l = (vw - L.tw) / 2;
      return 'inset(' + t + 'px ' + l + 'px ' + t + 'px ' + l + 'px round 12px)';
    };

    var tl = gsap.timeline({
      defaults: { ease: 'none' },
      scrollTrigger: {
        trigger: root, start: 'top top',
        // Finish one screen early: the manifesto slides over the final frame.
        end: function () { return '+=' + Math.max(1, root.offsetHeight - 2 * vh); },
        scrub: true, invalidateOnRefresh: true,
        onUpdate: function (st) {
          bar.style.transform = 'scaleX(' + st.progress + ')';
          hint.style.opacity = 1 - clamp(st.progress / 0.04, 0, 1);
          root.classList.toggle('is-end', st.progress > 0.86);
        }
      }
    });

    tiles.forEach(function (t, i) {
      tl.fromTo(t, {
        x: function () { return L.s[i].x; }, y: function () { return L.s[i].y; }, z: function () { return L.s[i].z; },
        rotationX: function () { return L.s[i].rx; }, rotationY: function () { return L.s[i].ry; },
        rotation: function () { return L.s[i].rz; }, scale: function () { return L.s[i].s; }
      }, {
        x: function () { return L.g[i].x; }, y: function () { return L.g[i].y; }, z: 0,
        rotationX: 0, rotationY: 0, rotation: 0, scale: 1,
        duration: 0.36, ease: 'power2.inOut', immediateRender: true
      }, 0.02 + rnd(i, 9) * 0.08);
    });
    tl.to(head, { opacity: 0, scale: 0.82, y: -30, duration: 0.2, ease: 'power1.in' }, 0.03)
      .to(veil, { opacity: 0, duration: 0.22, ease: 'power1.in' }, 0.03)
      .set(full, { visibility: 'visible' }, 0.5)
      .fromTo(full, { clipPath: insetFrom }, { clipPath: 'inset(0px 0px 0px 0px round 0px)', duration: 0.3, ease: 'power3.inOut' }, 0.5)
      .fromTo(fullImg, { scale: 1.35 }, { scale: 1, duration: 0.3, ease: 'power3.inOut' }, 0.5)
      .to(grid, { scale: 2.8, opacity: 0, duration: 0.3, ease: 'power3.in' }, 0.5)
      .fromTo(reveals, { yPercent: 60, opacity: 0 }, { yPercent: 0, opacity: 1, stagger: 0.03, duration: 0.1, ease: 'power2.out' }, 0.8)
      .to({}, { duration: 0.02 }, 0.98);

    // Intro once the preloader lifts: frames bloom in, headline letters flip up.
    introTl = gsap.timeline({ paused: true });
    introTl.from($$('.h3d-tile__in', root), {
      opacity: 0, scale: 0.2, rotationY: function (i) { return (rnd(i, 11) - 0.5) * 160; },
      duration: 1.8, ease: 'expo.out', stagger: { each: 0.05, from: 'random' }
    }, 0);
    if (hasSplit) {
      var split = SplitText.create(title, { type: 'words,chars', charsClass: 'h3d-char' });
      gsap.set(title, { perspective: 800 });
      introTl.from(split.chars, {
        yPercent: 120, rotationX: -90, opacity: 0, transformOrigin: '50% 100%',
        duration: 1.3, ease: 'expo.out', stagger: 0.028
      }, 0.15);
    }
    introTl.from(['.h3d-hero__kicker', '.h3d-hero__sub', '.h3d-hero__hint'], { opacity: 0, y: 24, duration: 1, ease: 'power3.out', stagger: 0.12 }, 0.5);
    if (!$('.h3d-loader')) introTl.play();

    // Floating depth follows the mouse on desktop.
    if (finePointer) {
      var tx = 0, ty = 0, cx = 0, cy = 0;
      root.addEventListener('mousemove', function (e) { tx = e.clientX / vw - 0.5; ty = e.clientY / vh - 0.5; });
      gsap.ticker.add(function () {
        if (Math.abs(tx - cx) + Math.abs(ty - cy) < 0.0005) return;
        cx += (tx - cx) * 0.05; cy += (ty - cy) * 0.05;
        scene.style.transform = 'rotateY(' + (cx * 10) + 'deg) rotateX(' + (-cy * 8) + 'deg)';
      });
    }
  })();

  /* ======================================================================
     Shared: split-text headings, parallax images, tilt-in cards
     ====================================================================== */
  if (hasSplit) {
    $$('[data-split]').forEach(function (el) {
      SplitText.create(el, {
        type: 'lines,words', mask: 'lines', linesClass: 'h3d-line', autoSplit: true,
        onSplit: function (self) {
          return gsap.from(self.words, {
            yPercent: 110, rotation: 4, opacity: 0, duration: 1.2, ease: 'expo.out', stagger: 0.045,
            scrollTrigger: { trigger: el, start: 'top 86%', once: true }
          });
        }
      });
    });
  }

  $$('[data-parallax]').forEach(function (img) {
    gsap.fromTo(img, { yPercent: -7 }, {
      yPercent: 7, ease: 'none',
      scrollTrigger: { trigger: img.parentNode, start: 'top bottom', end: 'bottom top', scrub: true }
    });
  });

  $$('[data-tilt]').forEach(function (el, i) {
    gsap.fromTo(el,
      { rotationX: 32, y: 110, scale: 0.9, opacity: 0 },
      { rotationX: 0, y: 0, scale: 1, opacity: 1, ease: 'none',
        scrollTrigger: { trigger: el, start: 'top bottom', end: 'top 68%', scrub: true } });
  });

  /* ======================================================================
     2. MANIFESTO — words light up, photos fly in from the four corners
     ====================================================================== */
  (function manifesto() {
    var stage = $('#h3dMani'); if (!stage) return;
    var statement = $('[data-words]', stage);
    if (hasSplit && statement) {
      var s = SplitText.create(statement, { type: 'words', wordsClass: 'h3d-word' });
      gsap.to(s.words, {
        opacity: 1, stagger: 0.1, ease: 'none',
        scrollTrigger: { trigger: statement, start: 'top 82%', end: 'bottom 42%', scrub: true }
      });
    }
    $$('.h3d-float', stage).forEach(function (el, i) {
      var d = (el.getAttribute('data-from') || '0,0').split(',').map(Number);
      var sx = d[0], sy = d[1];
      gsap.timeline({
        scrollTrigger: { trigger: stage, start: 'top bottom', end: 'bottom top', scrub: true, invalidateOnRefresh: true }
      })
        .fromTo(el, {
          x: function () { return sx * vw * 0.5; }, y: function () { return sy * vh * 0.55; },
          rotation: sx * sy * 28, rotationY: sx * -65, rotationX: sy * 45, scale: 0.45, opacity: 0
        }, {
          x: 0, y: 0, rotation: sx * sy * -4, rotationY: 0, rotationX: 0, scale: 1, opacity: 1,
          duration: 0.45, ease: 'power2.out'
        })
        .to(el, { y: function () { return -vh * (0.12 + i * 0.04); }, rotation: sx * sy * 3, duration: 0.55 });
    });
  })();

  /* Accreditation orbit — logos travel a wide ellipse around the GNC core.
     Back-half logos sit behind the core in z-order but the ellipse keeps them
     clear of it, so every logo stays readable all the way round. */
  (function orbit() {
    var root = $('#h3dOrbit'); if (!root) return;
    var items = $$('.h3d-orbit__item', root);
    var n = items.length, active = false, spin = 0, W = 0;
    ScrollTrigger.create({
      trigger: root, start: 'top bottom', end: 'bottom top',
      onToggle: function (st) { active = st.isActive; },
      onRefresh: function () { W = root.offsetWidth; place(); }
    });
    function place() {
      if (!W) W = root.offsetWidth;
      var rx = W * 0.4, ry = W * 0.3;   // path matches .h3d-orbit__path
      for (var i = 0; i < n; i++) {
        var a = spin + (i / n) * Math.PI * 2;
        var depth = Math.cos(a);                 // 1 = front (bottom), -1 = back (top)
        var t = (depth + 1) / 2;
        items[i].style.transform = 'translate3d(' + (Math.sin(a) * rx) + 'px,' + (depth * ry) + 'px,0) scale(' + (0.66 + t * 0.44) + ')';
        items[i].style.opacity = 0.55 + t * 0.45;
        items[i].style.zIndex = depth > 0 ? 60 + Math.round(t * 10) : 10 + Math.round(t * 10);
      }
    }
    gsap.ticker.add(function (time, dt) {
      if (!active) return;
      // Base drift plus a push from scroll velocity.
      spin += (0.00022 + Math.min(Math.abs(lenis.velocity || 0), 40) * 0.00012) * dt;
      place();
    });
    place();
  })();

  /* ======================================================================
     3. STATS flip up + count; marquee drifts with scroll velocity
     ====================================================================== */
  var statGrid = $('.h3d-stats__grid');
  if (statGrid) {
    gsap.fromTo('[data-flip]', { rotationX: -85, y: 90, opacity: 0 }, {
      rotationX: 0, y: 0, opacity: 1, duration: 1.3, ease: 'expo.out', stagger: 0.08,
      scrollTrigger: {
        trigger: statGrid, start: 'top 82%', once: true,
        onEnter: function () {
          $$('[data-count]').forEach(function (el) {
            var o = { v: 0 }, target = +el.getAttribute('data-count');
            gsap.to(o, { v: target, duration: 2, ease: 'power3.out', onUpdate: function () { el.textContent = Math.round(o.v); } });
          });
        }
      }
    });
  }

  (function marquee() {
    var wrap = $('.h3d-marquee'); if (!wrap) return;
    var skew = $('.h3d-marquee__skew', wrap);
    var rows = $$('.h3d-marquee__row', wrap).map(function (el) {
      return { el: el, dir: +el.getAttribute('data-dir') || -1, x: 0, w: 0 };
    });
    var active = false, sk = 0;
    ScrollTrigger.create({
      trigger: wrap, start: 'top bottom', end: 'bottom top',
      onToggle: function (st) { active = st.isActive; },
      onRefresh: function () { rows.forEach(function (r) { r.w = r.el.scrollWidth / 2; }); }
    });
    gsap.ticker.add(function (t, dt) {
      if (!active) return;
      var v = lenis.velocity || 0;
      var dir = lenis.direction || 1;
      var speed = (0.05 + Math.min(Math.abs(v), 60) * 0.02) * dt;
      rows.forEach(function (r) {
        if (!r.w) r.w = r.el.scrollWidth / 2;
        r.x += r.dir * dir * speed;
        if (r.x <= -r.w) r.x += r.w;
        if (r.x > 0) r.x -= r.w;
        r.el.style.transform = 'translate3d(' + r.x + 'px,0,0)';
      });
      sk += (clamp(-v * 0.35, -12, 12) - sk) * 0.1;
      skew.style.transform = 'skewX(' + sk + 'deg)';
    });
  })();

  /* ======================================================================
     4. PROGRAMS — a vertical 3D wheel rolls one school up per scroll step
     while the details on the left swap in step with it.
     ====================================================================== */
  (function programs() {
    var sec = $('#programs'); if (!sec) return;
    var wheel = $('#h3dWheel');
    var panels = $$('.h3d-wheel__panel', sec);
    var shades = panels.map(function (p) { return $('.h3d-wheel__shade', p); });
    var items = $$('.h3d-prog__item', sec);
    var dots = $$('.h3d-prog__nav button', sec);
    var idx = $('#h3dProgIdx');
    var n = panels.length, step = 360 / n, r = 400, active = 0;

    function measure() {
      var ph = panels[0].offsetHeight;
      r = (ph / 2) / Math.tan(Math.PI / n) + ph * 0.1;
      panels.forEach(function (p, i) { p.style.transform = 'rotateX(' + (-i * step) + 'deg) translateZ(' + r + 'px)'; });
    }
    function render(p) {
      var q = dwell(p * (n - 1));
      var ang = q * step;
      wheel.style.transform = 'translateZ(' + (-r) + 'px) rotateY(' + (vw < 992 ? 0 : 16) + 'deg) rotateX(' + ang + 'deg)';
      for (var i = 0; i < n; i++) {
        var rel = ((i * step - ang) % 360 + 540) % 360 - 180;
        shades[i].style.opacity = Math.min(0.85, Math.abs(rel) / 70);
      }
      var a = Math.round(p * (n - 1));
      if (a !== active) {
        items[active].classList.remove('is-active');
        items[a].classList.add('is-active');
        dots[active].classList.remove('is-active');
        dots[a].classList.add('is-active');
        idx.textContent = (a < 9 ? '0' : '') + (a + 1);
        active = a;
      }
    }
    ScrollTrigger.create({
      trigger: sec, start: 'top top', end: 'bottom bottom',
      onRefresh: function (st) { measure(); render(st.progress); },
      onUpdate: function (st) { render(st.progress); }
    });
    measure(); render(0);

    // Clicking a wheel panel or a progress dot glides to that school.
    $$('[data-go]', sec).forEach(function (el) {
      el.addEventListener('click', function () {
        var i = +el.getAttribute('data-go');
        var top = sec.getBoundingClientRect().top + window.scrollY;
        lenis.scrollTo(top + (i / (n - 1)) * (sec.offsetHeight - vh), { duration: 1.4 });
      });
    });
  })();

  /* ======================================================================
     5. CAMPUS — the book tilts into view, then pages turn with the scroll
     ====================================================================== */
  (function book() {
    var sec = $('#h3dBookSec'); if (!sec) return;
    var bookEl = $('#h3dBook');
    var pages = $$('.h3d-page', sec);
    var shades = pages.map(function (p) { return $('.h3d-page__shade', p); });
    var n = pages.length;

    gsap.fromTo(bookEl, { rotationX: 55, y: function () { return vh * 0.3; }, scale: 0.8 }, {
      rotationX: 12, y: 0, scale: 1, ease: 'none',
      scrollTrigger: { trigger: sec, start: 'top bottom', end: 'top top', scrub: true, invalidateOnRefresh: true }
    });

    function render(p) {
      var q = dwell(clamp((p - 0.06) / 0.86, 0, 1) * n);
      for (var i = 0; i < n; i++) {
        var f = clamp(q - i, 0, 1);
        var z = (f < 0.5 ? (n - i) : (i + 1)) * 1.5 + Math.sin(f * Math.PI) * 60;
        pages[i].style.transform = 'translateZ(' + z + 'px) rotateY(' + (-180 * f) + 'deg)';
        shades[i].style.opacity = Math.sin(f * Math.PI) * 0.9;
      }
    }
    ScrollTrigger.create({
      trigger: sec, start: 'top top', end: 'bottom bottom',
      onUpdate: function (st) { render(st.progress); },
      onRefresh: function (st) { render(st.progress); }
    });
    render(0);
  })();

  /* ======================================================================
     6. WHY — pentagonal prism rotates one face per reason
     ====================================================================== */
  (function why() {
    var prism = $('#h3dPrism'); if (!prism) return;
    var items = $$('.h3d-why__item');
    var faces = items.length, active = 0;
    ScrollTrigger.create({
      trigger: items[0], endTrigger: items[faces - 1],
      start: 'center center', end: 'center center',
      onUpdate: function (st) {
        var q = dwell(st.progress * (faces - 1));
        prism.style.transform = 'rotateX(' + (q * 72) + 'deg)';
        var a = Math.round(st.progress * (faces - 1));
        if (a !== active) { items[active].classList.remove('is-active'); items[a].classList.add('is-active'); active = a; }
      }
    });
  })();

  /* ======================================================================
     7. PLACEMENTS — the deck rises, then fans out like a hand of cards
     ====================================================================== */
  (function place() {
    var root = $('#h3dPlace'); if (!root) return;
    var cards = $$('.h3d-deck__card', root);
    var cta = $('.h3d-place__cta', root);
    var mid = (cards.length - 1) / 2;
    function render(p) {
      var rise = smooth(clamp(p / 0.35, 0, 1));
      var fan = smooth(clamp((p - 0.3) / 0.45, 0, 1));
      var spread = Math.min(vw * (vw < 600 ? 0.11 : 0.15), 250);
      for (var i = 0; i < cards.length; i++) {
        var k = i - mid;
        cards[i].style.transform =
          'translate3d(' + (k * spread * fan) + 'px,' + ((1 - rise) * vh * 0.7 + k * k * 10 * fan + 20) + 'px,' + (-Math.abs(k) * 40 * fan + i) + 'px) ' +
          'rotateX(' + ((1 - rise) * 60) + 'deg) rotateY(' + (-k * 8 * fan) + 'deg) rotateZ(' + (k * 3 * (1 - fan) + k * 5 * fan) + 'deg)';
      }
      var c = smooth(clamp((p - 0.58) / 0.2, 0, 1));
      cta.style.opacity = c;
      cta.style.transform = 'translate3d(0,' + ((1 - c) * 20) + 'px,0)';
    }
    ScrollTrigger.create({
      trigger: root, start: 'top top', end: 'bottom bottom',
      onUpdate: function (st) { render(st.progress); },
      onRefresh: function (st) { render(st.progress); }
    });
    render(0);
  })();

  /* ======================================================================
     7b. PLACEMENT RECORD — verticals flip up in a wave; recruiter logos ride
         three counter-scrolling rows on a plane that tilts flat as it nears.
     ====================================================================== */
  (function recruit() {
    var verts = $$('[data-vert]');
    if (verts.length) {
      gsap.fromTo(verts, { rotationX: -75, y: 70, opacity: 0 }, {
        rotationX: 0, y: 0, opacity: 1, duration: 1.1, ease: 'expo.out',
        stagger: { each: 0.07, grid: [3, 3], from: 'start' },
        scrollTrigger: { trigger: verts[0].parentNode, start: 'top 80%', once: true }
      });
    }

    var plane = $('#h3dLogos'); if (!plane) return;
    gsap.fromTo(plane, { rotationX: 38, rotation: -5, scale: 0.86 }, {
      rotationX: 8, rotation: -2, scale: 1, ease: 'none',
      scrollTrigger: { trigger: plane, start: 'top bottom', end: 'bottom 40%', scrub: true }
    });
    var rows = $$('.h3d-logos__row', plane).map(function (el) {
      return { el: el, dir: +el.getAttribute('data-dir') || -1, x: 0, w: 0 };
    });
    var active = false;
    ScrollTrigger.create({
      trigger: plane, start: 'top bottom', end: 'bottom top',
      onToggle: function (st) { active = st.isActive; },
      onRefresh: function () { rows.forEach(function (r) { r.w = r.el.scrollWidth / 2; }); }
    });
    gsap.ticker.add(function (t, dt) {
      if (!active) return;
      var boost = 1 + Math.min(Math.abs(lenis.velocity || 0), 50) * 0.08;
      rows.forEach(function (r, i) {
        if (!r.w) r.w = r.el.scrollWidth / 2;
        r.x += r.dir * (0.035 + i * 0.008) * boost * dt;
        if (r.x <= -r.w) r.x += r.w;
        if (r.x > 0) r.x -= r.w;
        r.el.style.transform = 'translate3d(' + r.x + 'px,0,0)';
      });
    });
  })();

  /* ======================================================================
     7c. LEADERSHIP — portraits fly in from alternating sides, then tilt
         toward the cursor with a moving glare.
     ====================================================================== */
  (function leaders() {
    var cards = $$('[data-leader]');
    cards.forEach(function (el, i) {
      var side = i % 3 === 0 ? -1 : i % 3 === 2 ? 1 : 0;
      gsap.fromTo(el, {
        x: function () { return side * vw * 0.18; }, y: 140, z: -300,
        rotationY: side * -40, rotationX: 30, opacity: 0
      }, {
        x: 0, y: 0, z: 0, rotationY: 0, rotationX: 0, opacity: 1, ease: 'power2.out',
        scrollTrigger: { trigger: el, start: 'top bottom', end: 'top 60%', scrub: true, invalidateOnRefresh: true }
      });
      if (!finePointer) return;
      var card = $('.h3d-leader__card', el);
      var rx = gsap.quickTo(card, 'rotationX', { duration: 0.6, ease: 'power3' });
      var ry = gsap.quickTo(card, 'rotationY', { duration: 0.6, ease: 'power3' });
      el.addEventListener('mousemove', function (e) {
        var b = el.getBoundingClientRect();
        var px = (e.clientX - b.left) / b.width, py = (e.clientY - b.top) / b.height;
        ry((px - 0.5) * 16);
        rx((0.5 - py) * 14);
        card.style.setProperty('--gx', (px * 100) + '%');
        card.style.setProperty('--gy', (py * 100) + '%');
      });
      el.addEventListener('mouseleave', function () { rx(0); ry(0); });
    });
  })();

  /* ======================================================================
     8. LIFE — cards stand upright on a tilted table, then lie flat
     ====================================================================== */
  (function table() {
    var plane = $('#h3dTable'); if (!plane) return;
    var tiles = $$('.h3d-tile2', plane);
    var tl = gsap.timeline({ scrollTrigger: { trigger: plane, start: 'top bottom', end: 'top 25%', scrub: true } });
    tl.fromTo(plane, { rotationX: 62, scale: 0.7, y: 60 }, { rotationX: 0, scale: 1, y: 0, duration: 1, ease: 'power1.out' }, 0);
    tiles.forEach(function (t, i) {
      tl.fromTo(t, { rotationX: -78, z: 50, opacity: 0.35 }, { rotationX: 0, z: 0, opacity: 1, duration: 0.7, ease: 'power2.out' }, 0.1 + i * 0.07);
    });
  })();

  /* ======================================================================
     9. EVENTS — horizontal ride along a concave curved screen
     ====================================================================== */
  (function pano() {
    var root = $('#h3dPano'); if (!root) return;
    var track = $('.h3d-pano__track', root);
    var cards = $$('.h3d-pano__card', root);
    var imgs = cards.map(function (c) { return $('img', c); });
    var centers = [], maxX = 0;
    function measure() {
      track.style.transform = 'translate3d(0,0,0)';
      maxX = Math.max(0, track.scrollWidth - vw);
      centers = cards.map(function (c) { return c.offsetLeft + c.offsetWidth / 2; });
    }
    function render(p) {
      var x = -p * maxX;
      track.style.transform = 'translate3d(' + x + 'px,0,0)';
      for (var i = 0; i < cards.length; i++) {
        var d = clamp((centers[i] + x - vw / 2) / vw, -1.3, 1.3);
        cards[i].style.transform = 'translate3d(0,0,' + (Math.abs(d) * 160) + 'px) rotateY(' + (-d * 34) + 'deg)';
        imgs[i].style.transform = 'translate3d(' + (-d * 6) + '%,0,0)';
      }
    }
    ScrollTrigger.create({
      trigger: root, start: 'top top', end: 'bottom bottom',
      onRefreshInit: measure,
      onRefresh: function (st) { render(st.progress); },
      onUpdate: function (st) { render(st.progress); }
    });
    measure(); render(0);
  })();

  /* ======================================================================
     11. FINAL — a ring of photos orbits "Your story starts here"
     ====================================================================== */
  (function ring() {
    var root = $('#h3dFinal'); if (!root) return;
    var ringEl = $('#h3dRing');
    var items = $$('.h3d-ring__item', root);
    var n = items.length, r = 400;
    function measure() {
      r = Math.max(vw * (vw < 700 ? 0.55 : 0.4), 240);
      items.forEach(function (it, i) { it.style.transform = 'rotateY(' + (i * 360 / n) + 'deg) translateZ(' + r + 'px)'; });
    }
    function render(p) {
      var open = smooth(clamp(p / 0.35, 0, 1));
      var spin = -20 - p * 260;
      ringEl.style.transform = 'translateZ(' + (-r * 0.6) + 'px) rotateX(' + (-24 - (1 - open) * 46) + 'deg) rotateY(' + spin + 'deg) scale(' + (0.5 + open * 0.5) + ')';
      // Photos fade as they swing through the front, so the headline stays readable.
      for (var i = 0; i < n; i++) {
        var rel = ((i * 360 / n + spin) % 360 + 540) % 360 - 180;
        items[i].style.opacity = clamp((Math.abs(rel) - 18) / 40, 0.1, 1);
      }
    }
    ScrollTrigger.create({
      trigger: root, start: 'top bottom', end: 'bottom top',
      onRefresh: function (st) { measure(); render(st.progress); },
      onUpdate: function (st) { render(st.progress); }
    });
    measure(); render(0);
  })();

  /* ======================================================================
     Cursor + magnetic buttons (mouse devices only)
     ====================================================================== */
  if (finePointer) {
    var cur = $('.h3d-cursor');
    var label = $('span', cur);
    var xTo = gsap.quickTo(cur, 'x', { duration: 0.35, ease: 'power3' });
    var yTo = gsap.quickTo(cur, 'y', { duration: 0.35, ease: 'power3' });
    window.addEventListener('mousemove', function (e) { xTo(e.clientX); yTo(e.clientY); }, { passive: true });
    document.addEventListener('mouseover', function (e) {
      var t = e.target;
      var lab = t.closest && t.closest('[data-cursor]');
      var link = t.closest && t.closest('a, button, [role="button"], .h3d-cyl__panel');
      cur.classList.toggle('is-label', !!lab);
      cur.classList.toggle('is-link', !lab && !!link);
      if (lab) label.textContent = lab.getAttribute('data-cursor');
    });
    document.addEventListener('mouseleave', function () { cur.classList.add('is-hidden'); });
    document.addEventListener('mouseenter', function () { cur.classList.remove('is-hidden'); });

    $$('[data-magnetic]').forEach(function (btn) {
      var bx = gsap.quickTo(btn, 'x', { duration: 0.5, ease: 'power3' });
      var by = gsap.quickTo(btn, 'y', { duration: 0.5, ease: 'power3' });
      btn.addEventListener('mousemove', function (e) {
        var b = btn.getBoundingClientRect();
        bx((e.clientX - b.left - b.width / 2) * 0.35);
        by((e.clientY - b.top - b.height / 2) * 0.35);
      });
      btn.addEventListener('mouseleave', function () { bx(0); by(0); });
    });
  }

  /* ======================================================================
     Keep every trigger honest as images, fonts and includes change height.
     ====================================================================== */
  if (window.ResizeObserver) {
    var lastH = 0, timer = 0;
    new ResizeObserver(function () {
      var h = document.body.scrollHeight;
      if (Math.abs(h - lastH) < 2) return;
      lastH = h;
      clearTimeout(timer);
      timer = setTimeout(function () { ScrollTrigger.refresh(); }, 200);
    }).observe(document.body);
  }
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { ScrollTrigger.refresh(); });
  window.addEventListener('load', function () { ScrollTrigger.refresh(); });
})();

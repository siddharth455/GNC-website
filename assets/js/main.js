/* GNC School Landing Pages — 2026. Vanilla JS, no dependencies. */
(function () {
  'use strict';

  var $ = function (sel, ctx) { return (ctx || document).querySelector(sel); };
  var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); };
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* Run callback once when element enters the viewport */
  function onVisible(els, cb, opts) {
    if (!('IntersectionObserver' in window)) { els.forEach(cb); return; }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { io.unobserve(en.target); cb(en.target); } });
    }, opts || { threshold: 0.25 });
    els.forEach(function (el) { io.observe(el); });
  }

  /* Track whether an element is on screen (for pausing autoplay) */
  function watchVisibility(el, cb) {
    if (!('IntersectionObserver' in window)) { cb(true); return; }
    new IntersectionObserver(function (en) { cb(en[0].isIntersecting); }, { threshold: 0.15 }).observe(el);
  }

  /* ---------------- Shared autoplay engine ----------------
     Every carousel / slider uses this so they all behave the same:
     - advances every `ms` while on screen and the browser tab is visible
     - pauses while a mouse hovers it or a keyboard user focuses inside it
     - any manual navigation (arrows, dots, tabs, swipe, drag, wheel) restarts the
       countdown and holds autoplay for RESUME_AFTER ms — it never stops for good.
     Set AUTOPLAY_REDUCED_MOTION = false to disable autoplay for visitors whose
     OS asks for reduced motion (Windows "Animation effects" off, macOS "Reduce motion"). */
  var AUTOPLAY_REDUCED_MOTION = true;
  var RESUME_AFTER = 8000;
  var players = [];
  var smooth = reduceMotion ? 'auto' : 'smooth';

  function Autoplay(fn, ms) {
    var t = null, hovered = false, focused = false, visible = false, holdUntil = 0;
    var enabled = !!ms && (AUTOPLAY_REDUCED_MOTION || !reduceMotion);
    function clear() { if (t) { clearTimeout(t); t = null; } }
    function schedule() {
      clear();
      if (!enabled || hovered || focused || !visible || document.hidden) return;
      var wait = Math.max(ms, holdUntil - Date.now());
      t = setTimeout(function () {
        t = null;
        if (Date.now() < holdUntil) { schedule(); return; }
        fn();
        schedule();
      }, wait);
    }
    var api = {
      setVisible: function (v) { visible = v; schedule(); },
      hover: function (v) { hovered = v; schedule(); },
      focus: function (v) { focused = v; schedule(); },
      interact: function () { holdUntil = Date.now() + RESUME_AFTER; schedule(); },
      reset: function () { holdUntil = 0; schedule(); }, // manual nav, then keep autoplaying at the normal pace
      restart: schedule
    };
    players.push(api);
    return api;
  }
  document.addEventListener('visibilitychange', function () { players.forEach(function (p) { p.restart(); }); });

  /* Wire the standard pause/hold behaviour onto a slider's elements */
  function bindAutoplay(auto, els, opts) {
    opts = opts || {};
    var hold = opts.onInteract || auto.interact;
    els.filter(Boolean).forEach(function (el) {
      // Mouse only: on touch screens mouseenter fires on tap and mouseleave never comes,
      // which used to leave sliders paused forever on phones.
      if (opts.hover !== false) {
        el.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') auto.hover(true); });
        el.addEventListener('pointerleave', function (e) { if (e.pointerType === 'mouse') auto.hover(false); });
      }
      // Keyboard focus pauses; a mouse click on an arrow (focus without :focus-visible) does not
      el.addEventListener('focusin', function (e) {
        var kb = true; try { kb = e.target.matches(':focus-visible'); } catch (err) { /* old browser */ }
        if (kb) auto.focus(true);
      });
      el.addEventListener('focusout', function (e) { if (!el.contains(e.relatedTarget)) auto.focus(false); });
      el.addEventListener('touchstart', hold, { passive: true });
      el.addEventListener('pointerdown', hold);
      if (opts.wheel) el.addEventListener('wheel', function (e) { if (Math.abs(e.deltaX) > Math.abs(e.deltaY)) hold(); }, { passive: true });
    });
  }

  /* Touch swipe for fade sliders (tracks scroll natively) */
  function onSwipe(el, cb) {
    var sx = null, sy = 0;
    el.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; sy = e.touches[0].clientY; }, { passive: true });
    el.addEventListener('touchend', function (e) {
      if (sx === null) return;
      var dx = e.changedTouches[0].clientX - sx, dy = e.changedTouches[0].clientY - sy; sx = null;
      if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy)) cb(dx < 0 ? 1 : -1);
    }, { passive: true });
  }

  /* ---------------- Shared right-to-left slide helpers ---------------- */
  /* Move an element horizontally; animate=false jumps there instantly (used to park the next slide on the right) */
  function place(el, pct, animate) {
    el.style.transition = animate ? '' : 'none';
    el.style.transform = pct ? 'translate3d(' + pct + '%,0,0)' : 'translate3d(0,0,0)';
  }
  /* Slide `incoming` into view and push `outgoing` out. dir 1 = right→left, -1 = left→right */
  function slideSwap(incoming, outgoing, dir) {
    if (!outgoing || incoming === outgoing) { place(incoming, 0, false); return; }
    place(incoming, dir > 0 ? 100 : -100, false);
    void incoming.offsetWidth; // commit the parked position before animating
    place(incoming, 0, true);
    place(outgoing, dir > 0 ? -100 : 100, true);
  }

  /* ---------------- Header ---------------- */
  var header = $('.site-header');
  var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 8); };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // Scroll-spy for primary nav
  var spyLinks = $$('.header__nav a[data-spy]');
  if ('IntersectionObserver' in window && spyLinks.length) {
    var spyIO = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        spyLinks.forEach(function (a) { a.classList.toggle('is-current', a.dataset.spy === en.target.id); });
      });
    }, { rootMargin: '-45% 0px -50% 0px' });
    spyLinks.forEach(function (a) { var s = document.getElementById(a.dataset.spy); if (s) spyIO.observe(s); });
  }

  // Mobile menu
  var menu = $('#mobileMenu');
  var burger = $('[data-menu-open]');
  var menuTimer;
  function openMenu() {
    clearTimeout(menuTimer);
    menu.hidden = false;
    void menu.offsetWidth; // force reflow so the slide-in transition runs
    menu.classList.add('is-open');
    burger.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
    var first = $('.mobile-menu__close', menu); if (first) first.focus();
  }
  function closeMenu() {
    if (menu.hidden || !menu.classList.contains('is-open')) return;
    menu.classList.remove('is-open');
    burger.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
    clearTimeout(menuTimer);
    menuTimer = setTimeout(function () { menu.hidden = true; }, 320);
  }
  if (menu && burger) {
    burger.addEventListener('click', openMenu);
    $$('[data-menu-close]', menu).forEach(function (el) { el.addEventListener('click', closeMenu); });
    menu.addEventListener('click', function (e) { if (e.target === menu) closeMenu(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { closeMenu(); closeTalk(); } });
    window.addEventListener('resize', function () { if (window.innerWidth > 1024) closeMenu(); });
  }

  /* ---------------- Apply / form ---------------- */
  var formWrap = $('#apply');
  $$('[data-apply]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      if (!formWrap) return;
      e.preventDefault();
      formWrap.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
      formWrap.classList.remove('is-flash');
      void formWrap.offsetWidth;
      formWrap.classList.add('is-flash');
      setTimeout(function () {
        var field = $('input:not([type=hidden]), select, textarea', formWrap);
        if (field) field.focus({ preventScroll: true });
      }, 650);
    });
  });

  // Floating "Register Now": hidden while the hero/form is on screen
  var floatBtn = $('.float-register');
  var hero = $('.hero');
  if (floatBtn && hero && 'IntersectionObserver' in window) {
    floatBtn.classList.add('is-hidden');
    new IntersectionObserver(function (en) { floatBtn.classList.toggle('is-hidden', en[0].isIntersecting); }, { threshold: 0.05 }).observe(hero);
  }

  /* ---------------- Horizontal tracks (cards) ---------------- */
  function initTrack(track) {
    var name = track.dataset.track;
    var arrowsEl = $('[data-arrows="' + name + '"]');
    var prev = arrowsEl && $('[data-dir="-1"]', arrowsEl);
    var next = arrowsEl && $('[data-dir="1"]', arrowsEl);

    function step() {
      var card = Array.prototype.find.call(track.children, function (c) { return c.offsetParent !== null && c.offsetWidth; });
      var gap = parseFloat(getComputedStyle(track).columnGap) || 12;
      return card ? card.offsetWidth + gap : track.clientWidth * 0.8;
    }
    function update() {
      var max = track.scrollWidth - track.clientWidth - 2;
      // Arrows loop (like autoplay), so they stay enabled; hidden only when nothing overflows
      if (arrowsEl) arrowsEl.style.visibility = max <= 2 ? 'hidden' : '';
    }
    function go(dir) {
      var max = track.scrollWidth - track.clientWidth - 2;
      if (max <= 0) return;
      if (dir > 0 && track.scrollLeft >= max) track.scrollTo({ left: 0, behavior: smooth });          // loop to start
      else if (dir < 0 && track.scrollLeft <= 2) track.scrollTo({ left: max + 2, behavior: smooth }); // loop to end
      else track.scrollBy({ left: dir * step(), behavior: smooth });
    }
    if (prev) prev.addEventListener('click', function () { go(-1); auto.interact(); });
    if (next) next.addEventListener('click', function () { go(1); auto.interact(); });
    track.addEventListener('scroll', function () { window.requestAnimationFrame(update); }, { passive: true });
    window.addEventListener('resize', update);
    update();

    // Mouse drag-to-scroll (touch scrolls natively)
    var down = false, startX = 0, startLeft = 0, moved = false;
    track.addEventListener('pointerdown', function (e) {
      if (e.pointerType !== 'mouse' || e.button !== 0) return;
      down = true; moved = false; startX = e.clientX; startLeft = track.scrollLeft;
    });
    window.addEventListener('pointermove', function (e) {
      if (!down) return;
      var dx = e.clientX - startX;
      if (Math.abs(dx) > 5) { moved = true; track.classList.add('is-dragging'); }
      if (moved) track.scrollLeft = startLeft - dx;
    });
    window.addEventListener('pointerup', function () {
      if (!down) return;
      down = false;
      if (moved) {
        track.classList.remove('is-dragging');
        var s = step(); track.scrollTo({ left: Math.round(track.scrollLeft / s) * s, behavior: 'smooth' });
      }
    });
    track.addEventListener('click', function (e) { if (moved) { e.preventDefault(); e.stopPropagation(); moved = false; } }, true);

    var auto = Autoplay(function () {
      if (down || track.classList.contains('is-expanded')) return; // dragging, or stories grid opened
      go(1);
    }, track.dataset.autoplay ? +track.dataset.autoplay : ({ pkg: 5000, explore: 5000, alumni: 4000, stories: 5000, courses: 4500 }[name] || 0));
    bindAutoplay(auto, [track, arrowsEl], { wheel: true });
    watchVisibility(track, auto.setVisible);
    track._update = update;
    track._hold = auto.interact;
  }
  $$('[data-track]').forEach(initTrack);

  /* ---------------- Scholarship benefits slider (Kalpana Chawla) ----------------
     Photo and orange text card slide together, right → left, on autoplay.
     Arrows / swipe go either way; autoplay then continues at its normal pace. */
  $$('[data-slider]').forEach(function (root) {
    var name = root.dataset.slider;
    var imgs = $$('[data-slide]', root), texts = $$('[data-slide-text]', root);
    var i = 0;
    imgs.concat(texts).forEach(function (el, k) { place(el, (k % imgs.length) === 0 ? 0 : 100, false); });
    function show(n, dir) {
      var old = i;
      i = (n + imgs.length) % imgs.length;
      if (i === old) return;
      dir = dir || 1;
      [imgs, texts].forEach(function (list) {
        list.forEach(function (el, k) {
          el.classList.toggle('is-active', k === i);
          el.setAttribute('aria-hidden', k === i ? 'false' : 'true');
        });
        if (list[i]) slideSwap(list[i], list[old], dir);
      });
      // make sure the next photo is ready before it slides in
      var nxt = imgs[(i + 1) % imgs.length] && $('img[loading=lazy]', imgs[(i + 1) % imgs.length]);
      if (nxt) nxt.loading = 'eager';
    }
    var auto = Autoplay(function () { show(i + 1, 1); }, +root.dataset.autoplay || 5000);
    $$('[data-arrows="' + name + '"] [data-dir]').forEach(function (b) {
      b.addEventListener('click', function () { var d = +b.dataset.dir; show(i + d, d); auto.reset(); });
    });
    onSwipe(root, function (d) { show(i + d, d); auto.reset(); });
    bindAutoplay(auto, [root], { hover: root.dataset.hoverPause !== 'false', onInteract: auto.reset });
    watchVisibility(root, auto.setVisible);
    texts.forEach(function (el, k) { el.setAttribute('aria-hidden', k === 0 ? 'false' : 'true'); });
    onVisible([root], function () { imgs.forEach(function (f) { var im = $('img', f); if (im) im.loading = 'eager'; }); }, { rootMargin: '600px 0px' });
  });

  /* ---------------- Tabs (why / admissions) ---------------- */
  $$('[data-tabs]').forEach(function (root) {
    var name = root.dataset.tabs;
    var tabs = $$('[data-tab]', root), panels = $$('[data-panel]', root);
    var i = 0;
    function select(n, focus) {
      i = (n + tabs.length) % tabs.length;
      tabs.forEach(function (t, k) {
        var on = k === i;
        t.setAttribute('aria-selected', on ? 'true' : 'false');
        t.tabIndex = on ? 0 : -1;
      });
      panels.forEach(function (p, k) {
        var on = k === i;
        p.classList.toggle('is-active', on);
        p.setAttribute('aria-hidden', on ? 'false' : 'true');
        if (on) $$('iframe[data-src]', p).forEach(function (f) { f.src = f.dataset.src; f.removeAttribute('data-src'); });
      });
      if (focus) tabs[i].focus();
    }
    // Admissions tabs stay manual on purpose: panes differ in height and one holds a Google Map,
    // so auto-switching would make the page jump. Opt in with data-autoplay="ms".
    var auto = Autoplay(function () { select(i + 1); }, +root.dataset.autoplay || 0);
    tabs.forEach(function (t, k) {
      t.addEventListener('click', function () { select(k); auto.interact(); });
      if (root.dataset.tabs === 'why') t.addEventListener('mouseenter', function () { if (window.matchMedia('(hover: hover)').matches) { select(k); auto.interact(); } });
      t.addEventListener('keydown', function (e) {
        var keys = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 };
        if (keys[e.key]) { e.preventDefault(); select(i + keys[e.key], true); auto.interact(); }
        if (e.key === 'Home') { e.preventDefault(); select(0, true); auto.interact(); }
        if (e.key === 'End') { e.preventDefault(); select(tabs.length - 1, true); auto.interact(); }
      });
    });
    $$('[data-arrows="' + name + '"] [data-dir]').forEach(function (b) {
      b.addEventListener('click', function () { select(i + (+b.dataset.dir)); auto.interact(); });
    });
    var mediaEl = $('.why__media', root);
    if (mediaEl) onSwipe(mediaEl, function (d) { select(i + d); auto.interact(); });
    bindAutoplay(auto, [root]);
    watchVisibility(root, auto.setVisible);
    select(0);
  });

  /* ---------------- Campus life slider ----------------
     Auto carousel: every image slides in from the right and exits to the left.
     Facilities → Our Labs → Events play one after another and loop forever.
     Dots, arrows, tabs and swipe still work; autoplay simply carries on from there. */
  var campus = $('[data-campus]');
  if (campus) (function () {
    var setEls = {}, sets = {}, order = [];
    $$('[data-set]', campus).forEach(function (s) { setEls[s.dataset.set] = s; sets[s.dataset.set] = $$('.campus__slide', s); order.push(s.dataset.set); });
    var setBtns = $$('[data-campus-set]', campus);
    var dotsWrap = $('.campus__dots', campus);
    var capT = $('[data-cap-title]', campus), capS = $('[data-cap-sub]', campus);
    var cur = order[0], idx = 0;

    function load(slide) { var im = slide && $('img[data-src]', slide); if (im) { im.src = im.dataset.src; im.removeAttribute('data-src'); } }
    function buildDots() {
      dotsWrap.innerHTML = '';
      sets[cur].forEach(function (s, k) {
        var b = document.createElement('button');
        b.type = 'button';
        b.setAttribute('aria-label', 'Slide ' + (k + 1) + ': ' + s.dataset.title);
        b.addEventListener('click', function () { if (k !== idx) show(k, k > idx ? 1 : -1); auto.reset(); });
        dotsWrap.appendChild(b);
      });
    }
    function paint() {
      var list = sets[cur];
      load(list[idx]); load(list[(idx + 1) % list.length]);
      // last slide of this set → warm up the first image of the next set (autoplay goes there next)
      if (idx === list.length - 1) load(sets[order[(order.indexOf(cur) + 1) % order.length]][0]);
      list.forEach(function (s, k) { s.classList.toggle('is-active', k === idx); s.setAttribute('aria-hidden', k === idx ? 'false' : 'true'); });
      $$('button', dotsWrap).forEach(function (d, k) { d.setAttribute('aria-current', k === idx ? 'true' : 'false'); });
      capT.textContent = list[idx].dataset.title;
      capS.textContent = list[idx].dataset.sub;
    }
    function show(n, dir) {
      var list = sets[cur], old = idx;
      idx = (n + list.length) % list.length;
      paint();
      slideSwap(list[idx], list[old], dir || 1);
    }
    function selectSet(key, n, dir) {
      if (!sets[key]) return;
      var prevKey = cur;
      cur = key; idx = ((n || 0) % sets[key].length + sets[key].length) % sets[key].length;
      // inside the incoming set: target slide in place, all others parked on the right
      sets[key].forEach(function (s, k) { place(s, k === idx ? 0 : 100, false); });
      order.forEach(function (k) { setEls[k].classList.toggle('is-active', k === key); });
      setBtns.forEach(function (b) { b.setAttribute('aria-selected', b.dataset.campusSet === key ? 'true' : 'false'); });
      buildDots();
      paint();
      if (prevKey !== key) slideSwap(setEls[key], setEls[prevKey], dir || (order.indexOf(key) > order.indexOf(prevKey) ? 1 : -1));
    }
    var auto = Autoplay(function () {
      if (idx + 1 < sets[cur].length) show(idx + 1, 1);
      else selectSet(order[(order.indexOf(cur) + 1) % order.length], 0, 1); // next set also enters from the right
    }, +campus.dataset.autoplay || 4000);
    setBtns.forEach(function (b) { b.addEventListener('click', function () { selectSet(b.dataset.campusSet); auto.reset(); }); });
    $$('[data-arrows="campus"] [data-dir]').forEach(function (b) { b.addEventListener('click', function () { var d = +b.dataset.dir; show(idx + d, d); auto.reset(); }); });

    onSwipe(campus, function (d) { show(idx + d, d); auto.reset(); });
    bindAutoplay(auto, [campus], { hover: campus.dataset.hoverPause !== 'false', onInteract: auto.reset });

    // Links elsewhere on the page that open a specific tab/slide
    $$('[data-campus-tab]').forEach(function (a) {
      a.addEventListener('click', function () { selectSet(a.dataset.campusTab, +(a.dataset.campusIndex || 0)); auto.reset(); });
    });

    // initial layout: first set showing, other sets parked on the right
    order.forEach(function (k, i) { place(setEls[k], i === 0 ? 0 : 100, false); });
    selectSet(cur);
    // Defer image loading until the section is near; autoplay only while actually on screen
    onVisible([campus], paint, { rootMargin: '400px 0px' });
    watchVisibility(campus, auto.setVisible);
  })();

  /* ---------------- Course search (hero) ---------------- */
  var search = $('[data-course-search]');
  if (search) (function () {
    var input = $('input', search), list = $('ul', search);
    var cards = $$('.course-card[data-course]');
    var track = $('[data-track="courses"]');
    var empty = $('.course-empty');
    var active = -1, matches = [];

    function filter(q) {
      q = q.trim().toLowerCase();
      matches = cards.filter(function (c) {
        return !q || q.split(/\s+/).every(function (w) { return c.dataset.course.indexOf(w) > -1; });
      });
      cards.forEach(function (c) { c.classList.toggle('is-hidden', matches.indexOf(c) === -1); c.classList.remove('is-match'); });
      if (empty) empty.hidden = matches.length > 0;
      if (track && track._update) track._update();
      render(q);
    }
    function render(q) {
      list.innerHTML = '';
      active = -1;
      if (!q) { list.hidden = true; input.setAttribute('aria-expanded', 'false'); return; }
      if (!matches.length) {
        list.innerHTML = '<li class="is-empty">No course found — try another keyword</li>';
      } else {
        matches.forEach(function (c, k) {
          var li = document.createElement('li');
          li.setAttribute('role', 'option');
          li.id = 'opt-' + k;
          li.innerHTML = '<span></span><small></small>';
          li.firstChild.textContent = $('h3', c).textContent;
          li.lastChild.textContent = $('.course-card__meta span', c).textContent;
          li.addEventListener('mousedown', function (e) { e.preventDefault(); go(c); });
          list.appendChild(li);
        });
      }
      list.hidden = false;
      input.setAttribute('aria-expanded', 'true');
    }
    function go(card) {
      list.hidden = true;
      input.setAttribute('aria-expanded', 'false');
      var target = card || matches[0];
      document.getElementById('programs').scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
      if (target && track) {
        if (track._hold) track._hold(); // keep autoplay from scrolling away from the found course
        setTimeout(function () {
          track.scrollTo({ left: target.offsetLeft - track.offsetLeft, behavior: 'smooth' });
          target.classList.add('is-match');
          setTimeout(function () { target.classList.remove('is-match'); }, 2600);
        }, 450);
      }
    }
    input.addEventListener('input', function () { filter(input.value); });
    input.addEventListener('focus', function () { if (input.value) filter(input.value); });
    input.addEventListener('blur', function () { setTimeout(function () { list.hidden = true; input.setAttribute('aria-expanded', 'false'); }, 120); });
    input.addEventListener('keydown', function (e) {
      var opts = $$('[role=option]', list);
      if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
        e.preventDefault();
        if (!opts.length) return;
        active = (active + (e.key === 'ArrowDown' ? 1 : -1) + opts.length) % opts.length;
        opts.forEach(function (o, k) { o.setAttribute('aria-selected', k === active ? 'true' : 'false'); });
        input.setAttribute('aria-activedescendant', opts[active].id);
      }
      if (e.key === 'Escape') { list.hidden = true; }
    });
    search.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!input.value.trim()) { filter(''); go(cards[0]); return; }
      go(active > -1 ? matches[active] : matches[0]);
    });
  })();

  /* ---------------- Count-up numbers ---------------- */
  function countUp(el) {
    var raw = el.dataset.count, m = raw.match(/[\d.]+/);
    if (!m || reduceMotion) return;
    var target = parseFloat(m[0]), dec = (m[0].split('.')[1] || '').length;
    var pre = raw.slice(0, m.index), post = raw.slice(m.index + m[0].length);
    var t0 = null, dur = 1400;
    function frame(t) {
      if (!t0) t0 = t;
      var p = Math.min((t - t0) / dur, 1), e = 1 - Math.pow(1 - p, 3);
      el.textContent = pre + (target * e).toFixed(dec) + post;
      if (p < 1) requestAnimationFrame(frame); else el.textContent = raw;
    }
    el.textContent = pre + (0).toFixed(dec) + post;
    requestAnimationFrame(frame);
  }
  onVisible($$('[data-count]'), countUp, { threshold: 0.6 });

  /* ---------------- Reveal ---------------- */
  onVisible($$('[data-reveal], .bars'), function (el) { el.classList.add('is-in'); }, { threshold: 0.3 });

  /* ---------------- Expand stories ---------------- */
  $$('[data-expand]').forEach(function (b) {
    var track = $('[data-track="' + b.dataset.expand + '"]');
    var label = $('span', b), arrows = $('[data-arrows="' + b.dataset.expand + '"]');
    b.addEventListener('click', function () {
      var open = track.classList.toggle('is-expanded');
      b.setAttribute('aria-expanded', open ? 'true' : 'false');
      label.textContent = open ? 'Show Less' : 'Read All Reviews';
      if (arrows) arrows.hidden = open;
      if (track._hold) track._hold();
      if (!open) { track.scrollLeft = 0; if (track._update) track._update(); track.closest('section').scrollIntoView({ behavior: smooth, block: 'start' }); }
    });
  });

  /* ---------------- Read more clamp ---------------- */
  $$('[data-clamp-toggle]').forEach(function (b) {
    var box = b.previousElementSibling;
    b.addEventListener('click', function () {
      var open = box.classList.toggle('is-open');
      b.textContent = open ? 'Read Less' : 'Read More';
      b.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  });

  /* ---------------- Accreditation list gentle auto-scroll ---------------- */
  $$('[data-autoscroll]').forEach(function (list) {
    var dir = 1;
    var auto = Autoplay(function () {
      var max = list.scrollHeight - list.clientHeight;
      if (max <= 0) return;
      if (list.scrollTop >= max - 1) dir = -1; else if (list.scrollTop <= 0) dir = 1;
      var row = list.firstElementChild ? list.firstElementChild.offsetHeight : 61;
      list.scrollBy({ top: dir * row, behavior: smooth });
    }, +list.dataset.autoscroll || 2200);
    bindAutoplay(auto, [list], {});
    list.addEventListener('wheel', auto.interact, { passive: true });
    watchVisibility(list, auto.setVisible);
  });

  /* ---------------- Talk to us ---------------- */
  var talkBtn = $('[data-talk-toggle]'), talkMenu = $('#talkMenu');
  function closeTalk() { if (talkMenu && !talkMenu.hidden) { talkMenu.hidden = true; talkBtn.setAttribute('aria-expanded', 'false'); } }
  if (talkBtn) {
    talkBtn.addEventListener('click', function (e) {
      e.stopPropagation();
      var open = talkMenu.hidden;
      talkMenu.hidden = !open;
      talkBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    document.addEventListener('click', function (e) { if (!e.target.closest('[data-talk]')) closeTalk(); });
  }
})();

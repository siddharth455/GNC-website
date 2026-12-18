<?php
/**
 * testimoni.php
 * ---------------------------------------------------------------------------
 * "Our Students Success Story!" horizontal carousel section.
 * Uses only #0f9af1 (blue) and #da6b2a (orange) as brand accent colors.
 */

$gncTestimonials = [
  [
    'first' => 'Gaurav',
    'last'  => 'Rana',
    'img'   => 'images/stories/Gaurav Rana.webp',
    'alt'   => 'Gaurav Rana - Guru Nanak College Student',
    'stars' => 5,
    'quote' => 'The college focuses on overall development — not just studies, but confidence, skills, and character.'
  ],
  [
    'first' => 'Karan',
    'last'  => '',
    'img'   => 'images/stories/Karan.webp',
    'alt'   => 'Karan - Guru Nanak College Student',
    'stars' => 5,
    'quote' => 'The supportive environment and approachable teachers make learning enjoyable and stress-free.'
  ],
  [
    'first' => 'Komal',
    'last'  => 'Pundir',
    'img'   => 'images/stories/Komal Pundir.webp',
    'alt'   => 'Komal Pundir - Guru Nanak College Student',
    'stars' => 5,
    'quote' => 'The placement cell at GNC is outstanding! Workshops and mock interviews prepared me well and helped me secure my internship.'
  ],
  [
    'first' => 'Rohan',
    'last'  => 'Nainwal',
    'img'   => 'images/stories/Rohan Nainwal.webp',
    'alt'   => 'Rohan Nainwal - Guru Nanak College Student',
    'stars' => 5,
    'quote' => 'Life at GNC is truly transformative — from academics to personal growth, every experience has shaped me for the better.'
  ],
  [
    'first' => 'Rohit',
    'last'  => 'Maheshwari',
    'img'   => 'images/stories/Rohit Maheshwari.webp',
    'alt'   => 'Rohit Maheshwari - Guru Nanak College Student',
    'stars' => 5,
    'quote' => 'The faculty is incredibly supportive, always ready to help us excel academically and pursue our dreams with confidence.'
  ],
  [
    'first' => 'Shivani',
    'last'  => 'Bhatt',
    'img'   => 'images/stories/Shivani Bhatt.webp',
    'alt'   => 'Shivani Bhatt - Guru Nanak College Student',
    'stars' => 5,
    'quote' => 'The serene campus and well-equipped facilities make it easy to focus on academics and conduct research effectively.'
  ]
];
?>

<section class="gnc-ts-section" id="student-stories" aria-label="Our Students Success Story">
  <div class="gnc-ts-left">
    <h2 class="gnc-ts-title">Our Students<br>Success Story!</h2>
    <p class="gnc-ts-subtitle">
      Hear from our students as they share their experiences, achievements, and the journey that shaped their success. Their stories reflect the learning, growth, and community that define our campus life.
    </p>
    <div class="gnc-ts-controls">
      <a href="campus-life" class="gnc-ts-cta">
        <span>READ ALL REVIEWS</span>
        <span class="gnc-ts-cta-circle" aria-hidden="true"><i class="fa-solid fa-arrow-right"></i></span>
      </a>
      <button type="button" class="gnc-ts-nav-btn" id="gncTsPrev" aria-label="Previous student story">
        <i class="fa-solid fa-arrow-left"></i>
      </button>
      <button type="button" class="gnc-ts-nav-btn" id="gncTsNext" aria-label="Next student story">
        <i class="fa-solid fa-arrow-right"></i>
      </button>
    </div>
  </div>

  <div class="gnc-ts-viewport">
    <div class="gnc-ts-track" id="gncTsTrack">
      <?php foreach ($gncTestimonials as $item): ?>
        <article class="gnc-ts-card">
          <div class="gnc-ts-photo">
            <img src="<?= htmlspecialchars($item['img'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($item['alt'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
          </div>
          <div class="gnc-ts-body">
            <h3 class="gnc-ts-name"><?= htmlspecialchars($item['first'], ENT_QUOTES, 'UTF-8') ?><?= $item['last'] !== '' ? ' ' . htmlspecialchars($item['last'], ENT_QUOTES, 'UTF-8') : '' ?></h3>
            <div class="gnc-ts-stars" aria-label="5 out of 5 stars">
              <?php for ($s = 0; $s < (int)$item['stars']; $s++): ?>
                <i class="fa-solid fa-star" aria-hidden="true"></i>
              <?php endfor; ?>
            </div>
            <p class="gnc-ts-quote"><?= htmlspecialchars($item['quote'], ENT_QUOTES, 'UTF-8') ?></p>
            <span class="gnc-ts-quote-mark" aria-hidden="true">&rdquo;</span>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<style>
  .gnc-ts-section {
    width: min(1240px, calc(100% - 48px));
    height: 500px;
    margin: 48px auto;
    background: #0f9af1;
    border-radius: 24px;
    padding: 24px 0 24px 44px;
    display: grid;
    grid-template-columns: 340px 1fr;
    gap: 32px;
    align-items: center;
    overflow: hidden;
    font-family: 'Poppins', sans-serif;
    box-sizing: border-box;
    box-shadow: 0 14px 36px rgba(15, 154, 241, 0.22);
  }

  .gnc-ts-left {
    color: #ffffff;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
  }

  .gnc-ts-title {
    font-size: clamp(28px, 2.7vw, 38px);
    font-weight: 800;
    line-height: 1.14;
    color: #ffffff;
    margin: 0 0 14px 0;
  }

  .gnc-ts-subtitle {
    font-size: 13.5px;
    line-height: 1.6;
    color: rgba(255, 255, 255, 0.92);
    margin: 0 0 26px 0;
  }

  .gnc-ts-controls {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
  }

  .gnc-ts-cta {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    background: #ffffff;
    color: #111111 !important;
    text-decoration: none !important;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.4px;
    text-transform: uppercase;
    padding: 6px 6px 6px 20px;
    border-radius: 9999px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    white-space: nowrap;
  }

  .gnc-ts-cta:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.14);
  }

  .gnc-ts-cta-circle {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #0f9af1;
    color: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    transition: background-color 0.2s ease;
  }

  .gnc-ts-cta:hover .gnc-ts-cta-circle {
    background: #da6b2a;
  }

  .gnc-ts-nav-btn {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    border: 1.5px solid rgba(255, 255, 255, 0.65);
    background: transparent;
    color: #ffffff;
    font-size: 13px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background-color 0.2s ease, border-color 0.2s ease;
  }

  .gnc-ts-nav-btn:hover {
    background: #da6b2a;
    border-color: #da6b2a;
  }

  .gnc-ts-viewport {
    width: 100%;
    overflow: hidden;
  }

  .gnc-ts-track {
    display: flex;
    align-items: stretch;
    gap: 18px;
    transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
    will-change: transform;
  }

  .gnc-ts-card {
    flex: 0 0 calc((100% - 36px) / 2.65);
    border-radius: 18px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    background: #0b0d12;
    box-shadow: 0 10px 28px rgba(0, 0, 0, 0.18);
  }

  .gnc-ts-photo {
    position: relative;
    width: 100%;
    aspect-ratio: 1 / 1;
    background: #ffffff;
    overflow: hidden;
    flex-shrink: 0;
  }

  .gnc-ts-photo img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    object-position: center;
    display: block;
  }

  .gnc-ts-name {
    margin: 0 0 5px;
    font-size: 17px;
    font-weight: 800;
    line-height: 1.2;
    color: #ffffff;
  }

  .gnc-ts-body {
    position: relative;
    flex: 1;
    background: #0b0d12;
    padding: 12px 18px 14px;
    display: flex;
    flex-direction: column;
  }

  .gnc-ts-stars {
    display: flex;
    align-items: center;
    gap: 4px;
    color: #da6b2a;
    font-size: 13px;
    margin-bottom: 6px;
  }

  .gnc-ts-quote {
    font-size: 12px;
    line-height: 1.45;
    color: rgba(255, 255, 255, 0.9);
    margin: 0;
    padding-right: 26px;
    display: -webkit-box;
    -webkit-line-clamp: 4;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  .gnc-ts-quote-mark {
    position: absolute;
    right: 16px;
    bottom: 10px;
    font-family: Georgia, serif;
    font-size: 46px;
    line-height: 0.7;
    font-weight: 700;
    color: #da6b2a;
    pointer-events: none;
  }

  @media (max-width: 1120px) {
    .gnc-ts-section {
      grid-template-columns: 280px 1fr;
      padding: 24px 0 24px 28px;
      gap: 24px;
    }
    .gnc-ts-card {
      flex: 0 0 calc((100% - 18px) / 2.2);
    }
  }

  @media (max-width: 991px) {
    .gnc-ts-section {
      height: auto;
      grid-template-columns: 1fr;
      padding: 32px 24px;
      gap: 24px;
    }
    .gnc-ts-card {
      flex: 0 0 calc((100% - 18px) / 2);
    }
  }

  @media (max-width: 640px) {
    .gnc-ts-section {
      width: calc(100% - 24px);
      margin: 32px auto;
      padding: 26px 16px;
      border-radius: 20px;
    }
    .gnc-ts-card {
      flex: 0 0 100%;
    }
  }
</style>

<script>
(function () {
  const track = document.getElementById('gncTsTrack');
  const prevBtn = document.getElementById('gncTsPrev');
  const nextBtn = document.getElementById('gncTsNext');
  const section = document.getElementById('student-stories');
  if (!track || !prevBtn || !nextBtn || !section) return;

  const originals = Array.from(track.children);
  const total = originals.length;
  if (!total) return;

  // Clone full sets before and after so cards loop endlessly without any gap
  const beforeFrag = document.createDocumentFragment();
  const afterFrag = document.createDocumentFragment();
  originals.forEach((card) => {
    const cloneBefore = card.cloneNode(true);
    cloneBefore.setAttribute('aria-hidden', 'true');
    beforeFrag.appendChild(cloneBefore);

    const cloneAfter = card.cloneNode(true);
    cloneAfter.setAttribute('aria-hidden', 'true');
    afterFrag.appendChild(cloneAfter);
  });
  track.insertBefore(beforeFrag, track.firstChild);
  track.appendChild(afterFrag);

  const cards = Array.from(track.children);
  let index = total;
  let timer = null;

  function applyTransform(animate) {
    const gap = 18;
    const step = cards[0].getBoundingClientRect().width + gap;
    track.style.transition = animate ? 'transform 0.55s cubic-bezier(0.22, 1, 0.36, 1)' : 'none';
    track.style.transform = `translate3d(-${index * step}px, 0, 0)`;
    if (!animate) {
      void track.offsetHeight;
    }
  }

  function next() {
    if (index >= total * 2) {
      index -= total;
      applyTransform(false);
    }
    index += 1;
    applyTransform(true);
  }

  function prev() {
    if (index <= 0) {
      index += total;
      applyTransform(false);
    }
    index -= 1;
    applyTransform(true);
  }

  track.addEventListener('transitionend', (e) => {
    if (e.target !== track || e.propertyName !== 'transform') return;
    if (index >= total * 2) {
      index -= total;
      applyTransform(false);
    } else if (index < total) {
      index += total;
      applyTransform(false);
    }
  });

  function startAuto() {
    stopAuto();
    timer = setInterval(() => {
      if (!document.hidden) next();
    }, 3000);
  }

  function stopAuto() {
    if (timer) {
      clearInterval(timer);
      timer = null;
    }
  }

  prevBtn.addEventListener('click', () => { prev(); startAuto(); });
  nextBtn.addEventListener('click', () => { next(); startAuto(); });
  section.addEventListener('mouseenter', stopAuto);
  section.addEventListener('mouseleave', startAuto);
  window.addEventListener('resize', () => applyTransform(false));

  let touchX = 0;
  track.addEventListener('touchstart', (e) => { touchX = e.changedTouches[0].screenX; }, { passive: true });
  track.addEventListener('touchend', (e) => {
    const dx = e.changedTouches[0].screenX - touchX;
    if (Math.abs(dx) > 45) {
      dx < 0 ? next() : prev();
      startAuto();
    }
  }, { passive: true });

  applyTransform(false);
  startAuto();
})();
</script>

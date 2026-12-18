<?php
$courseCount = count($s['courses']);
?>
<section class="hero" aria-label="<?= e($s['name']) ?> admissions">
  <!-- Full-bleed background: spans the whole viewport width -->
  <div class="hero__media" aria-hidden="true">
    <img class="hero__bg" src="<?= img($heroImg) ?>" alt="" width="1900" height="800" fetchpriority="high" style="object-position: <?= e($heroPos) ?>">
    <div class="hero__shade"></div>
  </div>

  <!-- Content stays aligned to the same 1440px grid as the rest of the page -->
  <div class="hero__inner">
    <div class="hero__grid">
      <div class="hero__copy">
        <ul class="hero__badges">
          <li>Admission Open 2026-27</li>
          <li>Up to 100% Scholarship</li>
          <li>Dehradun, Uttarakhand</li>
        </ul>
        <h1 class="hero__title"><?= e($s['name']) ?></h1>
        <p class="hero__lead">— Admission Open 2026-27. Explore <?= $courseCount ?> career-focused <?= $courseCount > 1 ? 'programs' : 'program' ?> at Guru Nanak College, Dehradun, with Kalpana Chawla Scholarships of up to 100%.</p>
      </div>

      <aside class="hero__form" id="apply" aria-label="Admission enquiry form">
        <div class="form-card">
          <p class="form-card__eyebrow"><?= icon('cap') ?> Apply for 2026-27</p>
          <div class="form-card__widget" id="form-container">
            <span id="ee-form-6"><script src="https://eeconfigstaticfiles.blob.core.windows.net/staticfiles/applycbc/ee-form-widget/form-6/widget.js"></script></span>
          </div>
        </div>
      </aside>
    </div>

    <div class="hero__bar">
      <form class="course-search" role="search" action="#programs" data-course-search>
        <label class="visually-hidden" for="courseSearch">Search courses</label>
        <input id="courseSearch" type="search" autocomplete="off" placeholder="<?= e($s['courses'][0][0]) ?>" aria-controls="courseResults" aria-expanded="false">
        <button type="submit" aria-label="Search"><?= icon('search') ?></button>
        <ul class="course-search__results" id="courseResults" role="listbox" hidden></ul>
      </form>

      <?= btn('Register Now', '#apply', 'orange', 'data-apply') ?>
    </div>
  </div>
</section>

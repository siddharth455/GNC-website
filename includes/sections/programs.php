<?php
function course_abbr($name) {
  if (preg_match('/\(([^)]+)\)/', $name, $m)) return $m[1];
  $words = preg_split('/\s+/', preg_replace('/[^A-Za-z.& ]/', ' ', $name));
  return $words[0];
}
?>
<section class="programs shell" id="programs" aria-labelledby="programsTitle">
  <div class="brand-band">
    <div class="brand-band__intro">
      <h2 class="display display--light" id="programsTitle"><?= e($s['programs_title']) ?></h2>
      <p><?= e($s['name']) ?> — Admission Open 2026-27. Step into high-impact careers with industry-focused programs, all fees including the Power Degree.</p>
      <div class="brand-band__actions">
        <?= btn('Register Now', '#apply', 'white', 'data-apply') ?>
        <?= arrows('courses', 'arrows--light') ?>
      </div>
    </div>

    <div class="course-track" data-track="courses" data-autoplay="4500">
      <?php foreach ($s['courses'] as $i => $course): [$name, $dur, $fee, $desc] = $course; $abbr = $course[4] ?? course_abbr($name); ?>
        <article class="course-card" data-course="<?= e(strtolower($name . ' ' . $abbr)) ?>" id="course-<?= $i ?>">
          <span class="course-card__abbr"><?= e($abbr) ?></span>
          <h3><?= e($name) ?></h3>
          <p class="course-card__meta"><span><?= e($dur) ?></span><span>Fee: <?= e($fee) ?></span></p>
          <p class="course-card__desc"><?= e($desc) ?></p>
          <a class="course-card__cta" href="#apply" data-apply data-course-name="<?= e($name) ?>">Apply Now <?= icon('arrow-right') ?></a>
        </article>
      <?php endforeach; ?>
      <article class="course-card course-card--help">
        <span class="course-card__abbr"><?= icon('chat') ?></span>
        <h3>Not sure which program fits you?</h3>
        <p class="course-card__desc">Talk to our admission counsellors about eligibility, fees, scholarships and hostel facilities.</p>
        <div class="course-card__help">
          <a href="tel:<?= e($c['contact']['call_tel']) ?>"><?= icon('phone') ?> Call Now</a>
          <a href="<?= e($c['contact']['whatsapp']) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> WhatsApp</a>
        </div>
        <a class="course-card__cta" href="#apply" data-apply>Request a Call Back <?= icon('arrow-right') ?></a>
      </article>
      <p class="course-empty" hidden>No matching course in this school. <a href="#apply" data-apply>Ask our counsellors</a></p>
    </div>
  </div>
</section>

<?php
$ct = $c['contact'];
$explore = [['#legacy', 'Scholarships'], ['#programs', 'Programs & Fees'], ['#placements', 'Placements'], ['#why', 'Why GNC'], ['#pillars', 'Practical Learning'], ['#research', 'Research & Labs'], ['#campus', 'Campus Life'], ['#admissions', 'Admission Process']];
?>
</main>

<footer class="site-footer" id="contact">
  <div class="shell">
    <div class="inner">
      <div class="footer__top">
        <h2 class="display display--light">Stay Connected with Guru Nanak College</h2>
        <div class="footer__ctas">
          <?= btn('Apply Now', '#apply', 'orange', 'data-apply') ?>
        </div>
        <div class="footer__badge" aria-hidden="true"><?= pic('logo.webp') ?></div>
      </div>

      <div class="footer__cols">
        <div class="footer__contact">
          <h3>Get in Touch</h3>
          <p><small>Address:</small><?= e($ct['address_ft']) ?></p>
          <p><small>Admission Helpline:</small><a href="tel:<?= e($ct['phone_tel']) ?>"><?= e($ct['phone']) ?></a></p>
          <p><small>Call:</small><a href="tel:<?= e($ct['call_tel']) ?>">+91-7300777729</a></p>
          <p><small>Email:</small><a href="mailto:<?= e($ct['email']) ?>"><?= e($ct['email']) ?></a></p>
          <a class="footer__logo" href="#top"><?= pic('logo.webp', 'Guru Nanak College Dehradun') ?></a>
        </div>
        <div>
          <h3>Our Schools</h3>
          <ul>
            <?php foreach ($schools as $key => $sc): ?>
              <li><a href="<?= $pageUrl($key) ?>"<?= $key === $schoolKey ? ' aria-current="page"' : '' ?>><?= e($sc['name']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div>
          <h3>Explore</h3>
          <ul><?php foreach ($explore as [$h, $l]): ?><li><a href="<?= $h ?>"><?= e($l) ?></a></li><?php endforeach; ?></ul>
        </div>
        <div>
          <h3>Approvals</h3>
          <ul><?php foreach ($c['approvals'] as [, $abbr, $full]): ?><li><span title="<?= e($full) ?>"><?= e($abbr) ?> — <?= e($full) ?></span></li><?php endforeach; ?></ul>
        </div>
      </div>

      <div class="footer__bar">
        <nav class="footer__links" aria-label="Footer">
          <a href="#programs">Courses &amp; Fees</a><a href="#legacy">Scholarships</a><a href="#admissions">Admission Process</a><a href="#approvals">Approvals</a>
        </nav>
        <div class="social-row">
          <a href="<?= e($ct['whatsapp']) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?= icon('whatsapp') ?></a>
          <?php foreach ($c['social'] as [$ic, $lbl, $url]): ?><a href="<?= e($url) ?>" target="_blank" rel="noopener" aria-label="<?= e($lbl) ?>"><?= icon($ic) ?></a><?php endforeach; ?>
        </div>
      </div>
      <div class="footer__legal">
        <p>Guru Nanak College, Dehradun offers diploma, undergraduate and postgraduate programs across Computer Science, Pharmacy, Nursing, Paramedical, Health Science, Life &amp; Allied Science, Agriculture, Business and Hotel Management.</p>
        <p>© <?= date('Y') ?> Guru Nanak College. All Rights Reserved.</p>
      </div>
    </div>
  </div>
</footer>

<!-- Floating: Talk to us -->
<div class="talk" data-talk>
  <div class="talk__menu" id="talkMenu" hidden>
    <a class="talk__item is-wa" href="<?= e($ct['whatsapp']) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?><span>Chat on WhatsApp</span></a>
    <a class="talk__item is-call" href="tel:<?= e($ct['call_tel']) ?>"><?= icon('phone') ?><span>Call Now</span></a>
    <?php foreach ($c['social'] as [$ic, $lbl, $url]): ?>
      <a class="talk__item" href="<?= e($url) ?>" target="_blank" rel="noopener"><?= icon($ic) ?><span><?= e($lbl) ?></span></a>
    <?php endforeach; ?>
  </div>
  <button type="button" class="talk__btn" aria-expanded="false" aria-controls="talkMenu" data-talk-toggle>
    <span class="talk__bubble"><?= icon('chat') ?></span>
    <span class="talk__label">Talk to us</span>
  </button>
</div>

<a class="float-register btn btn--orange" href="#apply" data-apply><span>Register Now</span><i class="btn__chip"><?= icon('arrow-right') ?></i></a>

<a class="apply-strip" href="#apply" data-apply><span>#ADMISSIONS-2026-27</span><?= icon('arrow-right') ?><strong>APPLY ONLINE</strong></a>

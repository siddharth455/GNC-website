<?php
$nav = [
  ['#legacy', 'Scholarships'],
  ['#programs', 'Programs'],
  ['#approvals', 'Approvals'],
  ['#placements', 'Placements'],
  ['#why', 'Why GNC'],
  ['#campus', 'Campus Life'],
  ['#admissions', 'Admissions'],
];
$util = [
  ['#research', 'Research'],
  ['#pillars', 'Learning'],
  ['#stories', 'Student Stories'],
  ['#admissions', 'Visit Campus'],
  ['#contact', 'Contact Us'],
];
?>
<header class="site-header" id="top">
  <div class="shell header__row">
    <a class="header__logo" href="#top" aria-label="Guru Nanak College, Dehradun — home">
      <img src="<?= img('gnc-logo-header.webp') ?>" alt="Guru Nanak College Dehradun" width="525" height="254" fetchpriority="high">
    </a>

    <div class="header__center">
      <nav class="header__util" aria-label="Quick links">
        <?php foreach ($util as [$h, $l]): ?><a href="<?= $h ?>"><?= e($l) ?></a><?php endforeach; ?>
      </nav>
      <nav class="header__nav" aria-label="Primary">
        <?php foreach ($nav as [$h, $l]): ?><a href="<?= $h ?>" data-spy="<?= substr($h, 1) ?>"><?= e($l) ?></a><?php endforeach; ?>
      </nav>
    </div>

    <div class="header__right">
      <div class="header__cta">
        <a class="helpline" href="tel:<?= e($c['contact']['phone_tel']) ?>">
          <small>Admission Helpline</small>
          <strong><?= e($c['contact']['phone']) ?></strong>
        </a>
        <a class="btn btn--orange btn--sm" href="#apply" data-apply><span>Apply Now</span></a>
      </div>
    </div>

    <button class="header__burger" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="mobileMenu" data-menu-open><?= icon('menu') ?></button>
  </div>

</header>
  <div class="mobile-menu" id="mobileMenu" hidden>
    <div class="mobile-menu__panel" role="dialog" aria-modal="true" aria-label="Menu">
      <div class="mobile-menu__top">
        <img src="<?= img('gnc-logo-header.webp') ?>" alt="Guru Nanak College" width="525" height="254">
        <button type="button" class="mobile-menu__close" aria-label="Close menu" data-menu-close><?= icon('close') ?></button>
      </div>
      <nav class="mobile-menu__nav" aria-label="Mobile">
        <?php foreach (array_merge($nav, [['#research', 'Research'], ['#stories', 'Student Stories'], ['#contact', 'Contact Us']]) as [$h, $l]): ?>
          <a href="<?= $h ?>" data-menu-close><?= e($l) ?><?= icon('arrow-right') ?></a>
        <?php endforeach; ?>
      </nav>
      <div class="mobile-menu__foot">
        <a class="helpline" href="tel:<?= e($c['contact']['phone_tel']) ?>"><small>Admission Helpline</small><strong><?= e($c['contact']['phone']) ?></strong></a>
        <?= btn('Apply Now', '#apply', 'orange', 'data-apply data-menu-close') ?>
      </div>
    </div>
  </div>
<main id="main">

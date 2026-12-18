<?php
$expLinks = ['#campus', '#research', '#why', '#programs'];
$expTags  = ['Campus Life', 'Labs & Research', 'Global Exposure', 'Academics'];
?>
<section class="legacy shell" id="legacy" aria-labelledby="legacyTitle">
  <div class="legacy__grid">
    <!-- Left bento panel -->
    <div class="panel legacy__main">
      <div class="legacy__intro">
        <h2 class="display" id="legacyTitle">Kalpana Chawla Scholarship — Multiple Benefits</h2>
        <p class="muted legacy__lead"><?= e($c['kc_intro']) ?></p>

        <dl class="stat-grid">
          <?php foreach ($c['legacy_stats'] as [$num, $label, $desc, $accent]): ?>
            <div class="stat" data-reveal>
              <dt class="stat__num<?= $accent ? ' is-' . $accent : '' ?>"><?= statnum($num) ?></dt>
              <dd><strong><?= e($label) ?></strong><span><?= e($desc) ?></span></dd>
            </div>
          <?php endforeach; ?>
        </dl>
      </div>

      <div class="legacy__feature" data-slider="kc" data-autoplay="5000" data-hover-pause="false">
        <div class="legacy__photo">
          <?php foreach ($c['kc_benefits'] as $i => $b): ?>
            <figure class="fade-slide<?= $i === 0 ? ' is-active' : '' ?>" data-slide>
              <?= pic($b['img'], $b['title']) ?>
              <figcaption class="photo-tag">Scholarships <i>|</i> <?= e($b['tag']) ?></figcaption>
            </figure>
          <?php endforeach; ?>
        </div>
        <div class="legacy__news">
          <div class="legacy__slides">
            <?php foreach ($c['kc_benefits'] as $i => $b): ?>
              <article class="fade-slide<?= $i === 0 ? ' is-active' : '' ?>" data-slide-text>
                <span class="legacy__num">0<?= $i + 1 ?> <i>/ 0<?= count($c['kc_benefits']) ?></i></span>
                <h3><?= e($b['title']) ?></h3>
                <p><?= e($b['text']) ?></p>
              </article>
            <?php endforeach; ?>
          </div>
          <div class="legacy__news-foot">
            <a class="btn-line" href="#apply" data-apply>Apply for Scholarship</a>
            <?= arrows('kc', 'arrows--light arrows--sm') ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Right bento panel -->
    <div class="panel legacy__side">
      <div class="pkg-track" data-track="pkg" data-autoplay="5000">
        <article class="pkg-card pkg-card--photo">
          <div class="pkg-card__text">
            <h3>Highest<br>National Package</h3>
            <p class="muted">Our students placed with the industry’s leading companies</p>
          </div>
          <div class="pkg-card__value">
            <small>Package</small>
            <strong><sup>₹</sup>54.75</strong>
            <span class="chip-grey">LPA</span>
          </div>
          <?= pic('student-gnc.webp', 'GNC student', 'pkg-card__img') ?>
        </article>
        <article class="pkg-card">
          <div class="pkg-card__text">
            <h3>Average<br>Placement Package</h3>
            <p class="muted">900+ placement offers from 100+ visiting companies</p>
          </div>
          <div class="pkg-card__value">
            <small>Package</small>
            <strong><sup>₹</sup>12</strong>
            <span class="chip-grey">LPA</span>
          </div>
        </article>
      </div>

      <div class="explore">
        <div class="explore__head">
          <h2 class="display display--sm">Explore What’s Happening at GNC</h2>
          <?= arrows('explore') ?>
        </div>
        <div class="explore__track" data-track="explore" data-autoplay="5000">
          <?php foreach ($c['experience'] as $i => $x): ?>
            <a class="explore-card" href="<?= $expLinks[$i] ?>">
              <?= pic($x['img']) ?>
              <span class="explore-card__tag"><?= e($expTags[$i]) ?></span>
              <span class="explore-card__body">
                <strong><?= e($x['title']) ?></strong>
                <span class="explore-card__text"><?= e($x['text']) ?></span>
                <span class="explore-card__link">Explore <?= icon('arrow-right') ?></span>
              </span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
$maxCompanies = max(array_column($c['packages'], 2));
$half = (int)ceil($c['companies'] / 2);
$rows = [range(1, $half), range($half + 1, $c['companies'])];
?>
<section class="placements shell" id="placements" aria-labelledby="placementsTitle">
  <div class="inner">
    <div class="section-head">
      <div>
        <h2 class="display" id="placementsTitle">Our Students, The Industry’s Future Leaders</h2>
        <p class="section-head__sub">The World’s Leading Companies Hire Our Talent</p>
      </div>
      <div class="section-head__actions">
        <?= btn('Apply Now', '#apply', 'outline', 'data-apply') ?>
        <?= btn('View Placements', '#recruiters', 'orange') ?>
      </div>
    </div>

    <div class="placements__grid">
      <div class="placements__col">
        <div class="col-head"><h3 class="col-title">Meet Our Proud Alumni</h3><?= arrows('alumni', 'arrows--sm') ?></div>
        <div class="card-grey alumni">
          <div class="alumni__track" data-track="alumni" data-autoplay="4000">
            <?php foreach ($c['alumni'] as $a): ?>
              <figure class="alumni__card"><?= pic($a, 'GNC alumni placement') ?></figure>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <div class="placements__col">
        <h3 class="col-title">Placement Highlights</h3>
        <dl class="card-grey highlight-grid">
          <?php foreach ($c['placement_stats'] as [$num, $label, $ic, $accent]): ?>
            <div class="highlight" data-reveal>
              <span class="highlight__icon"><?= icon($ic) ?></span>
              <dt class="<?= $accent ? 'is-' . $accent : '' ?>"><?= statnum($num) ?></dt>
              <dd><?= e($label) ?></dd>
            </div>
          <?php endforeach; ?>
        </dl>
      </div>

      <div class="placements__col placements__col--tall">
        <h3 class="col-title">Packages &amp; Placement Verticals</h3>
        <div class="card-grey packages">
          <h4>Consistent Packages</h4>
          <p class="muted">Bridging the gap by aligning with the industry — offers across every package band.</p>
          <ul class="bars" data-reveal>
            <?php foreach ($c['packages'] as [$pkg, $label, $n]): ?>
              <li>
                <span class="bars__label"><strong><?= e($pkg) ?></strong><em><?= e($label) ?></em></span>
                <span class="bars__track"><span class="bars__fill" style="--w: <?= round($n / $maxCompanies * 100) ?>%"></span></span>
              </li>
            <?php endforeach; ?>
          </ul>

          <h4 class="packages__vh">Placement Verticals</h4>
          <ul class="verticals">
            <?php foreach ($c['verticals'] as [$ic, $label]): ?>
              <li><span><?= pic($ic) ?></span><?= e($label) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>

      <div class="placements__recruiters" id="recruiters">
        <h3 class="col-title">Industry Collaboration — Top Recruiters</h3>
        <p class="muted recruiters__sub">Driving innovation through strategic industry collaboration and partnerships.</p>
        <div class="marquee">
          <?php foreach ($rows as $r => $ids): ?>
            <div class="marquee__row<?= $r ? ' is-reverse' : '' ?>">
              <div class="marquee__inner">
                <?php for ($dup = 0; $dup < 2; $dup++): foreach ($ids as $id): ?>
                  <span class="logo-cell"<?= $dup ? ' aria-hidden="true"' : '' ?>><?= pic('company/c-' . $id . '.webp', $dup ? '' : 'GNC top recruiter', '', false) ?></span>
                <?php endforeach; endfor; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

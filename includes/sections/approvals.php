<section class="approvals shell" id="approvals" aria-labelledby="approvalsTitle">
  <div class="approvals__grid inner">
    <div class="approvals__left">
      <h2 class="display" id="approvalsTitle">Proudly Distinguished by Our Approvals</h2>
      <div class="logo-tiles">
        <?php foreach (array_slice($c['approvals'], 0, 4) as $i => [$logo, $abbr, $full]): ?>
          <div class="logo-tile<?= $i === 0 ? ' is-boxed' : '' ?>"><?= pic($logo, $full) ?></div>
        <?php endforeach; ?>
      </div>
    </div>

    <figure class="rank-card">
      <figcaption class="rank-card__text">
        <small>Recognised by</small>
        <strong>10 National Bodies</strong>
        <span>Approvals, Accreditation &amp; Memberships</span>
        <em>AICTE · UGC · PCI · INC · UTU · UBTER</em>
      </figcaption>
      <div class="rank-card__media">
        <?= pic('ranking.webp', 'Recognition and accreditation') ?>
        <?= pic('awards.webp', 'Awards received by Guru Nanak College') ?>
      </div>
    </figure>

    <div class="approvals__right">
      <h2 class="display">Guru Nanak College Accreditations</h2>
      <div class="accred-card">
        <p class="muted accred-card__intro"><?= e($c['approvals_intro']) ?></p>
        <ul class="accred-list" data-autoscroll>
          <?php foreach ($c['approvals'] as [$logo, $abbr, $full]): ?>
            <li>
              <span class="accred-list__logo"><?= pic($logo, $abbr) ?></span>
              <span class="accred-list__abbr"><?= e($abbr) ?></span>
              <span class="accred-list__full"><?= e($full) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</section>

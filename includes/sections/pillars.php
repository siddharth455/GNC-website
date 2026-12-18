<section class="pillars shell" id="pillars" aria-labelledby="pillarsTitle">
  <?php foreach ($c['pillars'] as $i => $p):
    [$image, $label, $title, $text] = $p; $stats = $p[4] ?? null; ?>
    <article class="pillar<?= $i === 0 ? ' pillar--intro' : '' ?>" style="--i: <?= $i ?>">
      <?= pic($image, $label, 'pillar__bg') ?>
      <div class="pillar__shade" aria-hidden="true"></div>
      <?php if ($i === 0): ?>
        <header class="pillar__head">
          <h2 class="display display--light" id="pillarsTitle">Empowering Students Through Practical Learning Experiences</h2>
          <p>Behind every success is a strong foundation. Here is what ours is made of.</p>
        </header>
      <?php endif; ?>
      <div class="pillar__body">
        <span class="pillar__label"><?= sprintf('%02d', $i + 1) ?> — <?= e($label) ?></span>
        <h3><?= e($title) ?></h3>
        <p><?= e($text) ?></p>
        <?php if ($stats): ?>
          <dl class="pillar__stats">
            <?php foreach ($stats as [$n, $l]): ?><div><dt><?= e($n) ?></dt><dd><?= e($l) ?></dd></div><?php endforeach; ?>
          </dl>
        <?php endif; ?>
      </div>
    </article>
  <?php endforeach; ?>
</section>

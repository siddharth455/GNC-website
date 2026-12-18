<section class="why shell" id="why" aria-labelledby="whyTitle">
  <div class="panel why__panel" data-tabs="why" data-autoplay="6000">
    <div class="why__intro">
      <h2 class="display" id="whyTitle">Why Should You Choose Guru Nanak College?</h2>
      <div class="why__actions">
        <?= btn('Apply Now', '#apply', 'orange', 'data-apply') ?>
        <?= arrows('why') ?>
      </div>
    </div>

    <ol class="why__list" role="tablist" aria-label="Reasons to choose GNC">
      <?php foreach ($c['why'] as $i => [$title]): ?>
        <li>
          <button type="button" role="tab" id="why-tab-<?= $i ?>" aria-controls="why-panel-<?= $i ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" tabindex="<?= $i === 0 ? '0' : '-1' ?>" data-tab>
            <span class="why__n"><?= sprintf('%02d', $i + 1) ?>/</span>
            <span class="why__t"><?= e($title) ?></span>
          </button>
        </li>
      <?php endforeach; ?>
    </ol>

    <div class="why__media">
      <?php foreach ($c['why'] as $i => [$title, $image, $text]): ?>
        <div class="why__slide fade-slide<?= $i === 0 ? ' is-active' : '' ?>" role="tabpanel" id="why-panel-<?= $i ?>" aria-labelledby="why-tab-<?= $i ?>" data-panel>
          <?= pic($image, $title) ?>
          <div class="why__caption">
            <h3><?= e($title) ?></h3>
            <p><?= e($text) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
      <a class="pill-orange why__more" href="#pillars">View More</a>
    </div>
  </div>
</section>

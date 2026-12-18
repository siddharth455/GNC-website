<section class="stories shell" id="stories" aria-labelledby="storiesTitle">
  <div class="brand-band brand-band--stories">
    <div class="brand-band__intro">
      <h2 class="display display--light" id="storiesTitle">Our Students Success Story!</h2>
      <p><?= e($c['testimonial_intro']) ?></p>
      <div class="brand-band__actions">
        <button type="button" class="btn btn--white" data-expand="stories" aria-expanded="false"><span>Read All Reviews</span><i class="btn__chip"><?= icon('arrow-right') ?></i></button>
        <?= arrows('stories', 'arrows--light') ?>
      </div>
    </div>

    <div class="story-track" data-track="stories" data-autoplay="5000">
      <?php foreach ($c['testimonials'] as [$photo, $name, $quote, $rating]):
        $parts = explode(' ', $name, 2); ?>
        <article class="story-card">
          <div class="story-card__photo">
            <?= pic($photo, $name) ?>
            <h3><?= e($parts[0]) ?><br><?= e($parts[1] ?? '') ?></h3>
          </div>
          <div class="story-card__body">
            <?= stars($rating) ?>
            <p><?= e($quote) ?></p>
            <span class="story-card__q" aria-hidden="true">”</span>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php
// "Our Labs" slides = every image in assets/img/lab/ (add or remove files there to change them)
$labFolder = [];
foreach (glob(__DIR__ . '/../../assets/img/lab/*') ?: [] as $f) {
  if (!preg_match('/\.(webp|jpe?g|png)$/i', $f)) continue;
  $labFolder[] = ['lab/' . basename($f), 'GNC Labs', 'Hands-on practical training in modern, well-equipped laboratories.'];
}
$campusTabs = [
  'facilities' => ['Facilities', $c['campus']['facilities']],
  'labs'       => ['Our Labs', $labFolder], // only the pictures in assets/img/lab/
  'events'     => ['Events', $c['campus']['events']],
];
?>
<section class="campus shell" id="campus" aria-labelledby="campusTitle">
  <div class="campus__card" data-campus data-autoplay="4000" data-hover-pause="false">
    <?php foreach ($campusTabs as $key => [$label, $slides]): ?>
      <div class="campus__set<?= $key === 'facilities' ? ' is-active' : '' ?>" data-set="<?= $key ?>" role="tabpanel" id="campus-<?= $key ?>" aria-labelledby="campus-tab-<?= $key ?>">
        <?php foreach ($slides as $i => [$image, $title, $sub]): ?>
          <figure class="campus__slide<?= $i === 0 ? ' is-active' : '' ?>" data-title="<?= e($title) ?>" data-sub="<?= e($sub) ?>">
            <img data-src="<?= img($image) ?>" alt="<?= e($title) ?>" decoding="async">
          </figure>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
    <div class="campus__shade" aria-hidden="true"></div>

    <div class="campus__copy">
      <h2 class="display display--light" id="campusTitle">Experience the Vibrant Campus Life at GNC</h2>
      <p class="campus__caption" aria-live="polite"><strong data-cap-title><?= e($c['campus']['facilities'][0][1]) ?></strong><span data-cap-sub><?= e($c['campus']['facilities'][0][2]) ?></span></p>
      <div class="campus__dots" role="group" aria-label="Choose slide"></div>
    </div>

    <div class="campus__tabs" role="tablist" aria-label="Campus life">
      <?php foreach ($campusTabs as $key => [$label]): ?>
        <button type="button" role="tab" id="campus-tab-<?= $key ?>" aria-controls="campus-<?= $key ?>" aria-selected="<?= $key === 'facilities' ? 'true' : 'false' ?>" data-campus-set="<?= $key ?>"><?= e($label) ?></button>
      <?php endforeach; ?>
    </div>
    <div class="campus__nav"><?= arrows('campus', 'arrows--light') ?></div>
  </div>
</section>

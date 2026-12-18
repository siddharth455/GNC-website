<?php $ct = $c['contact']; ?>
<section class="admissions shell" id="admissions" aria-labelledby="admissionsTitle">
  <div class="panel admissions__panel" data-tabs="adm">
    <div class="admissions__head">
      <h2 class="display" id="admissionsTitle">Admissions, Campus Visits &amp; Life in Dehradun</h2>
      <div class="text-tabs" role="tablist" aria-label="Admission information">
        <button type="button" role="tab" id="adm-tab-0" aria-controls="adm-panel-0" aria-selected="true" data-tab>Admission Process</button>
        <button type="button" role="tab" id="adm-tab-1" aria-controls="adm-panel-1" aria-selected="false" tabindex="-1" data-tab>Visit GNC</button>
        <button type="button" role="tab" id="adm-tab-2" aria-controls="adm-panel-2" aria-selected="false" tabindex="-1" data-tab>Life in Dehradun</button>
      </div>
    </div>

    <!-- Admission process -->
    <div class="adm-pane is-active" role="tabpanel" id="adm-panel-0" aria-labelledby="adm-tab-0" data-panel>
      <div class="adm-feature adm-feature--orange">
        <span class="adm-feature__tag">Admission Open 2026-27</span>
        <h3>Admission Process</h3>
        <p>Three simple steps to join the <?= e($s['name']) ?> at Guru Nanak College, Dehradun.</p>
        <?= btn('Register Now', '#apply', 'white', 'data-apply') ?>
      </div>
      <ol class="steps">
        <?php foreach ($c['admission_steps'] as $i => [$t, $d]): ?>
          <li class="step" data-reveal>
            <span class="step__n"><?= $i + 1 ?></span>
            <small>Step <?= $i + 1 ?></small>
            <h4><?= e($t) ?></h4>
            <p><?= e($d) ?></p>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>

    <!-- Visit -->
    <div class="adm-pane" role="tabpanel" id="adm-panel-1" aria-labelledby="adm-tab-1" data-panel>
      <div class="adm-feature adm-feature--map">
        <iframe title="Guru Nanak College Dehradun on Google Maps" data-src="<?= e($ct['map']) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        <a class="pill-orange adm-feature__btn" href="<?= e($ct['map_link']) ?>" target="_blank" rel="noopener">Get Directions</a>
      </div>
      <div class="adm-items">
        <p class="adm-items__intro muted"><?= e($c['visit_intro']) ?></p>
        <div class="adm-item"><small><?= icon('pin') ?> Our Address</small><h4><?= e($ct['address']) ?></h4></div>
        <div class="adm-item"><small><?= icon('phone') ?> Contact Info</small><h4><a href="tel:<?= e($ct['phone_tel']) ?>"><?= e($ct['phone']) ?></a><br><a href="mailto:<?= e($ct['email']) ?>"><?= e($ct['email']) ?></a></h4></div>
        <div class="adm-item"><small><?= icon('cap') ?> About College</small><h4><?= e($c['about_short']) ?></h4></div>
      </div>
    </div>

    <!-- Dehradun -->
    <div class="adm-pane" role="tabpanel" id="adm-panel-2" aria-labelledby="adm-tab-2" data-panel>
      <div class="adm-feature adm-feature--img">
        <?= pic('dehradun-gnc.webp', 'Dehradun valley') ?>
        <div class="adm-feature__over">
          <span class="adm-feature__tag">Uttarakhand</span>
          <h3>Dehradun, The City Capital Of Uttarakhand</h3>
          <p><?= e($c['dehradun_intro']) ?></p>
        </div>
      </div>
      <div class="adm-items adm-items--grid">
        <?php foreach ($c['dehradun'] as [$t, $d]): ?>
          <div class="adm-item"><small>Dehradun</small><h4><?= e($t) ?></h4><p class="muted"><?= e($d) ?></p></div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

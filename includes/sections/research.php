<section class="research shell" id="research" aria-labelledby="researchTitle">
  <div class="inner">
    <div class="section-head">
      <h2 class="display" id="researchTitle">Advancing Research Through Innovation Centers</h2>
      <div class="section-head__actions">
        <?= btn('Apply Now', '#apply', 'outline', 'data-apply') ?>
        <?= btn('Explore Labs', '#campus', 'orange', 'data-campus-tab="labs"') ?>
      </div>
    </div>

    <div class="research__grid">
      <div>
        <h3 class="col-title">Research &amp; Industrial Funding</h3>
        <div class="card-grey research__overview">
          <dl class="mini-stats">
            <div><dt class="is-orange"><?= count($c['labs']) ?></dt><dd>Advanced labs &amp; innovation centres</dd></div>
            <div><dt>3</dt><dd>Start-ups recognised by Start-up India</dd></div>
            <div><dt>15+</dt><dd>Start-ups running successfully</dd></div>
            <div><dt><?= count($c['approvals']) ?></dt><dd>National approvals &amp; memberships</dd></div>
          </dl>
          <div class="clamp" data-clamp>
            <p class="muted"><?= e($c['research_intro']) ?></p>
          </div>
          <button type="button" class="btn-line btn-line--dark" data-clamp-toggle aria-expanded="false">Read More</button>
        </div>
      </div>

      <div>
        <h3 class="col-title">Distinctive Features</h3>
        <div class="card-grey research__features">
          <p class="research__lead">Distinctive Features of Research &amp; Industrial Collaboration</p>
          <ol class="feature-list">
            <?php foreach ($c['research_features'] as $f): ?><li><?= e($f) ?></li><?php endforeach; ?>
          </ol>
        </div>
      </div>

      <div>
        <h3 class="col-title">Advanced Innovation Centers</h3>
        <div class="card-grey research__labs">
          <p class="research__lead"><strong><?= count($c['labs']) ?></strong> Labs <span class="muted">· modern, well-equipped facilities</span></p>
          <p class="muted small"><?= e($c['labs_intro']) ?></p>
          <ul class="lab-list">
            <?php foreach ($c['labs'] as $i => [$name, $image]): ?>
              <li><a href="#campus" data-campus-tab="labs"><?= pic($image) ?><span><?= e($name) ?></span><?= icon('arrow-up-right') ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
/**
 * common/global-pathways.php
 * ---------------------------------------------------------------------------
 * Interactive CBC-Global Pathways showcase for index-new.php featuring a
 * continuously revolving 3D globe, staggered glassmorphic stat cards,
 * destination country pills (Dubai, China, Singapore, Germany, Japan),
 * and links to GNC's INC/IAP-recognized Global Track programs.
 * Uses only #0f9af1 (blue) and #da6b2a (orange) as brand accent colors.
 */

$gncGlobalDestinations = [
  [
    'id' => 'dubai',
    'name' => 'Dubai (UAE)',
    'short' => 'Dubai',
    'year' => 'Year 1',
    'flag' => 'ae',
    'lat' => 25.2,
    'lon' => 55.3,
    'title' => 'Dubai Healthcare Exposure Track',
    'summary' => 'Hospital & clinical facility visits, international patient-care practices, and UAE healthcare licensing pathway guidance.'
  ],
  [
    'id' => 'china',
    'name' => 'China',
    'short' => 'China',
    'year' => 'Year 2',
    'flag' => 'cn',
    'lat' => 31.2,
    'lon' => 121.5,
    'title' => 'China AI & Smart Healthcare Track',
    'summary' => 'Hands-on exposure to AI-assisted diagnostics, patient monitoring, innovation centers, and robotic rehabilitation systems.'
  ],
  [
    'id' => 'singapore',
    'name' => 'Singapore',
    'short' => 'Singapore',
    'year' => 'Year 3',
    'flag' => 'sg',
    'lat' => 1.35,
    'lon' => 103.8,
    'title' => 'Singapore Clinical & Digital Health Track',
    'summary' => 'Evidence-based clinical care, electronic medical records, preventive health models, and elderly rehabilitation systems.'
  ],
  [
    'id' => 'germany',
    'name' => 'Germany',
    'short' => 'Germany',
    'year' => 'Year 4',
    'flag' => 'de',
    'lat' => 50.1,
    'lon' => 8.7,
    'title' => 'Germany Language & Career Track',
    'summary' => 'German language training (A1–B2), IELTS preparation, AR/VR clinical simulation, mock exams, and international hospital placement support.'
  ],
  [
    'id' => 'japan',
    'name' => 'Japan',
    'short' => 'Japan',
    'year' => 'Year 4',
    'flag' => 'jp',
    'lat' => 35.7,
    'lon' => 139.7,
    'title' => 'Japan Healthcare Career Track',
    'summary' => 'Japanese language training, international healthcare orientation, interview readiness, certification guidance, and abroad placement support.'
  ],
];

$gncGlobalTracks = [
  [
    'title' => 'B.Sc. Nursing (Global Track)',
    'meta' => '4 Years · INC Recognized',
    'url' => 'nursing-global',
  ],
  [
    'title' => 'GNM (Global Track)',
    'meta' => '3 Years · INC Recognized',
    'url' => 'gnm-global',
  ],
  [
    'title' => 'BPT (Global Track)',
    'meta' => '4 Years · IAP Recognized',
    'url' => 'bpt-global',
  ],
];
?>

<section class="gnc-gp-section" id="global-pathways" aria-label="CBC-Global Pathways at Guru Nanak College">
  <!-- Oversized Revolving 3D Globe (Absolute Left Background Visual) -->
  <div class="gnc-gp-globe-stage">
    <div class="gnc-gp-globe-halo" aria-hidden="true"></div>
    <canvas id="gncGlobalGlobe" width="600" height="600" aria-label="Interactive revolving 3D globe showing Guru Nanak College global pathway destinations"></canvas>
  </div>

  <div class="gnc-gp-container">
    <div class="gnc-gp-grid">

      <!-- LEFT: Staggered Floating Stat Cards over the Oversized Globe -->
      <div class="gnc-gp-visual">
        <div class="gnc-gp-stat gnc-gp-stat--top">
          <span class="gnc-gp-stat-num">5</span>
          <span class="gnc-gp-stat-label">Countries of<br>Global Exposure</span>
        </div>

        <div class="gnc-gp-stat gnc-gp-stat--mid">
          <span class="gnc-gp-stat-num gnc-gp-stat-num--orange">3</span>
          <span class="gnc-gp-stat-label">INC &amp; IAP Global<br>Track Programs</span>
        </div>

        <div class="gnc-gp-stat gnc-gp-stat--bot">
          <span class="gnc-gp-stat-num">900+</span>
          <span class="gnc-gp-stat-label">Alumni &amp; 100+<br>Global Recruiters</span>
        </div>
      </div>

      <!-- RIGHT: Editorial Content, CTAs, Destination Pills & Track Links -->
      <div class="gnc-gp-content">
        <div class="gnc-gp-kicker">
          <span>CBC-Global Pathways at GNC</span>
        </div>

        <h2 class="gnc-gp-heading">
          A campus the <span class="gnc-gp-heading-accent">world</span><br>
          prepares to hire.
        </h2>

        <p class="gnc-gp-desc">
          Delivered in collaboration with <strong>Career Buddy College</strong>, Guru Nanak College’s Global Learning Track adds faculty-led hospital exposure across <strong>Dubai, China, and Singapore</strong>—plus a final-year <strong>Germany &amp; Japan</strong> language, AR/VR clinical simulation, and placement pathway—right alongside your INC/IAP-recognized degree in Dehradun.
        </p>

        <div class="gnc-gp-ctas">
          <a href="global-learning" class="gnc-gp-btn gnc-gp-btn--primary">
            Apply for Global Track
          </a>
        </div>

        <!-- Destination Country Pills -->
        <div class="gnc-gp-countries" role="tablist" aria-label="Global Pathway Destinations">
          <?php foreach ($gncGlobalDestinations as $index => $dest): ?>
            <button
              type="button"
              class="gnc-gp-country-pill<?= $index === 0 ? ' is-active' : '' ?>"
              data-gp-dest="<?= htmlspecialchars($dest['id'], ENT_QUOTES, 'UTF-8') ?>"
              data-lat="<?= htmlspecialchars((string)$dest['lat'], ENT_QUOTES, 'UTF-8') ?>"
              data-lon="<?= htmlspecialchars((string)$dest['lon'], ENT_QUOTES, 'UTF-8') ?>"
              data-year="<?= htmlspecialchars($dest['year'], ENT_QUOTES, 'UTF-8') ?>"
              data-title="<?= htmlspecialchars($dest['title'], ENT_QUOTES, 'UTF-8') ?>"
              data-summary="<?= htmlspecialchars($dest['summary'], ENT_QUOTES, 'UTF-8') ?>"
              role="tab"
              aria-selected="<?= $index === 0 ? 'true' : 'false' ?>"
            >
              <img
                src="https://flagcdn.com/40x30/<?= htmlspecialchars($dest['flag'], ENT_QUOTES, 'UTF-8') ?>.png"
                srcset="https://flagcdn.com/80x60/<?= htmlspecialchars($dest['flag'], ENT_QUOTES, 'UTF-8') ?>.png 2x"
                alt="<?= htmlspecialchars($dest['name'], ENT_QUOTES, 'UTF-8') ?> flag"
                width="20"
                height="20"
                loading="lazy"
              >
              <span><?= htmlspecialchars($dest['short'], ENT_QUOTES, 'UTF-8') ?></span>
            </button>
          <?php endforeach; ?>
          <a href="global-learning" class="gnc-gp-more-link">And 4-year roadmap &rarr;</a>
        </div>

        <!-- Live Destination Highlight + Eligible Global Tracks -->
        <div class="gnc-gp-detail-box">
          <div class="gnc-gp-detail-head">
            <span class="gnc-gp-year-badge" id="gpActiveYear"><?= htmlspecialchars($gncGlobalDestinations[0]['year'], ENT_QUOTES, 'UTF-8') ?></span>
            <h3 class="gnc-gp-detail-title" id="gpActiveTitle"><?= htmlspecialchars($gncGlobalDestinations[0]['title'], ENT_QUOTES, 'UTF-8') ?></h3>
          </div>
          <p class="gnc-gp-detail-text" id="gpActiveSummary"><?= htmlspecialchars($gncGlobalDestinations[0]['summary'], ENT_QUOTES, 'UTF-8') ?></p>

          <div class="gnc-gp-tracks-row">
            <span class="gnc-gp-tracks-label">Eligible Programs:</span>
            <div class="gnc-gp-tracks-links">
              <?php foreach ($gncGlobalTracks as $track): ?>
                <a href="<?= htmlspecialchars($track['url'], ENT_QUOTES, 'UTF-8') ?>" class="gnc-gp-track-chip">
                  <strong><?= htmlspecialchars($track['title'], ENT_QUOTES, 'UTF-8') ?></strong>
                  <span><?= htmlspecialchars($track['meta'], ENT_QUOTES, 'UTF-8') ?></span>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<style>
  .gnc-gp-section {
    position: relative;
    width: min(1312px, calc(100% - 48px));
    margin: 28px auto;
    border-radius: 28px;
    background: linear-gradient(135deg, #f6f8fb 0%, #ffffff 60%, #f4f8fc 100%);
    padding: 24px 0;
    min-height: auto;
    display: flex;
    align-items: center;
    overflow: hidden;
    font-family: 'Poppins', sans-serif;
    border: 1px solid #e6ebf2;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
  }

  /* Oversized Absolute Globe on the Left Edge */
  .gnc-gp-globe-stage {
    position: absolute;
    left: -200px;
    top: 50%;
    transform: translateY(-50%);
    width: 600px;
    height: 600px;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .gnc-gp-globe-halo {
    position: absolute;
    inset: 30px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(15, 154, 241, 0.24) 0%, rgba(15, 154, 241, 0.08) 58%, transparent 74%);
    filter: blur(18px);
    pointer-events: none;
  }

  #gncGlobalGlobe {
    width: 100%;
    height: 100%;
    display: block;
    cursor: grab;
    position: relative;
    z-index: 2;
    touch-action: pan-y;
  }

  #gncGlobalGlobe:active {
    cursor: grabbing;
  }

  .gnc-gp-container {
    position: relative;
    z-index: 3;
    width: 100%;
    max-width: 100%;
    margin: 0 auto;
    padding: 0 clamp(20px, 3vw, 44px);
    pointer-events: none;
  }

  .gnc-gp-grid {
    display: grid;
    grid-template-columns: minmax(280px, 0.85fr) minmax(380px, 1.15fr);
    align-items: center;
    gap: 32px;
  }

  /* Left Visual Column (Floating Cards positioned over the oversized globe) */
  .gnc-gp-visual {
    position: relative;
    min-height: 300px;
    pointer-events: none;
  }

  /* Floating Glassmorphic Stat Cards */
  .gnc-gp-stat {
    position: absolute;
    z-index: 4;
    pointer-events: auto;
    display: flex;
    align-items: center;
    gap: 14px;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border: 1px solid rgba(255, 255, 255, 0.96);
    border-radius: 14px;
    padding: 13px 22px;
    box-shadow: 0 14px 36px rgba(15, 35, 66, 0.14);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .gnc-gp-stat:hover {
    transform: translateY(-4px);
    box-shadow: 0 18px 40px rgba(15, 154, 241, 0.2);
  }

  .gnc-gp-stat--top {
    top: 16px;
    left: 100px;
  }

  .gnc-gp-stat--mid {
    top: 50%;
    left: 210px;
    transform: translateY(-50%);
  }

  .gnc-gp-stat--mid:hover {
    transform: translateY(calc(-50% - 4px));
  }

  .gnc-gp-stat--bot {
    bottom: 16px;
    left: 85px;
  }

  .gnc-gp-stat-num {
    font-size: 2.05rem;
    font-weight: 800;
    line-height: 1;
    color: #0f9af1;
    letter-spacing: -0.03em;
  }

  .gnc-gp-stat-num--orange {
    color: #da6b2a;
  }

  .gnc-gp-stat-label {
    font-size: 0.9rem;
    font-weight: 600;
    line-height: 1.32;
    color: #1e293b;
  }

  /* Right Content Column */
  .gnc-gp-content {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    pointer-events: auto;
  }

  .gnc-gp-kicker {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 0.82rem;
    font-weight: 700;
    color: #0f9af1;
    margin-bottom: 5px;
    letter-spacing: 0.01em;
  }

  .gnc-gp-kicker::before {
    content: "";
    width: 24px;
    height: 3px;
    border-radius: 99px;
    background: #da6b2a;
    display: inline-block;
  }

  .gnc-gp-heading {
    font-size: clamp(1.5rem, 2.3vw, 2rem);
    font-weight: 800;
    line-height: 1.1;
    letter-spacing: -0.025em;
    color: #111827;
    margin: 0 0 8px 0;
  }

  .gnc-gp-heading-accent {
    color: #0f9af1;
  }

  .gnc-gp-desc {
    font-size: 0.85rem;
    line-height: 1.5;
    color: #475569;
    margin: 0 0 10px 0;
    max-width: 520px;
  }

  .gnc-gp-desc strong {
    color: #1e293b;
    font-weight: 600;
  }

  /* Buttons */
  .gnc-gp-ctas {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 14px;
    margin-bottom: 8px;
  }

  .gnc-gp-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 8px 18px;
    border-radius: 9999px;
    font-size: 0.9rem;
    font-weight: 700;
    text-decoration: none !important;
    transition: all 0.22s ease;
    white-space: nowrap;
  }

  .gnc-gp-btn--primary {
    background-color: #da6b2a;
    color: #ffffff !important;
    border: 1.5px solid #da6b2a;
    box-shadow: 0 8px 20px rgba(218, 107, 42, 0.24);
  }

  .gnc-gp-btn--primary:hover {
    background-color: #0f9af1;
    border-color: #0f9af1;
    box-shadow: 0 10px 24px rgba(15, 154, 241, 0.25);
    transform: translateY(-2px);
  }

  .gnc-gp-btn--outline {
    background-color: #ffffff;
    color: #0f9af1 !important;
    border: 1.5px solid #0f9af1;
  }

  .gnc-gp-btn--outline:hover {
    background-color: #0f9af1;
    color: #ffffff !important;
    transform: translateY(-2px);
  }

  /* Country Pills Row */
  .gnc-gp-countries {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
    margin-bottom: 10px;
  }

  .gnc-gp-country-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 9999px;
    padding: 6px 14px 6px 8px;
    font-size: 0.82rem;
    font-weight: 600;
    color: #1e293b;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    transition: all 0.2s ease;
  }

  .gnc-gp-country-pill img {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    object-fit: cover;
    border: 1px solid #e2e8f0;
    flex-shrink: 0;
  }

  .gnc-gp-country-pill:hover {
    border-color: #0f9af1;
    color: #0f9af1;
    transform: translateY(-1px);
  }

  .gnc-gp-country-pill.is-active {
    background: #0f9af1;
    border-color: #0f9af1;
    color: #ffffff;
    box-shadow: 0 6px 16px rgba(15, 154, 241, 0.25);
  }

  .gnc-gp-country-pill.is-active img {
    border-color: #ffffff;
  }

  .gnc-gp-more-link {
    font-size: 0.82rem;
    font-weight: 700;
    color: #da6b2a !important;
    text-decoration: none;
    padding: 4px 6px;
    white-space: nowrap;
    transition: color 0.2s ease;
  }

  .gnc-gp-more-link:hover {
    color: #0f9af1 !important;
  }

  /* Active Destination & Tracks Card */
  .gnc-gp-detail-box {
    width: 100%;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-left: 4px solid #da6b2a;
    border-radius: 14px;
    padding: 10px 14px;
    box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
  }

  .gnc-gp-detail-head {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 6px;
    flex-wrap: wrap;
  }

  .gnc-gp-year-badge {
    display: inline-block;
    background: #da6b2a;
    color: #ffffff;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    padding: 3px 10px;
    border-radius: 9999px;
  }

  .gnc-gp-detail-title {
    font-size: 0.98rem;
    font-weight: 700;
    color: #111827;
    margin: 0;
  }

  .gnc-gp-detail-text {
    font-size: 0.85rem;
    color: #475569;
    line-height: 1.55;
    margin: 0 0 8px 0;
  }

  .gnc-gp-tracks-row {
    display: flex;
    flex-direction: column;
    gap: 8px;
    padding-top: 6px;
    border-top: 1px solid #eef2f6;
  }

  .gnc-gp-tracks-label {
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #0f9af1;
  }

  .gnc-gp-tracks-links {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 8px;
  }

  .gnc-gp-track-chip {
    display: flex;
    flex-direction: column;
    gap: 2px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 8px 10px;
    text-decoration: none !important;
    transition: all 0.2s ease;
  }

  .gnc-gp-track-chip strong {
    font-size: 0.78rem;
    font-weight: 700;
    color: #111827;
    line-height: 1.25;
  }

  .gnc-gp-track-chip span {
    font-size: 0.7rem;
    font-weight: 500;
    color: #64748b;
  }

  .gnc-gp-track-chip:hover {
    border-color: #0f9af1;
    background: #ffffff;
    transform: translateY(-2px);
  }

  .gnc-gp-track-chip:hover strong {
    color: #0f9af1;
  }

  /* Responsive Adjustments */
  @media (max-width: 1280px) {
    .gnc-gp-globe-stage {
      width: 820px;
      height: 820px;
      left: -300px;
    }
    .gnc-gp-stat--top {
      left: 60px;
    }
    .gnc-gp-stat--mid {
      left: 160px;
    }
    .gnc-gp-stat--bot {
      left: 50px;
    }
  }

  @media (max-width: 1120px) {
    .gnc-gp-globe-stage {
      width: 740px;
      height: 740px;
      left: -290px;
    }
    .gnc-gp-grid {
      gap: 28px;
    }
    .gnc-gp-stat {
      padding: 12px 18px;
    }
    .gnc-gp-stat-num {
      font-size: 1.85rem;
    }
    .gnc-gp-stat--top {
      left: 30px;
    }
    .gnc-gp-stat--mid {
      left: 110px;
    }
    .gnc-gp-stat--bot {
      left: 24px;
    }
  }

  @media (max-width: 991px) {
    .gnc-gp-section {
      padding: 48px 0;
      min-height: auto;
      display: block;
      border-radius: 22px;
    }
    .gnc-gp-globe-stage {
      position: relative;
      left: auto;
      top: auto;
      transform: none;
      width: 440px;
      height: 440px;
      max-width: 92vw;
      margin: 0 auto 24px;
    }
    .gnc-gp-grid {
      grid-template-columns: 1fr;
      gap: 28px;
    }
    .gnc-gp-visual {
      min-height: auto;
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 12px;
    }
    .gnc-gp-stat {
      position: static;
      transform: none !important;
      padding: 12px 14px;
    }
    .gnc-gp-tracks-links {
      grid-template-columns: repeat(3, minmax(0, 1fr));
    }
  }

  @media (max-width: 767px) {
    .gnc-gp-section {
      width: calc(100% - 24px);
      margin: 32px auto;
      border-radius: 20px;
      padding: 36px 0;
    }
  }

  @media (max-width: 640px) {
    .gnc-gp-globe-stage {
      width: 320px;
      height: 320px;
    }
    .gnc-gp-visual {
      grid-template-columns: 1fr;
    }
    .gnc-gp-tracks-links {
      grid-template-columns: 1fr;
    }
  }
</style>

<script>
(function () {
  const canvas = document.getElementById('gncGlobalGlobe');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');

  const dpr = Math.min(window.devicePixelRatio || 1, 2);
  const logicalSize = 900;
  canvas.width = logicalSize * dpr;
  canvas.height = logicalSize * dpr;
  ctx.scale(dpr, dpr);

  const cx = logicalSize / 2;
  const cy = logicalSize / 2;
  const radius = 408;

  // Origin hub: Guru Nanak College, Dehradun
  const originHub = { name: 'Dehradun (GNC)', lat: 30.3, lon: 78.0 };

  // Global Pathway destinations
  const destinations = [
    { id: 'dubai', name: 'Dubai', lat: 25.2, lon: 55.3 },
    { id: 'china', name: 'China', lat: 31.2, lon: 121.5 },
    { id: 'singapore', name: 'Singapore', lat: 1.35, lon: 103.8 },
    { id: 'germany', name: 'Germany', lat: 50.1, lon: 8.7 },
    { id: 'japan', name: 'Japan', lat: 35.7, lon: 139.7 }
  ];

  // Simplified continental landmass polygons [lat, lon]
  const continents = [
    // North America
    [[70,-165],[71,-130],[68,-95],[60,-65],[48,-53],[43,-70],[35,-75],[25,-80],[28,-96],[19,-96],[14,-87],[8,-78],[14,-92],[22,-106],[32,-117],[42,-124],[55,-133],[60,-150],[65,-168]],
    // Greenland
    [[82,-35],[76,-18],[68,-26],[60,-44],[67,-53],[76,-68],[81,-55]],
    // South America
    [[11,-74],[10,-62],[5,-52],[-5,-35],[-16,-39],[-24,-46],[-38,-57],[-54,-68],[-50,-75],[-34,-72],[-18,-71],[-5,-81],[4,-77]],
    // Europe
    [[36,-9],[43,-9],[48,-4],[51,2],[55,8],[60,5],[69,18],[70,29],[64,28],[58,22],[54,19],[48,17],[44,12],[40,18],[38,24],[41,29],[45,29],[47,39],[56,38],[64,45],[68,60],[55,58],[46,48],[41,42],[37,27],[38,15],[40,4],[36,-5]],
    // UK / Ireland
    [[50,-5],[54,-3],[58,-5],[57,-2],[53,1],[51,1]],
    // Africa
    [[35,-6],[37,10],[32,15],[31,32],[22,37],[12,44],[11,51],[2,45],[-10,40],[-25,35],[-34,26],[-34,18],[-22,14],[-6,12],[4,9],[5,-4],[12,-17],[22,-17],[31,-10]],
    // Madagascar
    [[-12,49],[-18,50],[-25,47],[-24,44],[-16,45]],
    // Asia
    [[41,29],[42,41],[47,48],[55,58],[68,60],[72,82],[74,105],[70,140],[66,172],[60,164],[54,141],[44,135],[38,128],[35,126],[39,121],[31,122],[22,114],[20,106],[12,109],[9,105],[13,101],[2,103],[8,98],[16,96],[22,91],[16,81],[8,77],[21,72],[25,67],[26,56],[24,52],[13,45],[22,39],[31,33],[36,36]],
    // Japan
    [[31,130],[34,132],[35,137],[38,141],[43,145],[45,142],[41,140],[37,137],[34,130]],
    // Indonesia / Maritime SE Asia
    [[5,95],[1,103],[-6,106],[-8,114],[-6,115],[-2,110],[3,105]],
    [[4,115],[1,118],[-3,116],[-2,111]],
    // Australia
    [[-12,131],[-12,136],[-16,141],[-11,143],[-20,149],[-28,153],[-37,150],[-38,141],[-34,135],[-32,126],[-34,115],[-22,114],[-17,122]]
  ];

  // State
  let rotLon = 82;          // Start facing India/Asia/Middle East/Europe
  let rotLat = 22;          // Gentle northern tilt
  let targetLon = null;
  let activeId = 'dubai';
  let isDragging = false;
  let lastX = 0;
  let lastY = 0;
  let autoSpin = true;
  let pulsePhase = 0;

  const deg2rad = (d) => (d * Math.PI) / 180;

  function project(lat, lon) {
    const phi = deg2rad(lat);
    const lam = deg2rad(lon - rotLon);
    const tilt = deg2rad(rotLat);

    const cosPhi = Math.cos(phi);
    const x0 = cosPhi * Math.sin(lam);
    const y0 = Math.sin(phi);
    const z0 = cosPhi * Math.cos(lam);

    // Tilt around X-axis
    const y1 = y0 * Math.cos(tilt) - z0 * Math.sin(tilt);
    const z1 = y0 * Math.sin(tilt) + z0 * Math.cos(tilt);

    return {
      x: cx + radius * x0,
      y: cy - radius * y1,
      z: z1
    };
  }

  function drawOceanAndAtmosphere() {
    // Outer atmosphere rim
    const atmo = ctx.createRadialGradient(cx, cy, radius * 0.88, cx, cy, radius * 1.07);
    atmo.addColorStop(0, 'rgba(15, 154, 241, 0)');
    atmo.addColorStop(0.7, 'rgba(15, 154, 241, 0.22)');
    atmo.addColorStop(1, 'rgba(15, 154, 241, 0)');
    ctx.fillStyle = atmo;
    ctx.beginPath();
    ctx.arc(cx, cy, radius * 1.07, 0, Math.PI * 2);
    ctx.fill();

    // Sphere ocean gradient using #0f9af1 base + neutral light/shadow shading
    const ocean = ctx.createRadialGradient(
      cx - radius * 0.32,
      cy - radius * 0.32,
      radius * 0.1,
      cx + radius * 0.15,
      cy + radius * 0.15,
      radius * 1.05
    );
    ocean.addColorStop(0, '#0f9af1');
    ocean.addColorStop(0.55, 'rgba(15, 154, 241, 0.85)');
    ocean.addColorStop(1, '#111827');

    ctx.save();
    ctx.beginPath();
    ctx.arc(cx, cy, radius, 0, Math.PI * 2);
    ctx.fillStyle = '#0b1622';
    ctx.fill();
    ctx.fillStyle = ocean;
    ctx.fill();
    ctx.clip();

    // Subtle specular highlight
    const sheen = ctx.createRadialGradient(
      cx - radius * 0.38,
      cy - radius * 0.38,
      5,
      cx - radius * 0.28,
      cy - radius * 0.28,
      radius * 0.72
    );
    sheen.addColorStop(0, 'rgba(255, 255, 255, 0.28)');
    sheen.addColorStop(1, 'rgba(255, 255, 255, 0)');
    ctx.fillStyle = sheen;
    ctx.fillRect(cx - radius, cy - radius, radius * 2, radius * 2);
  }

  function drawGraticule() {
    ctx.strokeStyle = 'rgba(255, 255, 255, 0.14)';
    ctx.lineWidth = 0.8;

    // Latitude parallels
    for (let lat = -60; lat <= 60; lat += 30) {
      ctx.beginPath();
      let drawing = false;
      for (let lon = -180; lon <= 180; lon += 6) {
        const p = project(lat, lon);
        if (p.z > 0) {
          if (!drawing) {
            ctx.moveTo(p.x, p.y);
            drawing = true;
          } else {
            ctx.lineTo(p.x, p.y);
          }
        } else {
          drawing = false;
        }
      }
      ctx.stroke();
    }

    // Longitude meridians
    for (let lon = -180; lon < 180; lon += 30) {
      ctx.beginPath();
      let drawing = false;
      for (let lat = -84; lat <= 84; lat += 6) {
        const p = project(lat, lon);
        if (p.z > 0) {
          if (!drawing) {
            ctx.moveTo(p.x, p.y);
            drawing = true;
          } else {
            ctx.lineTo(p.x, p.y);
          }
        } else {
          drawing = false;
        }
      }
      ctx.stroke();
    }
  }

  function drawContinents() {
    continents.forEach((poly) => {
      // Subdivide polygon edges so sphere curvature stays smooth
      const pts = [];
      for (let i = 0; i < poly.length; i++) {
        const a = poly[i];
        const b = poly[(i + 1) % poly.length];
        const steps = 6;
        for (let s = 0; s < steps; s++) {
          const t = s / steps;
          pts.push(project(a[0] + (b[0] - a[0]) * t, a[1] + (b[1] - a[1]) * t));
        }
      }

      // Check if any vertex is on visible hemisphere
      const visible = pts.some((p) => p.z > -0.08);
      if (!visible) return;

      ctx.beginPath();
      let started = false;
      pts.forEach((p) => {
        // Clamp slightly behind horizon onto rim so continents wrap cleanly
        let px = p.x;
        let py = p.y;
        if (p.z < 0) {
          const dx = px - cx;
          const dy = py - cy;
          const len = Math.hypot(dx, dy) || 1;
          px = cx + (dx / len) * radius;
          py = cy + (dy / len) * radius;
        }
        if (!started) {
          ctx.moveTo(px, py);
          started = true;
        } else {
          ctx.lineTo(px, py);
        }
      });
      ctx.closePath();

      ctx.fillStyle = 'rgba(255, 255, 255, 0.86)';
      ctx.fill();
      ctx.strokeStyle = 'rgba(15, 154, 241, 0.55)';
      ctx.lineWidth = 1.1;
      ctx.stroke();
    });
  }

  function interpolateGreatCircle(lat1, lon1, lat2, lon2, t) {
    const p1 = deg2rad(lat1);
    const l1 = deg2rad(lon1);
    const p2 = deg2rad(lat2);
    const l2 = deg2rad(lon2);

    const x1 = Math.cos(p1) * Math.cos(l1);
    const y1 = Math.cos(p1) * Math.sin(l1);
    const z1 = Math.sin(p1);

    const x2 = Math.cos(p2) * Math.cos(l2);
    const y2 = Math.cos(p2) * Math.sin(l2);
    const z2 = Math.sin(p2);

    const dot = Math.max(-1, Math.min(1, x1 * x2 + y1 * y2 + z1 * z2));
    const omega = Math.acos(dot);
    if (omega < 0.001) return { lat: lat1, lon: lon1 };

    const sinOmega = Math.sin(omega);
    const s1 = Math.sin((1 - t) * omega) / sinOmega;
    const s2 = Math.sin(t * omega) / sinOmega;

    const x = s1 * x1 + s2 * x2;
    const y = s1 * y1 + s2 * y2;
    const z = s1 * z1 + s2 * z2;

    return {
      lat: (Math.atan2(z, Math.hypot(x, y)) * 180) / Math.PI,
      lon: (Math.atan2(y, x) * 180) / Math.PI
    };
  }

  function drawPathwayArcs() {
    destinations.forEach((dest) => {
      const isSelected = dest.id === activeId;
      const steps = 28;
      ctx.beginPath();
      let drawing = false;
      for (let i = 0; i <= steps; i++) {
        const t = i / steps;
        const pt = interpolateGreatCircle(originHub.lat, originHub.lon, dest.lat, dest.lon, t);
        const lift = 1 + Math.sin(t * Math.PI) * (isSelected ? 0.1 : 0.06);
        const raw = project(pt.lat, pt.lon);
        const px = cx + (raw.x - cx) * lift;
        const py = cy + (raw.y - cy) * lift;

        if (raw.z > -0.05) {
          if (!drawing) {
            ctx.moveTo(px, py);
            drawing = true;
          } else {
            ctx.lineTo(px, py);
          }
        } else {
          drawing = false;
        }
      }
      ctx.strokeStyle = isSelected ? '#da6b2a' : 'rgba(218, 107, 42, 0.58)';
      ctx.lineWidth = isSelected ? 3.2 : 1.8;
      ctx.stroke();
    });

    // Draw markers for Dehradun & each destination
    const nodes = [
      { ...originHub, isOrigin: true, id: 'gnc' },
      ...destinations.map((d) => ({ ...d, isOrigin: false }))
    ];

    nodes.forEach((node) => {
      const p = project(node.lat, node.lon);
      if (p.z <= 0.05) return;

      const isSelected = node.id === activeId || node.isOrigin;
      const pulse = (Math.sin(pulsePhase + (node.isOrigin ? 0 : 1.4)) + 1) * 0.5;

      if (isSelected) {
        ctx.beginPath();
        ctx.arc(p.x, p.y, 8 + pulse * 10, 0, Math.PI * 2);
        ctx.strokeStyle = node.isOrigin ? 'rgba(15, 154, 241, 0.55)' : 'rgba(218, 107, 42, 0.65)';
        ctx.lineWidth = 2;
        ctx.stroke();
      }

      ctx.beginPath();
      ctx.arc(p.x, p.y, isSelected ? 6.5 : 4.5, 0, Math.PI * 2);
      ctx.fillStyle = node.isOrigin ? '#0f9af1' : '#da6b2a';
      ctx.fill();
      ctx.lineWidth = 2;
      ctx.strokeStyle = '#ffffff';
      ctx.stroke();

      if (isSelected) {
        ctx.font = '700 13px Poppins, sans-serif';
        const label = node.isOrigin ? 'GNC Dehradun' : node.name;
        const tw = ctx.measureText(label).width;
        const bx = p.x + 10;
        const by = p.y - 12;
        ctx.fillStyle = 'rgba(255, 255, 255, 0.94)';
        ctx.beginPath();
        ctx.roundRect(bx, by, tw + 14, 24, 7);
        ctx.fill();
        ctx.fillStyle = node.isOrigin ? '#0f9af1' : '#da6b2a';
        ctx.fillText(label, bx + 7, by + 16);
      }
    });
  }

  function render() {
    ctx.clearRect(0, 0, logicalSize, logicalSize);

    drawOceanAndAtmosphere();
    drawGraticule();
    drawContinents();
    drawPathwayArcs();

    ctx.restore(); // restore ocean clip

    // Subtle crisp globe rim
    ctx.beginPath();
    ctx.arc(cx, cy, radius, 0, Math.PI * 2);
    ctx.strokeStyle = 'rgba(255, 255, 255, 0.35)';
    ctx.lineWidth = 1.5;
    ctx.stroke();
  }

  function animate() {
    pulsePhase += 0.05;

    if (!isDragging) {
      if (targetLon !== null) {
        let diff = ((targetLon - rotLon + 540) % 360) - 180;
        if (Math.abs(diff) < 0.4) {
          rotLon = targetLon;
          targetLon = null;
        } else {
          rotLon += diff * 0.08;
        }
      } else if (autoSpin) {
        rotLon = (rotLon + 0.22) % 360;
      }
    }

    render();
    requestAnimationFrame(animate);
  }

  // Pointer drag interaction
  canvas.addEventListener('pointerdown', (e) => {
    isDragging = true;
    autoSpin = false;
    targetLon = null;
    lastX = e.clientX;
    lastY = e.clientY;
    canvas.setPointerCapture(e.pointerId);
  });

  canvas.addEventListener('pointermove', (e) => {
    if (!isDragging) return;
    const dx = e.clientX - lastX;
    const dy = e.clientY - lastY;
    lastX = e.clientX;
    lastY = e.clientY;
    rotLon -= dx * 0.35;
    rotLat = Math.max(-35, Math.min(45, rotLat + dy * 0.25));
  });

  function stopDrag() {
    if (!isDragging) return;
    isDragging = false;
    setTimeout(() => {
      if (!isDragging) autoSpin = true;
    }, 1800);
  }

  canvas.addEventListener('pointerup', stopDrag);
  canvas.addEventListener('pointercancel', stopDrag);

  // Country Pill Interactions
  const pills = document.querySelectorAll('.gnc-gp-country-pill');
  const yearEl = document.getElementById('gpActiveYear');
  const titleEl = document.getElementById('gpActiveTitle');
  const summaryEl = document.getElementById('gpActiveSummary');

  function activateDestination(pill) {
    pills.forEach((p) => {
      p.classList.remove('is-active');
      p.setAttribute('aria-selected', 'false');
    });
    pill.classList.add('is-active');
    pill.setAttribute('aria-selected', 'true');

    activeId = pill.getAttribute('data-gp-dest');
    const lon = parseFloat(pill.getAttribute('data-lon'));
    if (!Number.isNaN(lon)) {
      targetLon = lon;
    }
    if (yearEl) yearEl.textContent = pill.getAttribute('data-year') || '';
    if (titleEl) titleEl.textContent = pill.getAttribute('data-title') || '';
    if (summaryEl) summaryEl.textContent = pill.getAttribute('data-summary') || '';
  }

  pills.forEach((pill) => {
    pill.addEventListener('click', () => activateDestination(pill));
    pill.addEventListener('mouseenter', () => activateDestination(pill));
  });

  animate();
})();
</script>

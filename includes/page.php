<?php
/**
 * Shared page template for every school landing page.
 * Expects $schoolKey to be set by the calling page (e.g. computerscience.php).
 */
require_once __DIR__ . '/helpers.php';

$schools = require __DIR__ . '/schools.php';
$c       = require __DIR__ . '/content.php';

if (!isset($schoolKey) || !isset($schools[$schoolKey])) {
  http_response_code(404);
  exit('School not found');
}
$s = $schools[$schoolKey];
$heroImg = $s['hero'] ?? str_replace('banner-', 'hero-', $s['banner']); // 2026 banners live in assets/img/hero/
$heroPos = $s['hero_pos'] ?? '72% center';
$pageUrl = function ($key) use ($schools) { return rawurlencode($schools[$key]['file'] ?? $key) . '.php'; };

$sections = ['header', 'hero', 'legacy', 'approvals', 'programs', 'placements', 'why', 'pillars', 'stories', 'research', 'admissions', 'campus', 'footer'];
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" type="image/webp" href="assets/img/logo.webp">
  <title>Top Degrees &amp; Courses at Guru Nanak College, Dehradun</title>
  <meta name="description" content="Explore diverse B.Sc., B.Tech, MBA, M.Sc. programs in IT, AI, Biotech, and more at GNC. Start your career journey with us.">
  <meta name="theme-color" content="#ffffff">
  <link rel="preload" href="assets/fonts/manrope-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="assets/fonts/inter-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" as="image" href="<?= img($heroImg) ?>" fetchpriority="high">
  <link rel="stylesheet" href="assets/css/style.css?v=14">
<?php if (!empty($s['gtm'])): ?>
  <!-- Google Tag Manager -->
  <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
  new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
  j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
  'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
  })(window,document,'script','dataLayer','<?= e($s['gtm']) ?>');</script>
  <!-- End Google Tag Manager -->
<?php endif; ?>
<?php if (!empty($s['canonical'])): ?>
  <link rel="canonical" href="<?= e($s['canonical']) ?>">
<?php endif; ?>
</head>
<body>
<?php if (!empty($s['gtm'])): ?>
  <!-- Google Tag Manager (noscript) -->
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?= e($s['gtm']) ?>"
  height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
  <!-- End Google Tag Manager (noscript) -->
<?php endif; ?>
  <a class="skip-link" href="#main">Skip to content</a>
<?php foreach ($sections as $sec) { include __DIR__ . '/sections/' . $sec . '.php'; } ?>
  <script src="assets/js/main.js?v=6" defer></script>
</body>
</html>

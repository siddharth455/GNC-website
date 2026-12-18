<?php
/** Small view helpers shared by every section. */

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

/** Path to an image in assets/img */
function img($file) { return 'assets/img/' . str_replace('%2F', '/', rawurlencode($file)); }

/** Inline SVG icon (24×24, currentColor). */
function icon($name, $class = 'ico') {
  static $p = [
    'arrow-right' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
    'arrow-left'  => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
    'arrow-up-right' => '<path d="M7 17 17 7M8 7h9v9"/>',
    'search'   => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
    'menu'     => '<path d="M4 7h16M4 12h16M4 17h16"/>',
    'close'    => '<path d="M6 6l12 12M18 6 6 18"/>',
    'phone'    => '<path d="M5 4h3l2 5-2.5 1.5a11 11 0 0 0 6 6L15 14l5 2v3a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
    'whatsapp' => '<path d="M3.5 20.5 5 16a8.5 8.5 0 1 1 3.2 3.1z"/><path d="M9 8.5c0 3 2.5 6.3 6 6.8l1.2-1.4-1.8-1-1 .8a5 5 0 0 1-2.6-2.6l.8-1-1-1.8z"/>',
    'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
    'pin'      => '<path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
    'cap'      => '<path d="m2 9 10-5 10 5-10 5z"/><path d="M6 11v5c3 2.5 9 2.5 12 0v-5M22 9v6"/>',
    'tour'     => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
    'offers'   => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 13h18"/>',
    'building' => '<rect x="4" y="3" width="16" height="18" rx="1"/><path d="M9 7h2M13 7h2M9 11h2M13 11h2M9 15h2M13 15h2M10 21v-3h4v3"/>',
    'wallet'   => '<path d="M4 7a2 2 0 0 1 2-2h12v4"/><rect x="3" y="7" width="18" height="13" rx="2"/><circle cx="16" cy="13.5" r="1.3"/>',
    'briefcase'=> '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5h6v2M12 11v4M10 13h4"/>',
    'check'    => '<path d="m5 12 4.5 4.5L19 7"/>',
    'quote'    => '<path d="M10 7H6a2 2 0 0 0-2 2v4h5v5H4M20 7h-4a2 2 0 0 0-2 2v4h5v5h-5" />',
    'chat'     => '<path d="M4 5h16v11H9l-5 4z"/><path d="M8 10h.01M12 10h.01M16 10h.01"/>',
    'instagram'=> '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/>',
    'facebook' => '<path d="M14 8h3V4h-3a4 4 0 0 0-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8z"/>',
    'linkedin' => '<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 10v7M8 7v.01M12 17v-4a2 2 0 0 1 4 0v4M12 10v7"/>',
    'youtube'  => '<rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="m10 9 5 3-5 3z"/>',
    'play'     => '<path d="m8 5 11 7-11 7z"/>',
  ];
  $d = $p[$name] ?? '';
  return '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $d . '</svg>';
}

/** Star rating (out of 5) */
function stars($rating) {
  $out = '<span class="stars" aria-label="' . e($rating) . ' out of 5">';
  for ($i = 1; $i <= 5; $i++) {
    $fill = $rating >= $i ? 1 : ($rating >= $i - 0.5 ? 0.5 : 0);
    $out .= '<svg viewBox="0 0 24 24" aria-hidden="true"><defs><linearGradient id="sg' . $i . '-' . ($fill * 10) . '"><stop offset="' . ($fill * 100) . '%" stop-color="currentColor"/><stop offset="' . ($fill * 100) . '%" stop-color="currentColor" stop-opacity=".25"/></linearGradient></defs><path fill="url(#sg' . $i . '-' . ($fill * 10) . ')" d="m12 2.8 2.8 5.9 6.4.8-4.7 4.4 1.2 6.4L12 17.2l-5.7 3.1 1.2-6.4L2.8 9.5l6.4-.8z"/></svg>';
  }
  return $out . '</span>';
}

/** Pill button with circular arrow chip. $variant: orange | outline | white | dark */
function btn($label, $href, $variant = 'orange', $attrs = '') {
  return '<a class="btn btn--' . e($variant) . '" href="' . e($href) . '" ' . $attrs . '><span>' . e($label) . '</span><i class="btn__chip">' . icon('arrow-right') . '</i></a>';
}

/** Prev / next round arrow pair for a slider */
function arrows($target, $variant = '') {
  return '<div class="arrows ' . e($variant) . '" data-arrows="' . e($target) . '">'
    . '<button type="button" class="arrow" data-dir="-1" aria-label="Previous">' . icon('arrow-left') . '</button>'
    . '<button type="button" class="arrow" data-dir="1" aria-label="Next">' . icon('arrow-right') . '</button></div>';
}

/** <img> tag with intrinsic width/height read from the file (prevents layout shift). */
function pic($file, $alt = '', $class = '', $lazy = true, $extra = '') {
  static $cache = [];
  if (!isset($cache[$file])) {
    $path = __DIR__ . '/../assets/img/' . $file;
    $cache[$file] = is_file($path) ? (@getimagesize($path) ?: [0, 0]) : [0, 0];
  }
  [$w, $h] = $cache[$file];
  return '<img src="' . img($file) . '" alt="' . e($alt) . '"'
    . ($class ? ' class="' . e($class) . '"' : '')
    . ($w ? ' width="' . $w . '" height="' . $h . '"' : '')
    . ($lazy ? ' loading="lazy" decoding="async"' : '')
    . ($extra ? ' ' . $extra : '') . '>';
}

/** Big stat number: "1.4 Lakh+" -> counted "1.4" + small "Lakh+"; "1700+" counted as a whole. */
function statnum($n) {
  $parts = explode(' ', $n, 2);
  $out = '<span data-count="' . e($parts[0]) . '">' . e($parts[0]) . '</span>';
  if (isset($parts[1])) $out .= '<small>' . e($parts[1]) . '</small>';
  return $out;
}

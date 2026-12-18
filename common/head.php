<?php
/**
 * common/head.php
 * ---------------------------------------------------------------------------
 * Everything that belongs in <head> on every page of the site.
 * Include it from inside each page's own <head>, immediately before </head>:
 *
 *     <?php require_once __DIR__ . "/common/head.php"; ?>
 *
 * It prints, once per page:
 *   - the shared stylesheets / preloads / Google Tag Manager snippet
 *   - a rel="canonical" built from the request path (no www, no .php,
 *     no query string, no trailing slash)
 *   - the matching og:url
 *   - the ONE CollegeOrUniversity block for the whole site
 *
 * Individual pages must NOT hard-code their own canonical, og:url or
 * organisation schema - that is what made them drift apart.
 */

if (!defined('GNC_HEAD_INCLUDED')) {
    define('GNC_HEAD_INCLUDED', true);

    // Guarded so a missing file can never take every page down.
    if (is_file(__DIR__ . '/breadcrumb.php')) {
        require_once __DIR__ . '/breadcrumb.php';
    }

    if (!defined('GNC_SITE_URL')) {
        define('GNC_SITE_URL', 'https://gnc.edu.in');
    }

    /**
     * Canonical path for the current request.
     * /Best-College-for-BCA...php?utm=x  ->  /best-college-for-bca...
     * /index.php                         ->  /
     */
    if (!function_exists('gnc_canonical_path')) {
        function gnc_canonical_path()
        {
            $uri  = $_SERVER['REQUEST_URI'] ?? '/';
            $path = strtok($uri, '?');
            if ($path === false || $path === '') {
                $path = '/';
            }
            $path = preg_replace('/\.php$/i', '', $path);
            $path = rtrim($path, '/');
            if ($path === '' || strtolower($path) === '/index') {
                $path = '/';
            }
            return $path;
        }
    }

    if (!function_exists('gnc_canonical_url')) {
        function gnc_canonical_url()
        {
            $path = gnc_canonical_path();
            return GNC_SITE_URL . ($path === '/' ? '/' : $path);
        }
    }

    /* A page that duplicates another can point its canonical at the main page
       by calling  define('GNC_CANONICAL', 'https://gnc.edu.in/main-page');
       just before this file is required. */
    $gncCanonical = defined('GNC_CANONICAL') ? GNC_CANONICAL : gnc_canonical_url();
?>
<link rel="canonical" href="<?= htmlspecialchars($gncCanonical, ENT_QUOTES, 'UTF-8') ?>">
<meta property="og:url" content="<?= htmlspecialchars($gncCanonical, ENT_QUOTES, 'UTF-8') ?>" />
  <meta name="robots" content="INDEX, FOLLOW">

  <!-- ✅ Preload critical CSS -->
  <link rel="preload" as="style" href="css/style.css">
  <!-- ✅ Preload hero image (LCP) -->
  <link rel="preload" as="image" href="upload/infra/accredition-banner.webp" fetchpriority="high">
  <link href="./css/main-purged-2024.css" rel="stylesheet">
  <link rel="stylesheet" href="./css/header.css">
  <link rel="stylesheet" href="./css/addtohomescreen.css">
  <link rel="stylesheet" href="./css/style.css">
  <link rel="stylesheet" href="./css/animate.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
  <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"> -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <!-- SWIPER JS (place before your init, near end of body) -->
  <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-KGJTL3SJ');</script>
<!-- End Google Tag Manager -->
  <style>
    /* base resets */
    *,
    *::before,
    *::after {
      box-sizing: border-box;
    }

    body,
    ul {
      margin: 0;
      padding: 0;
    }

    ul {
      list-style: none;
    }

    body {
      font-family: 'Poppins', sans-serif;
      color: #222;
    }

    /* ================= DESKTOP HEADER (WHITE TWO-ROW + PILL NAV + MEGA MENU) ================= */
    .gnc-header {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      z-index: 9999;
      overflow: visible;
      background-color: #ffffff;
      color: #111111;
      border-bottom: 1px solid transparent;
      box-shadow: none;
      transition: background-color 0.35s ease, border-color 0.35s ease,
                  box-shadow 0.35s ease, backdrop-filter 0.35s ease;
    }

    .gnc-header.scrolled {
      background-color: #0d254d;
      border-bottom-color: rgba(255, 255, 255, 0.14);
      box-shadow: 0 6px 20px rgba(13, 37, 77, 0.28);
    }

    /* Keep the header readable while the dark scrolled background is active */
    .gnc-header.scrolled .top-links a,
    .gnc-header.scrolled .gnc-quick-links a,
    .gnc-header.scrolled .gnc-quick-links a i,
    .gnc-header.scrolled .social-icons a,
    .gnc-header.scrolled .admission-btn .helpline-number {
      color: #ffffff;
    }

    .gnc-header.scrolled .admission-btn .helpline-label {
      color: rgba(255, 255, 255, 0.72);
    }

    .gnc-header.scrolled .top-links a:hover,
    .gnc-header.scrolled .gnc-quick-links a:hover,
    .gnc-header.scrolled .gnc-quick-links a:hover i,
    .gnc-header.scrolled .social-icons a:hover,
    .gnc-header.scrolled .admission-btn:hover .helpline-number {
      color: #7cc0ff;
    }

    .gnc-header-inner {
      position: relative;
      max-width: 100%;
      margin: 0 auto;
      padding: 6px 16px 8px;
      display: flex;
      align-items: center;
      gap: clamp(14px, 1.6vw, 24px);
      transition: padding 0.3s ease;
    }

    .gnc-header.scrolled .gnc-header-inner {
      padding: 6px 16px 8px;
    }

    .gnc-header .navbar-brand {
      flex: 0 0 auto;
      display: flex;
      align-items: center;
      align-self: center;
      padding: 0;
      margin: 0;
      line-height: 0;
      text-decoration: none;
    }

    .gnc-header .navbar-brand img {
      display: block;
      height: clamp(52px, 4.4vw, 66px);
      width: auto;
      max-width: none;
      object-fit: contain;
      transition: height 0.3s ease;
    }

    .gnc-header.scrolled .navbar-brand img {
      height: clamp(46px, 3.8vw, 56px);
    }

    .gnc-header .navbar-brand img.logo-scrolled {
      display: none;
    }

    .gnc-header.scrolled .navbar-brand img.logo-default {
      display: none;
    }

    .gnc-header.scrolled .navbar-brand img.logo-scrolled {
      display: block;
    }

    .gnc-header-right {
      flex: 1;
      min-width: 0;
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    /* Row 1: Top Utility Bar */
    .top-bar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      width: 100%;
      min-height: 24px;
      background: transparent;
      padding: 0 0 0 clamp(12px, 1.3vw, 22px);
      color: #3b3b40;
    }

    .top-links {
      display: flex;
      align-items: center;
      gap: clamp(12px, 1.35vw, 22px);
      flex-wrap: nowrap;
      margin: 0;
      padding: 0;
      list-style: none;
    }

    .top-links li {
      list-style: none;
      display: flex;
      align-items: center;
    }

    .top-links a {
      color: #3b3b40;
      text-decoration: none;
      font-size: 11.5px;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.03em;
      line-height: 1.2;
      white-space: nowrap;
      transition: color 0.2s ease;
    }

    .top-links a:hover {
      color: #0f9af1;
    }

    .gnc-utility-actions {
      display: flex;
      align-items: center;
      gap: clamp(12px, 1.3vw, 20px);
      flex-shrink: 0;
    }

    .gnc-quick-links {
      display: flex;
      align-items: center;
      gap: clamp(10px, 1.1vw, 16px);
    }

    .gnc-quick-links a {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      color: #444449;
      font-size: 11.5px;
      font-weight: 500;
      line-height: 1.2;
      text-decoration: none;
      white-space: nowrap;
      transition: color 0.2s ease;
    }

    .gnc-quick-links a i {
      font-size: 13px;
      color: #444449;
      transition: color 0.2s ease;
    }

    .gnc-quick-links a:hover,
    .gnc-quick-links a:hover i {
      color: #0f9af1;
    }

    .social-icons {
      display: flex;
      align-items: center;
      gap: 13px;
    }

    .social-icons a {
      color: #444449;
      font-size: 13px;
      line-height: 1;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      transition: color 0.2s ease;
    }

    .social-icons a:hover {
      color: #0f9af1;
    }

    /* Row 2: Main Pill Nav + Helpline + Apply Now */
    .gnc-main-nav-row {
      display: flex;
      align-items: center;
      gap: clamp(12px, 1.25vw, 18px);
      width: 100%;
    }

    .bottom-menu {
      flex: 1;
      min-width: 0;
      height: 54px;
      background-color: #f2f2f4;
      border-radius: 14px;
      padding: 0 clamp(12px, 1.3vw, 22px);
      position: static;
      box-sizing: border-box;
      display: flex;
      align-items: center;
    }

    .bottom-menu .menu-inner {
      width: 100%;
      height: 100%;
      display: flex;
      align-items: center;
    }

    .bottom-menu .menu-inner > ul {
      display: flex;
      align-items: center;
      justify-content: space-between;
      width: 100%;
      height: 100%;
      margin: 0;
      padding: 0;
      list-style: none;
      gap: clamp(4px, 0.45vw, 8px);
    }

    .bottom-menu .menu-inner > ul > li {
      position: relative;
      display: flex;
      align-items: center;
      height: 100%;
      list-style: none;
    }

    .bottom-menu .menu-inner > ul > li > a {
      position: relative;
      display: inline-flex;
      align-items: center;
      height: 100%;
      padding: 0 2px;
      color: #0b0b0c;
      text-decoration: none;
      font-size: clamp(11px, 0.8vw, 12.2px);
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.015em;
      white-space: nowrap;
      transition: color 0.2s ease;
    }

    .bottom-menu .menu-inner > ul > li > a::after {
      content: "";
      position: absolute;
      left: 50%;
      bottom: 6px;
      width: 0;
      height: 2px;
      border-radius: 999px;
      background: #0f9af1;
      transform: translateX(-50%);
      transition: width 0.24s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .bottom-menu .menu-inner > ul > li:hover > a,
    .bottom-menu .menu-inner > ul > li:focus-within > a {
      color: #0f9af1;
    }

    .bottom-menu .menu-inner > ul > li:hover > a::after,
    .bottom-menu .menu-inner > ul > li:focus-within > a::after {
      width: calc(100% + 4px);
    }

    /* Admission Helpline Display */
    .admission-btn {
      background: transparent;
      border: none;
      padding: 0;
      margin: 0;
      cursor: pointer;
      text-align: left;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-self: center;
      flex-shrink: 0;
      color: #0b0b0c;
    }

    .admission-btn .helpline-label {
      font-size: 11px;
      font-weight: 500;
      color: #6b6b72;
      line-height: 1.25;
      margin-bottom: 2px;
      white-space: nowrap;
    }

    .admission-btn .helpline-number {
      font-size: clamp(16px, 1.3vw, 19.5px);
      font-weight: 800;
      color: #0b0b0c;
      line-height: 1.1;
      letter-spacing: -0.02em;
      white-space: nowrap;
      transition: color 0.2s ease;
    }

    .admission-btn:hover .helpline-number {
      color: #da6b2a;
    }

    /* Apply Now Pill CTA */
    .admission-apply-btn-link {
      text-decoration: none !important;
      flex-shrink: 0;
      display: inline-flex;
      align-items: center;
      align-self: center;
    }

    .admission-apply-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      height: 50px;
      background-color: #da6b2a;
      color: #ffffff;
      border: none;
      border-radius: 9999px;
      padding: 0 clamp(20px, 1.8vw, 28px);
      font-size: 13px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.02em;
      white-space: nowrap;
      cursor: pointer;
      transition: background-color 0.2s ease, transform 0.15s ease;
    }

    .admission-apply-btn:hover {
      background-color: #0f9af1;
      color: #ffffff;
    }

    /* ================= CENTERED MEGA MENU (84% viewport, under the nav bar) ================= */
    .gnc-header-inner,
    .gnc-header-right,
    .gnc-main-nav-row,
    .bottom-menu,
    .bottom-menu .menu-inner,
    .bottom-menu .menu-inner > ul {
      overflow: visible;
    }

    .bottom-menu .menu-inner > ul > li > .dropdown {
      position: absolute;
      top: calc(100% + 8px);
      left: 0;
      right: auto;
      width: 610px;
      max-width: calc(100vw - 32px);
      height: auto;
      max-height: calc(100vh - 170px);
      overflow-x: hidden;
      overflow-y: auto;
      background-color: #f8f8fa;
      color: #222222;
      border: 1px solid #ececef;
      border-radius: 10px;
      box-shadow: 0 18px 44px rgba(0, 0, 0, 0.14);
      padding: 28px 0 32px;
      opacity: 0;
      visibility: hidden;
      pointer-events: none;
      transform: translateY(8px);
      transition: opacity 0.22s ease, transform 0.22s ease, visibility 0.22s ease;
      z-index: 9998;
      box-sizing: border-box;
      scrollbar-width: thin;
      scrollbar-color: #888888 transparent;
    }

    .bottom-menu .menu-inner > ul > li > .dropdown::-webkit-scrollbar {
      width: 6px;
    }

    .bottom-menu .menu-inner > ul > li > .dropdown::-webkit-scrollbar-thumb {
      background: #888888;
      border-radius: 10px;
    }

    /* Invisible hover bridge so moving from the nav bar into the panel never closes it */
    .bottom-menu .menu-inner > ul > li > .dropdown::before {
      content: "";
      position: absolute;
      top: -12px;
      left: 0;
      right: 0;
      height: 12px;
      background: transparent;
    }

    .bottom-menu .menu-inner > ul > li:hover > .dropdown,
    .bottom-menu .menu-inner > ul > li:focus-within > .dropdown,
    .bottom-menu .menu-inner > ul > li.active > .dropdown {
      opacity: 1;
      visibility: visible;
      pointer-events: auto;
      transform: translateY(0);
    }

    .bottom-menu .menu-inner > ul > li.dropdown-mega-3 > .dropdown {
      width: 760px;
    }

    .bottom-menu .menu-inner > ul > li.dropdown-mega-2 > .dropdown {
      width: 610px;
    }

    .bottom-menu .menu-inner > ul > li.dropdown-mega-wide > .dropdown {
      width: 1120px;
    }

    .gnc-mega-inner {
      margin: 0 auto;
      padding: 0 clamp(22px, 2vw, 36px);
      width: 100%;
      min-width: 0;
      display: grid;
      grid-template-columns: minmax(200px, 250px) minmax(0, 1fr);
      gap: clamp(22px, 2.2vw, 36px);
      align-items: start;
      box-sizing: border-box;
      overflow: hidden;
    }

    .bottom-menu .menu-inner > ul > li.dropdown-mega-2 .gnc-mega-inner {
      grid-template-columns: 190px minmax(0, 1fr);
      gap: 24px;
      padding-left: 24px;
      padding-right: 24px;
    }

    .bottom-menu .menu-inner > ul > li.dropdown-mega-3 .gnc-mega-inner {
      grid-template-columns: 210px minmax(0, 1fr);
      gap: 24px;
      padding-left: 24px;
      padding-right: 24px;
    }

    .bottom-menu .menu-inner > ul > li.dropdown-mega-wide .gnc-mega-inner {
      grid-template-columns: 220px minmax(0, 1fr);
      gap: 24px;
      padding-left: 24px;
      padding-right: 24px;
    }

    .gnc-mega-intro {
      padding-right: 28px;
      border-right: 1px solid #e6e6eb;
    }

    .gnc-mega-badge {
      display: inline-block;
      background-color: #dcdce2;
      color: #333333;
      font-size: 10.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.6px;
      padding: 5px 12px;
      border-radius: 20px;
      margin-bottom: 14px;
    }

    .gnc-mega-title {
      font-size: 24px;
      font-weight: 700;
      color: #111111;
      line-height: 1.25;
      margin: 0 0 10px 0;
    }

    .gnc-mega-desc {
      font-size: 13.5px;
      color: #666666;
      line-height: 1.55;
      margin: 0 0 22px 0;
    }

    .gnc-mega-cta {
      display: inline-flex;
      align-items: center;
      gap: 12px;
      font-size: 12px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.4px;
      color: #111111 !important;
      text-decoration: none !important;
      transition: color 0.2s ease;
    }

    .gnc-mega-cta i {
      color: #da6b2a;
      font-size: 14px;
      transition: transform 0.2s ease;
    }

    .gnc-mega-cta:hover {
      color: #0f9af1 !important;
    }

    .gnc-mega-cta:hover i {
      transform: translateX(4px);
    }

    .gnc-mega-cols {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: clamp(18px, 1.8vw, 28px);
      min-width: 0;
      align-items: start;
    }

    .bottom-menu .menu-inner > ul > li.dropdown-mega-2 .gnc-mega-cols--2 {
      grid-template-columns: minmax(0, 0.92fr) minmax(0, 1.08fr);
      gap: 18px;
    }

    .bottom-menu .menu-inner > ul > li.dropdown-mega-3 .gnc-mega-cols--3 {
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 16px;
    }

    .bottom-menu .menu-inner > ul > li.dropdown-mega-wide .gnc-mega-cols {
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 18px;
    }

    .gnc-mega-cols--3 {
      grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .gnc-mega-cols--2 {
      grid-template-columns: repeat(2, minmax(0, 1fr));
      justify-content: start;
    }

    .dropdown-column {
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      padding: 0;
      box-sizing: border-box;
    }

    .dropdown-column h4 {
      color: #0f9af1;
      font-size: 11.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin: 0 0 12px 0;
      line-height: 1.3;
    }

    .dropdown-column h4.mt-group {
      margin-top: 20px;
    }

    .dropdown-column h4 a {
      color: #0f9af1 !important;
      text-decoration: none;
    }

    .dropdown-column h4 a:hover {
      text-decoration: underline;
    }

    .dropdown-column ul {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
      flex-direction: column;
      gap: 7px;
      width: 100%;
    }

    .dropdown-column ul li {
      display: block;
      padding: 0;
    }

    .dropdown-column ul li a {
      color: #222222;
      text-decoration: none;
      font-size: 13px;
      font-weight: 400;
      line-height: 1.4;
      display: block;
      padding: 2px 0;
      overflow-wrap: break-word;
      transition: color 0.18s ease, padding-left 0.18s ease;
    }

    .dropdown-column ul li a:hover {
      color: #0f9af1;
      padding-left: 3px;
    }

    .gnc-mega-highlights {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 10px;
      width: 100%;
    }

    .gnc-highlight-chip {
      background: #ffffff;
      border: 1px solid #e6e6eb;
      border-radius: 8px;
      min-width: 0;
      min-height: 62px;
      padding: 10px 8px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 6px;
      text-align: center;
      font-size: 11.5px;
      font-weight: 600;
      line-height: 1.25;
      color: #222222;
      overflow: visible;
    }

    .gnc-highlight-chip span {
      min-width: 0;
      max-width: 100%;
      overflow-wrap: break-word;
    }

    .gnc-highlight-chip i {
      color: #da6b2a;
      font-size: 15px;
      width: 18px;
      text-align: center;
      flex-shrink: 0;
    }

    /* Full-page Admission Overlay (slide-down) */
    .admission-overlay {
      position: fixed;
      top: -100%;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.65);
      backdrop-filter: blur(6px);
      display: flex;
      justify-content: center;
      align-items: flex-start;
      opacity: 0;
      pointer-events: none;
      transition: all 0.55s ease;
      z-index: 10000;
      overflow: auto;
      padding: 40px 20px;
    }

    .admission-overlay.show {
      top: 0;
      opacity: 1;
      pointer-events: auto;
    }

    .admission-content {
      background: #fff;
      color: #000;
      border-radius: 10px;
      display: flex;
      width: 90%;
      max-width: 1100px;
      overflow: hidden;
      box-shadow: 0 6px 30px rgba(0, 0, 0, 0.3);
      transform: translateY(-40px);
      transition: transform 0.45s ease;
      margin-top: 30px;
    }

    .admission-overlay.show .admission-content {
      transform: translateY(0);
    }

    .admission-images {
      flex: 1;
      min-width: 300px;
      background: #f4f4f4;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .admission-images img {
      width: 100%;
      max-width: 420px;
      border-radius: 8px;
      display: none;
      object-fit: cover;
    }

    .admission-images img.active {
      display: block;
    }

    .admission-list {
      flex: 1;
      min-width: 300px;
      padding: 28px 34px;
      display: flex;
      align-items: center;
    }

    .admission-list ul {
      width: 100%;
      padding: 0;
      margin: 0;
    }

    .admission-list ul li {
      padding: 12px 0;
      border-bottom: 1px solid #e6e6e6;
      cursor: pointer;
      font-weight: 600;
      transition: color 0.25s;
      position: relative;
    }

    .admission-list ul li a {
      color: #111111;
      text-decoration: none;
      display: block;
    }

    .admission-list ul li:hover,
    .admission-list ul li:hover a {
      color: #0f9af1;
    }

    .admission-list ul li:last-child {
      border-bottom: 0;
    }

    .close-overlay {
      position: absolute;
      top: 18px;
      right: 28px;
      font-size: 28px;
      color: #fff;
      cursor: pointer;
      z-index: 10001;
    }

    /* Compact desktop adjustments */
    @media (max-width: 1340px) {
      .gnc-header-inner {
        padding: 8px 14px;
        gap: 14px;
      }
      .gnc-header .navbar-brand img {
        height: 52px;
      }
      .top-bar {
        padding-left: 14px;
      }
      .top-links {
        gap: 10px;
      }
      .top-links a {
        font-size: 10.5px;
      }
      .gnc-quick-links {
        gap: 10px;
      }
      .gnc-quick-links a {
        font-size: 11px;
      }
      .gnc-main-nav-row {
        gap: 12px;
      }
      .bottom-menu {
        height: 48px;
        padding: 0 14px;
      }
      .bottom-menu .menu-inner > ul > li > a {
        font-size: 11px;
        padding: 0 2px;
      }
      .admission-btn .helpline-number {
        font-size: 16px;
      }
      .admission-apply-btn {
        height: 46px;
        padding: 0 22px;
        font-size: 12px;
      }
      .gnc-mega-inner {
        grid-template-columns: minmax(180px, 220px) minmax(0, 1fr);
        gap: 22px;
        padding: 0 22px;
      }
      .gnc-mega-title {
        font-size: 20px;
      }
    }

    @media (max-width: 1180px) {
      .gnc-header .navbar-brand img {
        height: 46px;
      }
      .top-bar {
        padding-left: 10px;
      }
      .top-links {
        gap: 8px;
      }
      .top-links a {
        font-size: 10px;
      }
      .gnc-quick-links a span {
        display: none;
      }
      .bottom-menu {
        height: 46px;
        padding: 0 10px;
      }
      .bottom-menu .menu-inner > ul {
        gap: 4px;
      }
      .bottom-menu .menu-inner > ul > li > a {
        font-size: 10px;
        padding: 0 1px;
      }
      .admission-btn .helpline-label {
        font-size: 9.5px;
      }
      .admission-btn .helpline-number {
        font-size: 14px;
      }
      .admission-apply-btn {
        height: 42px;
        padding: 0 16px;
        font-size: 11px;
      }
      .gnc-mega-inner {
        grid-template-columns: minmax(160px, 190px) minmax(0, 1fr);
        gap: 18px;
        padding: 0 18px;
      }
      .gnc-mega-cols,
      .gnc-mega-cols--3 {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
      .bottom-menu .menu-inner > ul > li > .dropdown {
        padding: 22px 0 24px;
      }
    }

    @media (max-width: 1023px) {
      .gnc-header,
      .gnc-header-inner,
      .gnc-main-nav-row,
      .bottom-menu,
      .bottom-menu .menu-inner,
      .bottom-menu .menu-inner > ul {
        display: none !important;
      }
      .admission-content {
        flex-direction: column;
        width: 94%;
      }
      .admission-images,
      .admission-list {
        min-width: 100%;
      }
      .gnc-header,
      .navbar,
      .main-menu,
      header .lower-header,
      .header-menu,
      .step-first-menu {
        display: none !important;
      }
    }

</style>
<script>
(function () {
  function initHeaderAndMegaMenu() {
  let ticking = false;
  let wasScrolled = null;
  function updateHeaderScrollState() {
    const isScrolled = window.scrollY > 50;
    if (isScrolled !== wasScrolled) {
      wasScrolled = isScrolled;
      document.querySelector(".gnc-header")?.classList.toggle("scrolled", isScrolled);
      document.querySelector(".top-bar")?.classList.toggle("scrolled", isScrolled);
      document.querySelector(".bottom-menu")?.classList.toggle("scrolled", isScrolled);
    }
  }

  window.addEventListener("scroll", function () {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(function () {
      updateHeaderScrollState();
      ticking = false;
    });
  }, { passive: true });

  updateHeaderScrollState();

  // Support click/tap as well as hover and keyboard focus.
  function positionMegaMenu(item) {
    const dropdown = item?.querySelector(":scope > .dropdown");
    if (!dropdown) return;

    const navContainer = item.closest(".bottom-menu");
    if (!navContainer) return;

    const navRect = navContainer.getBoundingClientRect();
    const itemRect = item.getBoundingClientRect();
    const navWidth = Math.floor(navRect.width);
    dropdown.style.maxWidth = `${Math.max(0, navWidth)}px`;

    const dropdownWidth = dropdown.getBoundingClientRect().width;
    const itemCenter = itemRect.left + (itemRect.width / 2);
    const navThird = navWidth / 3;
    let desiredLeft;

    if (itemCenter < navRect.left + navThird) {
      // Left-side item: left edge follows the active navigation item.
      desiredLeft = itemRect.left;
    } else if (itemCenter > navRect.left + (navThird * 2)) {
      // Right-side item: right edge aligns to the navigation container.
      desiredLeft = navRect.right - dropdownWidth;
    } else {
      // Middle item: stay natural, then clamp to the navigation container.
      desiredLeft = itemRect.left;
    }

    if (desiredLeft < navRect.left) {
      desiredLeft = navRect.left;
    }
    if (desiredLeft + dropdownWidth > navRect.right) {
      desiredLeft = navRect.right - dropdownWidth;
    }

    dropdown.style.left = `${Math.round(desiredLeft - itemRect.left)}px`;
  }

  document.querySelectorAll(".bottom-menu .menu-inner > ul > li.dropdown-mega > a").forEach(function (link) {
    link.setAttribute("aria-haspopup", "true");
    link.setAttribute("aria-expanded", "false");

    const item = link.closest("li");
    item?.addEventListener("pointerenter", function () {
      positionMegaMenu(item);
    });
    item?.addEventListener("focusin", function () {
      positionMegaMenu(item);
    });

    link.addEventListener("click", function (event) {
      const item = link.closest("li");
      if (!item || link.getAttribute("href") !== "#") return;
      event.preventDefault();

      const wasActive = item.classList.contains("active");
      document.querySelectorAll(".bottom-menu .menu-inner > ul > li.active").forEach(function (openItem) {
        openItem.classList.remove("active");
        openItem.querySelector(":scope > a")?.setAttribute("aria-expanded", "false");
      });

      if (!wasActive) {
        item.classList.add("active");
        link.setAttribute("aria-expanded", "true");
        positionMegaMenu(item);
      }
    });
  });

  window.addEventListener("resize", function () {
    document.querySelectorAll(".bottom-menu .menu-inner > ul > li.dropdown-mega").forEach(positionMegaMenu);
  });

  document.addEventListener("click", function (event) {
    if (!event.target.closest(".bottom-menu")) {
      document.querySelectorAll(".bottom-menu .menu-inner > ul > li.active").forEach(function (item) {
        item.classList.remove("active");
        item.querySelector(":scope > a")?.setAttribute("aria-expanded", "false");
      });
    }
  });

  document.addEventListener("keydown", function (event) {
    if (event.key === "Escape") {
      document.querySelectorAll(".bottom-menu .menu-inner > ul > li.active").forEach(function (item) {
        item.classList.remove("active");
        item.querySelector(":scope > a")?.setAttribute("aria-expanded", "false");
      });
    }
  });
  }

  // The header markup lives in common/header.php, which every page emits *after*
  // this <head> block. Querying the nav here would find nothing, so wait for the
  // DOM to be ready before wiring the dropdown positioning.
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initHeaderAndMegaMenu);
  } else {
    initHeaderAndMegaMenu();
  }
})();

</script>

 
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "CollegeOrUniversity",
    "@id": "https://gnc.edu.in/#organization",
    "name": "Guru Nanak College",
    "alternateName": ["GNC", "GNC Dehradun", "Guru Nanak College Dehradun", "Guru Nanak College of Pharmaceutical & Paramedical Sciences"],
    "url": "https://gnc.edu.in/",
    "logo": "https://gnc.edu.in/images/logo.webp",
    "telephone": "+91-7300900900",
    "email": "admission@gnc.edu.in",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "Jhajhra, Chakrata Road",
      "addressLocality": "Dehradun",
      "addressRegion": "Uttarakhand",
      "postalCode": "248007",
      "addressCountry": "IN"
    },
    "sameAs": [
      "https://www.facebook.com/gncmh",
      "https://www.instagram.com/gncdehradun",
      "https://www.linkedin.com/company/gncdehradun/",
      "https://www.youtube.com/@gncdehradun"
    ]
  }
  </script>
<?php
}

<!doctype html>
<html lang="en">

<head>
    <link rel="icon" type="image/webp" href="images/logog.webp">
    <title>Guru Nanak College | Best M.Sc Physics College in Dehradun Uttarakhand</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Guru Nanak College, the pinnacle of M.Sc. Physics education in Dehradun, Uttarakhand. With an avantgarde curriculum, esteemed faculty, and state-of-theart facilities, Guru Nanak College propels students into the frontier of physical sciences, shaping the innovators of tomorrow.">
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Guru Nanak College | Best M.Sc Physics College in Dehradun Uttarakhand" />
    <meta property="og:description" content="Guru Nanak College, the pinnacle of M.Sc. Physics education in Dehradun, Uttarakhand. With an avantgarde curriculum, esteemed faculty, and state-of-theart facilities, Guru Nanak College propels students into the frontier of physical sciences, shaping the innovators of tomorrow." />
    <meta property="og:site_name" content="GNC Dehradun" />
    <meta property="article:publisher" content="https://www.facebook.com/gncmh" />
    <meta property="og:image" content="https://gnc.edu.in/images/gnc-og-banner.jpg">
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:image:type" content="image/webp" />
   <link rel="stylesheet" href="https://unpkg.com/flickity@2/dist/flickity.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://unpkg.com/flickity@2/dist/flickity.pkgd.min.js"></script>
    <link href="new-assets/css/all-styles.css" rel="stylesheet">
    <script src="new-assets/js/all-scripts.js"></script>

    <style>
        /* --- Root Variables & Design Tokens --- */
        :root {
            --bs-white: #fff;
            --bs-black: #222;
            --alt-font: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            --gnc-orange: #ff5722;
            --gnc-blue: #00b7ff;
            --primary-color: #0f9af1;
            --accent-color: #f39c12;
            --text-dark: #333333;
            --text-gray: #555555;
            --light-bg: #f8f9fa;
            --border-color: #dee2e6;
        }

        /* --- Page Scope Wrapper --- */
        .gnc-mb-page-wrapper {
            font-family: var(--alt-font);
            color: var(--text-dark);
            line-height: 1.6;
            overflow-x: hidden;
            background-color: #fff;
        }

        /* --- Refactored Utilities --- */
        .gnc-mb-section {
            position: relative;
            padding: 15px 0;
        }

        .gnc-mb-ps-188 {
            margin-left: 6%;
        }

        .gnc-mb-responsive-container {
            padding-left: 10%;
            padding-right: 10%;
        }

        /* --- Typography System --- */
        .gnc-mb-section-heading .gnc-mb-title-h2 {
            font-weight: 700;
            margin-bottom: 20px;
            font-size: 2rem;
            color: var(--primary-color);
        }

        .gnc-mb-section-heading .gnc-mb-title-h3 {
            font-size: 30px;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 20px;
        }

        .gnc-mb-section-heading .gnc-mb-title-h3.underlined {
            position: relative;
            margin-bottom: 30px;
            padding-bottom: 30px;
        }

        .gnc-mb-section-heading .gnc-mb-title-h3.underlined::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            background: var(--bs-black);
            height: 1px;
            width: 40px;
        }

        .gnc-mb-text-p {
            font-size: 1rem;
            margin-bottom: 1rem;
            color: var(--text-gray);
        }

        /* --- Action Controls --- */
        .btn-gnc {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 30px;
            font-weight: 700;
            border-radius: 6px;
            transition: 0.3s ease;
            text-decoration: none;
            gap: 10px;
        }

        .btn-gnc-primary {
            background: var(--gnc-orange);
            color: #fff;
            border: 1px solid var(--gnc-orange);
        }

        .btn-gnc-primary:hover {
            background: #e64a19;
            transform: translateY(-2px);
            color: #fff;
        }

        .btn-gnc-outline {
            background: transparent;
            border: 1px solid var(--bs-black);
            color: var(--bs-black);
            font-weight: 700;
        }

        .btn-gnc-outline:hover {
            background: var(--bs-black);
            color: #fff;
            transform: translateY(-2px);
        }

        @media (max-width: 576px) {
            .btn-gnc, .gnc-mb-why-apply-btn {
                display: block !important;
                max-width: 180px !important;
                width: 100% !important;
                margin: 10px auto !important;
                text-align: center !important;
                padding: 10px 20px !important;
                font-size: 14px !important;
            }

            .gnc-mb-feature-btn {
                position: relative !important;
                display: block !important;
                max-width: 180px !important;
                width: 100% !important;
                margin: 30px auto 0 !important;
                bottom: 0 !important;
                left: 0 !important;
                text-align: center !important;
                padding: 10px 20px !important;
                font-size: 14px !important;
            }
            
            .mt-4.d-flex {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 0 !important;
            }

            .gnc-mb-hero {
                text-align: left !important;
            }

            .gnc-mb-hero .btn-gnc {
                margin: 5px 0 !important;
            }
        }

        .gnc-mb-hero .d-flex {
            gap: 15px;
        }

        /* --- Hero Section --- */
        .gnc-mb-hero {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('images/l-a/phy-1.webp') no-repeat center center;
            background-size: cover;
            padding: 145px 0 70px;
            color: #fff;
        }

        .gnc-mb-hero h2 {
            font-size: clamp(1.125rem, 1.4vw, 1.375rem);
        }

        .gnc-mb-hero p {
            font-size: 0.875rem;
        }

        .gnc-mb-hero .gnc-mb-hero-h1 {
            font-size: clamp(1.5rem, 2.5vw, 2rem);
            font-weight: 700;
            line-height: 1.2;
            margin: 16px 0 20px;
        }

        .gnc-mb-hero .btn-gnc {
            font-size: 0.875rem;
            padding: 10px 24px;
        }

        /* --- Form Widget --- */
        .internal-form {
            position: relative;
            z-index: 10;
        }

        /* --- Recruiter Section --- */
        .gnc-mb-recruiters {
            padding: 20px 0 68px;
            background: #fff;
        }

        .recruit-item {
            width: 150px;
            height: 60px;
            margin-right: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .recruit-item img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        /* --- Content Section --- */
        .gnc-mb-content {
            padding: 25px 0;
        }

        .content-img img {
            width: 100%;
            border-radius: 5px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            object-fit: cover;
            height: 670px;
        }

        .content-text .gnc-mb-title-h3 {
            font-size: 34px;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 25px;
        }

        /* --- Fee & Video Content Section --- */
        .gnc-mb-fee-container {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
        }

        .gnc-mb-fee-col {
            flex: 1 1 65%;
            min-width: 300px;
        }

        .gnc-mb-video-sidebar {
            flex: 1 1 25%;
            min-width: 280px;
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .gnc-mb-note-card {
            background: var(--light-bg);
            padding: 25px;
            border-radius: 8px;
            border-left: 5px solid var(--primary-color);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .gnc-mb-btn-fee-download {
            display: inline-block;
            background: var(--accent-color);
            color: #fff !important;
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: 600;
            margin-bottom: 30px;
            transition: 0.3s;
            text-decoration: none;
        }

        .gnc-mb-fee-nav .nav-link {
            border: none;
            font-weight: 600;
            padding: 12px 25px;
            color: var(--text-gray);
        }

        .gnc-mb-fee-nav .nav-link.active {
            color: var(--primary-color);
            border-bottom: 3px solid var(--primary-color);
            background: none;
        }

        .gnc-mb-fee-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            background: #fff;
        }

        .gnc-mb-fee-table th,
        .gnc-mb-fee-table td {
            border: 1px solid var(--border-color);
            padding: 12px 15px;
            text-align: left;
            font-size: 0.95rem;
        }

        .gnc-mb-fee-table th {
            background-color: var(--primary-color);
            color: #fff;
            text-transform: uppercase;
            font-size: 0.85rem;
        }

        .gnc-mb-fee-table tbody tr:nth-child(even) {
            background-color: #fcfcfc;
        }

        .gnc-mb-fee-table tbody tr:hover {
            background-color: #f1f7ff;
        }

        .gnc-mb-fee-table td strong {
            color: var(--primary-color);
        }

        .fee-table th {
            background: var(--primary-color);
            color: #fff;
            text-transform: uppercase;
            font-size: 0.85rem;
        }

        /* --- Video Sidebar Card --- */
        .video-promo-card {
            padding: 0;
            box-shadow: none;
        }

        .video-btn-play {
            color: #000;
            font-weight: 800;
            font-size: 1.1rem;
            text-transform: uppercase;
            text-decoration: none;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .video-play-icon {
            width: 45px;
            height: 45px;
            background: red;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .video-thumb-link {
            display: block;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 25px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .video-thumb-link img {
            width: 100%;
            height: auto;
            display: block;
        }

        /* Video Popup Modal Styles */
        .video-popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .video-popup-content {
            position: relative;
            width: 80%;
            max-width: 900px;
        }
        .video-wrapper {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
        }
        .video-wrapper iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
        .close-video-popup {
            position: absolute;
            top: -40px;
            right: 0;
            color: #fff;
            font-size: 35px;
            cursor: pointer;
            line-height: 1;
        }

        /* --- Career Scope (Advantage) --- */
        .gnc-mb-advantage {
            background: var(--bs-white);
            position: relative;
            height: 570px;
            background-repeat: no-repeat;
            background-size: cover;
            padding-top: 205px;
            overflow: visible;
            margin-top: 300px;
            background-image: url('images/l-a/about-bg.webp');
        }

        .gnc-mb-advantage::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(103, 39, 70, .9);
            z-index: 0;
        }

        .gnc-mb-advantage * {
            position: relative;
            z-index: 1;
        }

        .gnc-mb-overlap {
            margin-top: -505px;
            position: relative;
            z-index: 2;
        }

        .gnc-mb-adv-slider {
            margin-top: 60px;
        }

        .gnc-mb-adv-card {
            width: 320px;
            min-height: 460px;
            height: auto;
            margin-right: 16px;
            position: relative;
            border-radius: 10px;
            padding: 36px 30px 100px;
            background: var(--bs-white);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .gnc-mb-adv-card:hover {
            transform: translateY(-10px);
        }

        .gnc-mb-adv-card .gnc-mb-title-h4 {
            color: var(--bs-black);
            font-family: var(--alt-font) !important;
            font-size: 20px;
            line-height: 24px;
            font-weight: 700;
            margin-bottom: 24px;
        }

        .gnc-mb-adv-card .gnc-mb-text-p {
            color: var(--bs-black);
            font-family: var(--alt-font) !important;
            font-size: 14px;
            line-height: 22px;
            font-weight: 300;
            margin-bottom: 0;
            flex-grow: 1;
        }

        .gnc-mb-adv-card span {
            color: rgba(255, 255, 255, .2);
            font-family: var(--alt-font) !important;
            font-size: 80px;
            line-height: 1;
            font-weight: 800;
            position: absolute;
            bottom: 36px;
            left: 30px;
            opacity: .5;
            background: -webkit-linear-gradient(#faf3e0 21%, #5e2440);
            background-clip: border-box;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            transition: color .35s;
            z-index: 0;
        }

        .gnc-mb-adv-card:hover span {
            color: rgba(255, 255, 255, .3);
        }

        .gnc-mb-adv-slider .flickity-prev-next-button {
            position: absolute;
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.4);
            border: none;
            color: #0a0808;
            border-radius: 50%;
            z-index: 10;
            top: 60%;
            transform: translateY(-50%);
            transition: all 0.3s ease;
        }

       

        .gnc-mb-adv-slider .flickity-prev-next-button.previous {
            left: -68px;
        }

        .gnc-mb-adv-slider .flickity-prev-next-button.next {
            right: -68px;
        }

        /* --- Promo Banner --- */
        .gnc-mb-promo {
            margin-top: -178px;
            overflow: visible;
            padding: 20px 0;
        }

        .gnc-mb-promo-card {
            background: var(--bs-white);
            border-radius: 6px 6px 0 0;
            padding: 50px 100px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-top: 54px;
        }

        .gnc-mb-promo-txt .gnc-mb-title-h3,
        .gnc-mb-promo-txt .gnc-mb-title-h4 {
            font-family: var(--alt-font) !important;
            font-style: normal;
            color: var(--bs-black) !important;
            margin-bottom: 0;
        }

        .gnc-mb-promo-txt .gnc-mb-title-h3 {
            font-size: 30px;
            font-weight: 800;
        }

        .gnc-mb-promo-txt .gnc-mb-title-h4 {
            font-weight: normal;
            font-size: 24px;
            color: var(--gnc-orange) !important;
        }

        .gnc-mb-promo-bg {
            position: absolute;
            left: 160px;
            bottom: 0;
            background-repeat: no-repeat;
            background-size: contain;
            width: 348px;
            height: 500px;
            z-index: 22;
            opacity: 1;
        }

        .gnc-mb-promo-card .card-body {
            position: relative;
            z-index: 1;
            padding: 0 !important;
        }

        .gnc-mb-cta .btn {
            padding: 12px 30px;
            font-weight: 700;
            border-radius: 6px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* --- Why Join Section (Mosaic) --- */
        .gnc-mb-why-section {
            padding: 80px 0;
            background: #fff;
        }

        .gnc-mb-why-container {
            max-width: 1200px;
            margin: auto;
            padding: 0 15px;
        }

        .gnc-mb-why-top {
            text-align: center;
            margin-bottom: 40px;
        }

        .gnc-mb-why-heading {
            font-size: 2.4rem;
            font-weight: 400;
            line-height: 1.3;
            text-align: left;
        }

        .gnc-mb-why-heading span {
            font-weight: 700;
            color: var(--primary-color);
        }

        .gnc-mb-why-row {
            display: flex;
            gap: 50px;
            align-items: stretch;
        }

        .gnc-mb-why-content-col {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .gnc-mb-why-subtext {
            font-size: 1.1rem;
            margin-bottom: 20px;
            color: var(--text-gray);
        }

        .gnc-mb-why-features-list {
            margin-bottom: 25px;
            list-style: none;
            padding-left: 0;
        }

        .gnc-mb-why-features-list li {
            margin-bottom: 15px;
            line-height: 1.5;
            display: flex;
            gap: 15px;
            font-size: 1rem;
            color: var(--text-gray);
        }

        .gnc-mb-why-features-list li i {
            color: var(--primary-color);
            margin-top: 4px;
        }

        .gnc-mb-why-mosaic-col {
            flex: 1;
            display: flex;
            gap: 20px;
        }

        .gnc-mb-why-mosaic-tall {
            flex: 1;
        }

        .gnc-mb-why-mosaic-tall img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 10px;
        }

        .gnc-mb-why-mosaic-stacked {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .gnc-mb-why-mosaic-square {
            flex: 1;
        }

        .gnc-mb-why-mosaic-square img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 10px;
        }

        .gnc-mb-why-apply-wrapper {
            text-align: center;
            margin-top: 40px;
        }

        .gnc-mb-why-apply-btn {
            display: inline-block;
            background: var(--gnc-orange);
            color: #fff !important;
            padding: 15px 40px;
            font-weight: 600;
            border-radius: 6px;
            text-decoration: none;
            transition: 0.3s;
        }

        .gnc-mb-why-apply-btn:hover {
            background: var(--primary-color);
            transform: translateY(-3px);
        }

        @media (max-width: 991px) {
            .gnc-mb-why-row {
                flex-direction: column;
            }

            .gnc-mb-why-heading {
                font-size: 2rem;
                text-align: left;
            }
        }

        /* --- Common Headings --- */
        .gnc-mb-heading h3 {
            color: var(--bs-black);
            font-family: var(--alt-font) !important;
            font-size: 30px;
            line-height: 44px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .gnc-mb-heading h3 small {
            font-size: inherit;
            font-weight: inherit;
            color: inherit;
        }

        /* --- Global Partners --- */
        .gnc-mb-content-sec {
            padding: 80px 0;
            background: #fff;
        }

        .gnc-mb-partners {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-top: 0;
            height: 100%;
            align-content: stretch;
        }

        .gnc-mb-partner-logo {
            width: 100%;
            aspect-ratio: 1 / 1;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #eee;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .gnc-mb-partners.flickity-enabled {
            display: block;
        }

        .gnc-mb-partners.flickity-enabled .gnc-mb-partner-logo {
            width: 150px;
            margin-right: 15px;
        }

        .gnc-mb-partners:after {
            content: 'flickity';
            display: none;
        }

        @media (min-width: 992px) {
            .gnc-mb-partners:after {
                content: '';
            }
        }

        .gnc-mb-partner-logo:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            border-color: var(--gnc-orange);
        }

        .gnc-mb-partner-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .gnc-mb-exchange-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 5px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        }

        @media (max-width: 1199px) {
            .gnc-mb-partners {
                grid-template-columns: repeat(3, 1fr);
                gap: 15px;
            }
        }

        @media (max-width: 991px) {
            .gnc-mb-partners {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        @media (max-width: 767px) {
            .gnc-mb-partners {
                grid-template-columns: repeat(3, 1fr);
                gap: 10px;
            }

            .gnc-mb-partner-logo {
                padding: 10px;
            }
        }

        @media (max-width: 480px) {
            .gnc-mb-partners {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* --- Modern Journey Section --- */
        .modern-journey-section {
            position: relative;
            background: #fff;
            margin-top: 20px;
        }

        .gnc-mb-journey-hero {
            position: relative;
            width: 100%;
            height: 100vh;
            background-image: url('images/l-a/gnc-campus.jpg');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            filter: grayscale(100%);
        }

        .gnc-mb-journey-hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(to right, rgba(0, 0, 0, 0.4) 30%, transparent 100%);
            z-index: 2;
        }

        .gnc-mb-journey-content {
            position: relative;
            z-index: 3;
            width: 100%;
            max-width: 1350px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 50px;
        }

        .gnc-mb-journey-title-box .gnc-mb-title-h2 {
            color: #fff;
            font-size: 3rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 30px;
            max-width: 500px;
        }

        .gnc-mb-testimonial-slider {
            width: 100%;
            max-width: 600px;
            position: relative;
        }

        .gnc-mb-testimonial-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(0px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 50px 40px;
            border-radius: 20px;
            color: #fff;
            text-align: center;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.37);
            transition: transform 0.3s ease;
        }

        .gnc-mb-testimonial-card .gnc-mb-text-p {
            font-size: 1.15rem;
            line-height: 1.8;
            margin-bottom: 35px;
            color: #fff;
        }

        .gnc-mb-testimonial-card .gnc-mb-title-h4 {
            font-weight: 800;
            font-size: 1.3rem;
            margin-bottom: 5px;
        }

        /* Feature Slider Logic - Two Cards Overlay Concept */
        .gnc-mb-feature-overlap {
            max-width: 1350px;
            margin: -160px auto 0;
            position: relative;
            z-index: 10;
            padding: 0 20px;
        }

        .gnc-mb-feature-card {
            border-radius: 5px;
            overflow: hidden;
            height: 450px; /* Fixed height for overlay look */
            position: relative;
            background: #222;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            border: none;
        }

        .gnc-mb-feature-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        .gnc-mb-feature-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.8s ease;
            filter: brightness(0.7);
        }

        .gnc-mb-feature-card:hover .gnc-mb-feature-img img {
            transform: scale(1.1);
            filter: brightness(0.5);
        }

        .gnc-mb-feature-body {
            position: absolute;
            inset: 0;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            z-index: 2;
            background: linear-gradient(to top, rgba(0,0,0,0.8) 20%, transparent 80%);
            color: #fff;
            transition: 0.4s ease;
        }

        .gnc-mb-feature-body .gnc-mb-title-h3 {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 15px;
            line-height: 1.1;
            color: #fff;
        }

        .gnc-mb-feature-body p, 
        .gnc-mb-feature-body ul {
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 25px;
            color: rgba(255,255,255,0.9);
            max-width: 80%;
        }

        .gnc-mb-feature-body ul {
            list-style: none;
            padding: 0;
        }

        .gnc-mb-feature-body ul li {
            margin-bottom: 8px;
            position: relative;
            padding-left: 20px;
        }

        .gnc-mb-feature-body ul li::before {
            content: "→";
            position: absolute;
            left: 0;
            color: var(--gnc-orange);
        }

        .gnc-mb-feature-btn {
            display: inline-block;
            width: fit-content;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 800;
            text-transform: uppercase;
            background: var(--gnc-orange);
            color: #fff;
            text-decoration: none;
            transition: 0.3s;
        }

        .gnc-mb-feature-btn:hover {
            background: #fff;
            color: var(--gnc-orange);
            transform: translateY(-3px);
        }

        /* .gnc-mb-feature-card-red {
            background: #e31e24 !important;
        } */

        .gnc-mb-feature-card-red .gnc-mb-feature-img img {
            filter: brightness(0.3) sepia(1) hue-rotate(-50deg) saturate(5) !important;
            opacity: 0.4;
        }

        .gnc-mb-feature-card-red .gnc-mb-feature-body {
            background: transparent !important;
        }

        .gnc-mb-feature-card-red .gnc-mb-feature-btn {
            background: transparent !important;
            border: 1px solid #fff !important;
            color: #fff !important;
        }

        .gnc-mb-feature-card-red .gnc-mb-feature-btn:hover {
            background: #fff !important;
            color: #e31e24 !important;
        }

        .gnc-mb-feature-body .gnc-mb-subtitle {
            font-family: var(--sans);
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 10px;
            display: block;
            color: rgba(255,255,255,0.8);
        }
        }

        /* --- Swiper Navigation Custom --- */
        .swiper-button-next,
        .swiper-button-prev {
            width: 50px !important;
            height: 50px !important;
            background: rgba(255, 255, 255, 0.9) !important;
            border-radius: 50% !important;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
            transition: 0.3s !important;
        }

        .swiper-button-next:hover,
        .swiper-button-prev:hover {
            background: #fff !important;
            transform: scale(1.1) !important;
        }

        .swiper-button-next:after,
        .swiper-button-prev:after {
            font-size: 20px !important;
            font-weight: bold !important;
            color: var(--bs-black) !important;
        }

        .gnc-mb-testimonial-slider .swiper-button-next,
        .gnc-mb-testimonial-slider .swiper-button-prev {
            background: rgba(255, 255, 255, 0.2) !important;
        }

        .gnc-mb-testimonial-slider .swiper-button-next:after,
        .gnc-mb-testimonial-slider .swiper-button-prev:after {
            color: #fff !important;
        }

        /* --- Responsive Styles --- */
        @media (max-width: 1599px) {
            .gnc-mb-ps-188 {
                margin-left: 2%;
            }

            .gnc-mb-responsive-container {
                padding: 0 5%;
            }
        }

        @media (max-width: 1199px) {
            .gnc-mb-section-heading .gnc-mb-title-h3 {
                font-size: 32px;
            }

            .gnc-mb-responsive-container {
                padding: 0 30px;
            }

            .gnc-mb-adv-card {
                width: 300px;
                min-height: 415px;
                height: auto;
                padding: 40px 30px 100px;
            }

            .gnc-mb-adv-card span {
                font-size: 56px;
                bottom: 30px;
            }

            .gnc-mb-adv-slider .flickity-prev-next-button.previous {
                left: 10px;
            }

            .gnc-mb-adv-slider .flickity-prev-next-button.next {
                right: 10px;
            }

            .gnc-mb-promo-card {
                padding: 40px 30px;
            }

            .gnc-mb-promo-bg {
                width: 185px;
                height: 205px;
                left: 24px;
            }

            .content-img img {
                height: 450px;
            }

            .gnc-mb-journey .gnc-mb-title-h2 {
                font-size: 2.2rem;
            }
        }

        @media (max-width: 991px) {
            .gnc-mb-hero {
                padding-top: 150px;
            }

            .gnc-mb-fee-container {
                flex-direction: column;
            }

            .gnc-mb-fee-col,
            .gnc-mb-video-sidebar {
                flex-basis: 100%;
            }

            .gnc-mb-promo {
                display: none;
            }

            .gnc-mb-journey-hero {
                height: auto;
                padding: 80px 0;
            }

            .gnc-mb-journey-content {
                flex-direction: column;
                text-align: center;
            }

            .gnc-mb-feature-overlap {
                margin-top: -50px;
            }
        }

        @media (max-width: 576px) {
            .gnc-mb-fee-col .gnc-mb-title-h2 {
                font-size: 1.5rem;
            }

            .gnc-mb-fee-nav .nav-link {
                padding: 10px 15px;
                font-size: 0.9rem;
            }

            .gnc-mb-fee-table th,
            .gnc-mb-fee-table td {
                padding: 8px 10px;
                font-size: 0.85rem;
            }
        }

        @media (max-width: 767px) {
            .gnc-mb-hero {
                min-height: auto;
                padding: 115px 0 56px;
            }

            .gnc-mb-hero .gnc-mb-hero-h1 {
                font-size: 1.5rem;
            }

            .gnc-mb-advantage {
                height: auto;
                padding-bottom: 80px;
                padding-top: 60px;
                margin-top: 20px;
            }

            .gnc-mb-overlap {
                margin-top: 0;
            }

            .gnc-mb-adv-card {
                width: 280px;
                min-height: 380px;
                padding: 40px 25px 90px;
            }

            .gnc-mb-adv-card .gnc-mb-title-h4 {
                font-size: 18px;
                line-height: 1.3;
            }

            .gnc-mb-advantage .gnc-mb-title-h3 {
                color: #fff !important;
            }

            .gnc-mb-adv-slider .flickity-prev-next-button.previous {
                left: 5px;
            }

            .gnc-mb-adv-slider .flickity-prev-next-button.next {
                left:260px;
            }

            .content-img img {
                height: 350px;
            }
        }
    </style>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Course",
  "name": "Master of Science in Physics (M.Sc Physics)",
  "description": "2-year postgraduate program covering quantum mechanics, solid state physics, condensed matter, and nuclear physics at Guru Nanak College, Dehradun.",
  "provider": { "@id": "https://gnc.edu.in/#organization" },
  "hasCourseInstance": {
    "@type": "CourseInstance",
    "duration": "P2Y",
    "courseMode": "Full-time",
    "location": "Dehradun, Uttarakhand"
  }
}
</script>
    <?php require_once __DIR__ . '/common/head.php'; ?>
</head>

<body>

    <?php require("common/header.php"); ?>

    <!-- <main class="gnc-mb-page-wrapper"> -->

    <!-- 1. Hero Section -->
    <section class="gnc-mb-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h2 class="fw-light" data-aos="fade-right" data-aos-duration="500">School of <br><b>Life and Allied Sciences</b></h2>
                    <p class="mt-4 mb-0 fw-bold" data-aos="fade-right" data-aos-duration="600">(M.Sc. Physics)</p>
                    <h1 class="gnc-mb-hero-h1" data-aos="fade-right" data-aos-duration="700">Master of <br>Science in Physics <br> at Guru Nanak College</h1>
                    <div class="mt-4 d-flex" data-aos="fade-up" data-aos-duration="800">
                        <a href="https://application.gnc.edu.in/" target="_blank" class="btn-gnc btn-gnc-primary">
                            APPLY NOW
                        </a>
                        <a href="upload/pdf/fee-structure-2026-27.pdf" target="_blank" class="btn-gnc btn-gnc-primary">
                            Download Brochure
                        </a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-5 col-xl-3">
                    <div class="internal-form">
                        <span id="ee-form-6">
                            <script
                                src="https://eeconfigstaticfiles.blob.core.windows.net/staticfiles/applycbc/ee-form-widget/form-6/widget.js"
                                defer></script>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php if (is_file(__DIR__ . '/common/breadcrumb.php')) { require_once __DIR__ . '/common/breadcrumb.php'; gnc_breadcrumb(); } ?>

    <!-- 2. Recruiters Section -->
    <section class="gnc-mb-recruiters">
        <div class="container">
            <div class="gnc-mb-section-heading text-center" data-aos="fade-up" data-aos-duration="500">
                <h6 class="text-uppercase fw-bold text-primary mb-3">Our Leading Recruiters</h6>
            </div>
            <div class="gnc-mb-recruit-slider mt-4">
                <?php
                for ($i = 31; $i <= 63; $i++) {
                    $imgNum = ($i == 53) ? 32 : $i;
                    echo '<div class="recruit-item">
                            <img src="upload/' . $imgNum . '.webp" alt="GNC Recruitments" loading="lazy" width="auto" height="auto">
                          </div>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- 3. Integrated Content Section -->
    <section class="gnc-mb-content">
        <div class="container">
            <div class="gnc-mb-responsive-container">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-6">
                        <div class="content-img">
                            <img src="images/l-a/msc-physics-1.webp" alt="Physics Laboratory" width="auto" height="auto">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="content-text">
                            <h3 data-aos="fade-up" data-aos-duration="500" class="gnc-mb-title-h3 underlined position-relative">Guru Nanak College - Best M.Sc in Physics College in Dehradun, Uttarakhand</h3>
                            <p class="gnc-mb-text-p">The Master of Science in Physics program at Guru Nanak College, Dehradun is a postgraduate course designed for students who are passionate about exploring the fundamental principles of the universe. This two-year program delves into advanced concepts of theoretical and applied physics, covering areas such as quantum mechanics, classical mechanics, electromagnetism, thermodynamics, and nuclear physics.</p>
                            <p class="gnc-mb-text-p">The curriculum of the M.Sc. Physics program is designed to provide a deep understanding of physical laws and theories, along with practical skills in experimental physics. It includes subjects like solid state physics, particle physics, astrophysics, and statistical mechanics. The program also emphasizes research methodologies, enabling students to undertake significant research projects in various specializations of physics.</p>
                            <h4 data-aos="fade-up" data-aos-duration="500" class="fw-bold mt-4">Scope</h4>
                            <p class="gnc-mb-text-p">Graduates of the M.Sc. Physics program can pursue a variety of career paths in academia, research, and industry. They can work as physicists in research institutions, laboratories, and technology companies. Opportunities also exist in educational institutions as teachers or lecturers. Graduates can engage in roles in the aerospace, defense, and energy sectors, applying their knowledge of physics to practical challenges.
                            </p>
                            <div data-aos="fade-left" data-aos-duration="500" class="mt-4">
                                <a href="https://application.gnc.edu.in/" class="btn-gnc btn-gnc-primary"
                                    target="_blank">Apply Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Fee & Video Sidebar Section -->
    <section class="gnc-mb-section gnc-mb-fees">
        <div class="container">
            <div class="gnc-mb-fee-container">
                <!-- Left Content -->
                <div class="gnc-mb-fee-col">
                    <div class="gnc-mb-section-heading" data-aos="fade-up" data-aos-duration="500">
                        <h2 class="gnc-mb-title-h2">Eligibility & Fee Details</h2>
                    </div>

                    <a href="upload/pdf/fee/Msc Physics.jpeg" target="_blank" class="gnc-mb-btn-fee-download">
                        <i class="fas fa-file-pdf me-2"></i> Download Fee Structure
                    </a>

                    <ul class="nav nav-tabs gnc-mb-fee-nav" id="feeTabs" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" id="fee-tab" data-bs-toggle="tab" data-bs-target="#fee-pane"
                                type="button" role="tab">Fee Structure</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="other-tab" data-bs-toggle="tab" data-bs-target="#other-pane"
                                type="button" role="tab">Other Fees</button>
                        </li>
                    </ul>

                    <div class="tab-content pt-4">
                        <div class="tab-pane fade show active" id="fee-pane" role="tabpanel">
                            <div class="mb-4">
                                <p class="gnc-mb-text-p"><strong>Eligibility</strong></p>
                                <p class="gnc-mb-text-p" style="font-size: 0.9rem; line-height: 1.5;">Minimum qualification required is graduation from any recognized university.<br>
                                Minimum percentage required is 45% for GEN/OBC and 40% for SC/ST.</p>
                            </div>

                            <h5 class="text-primary fw-bold mb-3 border-bottom pb-2">All India Quota (Amount of fee
                                details in INR)</h5>
                            <div class="table-responsive">
                                <table class="gnc-mb-fee-table">
                                    <thead>
                                        <tr>
                                            <th>Year</th>
                                            <th>Heads</th>
                                            <th>Course Fee (Per Year)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td rowspan="4" class="align-middle">1st Year</td>
                                            <td>Fee</td>
                                            <td>55,000 /- (+20,000 Optional for Power Degree)</td>
                                        </tr>
                                        <tr>
                                            <td>Students Diversity Scholarship</td>
                                            <td>-</td>
                                        </tr>
                                        <tr>
                                            <td>Merit Scholarship</td>
                                            <td>-</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Net Academic Fee</strong></td>
                                            <td><strong>55,000 /-</strong></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">Total Fee year wise inclusive of other charges</td>
                                            <td>-</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="text-primary fw-bold mt-4 mb-3 border-bottom pb-2">Merit-Based Scholarships Based
                                on 12th-grade marks applicable first year only</h5>
                            <div class="table-responsive">
                                <table class="gnc-mb-fee-table">
                                    <thead>
                                        <tr>
                                            <th>Uttarakhand Domicile</th>
                                            <th>65-75%</th>
                                            <th>75-85%</th>
                                            <th>85-95%</th>
                                            <th>95% and above</th>
                                            <th>Sports Category</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>10%</td>
                                            <td>10%</td>
                                            <td>15%</td>
                                            <td>20%</td>
                                            <td>Tuition fee waiver (TFW)</td>
                                            <td>10%</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="other-pane" role="tabpanel">
                            <h5 class="text-primary fw-bold mb-3 border-bottom pb-2">One Time Payable Charges in 1st
                                Year (INR)</h5>
                            <div class="table-responsive">
                                <table class="gnc-mb-fee-table text-center">
                                    <thead>
                                        <tr>
                                            <th>Admission Fee</th>
                                            <th>Registration Fee</th>
                                            <th>Uniform</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>8,000</td>
                                            <td>1,200</td>
                                            <td>5,999</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="text-primary fw-bold mt-4 mb-3 border-bottom pb-2">Other Charges Per Year (INR)
                            </h5>
                            <div class="table-responsive">
                                <table class="gnc-mb-fee-table">
                                    <thead>
                                        <tr>
                                            <th>Examination Fee</th>
                                            <th>Lab, Library, Medical Consultation & Ambulance Service</th>
                                            <th>ERP Membership</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>(Theory Internal / External, Practical Internal / External) As per the
                                                University/Board/College Norms Payable</td>
                                            <td>4,800</td>
                                            <td>1,500</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <h5 class="text-primary fw-bold mt-4 mb-3 border-bottom pb-2">Optional Fee Par Year (INR)
                            </h5>
                            <div class="table-responsive">
                                <table class="gnc-mb-fee-table">
                                    <thead>
                                        <tr>
                                            <th>Categories</th>
                                            <th>Without Package</th>
                                            <th>With Package</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Four Sharing Room</td>
                                            <td>65,000</td>
                                            <td>58,000</td>
                                        </tr>
                                        <tr>
                                            <td>Three Sharing Room</td>
                                            <td>78,000</td>
                                            <td>70,000</td>
                                        </tr>
                                        <tr>
                                            <td>Two Sharing Room</td>
                                            <td>90,000</td>
                                            <td>80,000</td>
                                        </tr>
                                        <tr>
                                            <td>Single Room</td>
                                            <td>1,20,000</td>
                                            <td>1,10,000</td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">Hostel Enrollment & Furnishing Fee: Rs.5,000/- (To be paid
                                                once)</td>
                                            <td>Laundry Charges: Rs.4800/- Per Year</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Sidebar -->
                <aside class="gnc-mb-video-sidebar">
                    <div class="video-promo-card">
                        <div class="video-btn-play" onclick="openVideoPopup('PpkHaa1lPjI')" style="cursor:pointer;">
                            <div class="video-play-icon">
                                <i class="fas fa-play text-white"></i>
                            </div>
                            Play Video
                        </div>
                        <div class="video-thumb-link" onclick="openVideoPopup('PpkHaa1lPjI')" style="cursor:pointer;">
                            <img src="https://img.youtube.com/vi/PpkHaa1lPjI/maxresdefault.jpg" alt="Video Thumbnail" width="auto" height="auto">
                        </div>
                    </div>
                    <div class="video-promo-content" data-aos="fade-up" data-aos-duration="500">
                        <h2 class="fw-bold mb-4" style="font-size: 2.2rem; line-height: 1.1;">
                            Education That <span class="text-danger">Ignites</span>, <br>
                            Futures That <span class="text-danger">Evolve</span>
                        </h2>
                        <a href="https://application.gnc.edu.in/" target="_blank" class="btn-gnc btn-gnc-primary w-100" data-aos="fade-up" data-aos-duration="600">
                            Apply Today <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                    <div class="gnc-mb-note-card">
                        <h4 class="fw-bold fs-5 mb-3">Note:</h4>
                        <ul class="ps-3 text-secondary gnc-mb-text-p">
                            <li class="mb-2">These scholarships are available in addition to merit-based scholarships:
                                <ol class="mt-2">
                                    <li>10% scholarship on Tuition Fee (after merit scholarship) to Girl Candidate (only
                                        in 1st year).</li>
                                    <li>10% scholarship on Tuition Fee (after merit scholarship) to Orphan (only in 1st
                                        year).</li>
                                    <li>10% scholarship on Tuition Fee (after merit scholarship) to Sibling of Guru
                                        Nanak College (only in 1st year).</li>
                                </ol>
                            </li>
                            <li>Merit-based scholarships can be combined with other scholarships (e.g., Uttarakhand
                                Domicile, Girl Child, etc.) upon approval.</li>
                        </ul>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <!-- 5. Career Scope Slider -->
    <section class="gnc-mb-advantage" style="background-image:url(upload/infra/life-allied.webp);">
        <div class="gnc-mb-overlap gnc-mb-ps-188">
            <div class="container">
                <div class="gnc-mb-section-heading text-center mb-5">
                    <h2 data-aos="left" data-aos-duration="500" class="gnc-mb-title-h3 fw-bold">M.Sc. Physics Career Scope </h2>
                </div>
            </div>
            <div class="ps-188 position-relative">
                <div class="gnc-mb-adv-slider">
                    <div class="gnc-mb-adv-card">
                        <h4 class="gnc-mb-title-h4">Physicists</h4>
                        <p class="gnc-mb-text-p">Graduates can work as professional physicists in research institutions, national laboratories, and technology companies. They engage in high-level scientific inquiry, conducting experiments and developing models to understand the fundamental laws of nature and solve complex real-world challenges.</p> 
                        <span>01</span>
                    </div> 
                    <div class="gnc-mb-adv-card">
                        <h4 class="gnc-mb-title-h4">Education & Teaching</h4>
                        <p class="gnc-mb-text-p">There are vast opportunities in educational institutions as teachers or lecturers at schools, colleges, and competitive coaching institutes. Graduates can share their deep knowledge of physical sciences, fostering scientific temperament and preparing the next generation of scientists.</p> 
                        <span>02</span>
                    </div> 
                    <div class="gnc-mb-adv-card">
                        <h4 class="gnc-mb-title-h4">Industrial Sectors</h4>
                        <p class="gnc-mb-text-p">Graduates are highly valued in industrial roles within the aerospace, defense, and energy sectors. They apply their expertise in electromagnetism, thermodynamics, and material science to innovate technical solutions and improve industrial processes and systems.</p> 
                        <span>03</span>
                    </div> 
                    <div class="gnc-mb-adv-card">
                        <h4 class="gnc-mb-title-h4">Applied Physics</h4>
                        <p class="gnc-mb-text-p">This field allows graduates to apply deep knowledge of physics to solve complex practical challenges in various industries. They work on projects ranging from medical imaging technology to sustainable energy solutions, bridging the gap between theoretical physics and engineering applications.</p> 
                        <span>04</span>
                    </div> 
                    <div class="gnc-mb-adv-card">
                        <h4 class="gnc-mb-title-h4">Advanced Research</h4>
                        <p class="gnc-mb-text-p">A Master's degree in Physics provides a robust foundation for pursuing Ph.D. pathways leading to specialized scientific research roles. Students can specialize in niche fields like quantum computing, astrophysics, or nanotechnology, contributing to global scientific advancements.</p> 
                        <span>05</span>
                    </div>      
                    <div class="gnc-mb-adv-card">
                        <h4 class="gnc-mb-title-h4">Higher Academia</h4>
                        <p class="gnc-mb-text-p">Qualifying for university-level teaching and academic leadership positions is a key career path. Graduates can lead research teams, publish scientific papers in prestigious journals, and shape academic curricula while contributing to the global body of physical knowledge.</p> 
                        <span>06</span>
                    </div>  
                    <div class="gnc-mb-adv-card">
                        <h4 class="gnc-mb-title-h4">Research Scientist</h4>
                        <p class="gnc-mb-text-p">Working at the forefront of scientific discovery, research scientists in physics design and conduct experiments to test theories and develop new technologies. They work in both public and private sectors, driving innovation in fields like materials science and particle physics.</p> 
                        <span>07</span>
                    </div>  
                    <div class="gnc-mb-adv-card">
                        <h4 class="gnc-mb-title-h4">Technical Consulting</h4>
                        <p class="gnc-mb-text-p">Graduates can provide expert technical advice to companies on optimizing scientific processes and physical modeling. As technical consultants, they help industries implement scientific methodologies for better decision-making and operational excellence in complex technical projects.</p> 
                        <span>08</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Promo Banner Section -->
    <section class="gnc-mb-promo">
        <div class="container">
            <div class="row gnc-mb-responsive-container">
                <div class="col-xl-12">
                    <div class="card gnc-mb-promo-card">
                        <div class="card-body p-0">
                            <div class="row align-items-center justify-content-end">
                                <div class="col-sm-8 col-md-6 col-lg-5 d-flex align-items-center position-relative">
                                    <div class="gnc-mb-promo-txt">
                                        <h4 class="gnc-mb-title-h4" data-aos="fade-right" data-aos-duration="500">Build Skills That Matter</h4>
                                        <h3 class="gnc-mb-title-h3" data-aos="fade-left" data-aos-duration="500">Turn Knowledge Into Action.</h3>
                                    </div>
                                </div>
                                <div class="col-sm-4 col-md-4 col-lg-2 text-sm-end gnc-mb-cta">
                                    <a href="https://application.gnc.edu.in/" target="_blank" class="btn btn-primary"
                                        data-aos="fade-left" data-aos-duration="500">Apply Now</a>
                                </div>
                            </div>
                        </div>
                        <div class="gnc-mb-promo-bg lazy-bg" data-aos="fade-up" data-aos-duration="500" data-bg="images/l-a/student.png"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. Why Join GNC Section (Mosaic) -->
    <section class="gnc-mb-why-section">
        <div class="gnc-mb-why-container">
            <div class="gnc-mb-why-top" data-aos="fade-left" data-aos-duration="500">
                <h2 class="gnc-mb-why-heading">
                    Why Join Guru Nanak College For 
                    <span>M.Sc. Physics in Dehradun?</span>
                </h2>
            </div>

            <div class="gnc-mb-why-row">
                <div class="gnc-mb-why-content-col">
                    <p class="gnc-mb-why-subtext">
                        The M.Sc. Physics program at Guru Nanak College offers several key benefits:
                    </p>

                    <ul class="gnc-mb-why-features-list">
                        <li><i class="fas fa-check-circle"></i> A comprehensive curriculum that covers a wide range of physics topics, offering both breadth and depth of knowledge.</li>
                        <li><i class="fas fa-check-circle"></i> Access to well-equipped laboratories and modern facilities for experimental physics.</li>
                        <li><i class="fas fa-check-circle"></i> Experienced faculty with expertise in various physics sub-disciplines.</li>
                        <li><i class="fas fa-check-circle"></i> Opportunities for students to engage in research projects, enhancing their analytical and problem-solving skills.</li>
                        <li><i class="fas fa-check-circle"></i> A focus on preparing students for a career in scientific research or academia.</li>
                    </ul>

                    <p class="gnc-mb-text-p">
                        The program is designed to provide students with a solid foundation in physics, preparing them for diverse professional roles or further academic pursuits. With its blend of rigorous theoretical learning and practical experimentation, the M.Sc. Physics program at Guru Nanak College is an excellent choice for students aspiring to become leaders in the field of physics.
                    </p>
                </div>

                <div class="gnc-mb-why-mosaic-col">
                    <div class="gnc-mb-why-mosaic-tall">
                        <img src="images/l-a/cbz-2.webp" alt="Physics Research" width="auto" height="auto">
                    </div>

                    <div class="gnc-mb-why-mosaic-stacked">
                        <div class="gnc-mb-why-mosaic-square">
                            <img src="images/l-a/geo-2.webp" alt="Physics Lab Session" width="auto" height="auto">
                        </div>
                        <div class="gnc-mb-why-mosaic-square">
                            <img src="images/l-a/lab-8.webp" alt="Physics Students" width="auto" height="auto">
                        </div>
                    </div>
                </div>
            </div>

            <!-- CENTER BUTTON -->
            <div data-aos="fade-up" data-aos-duration="500" class="gnc-mb-why-apply-wrapper">
                <a href="https://application.gnc.edu.in/" target="_blank" class="gnc-mb-why-apply-btn">
                    APPLY NOW
                </a>
            </div>
        </div>
    </section>

    
    <!-- 8. Global Partner Network Section -->
    <section class="gnc-mb-content-sec" data-aos="fade-up" data-aos-duration="500">
        <div class="container">
            <div class="gnc-mb-responsive-container">
                <div class="gnc-mb-heading mb-4 text-center text-lg-start" data-aos="fade-left" data-aos-duration="500">
                    <h3><small>Our Global Partner Network</small></h3>
                </div>
                <div class="row align-items-stretch mt-4 justify-content-between gx-lg-5">
                    <div class="col-lg-7">
                        <div class="gnc-mb-partners gnc-mb-partner-slider h-100">
                            <?php for ($i = 1; $i <= 10; $i++) { ?>
                                <div class="gnc-mb-partner-logo">
                                    <img src="upload/Corporate-Partners/cp (<?= $i ?>).webp" alt="Partner University"
                                        loading="lazy">
                                </div>
                            <?php } ?>
                            <div class="gnc-mb-partner-logo">
                                <img src="upload/Corporate-Partners/cp (35).webp" alt="Partner logo" loading="lazy" width="auto" height="auto">
                            </div>
                            <div class="gnc-mb-partner-logo">
                                <img src="upload/Corporate-Partners/cp (37).webp" alt="Partner logo" loading="lazy" width="auto" height="auto">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="gnc-mb-exchange-img position-relative h-100">
                            <img src="images/l-a/msc-physics-2.webp" alt="Physics program"
                                class="w-100 h-100 object-fit-cover" width="auto" height="auto">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. Modern Journey Section -->
    <section class="gnc-mb-journey">
        <div class="gnc-mb-journey-hero">
            <div class="gnc-mb-journey-content">
                <div class="gnc-mb-journey-title-box" data-aos="fade-right" data-aos-duration="500">
                    <h2 class="gnc-mb-title-h2 text-white">Inspiring Stories of Our M.Sc. Physics Students’ Journeys</h2>
                    <a href="https://gnc.edu.in/placement-overview"
                        class="btn-gnc  bg-white border-0 mt-3">VIEW ALL Stories →</a>
                </div>

                <div class="gnc-mb-testimonial-slider" data-aos="fade-up" data-aos-duration="500">
                    <div class="swiper testimonialSwiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="gnc-mb-testimonial-card">
                                    <p class="gnc-mb-text-p">"The M.Sc. Physics program at Guru Nanak College has been an intellectually stimulating journey. The modern labs and research-focused curriculum have provided me with the expertise needed for advanced scientific inquiry."</p>
                                    <div class="mt-4">
                                        <h4 class="gnc-mb-title-h4">Vikram Singh</h4>
                                        <span class="text-white-50">M.Sc. Physics</span>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="gnc-mb-testimonial-card">
                                    <p class="gnc-mb-text-p">"The faculty's guidance in quantum mechanics and astrophysics has been invaluable. The hands-on experience in experimental physics has truly prepared me for a career in aerospace research."</p>
                                    <div class="mt-4">
                                        <h4 class="gnc-mb-title-h4">Sneha Rawat</h4>
                                        <span class="text-white-50">M.Sc. Physics</span>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="gnc-mb-testimonial-card">
                                    <p class="gnc-mb-text-p">"What I appreciate most is the focus on both theoretical and practical aspects. The statistical mechanics projects helped me understand the real-world impact of physical laws on complex systems."</p>
                                    <div class="mt-4">
                                        <h4 class="gnc-mb-title-h4">Akash Deep</h4>
                                        <span class="text-white-50">M.Sc. Physics</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
            </div>
        </div>

        <!-- Overlapping Features -->
        <div class="gnc-mb-feature-overlap">
            <div class="container">
                <div class="swiper featureSwiper">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="gnc-mb-feature-card">
                                <div class="gnc-mb-feature-img">
                                    <img src="images/l-a/gnc-s-26.jpeg" alt="Professional Programs after 12th" width="auto" height="auto">
                                </div>
                                <div class="gnc-mb-feature-body">
                                    <h3 class="gnc-mb-title-h3">Explore a Wide Range <br>of Courses After 12th</h3>
                                    <p>Find the right professional course to start your career journey with confidence.</p>
                                    <a href="https://gnc.edu.in/after-12" class="gnc-mb-feature-btn">VIEW COURSES →</a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="gnc-mb-feature-card">
                                <div class="gnc-mb-feature-img">
                                    <img src="images/l-a/unfold.webp" alt="Career Buddy Club" width="auto" height="auto">
                                </div>
                                <div class="gnc-mb-feature-body">
                                    <h3 class="gnc-mb-title-h3">Unfold Your Career<br> with Career Buddy Club</h3>
                                    <p>Get 100% Job Guarantee with our Power Degree Program. Personalized mentorship and industry-integrated training.</p>
                                    <a href="https://gnc.edu.in/unfold-cbc" class="gnc-mb-feature-btn">LEARN MORE →</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- </main> -->


    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        /* Internal JS for copied sections */

        document.addEventListener('DOMContentLoaded', function() {
            // Testimonial Swiper
            const testimonialSwiper = new Swiper('.testimonialSwiper', {
                loop: true,
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
            });

            // Feature Card Swiper for Mobile Responsive Auto Slide
            const featureSwiper = new Swiper('.featureSwiper', {
                slidesPerView: 1,
                spaceBetween: 30,
                loop: true,
                autoplay: {
                    delay: 3000,
                    disableOnInteraction: false,
                },
                breakpoints: {
                    768: {
                        slidesPerView: 2,
                        autoplay: false, // Optional: Disable auto-slide on desktop if desired
                    },
                    1200: {
                        slidesPerView: 2,
                        autoplay: false,
                        allowTouchMove: false, // Make it look static on large screens
                    },
                },
            });
        });
        
        // Lazy Loading Observer
        document.addEventListener("DOMContentLoaded", function() {
            var lazyImages = [].slice.call(document.querySelectorAll(".lazy-img"));
            var lazyBackgrounds = [].slice.call(document.querySelectorAll(".lazy-bg"));

            if ("IntersectionObserver" in window) {
                let observer = new IntersectionObserver(function(entries, observer) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            if (entry.target.classList.contains("lazy-img")) {
                                entry.target.src = entry.target.dataset.src;
                                entry.target.classList.remove("lazy-img");
                            } else if (entry.target.classList.contains("lazy-bg")) {
                                entry.target.style.backgroundImage = "url(" + entry.target.dataset.bg + ")";
                                entry.target.classList.remove("lazy-bg");
                            }
                            observer.unobserve(entry.target);
                        }
                    });
                }, { rootMargin: '0px 0px 200px 0px' });
                lazyImages.forEach(img => observer.observe(img));
                lazyBackgrounds.forEach(bg => observer.observe(bg));
            }
        });

        // Flickity Slider Initializations
        $('.gnc-mb-recruit-slider').flickity({
            cellAlign: 'left',
            pageDots: false,
            autoPlay: true,
            contain: true,
            freeScroll: true,            
            prevNextButtons: false            
        });


        $('.gnc-mb-adv-slider').flickity({
            cellAlign: 'left',
            pageDots: false,
            autoPlay: true,
            draggable: true,            
            freeScroll: true,
            contain: true            
        });

        $('.gnc-mb-partner-slider').flickity({
            cellAlign: 'left',
            pageDots: true,
            autoPlay: true,
            groupCells: true,
            contain: true,
            prevNextButtons: false,
            watchCSS: true
        });

        // AOS Initialization
        AOS.init();

        // Video Popup Functions
        window.openVideoPopup = function(videoId) {
            const popup = document.getElementById('videoPopup');
            const player = document.getElementById('youtubePlayer');
            const separator = videoId.includes('?') ? '&' : '?';
            player.src = `https://www.youtube.com/embed/${videoId}${separator}autoplay=1`;
            popup.style.display = 'flex';
            document.body.style.overflow = 'hidden'; // Prevent scrolling
        }

        window.closeVideoPopup = function() {
            const popup = document.getElementById('videoPopup');
            const player = document.getElementById('youtubePlayer');
            player.src = '';
            popup.style.display = 'none';
            document.body.style.overflow = 'auto'; // Re-enable scrolling
        }

        // Close on escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeVideoPopup();
        });

        // Close on click outside
        document.getElementById('videoPopup').addEventListener('click', (e) => {
            if (e.target.id === 'videoPopup') closeVideoPopup();
        });
    </script>

    <!-- Video Popup Modal -->
    <div id="videoPopup" class="video-popup-overlay" style="display:none;">
        <div class="video-popup-content">
            <span class="close-video-popup" onclick="closeVideoPopup()">&times;</span>
            <div class="video-wrapper">
                <iframe id="youtubePlayer" width="560" height="315" src="" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
        </div>
    </div>
    <?php require "application-process.php"; ?>
    <?php require("common/footer.php"); ?>
</body>

</html>

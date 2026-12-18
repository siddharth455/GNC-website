<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Research &amp; Innovation | Guru Nanak College Dehradun</title>
    <meta property="og:title" content="Research &amp; Innovation | Guru Nanak College Dehradun" />
    <meta name="description" content="Explore Research &amp; Innovation at Guru Nanak College, Dehradun. 78+ peer-reviewed publications, funded projects, MoUs, Incubation &amp; R&amp;D Cell across Pharmacy, Life Sciences, Agriculture, Health Sciences and Computing.">

    <?php require_once __DIR__ . '/common/head.php'; ?>

    <style>
    :root {
        --rn-blue: #0f9af1;
        --rn-blue-dark: #0a78bf;
        --rn-orange: #da6b2a;
        --rn-orange-dark: #b95318;
        --rn-navy: #0d1e33;
        --rn-charcoal: #232a34;
        --rn-ink: #1e293b;
        --rn-muted: #5b6574;
        --rn-border: #dce2ea;
        --rn-surface: #f4f7fa;
    }

    html { scroll-behavior: smooth; }
    .rn-page { overflow-x: hidden; color: var(--rn-ink); }
    .rn-anchor { scroll-margin-top: 175px; }

    /* ======= SUB-NAV BAR ======= */
    .rn-subnav-wrap {
        background: #ffffff;
        border-bottom: 1px solid #e5e9f0;
        box-shadow: 0 2px 12px rgba(13, 30, 51, .06);
        margin-top: 162px;
        position: relative;
        z-index: 20;
    }
    .rn-subnav {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 11px 0;
        overflow-x: auto;
        scrollbar-width: none;
    }
    .rn-subnav::-webkit-scrollbar { display: none; }
    .rn-subnav__home {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--rn-blue);
        font-weight: 700;
        font-size: 13px;
        text-decoration: none;
        white-space: nowrap;
        padding-right: 14px;
        border-right: 1px solid #e2e8f0;
    }
    .rn-subnav__home:hover { color: var(--rn-orange); }
    .rn-subnav__links {
        display: flex;
        align-items: center;
        gap: 22px;
        flex-wrap: nowrap;
        margin: 0;
        padding: 0;
        list-style: none;
    }
    .rn-subnav__links a {
        color: #334155;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        letter-spacing: .2px;
        transition: color .2s;
        position: relative;
        padding: 4px 0;
    }
    .rn-subnav__links a:hover { color: var(--rn-blue); }
    .rn-subnav__links a::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        width: 0;
        height: 2px;
        background: var(--rn-orange);
        transition: width .25s ease;
    }
    .rn-subnav__links a:hover::after { width: 100%; }

    @media (max-width: 991px) { .rn-subnav-wrap { margin-top: 115px; } }
    @media (max-width: 575px) { .rn-subnav-wrap { margin-top: 105px; } }

    /* ======= HERO ======= */
    .rn-hero {
        position: relative;
        background: var(--rn-navy);
        color: #fff;
        padding: 64px 0 48px;
        overflow: hidden;
    }
    .rn-hero__bg {
        position: absolute;
        inset: 0;
        background: url('images/labs/lab-4.webp') center 30%/cover no-repeat;
        opacity: .30;
        transform: scale(1.03);
        z-index: 0;
    }
    .rn-hero__overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(110deg, rgba(10, 22, 38, .94) 0%, rgba(13, 30, 51, .84) 55%, rgba(15, 154, 241, .26) 100%);
        z-index: 1;
    }
    .rn-hero .container { position: relative; z-index: 2; }
    .rn-hero__eyebrow {
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 2.2px;
        text-transform: uppercase;
        color: var(--rn-blue);
        margin-bottom: 6px;
    }
    .rn-hero h1 {
        font-size: clamp(26px, 3.8vw, 44px);
        font-weight: 800;
        line-height: 1.12;
        letter-spacing: .4px;
        text-transform: uppercase;
        color: #ffffff;
        margin-bottom: 18px;
    }
    .rn-hero h1 span { color: var(--rn-orange); }
    .rn-hero__desc {
        font-size: 14.5px;
        line-height: 1.75;
        color: rgba(255, 255, 255, .84);
        max-width: 600px;
        margin-bottom: 24px;
    }
    .rn-hero__cta {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }
    .rn-btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--rn-blue);
        color: #fff;
        padding: 11px 22px;
        border-radius: 5px;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        transition: all .25s;
        border: 1px solid var(--rn-blue);
    }
    .rn-btn-primary:hover {
        background: var(--rn-orange);
        border-color: var(--rn-orange);
        color: #fff;
        transform: translateY(-2px);
    }
    .rn-btn-outline {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255, 255, 255, .08);
        color: #fff;
        padding: 11px 22px;
        border-radius: 5px;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid rgba(255, 255, 255, .38);
        transition: all .25s;
    }
    .rn-btn-outline:hover {
        background: rgba(218, 107, 42, .22);
        color: #fff;
        border-color: var(--rn-orange);
    }

    /* Right vertical stat stack */
    .rn-hero-stats {
        border-left: 2px solid rgba(15, 154, 241, .38);
        padding-left: 34px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    .rn-hs-item {
        padding-bottom: 18px;
        border-bottom: 1px solid rgba(255, 255, 255, .14);
    }
    .rn-hs-item:last-child { padding-bottom: 0; border-bottom: none; }
    .rn-hs-item__num {
        font-size: clamp(32px, 3.2vw, 44px);
        font-weight: 800;
        line-height: 1;
        color: #ffffff;
        display: block;
    }
    .rn-hs-item__num sup {
        color: var(--rn-orange);
        font-size: 24px;
        font-weight: 800;
    }
    .rn-hs-item__label {
        font-size: 12.5px;
        color: rgba(255, 255, 255, .78);
        font-weight: 500;
        margin-top: 5px;
        display: block;
    }
    @media (max-width: 991px) {
        .rn-hero-stats {
            border-left: none;
            padding-left: 0;
            border-top: 1px solid rgba(255, 255, 255, .16);
            padding-top: 24px;
            flex-direction: row;
            flex-wrap: wrap;
            gap: 24px;
        }
        .rn-hs-item { border-bottom: none; padding-bottom: 0; min-width: 140px; }
    }

    /* Bottom Research Collaborations strip inside Hero */
    .rn-hero-collab {
        margin-top: 40px;
        padding-top: 26px;
        border-top: 1px solid rgba(255, 255, 255, .14);
    }
    .rn-hero-collab__title {
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 1.8px;
        text-transform: uppercase;
        color: #ffffff;
        margin-bottom: 16px;
    }
    .rn-collab-cards {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        align-items: center;
    }
    .rn-collab-card {
        background: #ffffff;
        border-radius: 4px;
        width: 126px;
        height: 76px;
        padding: 10px 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-bottom: 3px solid var(--rn-blue);
        box-shadow: 0 6px 18px rgba(0, 0, 0, .25);
        transition: transform .25s ease, border-color .25s ease, box-shadow .25s ease;
    }
    .rn-collab-card:hover {
        transform: translateY(-4px);
        border-bottom-color: var(--rn-orange);
        box-shadow: 0 10px 24px rgba(0, 0, 0, .35);
    }
    .rn-collab-card img {
        max-width: 100%;
        max-height: 54px;
        width: auto;
        height: auto;
        object-fit: contain;
    }
    @media (max-width: 575px) {
        .rn-collab-card { width: calc(33.333% - 10px); height: 64px; padding: 8px; }
    }

    /* ======= SHARED SECTION HEADINGS & FADE ======= */
    .rn-sec { padding: 68px 0; }
    .rn-heading {
        font-size: clamp(23px, 2.6vw, 32px);
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
        margin-bottom: 14px;
    }
    .rn-heading--light { font-weight: 400; color: #334155; display: block; font-size: clamp(20px, 2.2vw, 27px); }
    .rn-heading span.rn-accent-blue { color: var(--rn-blue); }
    .rn-heading span.rn-accent-orange { color: var(--rn-orange); }
    .rn-fade { opacity: 0; transform: translateY(24px); transition: opacity .6s ease, transform .6s ease; }
    .rn-fade.rn-vis { opacity: 1; transform: translateY(0); }

    /* ======= VISION & MISSION ======= */
    .rn-vm-copy p {
        font-size: 14.5px;
        line-height: 1.78;
        color: #475569;
        margin-bottom: 15px;
    }
    .rn-vm-frame {
        position: relative;
        background: var(--rn-orange);
        padding: 0 0 12px 0;
        border-radius: 6px;
        overflow: hidden;
        box-shadow: 0 14px 36px rgba(13, 30, 51, .14);
    }
    .rn-vm-frame .swiper-slide { position: relative; }
    .rn-vm-frame img {
        width: 100%;
        height: 335px;
        object-fit: cover;
        object-position: center 20%;
        display: block;
    }
    .rn-vm-frame__cap {
        background: var(--rn-orange);
        color: #fff;
        padding: 10px 18px 2px;
        font-size: 13px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .rn-vm-pillars { margin-top: 38px; }
    .rn-pillar-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-top: 4px solid var(--rn-blue);
        border-radius: 8px;
        padding: 24px 22px;
        height: 100%;
        box-shadow: 0 4px 18px rgba(13, 30, 51, .04);
        transition: transform .25s ease, box-shadow .25s ease;
    }
    .rn-pillar-card--orange { border-top-color: var(--rn-orange); }
    .rn-pillar-card--navy { border-top-color: var(--rn-navy); }
    .rn-pillar-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(13, 30, 51, .09);
    }
    .rn-pillar-card__icon {
        width: 44px;
        height: 44px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: #fff;
        margin-bottom: 14px;
        background: var(--rn-blue);
    }
    .rn-pillar-card--orange .rn-pillar-card__icon { background: var(--rn-orange); }
    .rn-pillar-card--navy .rn-pillar-card__icon { background: var(--rn-navy); }
    .rn-pillar-card h4 { font-size: 17px; font-weight: 700; color: #0f172a; margin-bottom: 8px; }
    .rn-pillar-card p { font-size: 13.5px; line-height: 1.68; color: #475569; margin: 0; }

    /* ======= THRUST AREAS (Left #da6b2a Gradient Block + Right 4-Col Grid) ======= */
    .rn-thrust {
        position: relative;
        background: #eef3f8;
        padding: 68px 0;
        overflow: hidden;
    }
    .rn-thrust::before {
        content: "";
        position: absolute;
        inset: 0;
        background: url('images/labs/lab-2.webp') center/cover no-repeat;
        opacity: .09;
        filter: grayscale(100%);
        z-index: 0;
    }
    .rn-thrust .container { position: relative; z-index: 1; }
    .rn-thrust-banner {
        background: linear-gradient(135deg, var(--rn-orange) 0%, var(--rn-orange-dark) 100%);
        color: #fff;
        padding: 36px 28px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        border-radius: 4px;
        box-shadow: 0 12px 30px rgba(218, 107, 42, .26);
    }
    .rn-thrust-banner h2 {
        font-size: clamp(22px, 2.3vw, 29px);
        font-weight: 800;
        line-height: 1.25;
        margin-bottom: 12px;
        color: #fff;
    }
    .rn-thrust-banner p {
        font-size: 13.5px;
        line-height: 1.65;
        color: rgba(255, 255, 255, .93);
        margin: 0;
    }
    .rn-thrust-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px 20px;
    }
    .rn-thrust-item {
        background: rgba(255, 255, 255, .78);
        backdrop-filter: blur(4px);
        border: 1px solid #d5e0ec;
        border-bottom: 3px solid rgba(15, 154, 241, .35);
        border-radius: 4px;
        padding: 15px 14px;
        transition: all .25s ease;
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-height: 82px;
    }
    .rn-thrust-item:hover {
        background: #ffffff;
        border-color: var(--rn-blue);
        border-bottom-color: var(--rn-orange);
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(13, 30, 51, .08);
    }
    .rn-thrust-item h5 {
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 4px;
        line-height: 1.35;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .rn-thrust-item h5 i {
        color: var(--rn-blue);
        font-size: 14px;
        flex-shrink: 0;
    }
    .rn-thrust-item:hover h5 i { color: var(--rn-orange); }
    .rn-thrust-item p { font-size: 11.8px; color: #64748b; margin: 0; line-height: 1.45; }
    @media (max-width: 1199px) { .rn-thrust-grid { grid-template-columns: repeat(3, 1fr); } }
    @media (max-width: 767px) { .rn-thrust-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 479px) { .rn-thrust-grid { grid-template-columns: 1fr; } }

    /* ======= NATIONAL & INTERNATIONAL MoUs (#0f9af1 Top + Diagonal Dark Bottom) ======= */
    .rn-mous {
        position: relative;
        background: var(--rn-charcoal);
        padding: 58px 0 64px;
        color: #fff;
        overflow: hidden;
    }
    .rn-mous::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 55%;
        background: linear-gradient(135deg, var(--rn-blue) 0%, var(--rn-blue-dark) 100%);
        clip-path: polygon(0 0, 100% 0, 100% 76%, 0 100%);
        z-index: 0;
    }
    .rn-mous .container { position: relative; z-index: 1; }
    .rn-mous__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 28px;
    }
    .rn-mous__head h2 {
        font-size: clamp(23px, 2.6vw, 31px);
        font-weight: 800;
        color: #fff;
        margin: 0;
    }
    .rn-mous__arrows { display: flex; gap: 10px; }
    .rn-arrow-btn {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, .55);
        background: rgba(255, 255, 255, .14);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all .25s;
    }
    .rn-arrow-btn:hover { background: var(--rn-orange); color: #fff; border-color: var(--rn-orange); }
    .rn-mou-card { transition: transform .25s ease; }
    .rn-mou-card:hover { transform: translateY(-4px); }
    .rn-mou-card__img {
        border-radius: 4px;
        overflow: hidden;
        height: 225px;
        box-shadow: 0 12px 28px rgba(0, 0, 0, .35);
        border: 2px solid rgba(255, 255, 255, .2);
    }
    .rn-mou-card__img img { width: 100%; height: 100%; object-fit: cover; object-position: center 20%; display: block; }
    .rn-mou-card__cap { padding-top: 12px; }
    .rn-mou-card__cap h5 { font-size: 14.5px; font-weight: 700; color: #ffffff; margin: 0 0 4px; }
    .rn-mou-card__cap p { font-size: 12.5px; color: rgba(255, 255, 255, .76); margin: 0; line-height: 1.5; }

    /* ======= INCUBATION CELL + AWARDS & HONORS + NEWS STRIP ======= */
    .rn-showcase { background: #f3f5f8; padding: 68px 0; }
    .rn-showcase__head {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        margin-bottom: 20px;
        gap: 12px;
    }
    .rn-showcase__head h2 { font-size: clamp(22px, 2.3vw, 27px); font-weight: 800; color: #0f172a; margin: 0; }
    .rn-viewall { font-size: 13px; font-weight: 700; color: var(--rn-blue); text-decoration: none; white-space: nowrap; }
    .rn-viewall:hover { text-decoration: underline; color: var(--rn-orange); }

    /* Incubation Cell stacked cards */
    .rn-incub-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 4px;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(13, 30, 51, .05);
        margin-bottom: 22px;
        transition: transform .25s ease, box-shadow .25s ease;
    }
    .rn-incub-card:last-child { margin-bottom: 0; }
    .rn-incub-card:hover { transform: translateY(-3px); box-shadow: 0 10px 26px rgba(13, 30, 51, .1); }
    .rn-incub-card__img { height: 195px; overflow: hidden; }
    .rn-incub-card__img img { width: 100%; height: 100%; object-fit: cover; object-position: center 20%; display: block; }
    .rn-incub-card__bar {
        background: var(--rn-orange);
        color: #ffffff;
        padding: 8px 16px;
        font-size: 12.5px;
        font-weight: 800;
        letter-spacing: .5px;
        text-transform: uppercase;
    }
    .rn-incub-card__body { padding: 15px 16px 18px; }
    .rn-incub-card__body p { font-size: 13px; line-height: 1.6; color: #475569; margin: 0 0 10px; }
    .rn-readmore {
        font-size: 12.5px;
        font-weight: 700;
        color: var(--rn-blue);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .rn-readmore:hover { text-decoration: underline; color: var(--rn-orange); }

    /* Awards & Honors 2x2 Cards */
    .rn-award-card {
        border-radius: 4px;
        overflow: hidden;
        height: 100%;
        box-shadow: 0 4px 18px rgba(13, 30, 51, .08);
        display: flex;
        flex-direction: column;
        transition: transform .25s ease, box-shadow .25s ease;
    }
    .rn-award-card:hover { transform: translateY(-4px); box-shadow: 0 12px 28px rgba(13, 30, 51, .14); }
    .rn-award-card--navy {
        background: linear-gradient(155deg, #0d2645 0%, #09182c 100%);
        color: #ffffff;
        padding: 20px;
        border-top: 4px solid var(--rn-blue);
    }
    .rn-award-card--navy .rn-award-card__badge {
        display: inline-block;
        background: rgba(15, 154, 241, .18);
        color: #7ccdff;
        border: 1px solid rgba(15, 154, 241, .45);
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 3px 10px;
        border-radius: 3px;
        margin-bottom: 10px;
        align-self: flex-start;
    }
    .rn-award-card--navy h4 { font-size: 16.5px; font-weight: 800; color: #ffffff; line-height: 1.3; margin-bottom: 8px; }
    .rn-award-card--navy p { font-size: 12.5px; color: rgba(255, 255, 255, .82); line-height: 1.55; margin-bottom: 14px; }
    .rn-award-card--navy .rn-award-card__photo {
        border-radius: 4px;
        overflow: hidden;
        height: 165px;
        margin-top: auto;
        border: 2px solid rgba(15, 154, 241, .32);
    }
    .rn-award-card--navy .rn-award-card__photo img { width: 100%; height: 100%; object-fit: cover; object-position: center 20%; display: block; }

    .rn-award-card--light {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        padding: 20px;
        position: relative;
    }
    .rn-award-card--light::after {
        content: "";
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: var(--rn-orange);
    }
    .rn-award-card--light .rn-award-card__top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #eef2f6;
        padding-bottom: 10px;
        margin-bottom: 12px;
    }
    .rn-award-card--light .rn-award-card__org {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .8px;
        color: var(--rn-blue);
    }
    .rn-award-card--light .rn-award-card__tag {
        background: rgba(218, 107, 42, .14);
        color: var(--rn-orange-dark);
        font-size: 10px;
        font-weight: 800;
        padding: 3px 9px;
        border-radius: 3px;
        text-transform: uppercase;
    }
    .rn-award-card--light h4 { font-size: 16px; font-weight: 800; color: #0f172a; margin-bottom: 8px; line-height: 1.35; }
    .rn-award-card--light p { font-size: 12.5px; color: #475569; line-height: 1.55; margin-bottom: 12px; }
    .rn-award-card--light .rn-award-card__photo { height: 155px; border-radius: 4px; overflow: hidden; margin-top: auto; }
    .rn-award-card--light .rn-award-card__photo img { width: 100%; height: 100%; object-fit: cover; object-position: center 20%; display: block; }

    /* Bottom 3-column News / Highlights Strip */
    .rn-news-strip { margin-top: 34px; }
    .rn-news-item {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 4px;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: 0 3px 12px rgba(13, 30, 51, .04);
        transition: transform .25s ease;
    }
    .rn-news-item:hover { transform: translateY(-3px); }
    .rn-news-item__img { height: 155px; overflow: hidden; }
    .rn-news-item__img img { width: 100%; height: 100%; object-fit: cover; object-position: center 20%; display: block; }
    .rn-news-item__body { padding: 14px 16px 16px; flex: 1; display: flex; flex-direction: column; }
    .rn-news-badge {
        display: inline-block;
        background: var(--rn-blue);
        color: #fff;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .8px;
        text-transform: uppercase;
        padding: 3px 9px;
        border-radius: 2px;
        margin-bottom: 8px;
        align-self: flex-start;
    }
    .rn-news-badge--orange { background: var(--rn-orange); }
    .rn-news-item__body h5 { font-size: 14.5px; font-weight: 700; color: #0f172a; line-height: 1.4; margin-bottom: 6px; }
    .rn-news-item__body p { font-size: 12.5px; color: #64748b; line-height: 1.55; margin-bottom: 12px; flex: 1; }
    .rn-news-item__meta {
        font-size: 11.5px;
        color: #94a3b8;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-top: 1px solid #f1f5f9;
        padding-top: 8px;
    }

    /* ======= RESEARCH ORIENTED PROGRAMMES ======= */
    .rn-programmes {
        background: var(--rn-navy);
        color: #ffffff;
        padding: 64px 0;
        border-top: 4px solid var(--rn-blue);
    }
    .rn-programmes__title { font-size: clamp(22px, 2.4vw, 30px); font-weight: 800; line-height: 1.25; color: #ffffff; margin-bottom: 12px; }
    .rn-programmes__sub { font-size: 13.5px; line-height: 1.65; color: rgba(255, 255, 255, .76); margin: 0; }
    .rn-prog-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 8px 24px;
    }
    .rn-prog-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 14px 4px;
        border-bottom: 1px solid rgba(15, 154, 241, .32);
        color: rgba(255, 255, 255, .93);
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: all .2s ease;
    }
    .rn-prog-link i { font-size: 11px; color: var(--rn-blue); transition: transform .2s ease, color .2s ease; }
    .rn-prog-link:hover { color: var(--rn-orange); border-bottom-color: var(--rn-orange); padding-left: 4px; }
    .rn-prog-link:hover i { color: var(--rn-orange); transform: translateX(3px); }
    @media (max-width: 1199px) { .rn-prog-grid { grid-template-columns: repeat(3, 1fr); } }
    @media (max-width: 767px) { .rn-prog-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 479px) { .rn-prog-grid { grid-template-columns: 1fr; } }

    /* ======= PUBLICATIONS REPOSITORY + TRENDS + R&D COMMITTEE ======= */
    .rn-analytics { background: #ffffff; padding: 64px 0; border-bottom: 1px solid #e2e8f0; }
    .rn-ethics-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: 4px solid var(--rn-blue);
        border-radius: 6px;
        padding: 26px 24px;
        height: 100%;
    }
    .rn-ethics-list { list-style: none; padding: 0; margin: 16px 0 0; }
    .rn-ethics-list li {
        display: flex;
        gap: 12px;
        align-items: flex-start;
        padding: 9px 0;
        font-size: 13.5px;
        line-height: 1.6;
        color: #334155;
        border-bottom: 1px dashed #e2e8f0;
    }
    .rn-ethics-list li:last-child { border-bottom: none; }
    .rn-ethics-list i { color: var(--rn-orange); margin-top: 4px; flex-shrink: 0; }

    .rn-committee-strip {
        margin-top: 22px;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }
    .rn-comm-member { background: #fff; border: 1px solid #e2e8f0; border-radius: 5px; padding: 12px 14px; }
    .rn-comm-member h6 { font-size: 13.5px; font-weight: 700; color: #0f172a; margin: 0 0 2px; }
    .rn-comm-member span { font-size: 11.5px; font-weight: 700; color: var(--rn-blue); display: block; }
    .rn-comm-member small { font-size: 11.5px; color: #64748b; }
    @media (max-width: 575px) { .rn-committee-strip { grid-template-columns: 1fr; } }

    .rn-chart-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 24px; height: 100%; }
    .rn-stat-pill { background: #fff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 14px 16px; text-align: center; }
    .rn-stat-pill strong { font-size: 26px; font-weight: 800; color: var(--rn-blue); display: block; line-height: 1.1; }
    .rn-stat-pill--orange strong { color: var(--rn-orange); }
    .rn-stat-pill span { font-size: 12px; color: #475569; font-weight: 600; }

    /* Searchable Publications Table */
    .rn-pub-section { background: #f8fafc; padding: 64px 0; }
    .rn-pub-controls {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 18px;
    }
    .rn-filter-pills { display: flex; flex-wrap: wrap; gap: 8px; }
    .rn-filter-pill {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #334155;
        font-size: 12px;
        font-weight: 600;
        padding: 6px 13px;
        border-radius: 4px;
        cursor: pointer;
        transition: all .2s;
    }
    .rn-filter-pill:hover { border-color: var(--rn-blue); color: var(--rn-blue); }
    .rn-filter-pill.active {
        background: var(--rn-blue);
        border-color: var(--rn-blue);
        color: #ffffff;
    }
    .rn-search { position: relative; min-width: 280px; flex: 0 1 360px; }
    .rn-search input {
        width: 100%;
        padding: 10px 14px 10px 40px;
        border: 1px solid #cbd5e1;
        border-radius: 5px;
        font-size: 13.5px;
        background: #fff;
        outline: none;
        transition: border-color .2s;
    }
    .rn-search input:focus { border-color: var(--rn-blue); }
    .rn-search i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #64748b; }
    .rn-tbl-wrap {
        max-height: 540px;
        overflow: auto;
        border-radius: 6px;
        border: 1px solid #dbe2ea;
        background: #ffffff;
        box-shadow: 0 6px 24px rgba(13, 30, 51, .05);
    }
    .rn-tbl { width: 100%; border-collapse: collapse; font-size: 13.5px; margin: 0; }
    .rn-tbl thead th {
        background: var(--rn-navy);
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .7px;
        padding: 13px 16px;
        position: sticky;
        top: 0;
        z-index: 2;
        border-bottom: 3px solid var(--rn-orange);
    }
    .rn-tbl tbody td { padding: 12px 16px; border-bottom: 1px solid #edf2f7; color: #334155; vertical-align: middle; }
    .rn-tbl tbody tr:nth-child(even) { background: #f9fbfd; }
    .rn-tbl tbody tr:hover { background: rgba(15, 154, 241, .06); }
    .rn-tbl tbody td:first-child { font-weight: 700; color: var(--rn-orange); text-align: center; width: 60px; }
    .rn-tbl tbody td a {
        color: var(--rn-blue);
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
    }
    .rn-tbl tbody td a:hover { text-decoration: underline; color: var(--rn-orange); }

    /* ======= COLLABORATE CTA STRIP ======= */
    .rn-cta-band {
        background: linear-gradient(120deg, var(--rn-blue-dark) 0%, var(--rn-blue) 45%, var(--rn-orange) 100%);
        color: #fff;
        padding: 46px 0;
    }
    .rn-cta-band h3 { font-size: clamp(21px, 2.5vw, 28px); font-weight: 800; margin-bottom: 6px; }
    .rn-cta-band p { font-size: 14.5px; color: rgba(255, 255, 255, .92); margin: 0; }
    .rn-cta-band .rn-cta-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        color: var(--rn-navy);
        font-weight: 800;
        font-size: 14px;
        padding: 13px 26px;
        border-radius: 5px;
        text-decoration: none;
        box-shadow: 0 6px 20px rgba(0, 0, 0, .18);
        transition: all .25s ease;
        white-space: nowrap;
    }
    .rn-cta-band .rn-cta-btn:hover { background: var(--rn-navy); color: #ffffff; transform: translateY(-2px); }
    </style>
</head>

<body>
<?php require "common/header.php"; ?>

<main class="rn-page">

    <!-- ==================== RESEARCH SUB-NAV ==================== -->
    <div class="rn-subnav-wrap">
        <div class="container">
            <nav class="rn-subnav" aria-label="Research section navigation">
                <a href="./" class="rn-subnav__home"><i class="fas fa-home"></i> Home</a>
                <ul class="rn-subnav__links">
                    <li><a href="#vision-mission">Vision &amp; Mission</a></li>
                    <li><a href="#thrust-areas">Thrust Areas</a></li>
                    <li><a href="#mous">National &amp; Int'l MoUs</a></li>
                    <li><a href="#incubation-awards">Incubation &amp; Awards</a></li>
                    <li><a href="#programmes">Research Programmes</a></li>
                    <li><a href="#rd-committee">R&amp;D Cell &amp; Trends</a></li>
                    <li><a href="#rn-publications">Publications (78+)</a></li>
                </ul>
            </nav>
        </div>
    </div>

    <!-- ==================== HERO BANNER + STATS + COLLABORATIONS ==================== -->
    <section class="rn-hero">
        <div class="rn-hero__bg" aria-hidden="true"></div>
        <div class="rn-hero__overlay" aria-hidden="true"></div>
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <div class="rn-hero__eyebrow">Research &amp; Innovation At</div>
                    <h1>Guru Nanak College, <span>Dehradun</span></h1>
                    <p class="rn-hero__desc">Guru Nanak College engages in a diverse array of research activities. Scholars and faculty explore frontier science across Pharmaceutical Sciences, Biotechnology, Agriculture, Health Sciences, Paramedical Diagnostics, and Computing — advancing knowledge through rigorous inquiry and real-world innovation.</p>
                    <div class="rn-hero__cta">
                        <a href="#rn-publications" class="rn-btn-primary"><i class="fas fa-book-open"></i> Explore 78+ Publications</a>
                        <a href="#rd-committee" class="rn-btn-outline"><i class="fas fa-shield-alt"></i> R&amp;D Cell &amp; Ethics</a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="rn-hero-stats">
                        <div class="rn-hs-item">
                            <span class="rn-hs-item__num"><span data-count="78">0</span><sup>+</sup></span>
                            <span class="rn-hs-item__label">Peer-Reviewed Research Publications</span>
                        </div>
                        <div class="rn-hs-item">
                            <span class="rn-hs-item__num"><span data-count="15">0</span><sup>+</sup></span>
                            <span class="rn-hs-item__label">Funded Projects &amp; Grants</span>
                        </div>
                        <div class="rn-hs-item">
                            <span class="rn-hs-item__num"><span data-count="50">0</span><sup>+</sup></span>
                            <span class="rn-hs-item__label">Faculty Researchers &amp; Mentors</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Research Collaborations & Affiliations Strip (8 unique logos) -->
            <div class="rn-hero-collab">
                <div class="rn-hero-collab__title">Research Collaborations &amp; Regulatory Affiliations</div>
                <div class="rn-collab-cards">
                    <div class="rn-collab-card" title="HNB Uttarakhand Medical Education University"><img src="images/HNBGMU.webp" alt="HNBGMU" loading="lazy"></div>
                    <div class="rn-collab-card" title="Veer Madho Singh Bhandari Uttarakhand Technical University"><img src="images/Uttarakhand_Technical_University_logo.webp" alt="UTU" loading="lazy"></div>
                    <div class="rn-collab-card" title="Uttarakhand Board of Technical Education"><img src="images/UBTER.webp" alt="UBTER" loading="lazy"></div>
                    <div class="rn-collab-card" title="AICTE"><img src="images/AICTE-logo.webp" alt="AICTE" loading="lazy"></div>
                    <div class="rn-collab-card" title="Pharmacy Council of India"><img src="images/pci.jpeg" alt="PCI" loading="lazy"></div>
                    <div class="rn-collab-card" title="University Grants Commission"><img src="images/ugc.webp" alt="UGC" loading="lazy"></div>
                    <div class="rn-collab-card" title="HNB Garhwal University"><img src="upload/infra/HNBG-new-logo.png" alt="HNBG" loading="lazy"></div>
                    <div class="rn-collab-card" title="MSME"><img src="images/msme.webp" alt="MSME" loading="lazy"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== VISION & MISSION ==================== -->
    <section class="rn-sec rn-anchor" id="vision-mission">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 rn-vm-copy rn-fade">
                    <h2 class="rn-heading">
                        <span class="rn-heading--light">College's Research</span>
                        <span class="rn-accent-blue">Vision</span> &amp; <span class="rn-accent-orange">Mission</span>
                    </h2>
                    <p>To be a leading centre of knowledge creation and innovation, advancing research that addresses global challenges, fosters interdisciplinary collaboration, and drives sustainable societal progress across Uttarakhand and beyond.</p>
                    <p>To cultivate an academic environment that nurtures curiosity, encourages rigorous experimental inquiry, and promotes impactful scholarship. We empower scholars and faculty to pioneer innovative solutions and collaborate closely with healthcare, pharmaceutical, and technology industries.</p>
                    <p class="mb-0" style="color:#64748b;font-style:italic">This vision aligns with Guru Nanak College's core commitment to critical thinking, ethical leadership, and translational research that tackles real-world community needs.</p>
                </div>
                <div class="col-lg-6 rn-fade" style="transition-delay:.1s">
                    <div class="rn-vm-frame">
                        <div class="swiper rnGallerySwiper">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <img src="images/new/IMG_2337.webp" alt="Faculty Demonstration and Chemical Research at GNC" loading="lazy">
                                    <div class="rn-vm-frame__cap">
                                        <span>Pharmaceutical Chemistry &amp; Guided Lab Research</span>
                                        <small>GNC R&amp;D</small>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <img src="images/arvr/ARVR-15.webp" alt="Immersive AR/VR 3D Anatomy Simulation Lab" loading="lazy">
                                    <div class="rn-vm-frame__cap">
                                        <span>Immersive AR/VR Medical Simulation &amp; 3D Anatomy Lab</span>
                                        <small>AR/VR Lab</small>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <img src="images/new/img-11.webp" alt="Microscopy and Diagnostic Research Training" loading="lazy">
                                    <div class="rn-vm-frame__cap">
                                        <span>Microscopy &amp; Analytical Observation Trials</span>
                                        <small>Life Sciences</small>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <img src="images/new/IMG_2148.webp" alt="Neuroanatomy and Biomedical Research" loading="lazy">
                                    <div class="rn-vm-frame__cap">
                                        <span>Biomedical Sciences &amp; Anatomy Research</span>
                                        <small>Health Sciences</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3 Pillars Strip -->
            <div class="row g-4 rn-vm-pillars">
                <div class="col-md-4 rn-fade">
                    <div class="rn-pillar-card">
                        <div class="rn-pillar-card__icon"><i class="fas fa-eye"></i></div>
                        <h4>Research Vision</h4>
                        <p>Advancing interdisciplinary knowledge that solves healthcare, environmental, and agricultural challenges through ethical, high-impact scholarship.</p>
                    </div>
                </div>
                <div class="col-md-4 rn-fade" style="transition-delay:.08s">
                    <div class="rn-pillar-card rn-pillar-card--orange">
                        <div class="rn-pillar-card__icon"><i class="fas fa-bullseye"></i></div>
                        <h4>Research Mission</h4>
                        <p>Cultivating curiosity among faculty and students with modern laboratory infrastructure, seed mentoring, and industry-linked research projects.</p>
                    </div>
                </div>
                <div class="col-md-4 rn-fade" style="transition-delay:.16s">
                    <div class="rn-pillar-card rn-pillar-card--navy">
                        <div class="rn-pillar-card__icon"><i class="fas fa-balance-scale"></i></div>
                        <h4>Code of Ethics</h4>
                        <p>Promoting academic freedom with strict accountability — zero tolerance for plagiarism, ensuring originality, transparency, and fair data integrity.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== THRUST AREAS & RESEARCH DOMAINS ==================== -->
    <section class="rn-thrust rn-anchor" id="thrust-areas">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-3 rn-fade">
                    <div class="rn-thrust-banner">
                        <h2>Thrust Areas &amp; Research Domains of the College</h2>
                        <p>Strategically aligned with emerging national healthcare, pharmaceutical, ecological, and technological priorities.</p>
                    </div>
                </div>
                <div class="col-lg-9 rn-fade" style="transition-delay:.1s">
                    <div class="rn-thrust-grid">
                        <div class="rn-thrust-item">
                            <h5><i class="fas fa-pills"></i> Pharmaceutical Sciences</h5>
                            <p>NDDS, sustained release &amp; dosage form design</p>
                        </div>
                        <div class="rn-thrust-item">
                            <h5><i class="fas fa-dna"></i> Biotechnology &amp; Genetics</h5>
                            <p>CRISPR applications, enzymes &amp; molecular studies</p>
                        </div>
                        <div class="rn-thrust-item">
                            <h5><i class="fas fa-atom"></i> Nanotechnology</h5>
                            <p>Bio-fabrication of Cu/Ag/Zn &amp; lipid nanosystems</p>
                        </div>
                        <div class="rn-thrust-item">
                            <h5><i class="fas fa-seedling"></i> Agriculture &amp; Agronomy</h5>
                            <p>Plant growth promotion &amp; sustainable crops</p>
                        </div>
                        <div class="rn-thrust-item">
                            <h5><i class="fas fa-leaf"></i> Environmental Remediation</h5>
                            <p>Nano-biochar &amp; fungal wastewater treatment</p>
                        </div>
                        <div class="rn-thrust-item">
                            <h5><i class="fas fa-tint"></i> Hydrogeochemistry</h5>
                            <p>Groundwater quality &amp; heavy metal assessment</p>
                        </div>
                        <div class="rn-thrust-item">
                            <h5><i class="fas fa-microscope"></i> Applied Microbiology</h5>
                            <p>Antimicrobial screening &amp; biosorption studies</p>
                        </div>
                        <div class="rn-thrust-item">
                            <h5><i class="fas fa-virus"></i> Infectious Diseases</h5>
                            <p>COVID-19, H5N1 systems biology &amp; epidemiology</p>
                        </div>
                        <div class="rn-thrust-item">
                            <h5><i class="fas fa-utensils"></i> Food Tech &amp; Nutrition</h5>
                            <p>Thermal processing, juice quality &amp; safety</p>
                        </div>
                        <div class="rn-thrust-item">
                            <h5><i class="fas fa-heartbeat"></i> Nursing &amp; Public Health</h5>
                            <p>Community epidemiology &amp; clinical care models</p>
                        </div>
                        <div class="rn-thrust-item">
                            <h5><i class="fas fa-walking"></i> Physiotherapy &amp; Rehab</h5>
                            <p>Musculoskeletal recovery &amp; exercise therapy</p>
                        </div>
                        <div class="rn-thrust-item">
                            <h5><i class="fas fa-mortar-pestle"></i> Herbal &amp; Phytochemistry</h5>
                            <p>Essential oils, terpenoids &amp; bioactive extracts</p>
                        </div>
                        <div class="rn-thrust-item">
                            <h5><i class="fas fa-vr-cardboard"></i> AR/VR in Healthcare</h5>
                            <p>Immersive anatomy &amp; clinical training sims</p>
                        </div>
                        <div class="rn-thrust-item">
                            <h5><i class="fas fa-laptop-code"></i> Computing &amp; AI/ML</h5>
                            <p>In silico modelling, cloud &amp; data analytics</p>
                        </div>
                        <div class="rn-thrust-item">
                            <h5><i class="fas fa-vials"></i> Diagnostics &amp; MLT</h5>
                            <p>Pathology, biomarkers &amp; haematology assays</p>
                        </div>
                        <div class="rn-thrust-item">
                            <h5><i class="fas fa-tree"></i> Forestry &amp; Ecology</h5>
                            <p>Himalayan ichthyofauna &amp; biodiversity study</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== NATIONAL & INTERNATIONAL MoU's ==================== -->
    <section class="rn-mous rn-anchor" id="mous">
        <div class="container">
            <div class="rn-mous__head rn-fade">
                <h2>National &amp; International MoU's</h2>
                <div class="rn-mous__arrows">
                    <button type="button" class="rn-arrow-btn rnMouPrev" aria-label="Previous MoU"><i class="fas fa-chevron-left"></i></button>
                    <button type="button" class="rn-arrow-btn rnMouNext" aria-label="Next MoU"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>

            <div class="swiper rnMouSwiper rn-fade">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="rn-mou-card">
                            <div class="rn-mou-card__img">
                                <img src="upload/infra/seminar_bba_1.webp" alt="Molyar Resource Foundation Collaboration" loading="lazy">
                            </div>
                            <div class="rn-mou-card__cap">
                                <h5>Molyar Resource Foundation</h5>
                                <p>Joint national seminars &amp; research initiatives on Himalayan sustainable development and climate resilience.</p>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="rn-mou-card">
                            <div class="rn-mou-card__img">
                                <img src="upload/infra/gobal.webp" alt="International Academic Exchange" loading="lazy">
                            </div>
                            <div class="rn-mou-card__cap">
                                <h5>Global Learning &amp; Academic Exchange</h5>
                                <p>International healthcare dialogues, global pathways, and visiting scholar interactions at GNC campus.</p>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="rn-mou-card">
                            <div class="rn-mou-card__img">
                                <img src="images/labs/img-5.webp" alt="Pharmaceutical and Nutraceutical Industry Partnership" loading="lazy">
                            </div>
                            <div class="rn-mou-card__cap">
                                <h5>Pharma &amp; Nutraceutical Industry Partners</h5>
                                <p>GMP formulation training, industrial quality control exposure, and collaborative R&amp;D internships.</p>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="rn-mou-card">
                            <div class="rn-mou-card__img">
                                <img src="upload/conferences-1.webp" alt="Inter-Institutional Research Conferences" loading="lazy">
                            </div>
                            <div class="rn-mou-card__cap">
                                <h5>Inter-Institutional Research Symposiums</h5>
                                <p>Collaborative academic conferences connecting GNC researchers with regional universities and labs.</p>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="rn-mou-card">
                            <div class="rn-mou-card__img">
                                <img src="images/stude-47.jpeg" alt="International Healthcare Experts" loading="lazy">
                            </div>
                            <div class="rn-mou-card__cap">
                                <h5>International Public Health Collaborations</h5>
                                <p>Joint oncology awareness, preventive health research, and clinical training workshops.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== INCUBATION CELL + AWARDS & HONORS + NEWS STRIP ==================== -->
    <section class="rn-showcase rn-anchor" id="incubation-awards">
        <div class="container">
            <div class="row g-4">
                <!-- Left Column: Incubation Cell -->
                <div class="col-lg-4 rn-fade">
                    <div class="rn-showcase__head">
                        <h2>Incubation Cell</h2>
                    </div>

                    <div class="rn-incub-card">
                        <div class="rn-incub-card__img">
                            <img src="images/arvr/ARVR-11.webp" alt="AR/VR Innovation and Prototyping Cell" loading="lazy">
                        </div>
                        <div class="rn-incub-card__bar">GNC AR/VR &amp; Healthcare Innovation Cell</div>
                        <div class="rn-incub-card__body">
                            <p>Supporting student-led prototypes in medical simulation, digital diagnostics, and interdisciplinary healthcare technology.</p>
                            <a href="#rd-committee" class="rn-readmore">Explore R&amp;D Cell <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <div class="rn-incub-card">
                        <div class="rn-incub-card__img">
                            <img src="images/new/IMG_2324.webp" alt="Pharmaceutical Formulation and Analytical Incubator" loading="lazy">
                        </div>
                        <div class="rn-incub-card__bar">Pharma &amp; Bio-Innovation Incubator</div>
                        <div class="rn-incub-card__body">
                            <p>Hands-on formulation, titration assays, herbal extraction, and microbial screening mentoring for budding student innovators.</p>
                            <a href="#rn-publications" class="rn-readmore">View Research Outputs <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Awards & Honors (2x2 Grid) -->
                <div class="col-lg-8 rn-anchor rn-fade" id="awards" style="transition-delay:.1s">
                    <div class="rn-showcase__head">
                        <h2>Awards &amp; Honors</h2>
                        <a href="#rn-publications" class="rn-viewall">View All Publications <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="rn-award-card rn-award-card--navy">
                                <span class="rn-award-card__badge">Faculty &amp; Team Recognition</span>
                                <h4>Save The Himalayas &amp; Regional Research Conclaves</h4>
                                <p>Faculty mentors and student researchers recognized for impactful pharmaceutical, environmental, and clinical research contributions.</p>
                                <div class="rn-award-card__photo">
                                    <img src="images/new/IMG_2180.webp" alt="GNC Faculty and Student Research Team" loading="lazy">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="rn-award-card rn-award-card--light">
                                <div class="rn-award-card__top">
                                    <span class="rn-award-card__org">Guru Nanak College R&amp;D</span>
                                    <span class="rn-award-card__tag">78+ Papers</span>
                                </div>
                                <h4>International Journal Indexing Milestones</h4>
                                <p>Faculty publications featured across MDPI, Elsevier ScienceDirect, Springer, Frontiers, ACS &amp; PubMed indexed journals.</p>
                                <div class="rn-award-card__photo">
                                    <img src="images/new/img-7.webp" alt="Analytical Laboratory Research Group" loading="lazy">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="rn-award-card rn-award-card--navy">
                                <span class="rn-award-card__badge">Academic Honors</span>
                                <h4>Annual Convocation &amp; Scholarly Excellence Awards</h4>
                                <p>Celebrating outstanding graduating researchers and postgraduate scholars across Pharmacy, Agriculture &amp; Life Sciences.</p>
                                <div class="rn-award-card__photo">
                                    <img src="upload/infra/grad-cerem.webp" alt="Convocation Graduation Honors" loading="lazy">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="rn-award-card rn-award-card--light">
                                <div class="rn-award-card__top">
                                    <span class="rn-award-card__org">Lab Innovation</span>
                                    <span class="rn-award-card__tag">Excellence</span>
                                </div>
                                <h4>Applied Biotechnology &amp; Formulation Honors</h4>
                                <p>Recognizing student-faculty teams developing eco-friendly nanoparticles, herbal therapeutics, and bio-remediation methods.</p>
                                <div class="rn-award-card__photo">
                                    <img src="images/new/IMG_2049.webp" alt="Organic Chemistry and Formulation Research Team" loading="lazy">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom 3-Column News & Highlights Strip -->
            <div class="row g-3 rn-news-strip">
                <div class="col-md-4 rn-fade">
                    <div class="rn-news-item">
                        <div class="rn-news-item__img"><img src="upload/seminars.webp" alt="National Seminar" loading="lazy"></div>
                        <div class="rn-news-item__body">
                            <span class="rn-news-badge">Research Seminar</span>
                            <h5>National Seminar on Novel Drug Delivery Systems &amp; Pharmacology</h5>
                            <p>Faculty and scholars presented breakthroughs in matrix tablets, microsponges, and transdermal delivery.</p>
                            <div class="rn-news-item__meta">
                                <span><i class="far fa-calendar-alt me-1"></i> GNC Auditorium</span>
                                <a href="#rn-publications" class="rn-readmore">Papers <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 rn-fade" style="transition-delay:.08s">
                    <div class="rn-news-item">
                        <div class="rn-news-item__img"><img src="images/horticulture-1.webp" alt="Field Biodiversity Study" loading="lazy"></div>
                        <div class="rn-news-item__body">
                            <span class="rn-news-badge rn-news-badge--orange">Field Research</span>
                            <h5>Himalayan Horticulture, Forestry &amp; Soil Microbiology Field Trials</h5>
                            <p>On-site nursery and crop productivity trials advancing sustainable agriculture in Uttarakhand.</p>
                            <div class="rn-news-item__meta">
                                <span><i class="fas fa-map-marker-alt me-1"></i> Field Nursery</span>
                                <a href="agriculture-science" class="rn-readmore">Explore <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 rn-fade" style="transition-delay:.16s">
                    <div class="rn-news-item">
                        <div class="rn-news-item__img"><img src="images/new/IMG_1999.webp" alt="Clinical Monitoring Workshop" loading="lazy"></div>
                        <div class="rn-news-item__body">
                            <span class="rn-news-badge">Clinical Workshop</span>
                            <h5>Paramedical, Nursing &amp; Public Health Diagnostic Research Training</h5>
                            <p>Hands-on clinical patient monitoring, epidemiological screening, and hospital administration case studies.</p>
                            <div class="rn-news-item__meta">
                                <span><i class="fas fa-flask me-1"></i> Clinical Labs</span>
                                <a href="paramedical-college-in-dehradun-uttarakhand" class="rn-readmore">Explore <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== RESEARCH ORIENTED & INDUSTRY DRIVEN PROGRAMMES ==================== -->
    <section class="rn-programmes rn-anchor" id="programmes">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-3 rn-fade">
                    <h2 class="rn-programmes__title">Research Oriented &amp; Industry Driven Programmes</h2>
                    <p class="rn-programmes__sub">Postgraduate &amp; undergraduate degrees integrating laboratory inquiry, dissertations, and industrial training.</p>
                </div>
                <div class="col-lg-9 rn-fade" style="transition-delay:.1s">
                    <div class="rn-prog-grid">
                        <a href="best-college-for-b-pharmacy-in-dehradun-uttarakhand" class="rn-prog-link"><span>Bachelor of Pharmacy (B.Pharm)</span><i class="fas fa-chevron-right"></i></a>
                        <a href="best-college-for-d-pharm-in-dehradun-uttarakhand" class="rn-prog-link"><span>Diploma in Pharmacy (D.Pharm)</span><i class="fas fa-chevron-right"></i></a>
                        <a href="msc-microbiology-colleges-in-dehradun" class="rn-prog-link"><span>M.Sc. Microbiology</span><i class="fas fa-chevron-right"></i></a>
                        <a href="best-msc-agronomy-colleges-in-dehradun" class="rn-prog-link"><span>M.Sc. Agronomy</span><i class="fas fa-chevron-right"></i></a>
                        <a href="msc-horticulture" class="rn-prog-link"><span>M.Sc. Horticulture</span><i class="fas fa-chevron-right"></i></a>
                        <a href="msc-food-tech-colleges-in-dehradun-uttarakhand" class="rn-prog-link"><span>M.Sc. Food Technology</span><i class="fas fa-chevron-right"></i></a>
                        <a href="msc-chemistry-colleges-in-dehradun-uttarakhand" class="rn-prog-link"><span>M.Sc. Chemistry</span><i class="fas fa-chevron-right"></i></a>
                        <a href="msc-physics-college-in-dehradun-uttarakhand" class="rn-prog-link"><span>M.Sc. Physics</span><i class="fas fa-chevron-right"></i></a>
                        <a href="msc-botany-colleges-in-uttarakhand" class="rn-prog-link"><span>M.Sc. Botany</span><i class="fas fa-chevron-right"></i></a>
                        <a href="msc-zoology-colleges-in-dehradun-uttarakhand" class="rn-prog-link"><span>M.Sc. Zoology</span><i class="fas fa-chevron-right"></i></a>
                        <a href="best-mpt-master-of-physiotherapy-college" class="rn-prog-link"><span>Master of Physiotherapy (MPT)</span><i class="fas fa-chevron-right"></i></a>
                        <a href="master-of-public-health" class="rn-prog-link"><span>Master of Public Health (MPH)</span><i class="fas fa-chevron-right"></i></a>
                        <a href="master-of-hospital-administration" class="rn-prog-link"><span>Master of Hospital Admin (MHA)</span><i class="fas fa-chevron-right"></i></a>
                        <a href="masters-in-lab-technician" class="rn-prog-link"><span>Master of Medical Lab Tech</span><i class="fas fa-chevron-right"></i></a>
                        <a href="bsc-biotechnology" class="rn-prog-link"><span>B.Sc. Biotechnology</span><i class="fas fa-chevron-right"></i></a>
                        <a href="best-college-for-btech-computer-science-in-dehradun-uttarakhand" class="rn-prog-link"><span>B.Tech Computer Science</span><i class="fas fa-chevron-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== R&D CELL + PUBLICATION TRENDS ==================== -->
    <section class="rn-analytics rn-anchor" id="rd-committee">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                <!-- R&D Cell + Ethics Policy + Committee -->
                <div class="col-lg-6 rn-fade">
                    <div class="rn-ethics-box">
                        <h2 class="rn-heading mb-2">Research &amp; Development <span class="rn-accent-blue">Cell</span></h2>
                        <p style="font-size:13.5px;line-height:1.65;color:#475569;margin-bottom:0">Strategically aligned with emerging priorities in pharmacy, biotechnology, agriculture, and climate sustainability, our R&amp;D Cell ensures rigorous ethical standards:</p>
                        <ul class="rn-ethics-list">
                            <li><i class="fas fa-check-circle"></i><div><strong>Cultivating Research Culture:</strong> Promoting active scholarly inquiry among faculty and students across every school.</div></li>
                            <li><i class="fas fa-check-circle"></i><div><strong>Endorsing Ethical Practices:</strong> Upholding transparency, truth, and fairness in experimentation and data analysis.</div></li>
                            <li><i class="fas fa-check-circle"></i><div><strong>Zero Tolerance for Plagiarism:</strong> Maintaining methodological integrity across dissertations, patents, and publications.</div></li>
                        </ul>
                        <div class="rn-committee-strip">
                            <div class="rn-comm-member">
                                <h6>Dr. Praveen Kumar Ashok</h6>
                                <span>Chairperson &bull; R&amp;D Cell</span>
                                <small>principal@gncdehradun.com</small>
                            </div>
                            <div class="rn-comm-member">
                                <h6>Dr. Vishal Kamboj</h6>
                                <span>Member Secretary</span>
                                <small>vishalkamboj@gncdehradun.com</small>
                            </div>
                            <div class="rn-comm-member">
                                <h6>Mrs. Kriti Dabral</h6>
                                <span>Committee Member</span>
                                <small>kritidabral@gncdehradun.com</small>
                            </div>
                            <div class="rn-comm-member">
                                <h6>Dr. Nidhi Chatterjee</h6>
                                <span>Committee Member</span>
                                <small>nidhichatterjee@gncdehradun.com</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Publication Trends Chart -->
                <div class="col-lg-6 rn-fade" style="transition-delay:.1s">
                    <div class="rn-chart-card">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                            <div>
                                <h2 class="rn-heading mb-1">Publication <span class="rn-accent-orange">Trends</span></h2>
                                <p style="font-size:13px;color:#64748b;margin:0">Year-wise growth of peer-reviewed research papers by GNC faculty &amp; scholars.</p>
                            </div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-4"><div class="rn-stat-pill"><strong>78+</strong><span>Total Papers</span></div></div>
                            <div class="col-4"><div class="rn-stat-pill rn-stat-pill--orange"><strong>35</strong><span>Peak (2023)</span></div></div>
                            <div class="col-4"><div class="rn-stat-pill"><strong>12+</strong><span>Book Chapters</span></div></div>
                        </div>
                        <div style="position:relative;height:240px">
                            <canvas id="rn-pubChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== PUBLICATIONS REPOSITORY (All 78 Papers) ==================== -->
    <section class="rn-pub-section rn-anchor" id="rn-publications">
        <div class="container">
            <div class="rn-fade">
                <h2 class="rn-heading mb-1">Research <span class="rn-accent-blue">Publications Repository</span></h2>
                <p style="font-size:14px;color:#64748b;margin-bottom:20px">Browse or filter all 78 peer-reviewed research papers published by Guru Nanak College faculty and scholars.</p>

                <div class="rn-pub-controls">
                    <div class="rn-filter-pills" id="rnFilterPills">
                        <button type="button" class="rn-filter-pill active" data-filter="">All (78)</button>
                        <button type="button" class="rn-filter-pill" data-filter="drug">Drug Delivery &amp; Pharma</button>
                        <button type="button" class="rn-filter-pill" data-filter="nano">Nanotech &amp; Bio</button>
                        <button type="button" class="rn-filter-pill" data-filter="covid">COVID-19 &amp; Health</button>
                        <button type="button" class="rn-filter-pill" data-filter="water">Environment &amp; Water</button>
                    </div>
                    <div class="rn-search">
                        <i class="fas fa-search"></i>
                        <input type="text" id="rnSearchInput" placeholder="Search title, author, topic..." aria-label="Search publications">
                    </div>
                </div>
            </div>

            <div class="rn-tbl-wrap rn-fade" style="transition-delay:.08s">
                <table class="rn-tbl" id="rnPaperTable">
                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>Title of Paper</th>
                            <th>Author(s)</th>
                            <th style="width:105px">Article</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>1</td><td>Role of Essential Oil Used Pharmaceutical Cosmetic Product</td><td>Atul Sharma, Vinay Kumar, Chavi Mittal, <b>Dr. Vinod Rana, Kriti Dabral &amp; Gulafshan Parveen</b></td><td><a href="https://jrasb.com/index.php/jrasb/article/view/246" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>2</td><td>Review on: Pharmacological Activity of Caterpillar Fungus (Keeda Jadi)</td><td>Bhavesh Bharti, Menuka Chaudhary, <b>Dr. Vinod Rana, Salman Ahmad, Neha Tamta, Kriti Dabral &amp; Yashika Uniyal</b></td><td><a href="https://jrasb.com/index.php/jrasb/article/view/241" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>3</td><td>Role of Essential Oils and Bioactive Components for Manufacturing Cosmetic Items</td><td>Aditi &amp; <b>Ms. Kriti Dabral</b></td><td><a href="https://www.jrasb.com/index.php/jrasb/article/view/128" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>4</td><td>A Review On: Biomolecules as Drugs</td><td>Bhavesh Bharti &amp; <b>Ms Kriti Dabral</b></td><td><a href="https://ijprajournal.com/issue_dcp/A%20Review%20On%20%20Biomolecules%20as%20Drugs.pdf" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>5</td><td>Market Survey Of Anti-Tubercular Drugs</td><td>Mehfooj Ali, Mohd Qamar &amp; <b>Ms Kriti Dabral</b></td><td><a href="https://www.jetir.org/papers/JETIR2211322.pdf" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>6</td><td>Bio-Fabrication of Cu/Ag/Zn Nanoparticles and Their Antioxidant and Dye Degradation Activities</td><td>Srijal Kunwar, Arpita Roy, <b>Nidhi Chatterjee, Vishal Kumar Deshwal</b> et al.</td><td><a href="https://www.mdpi.com/2073-4344/13/5/891" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>7</td><td>Therapeutic Potential of Lipid Nanosystems for Treatment of Parkinson's Disease</td><td>Subham Preetam, <b>Sumira Malik</b> et al.</td><td><a href="https://www.sciencedirect.com/science/article/abs/pii/S1568163723001241" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>8</td><td>System Biology Approach to Identify Hub Genes Associated with Human H5N1 Infection</td><td>Raushan Kumar Chaudhary, <b>Sumira Malik</b> et al.</td><td><a href="https://www.mdpi.com/2076-393X/11/7/1269" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>9</td><td>Nano-biochar: Recent Progress, Challenges, and Opportunities for Sustainable Environmental Remediation</td><td>Geeta Bhandari, <b>Sumira Malik</b> et al.</td><td><a href="https://www.frontiersin.org/journals/microbiology/articles/10.3389/fmicb.2023.1214870/full" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>10</td><td>Nanoscale Molecular Reactions in Microbiological Medicines in Modern Medical Applications</td><td>Radjarejesri Shesayar, <b>Anchal Trehan</b> et al.</td><td><a href="https://www.degruyter.com/document/doi/10.1515/gps-2023-0055/html" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>11</td><td>Effect of Heat Treatment on the Quality of Citrus Juices</td><td>Vijay Kumar, <b>Nidhi Chatterjee</b> &amp; Sarvesh Rustagi et al.</td><td><a href="https://www.sciencedirect.com/science/article/pii/S1018364723002811" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>12</td><td>Fungal-Based Remediation in Treatment of Pharmaceutical-Pollutant-Contaminated Wastewater</td><td><b>Sumira Malik</b> et al.</td><td><a href="https://www.mdpi.com/2073-4441/15/12/2262" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>13</td><td>Therapeutic Potential of Dillenia indica L. in Attenuating Hyperglycemia-Induced Oxidative Stress</td><td>Plabita Sahariah, <b>Sumira Malik</b> et al.</td><td><a href="https://pubmed.ncbi.nlm.nih.gov/37258477/" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>14</td><td>In Vitro and In Silico Studies on 4-Nitroacetophenone Thiosemicarbazone Cytotoxicity</td><td>Neha Verma, <b>Nidhi Chatterjee, Vishal K Deshwal</b> et al.</td><td><a href="https://link.springer.com/article/10.1007/s12010-023-04814-1" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>15</td><td>Therapeutic Applications of CRISPR-Cas9 in Diabetes Mellitus</td><td>Jutishna Bora, <b>Sumira Malik</b> et al.</td><td><a href="https://www.minervamedica.it/en/journals/minerva-biotechnology-biomolecular-research/article.php?cod=R04Y2023N04A0238" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>16</td><td>A Review On: Local Drug Delivery in Periodontics</td><td>Menuka Chaudhary &amp; <b>Mrs. Yashika Uniyal</b></td><td><a href="https://ijprajournal.com/issue_dcp/A%20Review%20On%20Local%20Drug%20Delivery%20in%20Periodontics.pdf" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>17</td><td>Comparative Analysis To Report Quality Parameters Of Triphala Churna</td><td>Ritika Malik &amp; <b>Mrs. Yashika Uniyal</b></td><td><a href="https://rjpn.org/ijcspub/papers/IJCSP23B1445.pdf" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>18</td><td>Therapeutic Potency of IV Ferricpyrophosphate in Chronic Kidney Disease</td><td>Sourav Dhibar &amp; <b>Ashna Kohli</b></td><td><a href="https://ijprajournal.com/issue_dcp/Therapeutic%20Potency%20of%20IV%20Ferricpyrophospatein%20Chronic%20Kidneydisease.pdf" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>19</td><td>Role of Terpenoids Active Ingredients Targeting for Neuroprotective Agents</td><td>Neelmani Kashyap, <b>Roshan Kumar, Dr. Vinod Rana, Prachi Sood</b> &amp; Tanshavi Chauhan</td><td><a href="https://jrasb.com/index.php/jrasb/article/view/230" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>20</td><td>A Review On Causes And Treatment Of Haemorrhoid</td><td>Devendra Kumar, <b>Yashika Uniyal</b> &amp; Atul Sharma</td><td><a href="https://www.rjpn.org/ijcspub/papers/IJCSP23B1408.pdf" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>21</td><td>A Review On Sustained Release Drug Delivery Systems</td><td>Devendra Kumar &amp; <b>Mrs. Yashika Uniyal</b></td><td><a href="https://www.rjpn.org/ijcspub/papers/IJCSP22D1403.pdf" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>22</td><td>Role of Antioxidants of Natural Herbs in Management of Male Infertility</td><td>Md. Gaznee, <b>Ms. Ashna Kohli &amp; Roshan Kumar</b></td><td><a href="https://jrasb.com/index.php/jrasb/article/view/129" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>23</td><td>BCS Class II Drug &amp; Its Solubility Enhancement: A Review</td><td>Yogesh Kumar Bajpai, <b>Mrs. Vijaylaxmi Bisht, Kanchan Butola</b> et al.</td><td><a href="https://jrasb.com/index.php/jrasb/article/view/95" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>24</td><td>Recent Approaches of Matrix Release Tablet in NDDS System</td><td>Sashank Shekhar, <b>Alok Kumar, Dr. Vinod Rana, Roshan Kumar, Chavi Mittal &amp; Kanchan Tariyal</b></td><td><a href="https://jrasb.com/index.php/jrasb/article/view/234" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>25</td><td>Review On: Matrix Release Drug Delivery System</td><td>Sashank Shekhar &amp; <b>Vijaylaxmi Bisht</b></td><td><a href="https://ijprajournal.com/issue_dcp/Review%20On%20Matrix%20Release%20Drug%20Delivery%20System.pdf" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>26</td><td>Marketing Survey Of Anti Cancer Drug</td><td>Usman Ali, Mohd Qamar &amp; <b>Mrs. Yashika Uniyal</b></td><td><a href="https://www.jetir.org/view?paper=JETIR2211548" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>27</td><td>Microsponges Of Diclofenac Sodium</td><td>Shahid Ali, Mohd Qamar &amp; <b>Ms Shivali Sagar</b></td><td><a href="https://www.jetir.org/papers/JETIR2211314.pdf" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>28</td><td>Cytokine Storm In Covid-19 Patient; What We Know</td><td>Tapas Mishra, <b>Yashika Uniyal</b> &amp; Shiba S. Morris</td><td><a href="http://www.ajrpsb.com/article/CYTOKINE%20STORMIN%20COVID-19%20PATIENT;%20WHAT%20WE%20KNOW.pdf" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>29</td><td>Remdesivir &ndash; Complete Pharmacology</td><td>Sambhav Pathak, Parth Verma, <b>Kriti Dabral</b> &amp; Shiba S. Morris</td><td><a href="http://ijrpns.com/article/REMDESIVIR%20%E2%80%93%20COMPLITE%20PHARMACOLOGY.pdf" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>30</td><td>Marketing Survey of Tuberculosis</td><td>Mehfooj Ali, Mohd Qamar &amp; <b>Ms Kriti Dabral</b></td><td><a href="https://www.jetir.org/view?paper=JETIR2211322" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>31</td><td>What&rsquo;s The Best Time To Take Medicine</td><td>Parth Verma, Sambhav Pathak, <b>P. Gulafshan</b> &amp; Shiba S. Morris</td><td><a href="http://www.ajrpsb.com/article/WHAT%E2%80%99S%20THE%20BEST%20TIME%20TO%20TAKE%20MEDICINE.pdf" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>32</td><td>Herbal Essential Oil use as Ulcer Protective Activity: A Systematic Review</td><td>Harsh Chaudhary, <b>Shivali Sagar, Roshan Kumar, Mrs. Vijaylaxmi Bisht &amp; Kanchan Butola</b></td><td><a href="https://jrasb.com/index.php/jrasb/article/view/99" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>33</td><td>A Study On Microneedles For Transdermal Drugs Delivery System</td><td>Mr. Anil Adhikari, <b>Mrs. Kanchan Tariyal, Mr. Salman Ahmad</b> &amp; Mr. Ayush Verma</td><td><a href="https://rjpn.org/ijcspub/viewpaperforall.php?paper=IJCSP23B1409" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>34</td><td>Ocular Drug Delivery Systems</td><td>Mohd Suhail &amp; <b>Kanchan Tariyal</b></td><td><a href="https://ijmpronline.com/home/article_abstract/728" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>35</td><td>Recent Approaches of Intranasal to Brain Drug Delivery System</td><td>Sharad Bajpai, <b>Chavi Mittal, Kanchan Tariyal, Prachi Sood &amp; Roshan Kumar</b> et al.</td><td><a href="https://jrasb.com/index.php/jrasb/article/view/250" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>36</td><td>Recent Advancement on TDDS (Transdermal Drug Delivery System)</td><td>Sharad Bajpai, <b>Kanchan Butola &amp; Mrs. Vijaylaxmi Bisht</b></td><td><a href="https://jrasb.com/index.php/jrasb/article/view/96" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>37</td><td>Recent Advancement of Colorectal Cancer and Their Herbal Essential Oil Treatment</td><td>Aditya Kumar, <b>Mrs. Yashika Uniyal &amp; Roshan Kumar</b></td><td><a href="https://jrasb.com/index.php/jrasb/article/view/104" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>38</td><td>Formulation and Evaluation of Albumin Microspheres of Paracetamol</td><td>Sandeep Singh, Yogesh Kumar Bajpai &amp; <b>Gulafshan Parveen</b></td><td><a href="https://jrasb.com/index.php/jrasb/article/view/103" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>39</td><td>An Evaluation Of Anti-Diabetic Activity Of Calotropis Procera Leaf Extraction</td><td>Mohd Aalam, <b>Gulafshan Parveen</b> &amp; Chavi Mittal</td><td><a href="https://ijpjournal.com/bft-article/an-evaluation-of-anti-diabetic-activity-of-calotropis-procera-leaf-extraction-aak-palnt/" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>40</td><td>Human-to-Human Transmission of Monkeypox Virus &mdash; Old Virus with a New Face</td><td>Poonam Joshi, <b>Gulafshan Parveen</b> et al.</td><td><a href="https://microbiologyjournal.org/abstract-16-spl1-14/" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>41</td><td>Review on: Preparation and Evaluation of Paracetamol Emulsion Dosage Form</td><td>Alok Kumar &amp; <b>Gulafshan Parveen</b></td><td><a href="https://jrasb.com/index.php/jrasb/article/view/98" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>42</td><td>Randomized Phase III Trial Comparing Epirubicin/Doxorubicin Plus Docetaxel &amp; Paclitaxel in Advanced Breast Cancer</td><td>Ranjan Raj, <b>Prachi Sood, Roshan Kumar &amp; Dr. Vinod Rana</b></td><td><a href="https://jrasb.com/index.php/jrasb/article/view/232" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>43</td><td>Recent Advancement in Ocular Drug Delivery System: A Systematic Review</td><td><b>Chavi Mittal, Roshan Kumar, Prachi Sood</b> et al.</td><td><a href="https://jrasb.com/index.php/jrasb/article/view/264" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>44</td><td>Combine Therapy of Gallic Acid and Allicin in Management of Diabetes</td><td><b>Roshan Kumar, Prachi Sood, Dr. Vinod Rana</b> &amp; Anand Kumar Prajapati</td><td><a href="https://jrasb.com/index.php/jrasb/article/view/238" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>45</td><td>Does Combination of Herbal Plants As Treatment in Inflammation Show Synergistic Effect?</td><td>Shrestha Sarkar &amp; <b>Ashna Kohli</b></td><td><a href="https://ijprajournal.com/issue_dcp/Does%20Combination%20of%20Herbal%20Plants%20As%20Atreatment%20in%20Inflammation%20Show%20Synergistic%20Effect%20%20My%20Point%20of%20View.pdf" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>46</td><td>A Comprehensive Study on Anthelmintic Activity of Some Herbal Plants and Its Essential Oil</td><td>Ranjan Raj &amp; <b>Ashna Kohli</b></td><td><a href="https://jrasb.com/index.php/jrasb/article/view/100" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>47</td><td>An Overview on the Interaction Between Thyroid and Kidney Disease</td><td><b>Monika Semwal</b> &amp; Asheesh Kumar Gupta</td><td><a href="https://www.apjnh.com/index.php/apjnh/article/view/15" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>48</td><td>A Review on Nephrotic Syndrome with Their Causes, Complications and Epidemiology</td><td><b>Monika Semwal</b></td><td><a href="https://apjnh.com/index.php/apjnh/article/view/18" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>49</td><td>A Review on the Discovery of Different Stem Cells and Potential Therapies</td><td><b>Monika Semwal</b></td><td><a href="https://core.ac.uk/download/pdf/324301332.pdf" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>50</td><td>A Review on Ganoderma (King of Herbs): Health Benefits as Health Supplements</td><td><b>Monika Semwal</b> &amp; Yogita Sharma</td><td><a href="https://ijhcr.com/index.php/ijhcr/article/view/52" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>51</td><td>A Short Review On Eye Drug Absorption Routes</td><td>Harjeet Kumar, <b>Rachna Belwal, Jyotsna Upadhyay &amp; Farha Naaz</b> et al.</td><td><a href="https://storage.googleapis.com/journal-uploads/wjpps/article_issue/1694570313.pdf" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>52</td><td>Effect Of Stretching Exercise To Reduce Primary Dysmenorrhoea Among College Girls</td><td>Aditi, <b>Jyoti Saxena, Kanchan Tariyal, Vijaylaxmi Bist, Prachi Sood</b> &amp; Roshan Kumar</td><td><a href="https://www.eurchembull.com/uploads/paper/9c9ff0edcb6318d5b3c2fbfd838a1028.pdf" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>53</td><td>A Review on Most Ophthalmic Viral Disease Conjunctivitis (Eye Flu)</td><td>Harjeet Kumar, <b>Roshan Kumar, Prachi Sood, Rachana Belwal, Jyotsna Upadhyay, Farha Naaz</b> et al.</td><td><a href="https://jrasb.com/index.php/jrasb/article/view/289" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>54</td><td>Case Report on Conjunctivitis an Outbreak Disease in Dehradun India</td><td>Harjeet Kumar Singh, <b>Roshan Kumar &amp; Prachi Sood</b></td><td><a href="https://jrasb.com/index.php/jrasb/article/view/288" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>55</td><td>Clinical Features of Monkey Pox: A Orthopoxvirus &mdash; Present, Past &amp; Future</td><td>Siddhartha Shukla, <b>Dr. Vinod Rana, Chavi Mittal, Roshan Kumar &amp; Prachi Sood</b></td><td><a href="https://jrasb.com/index.php/jrasb/article/view/242" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>56</td><td>Recent Approaches of Ocular Disease and Its Herbal Product Treatment</td><td><b>Kanchan Butola, Mrs. Vijaylaxmi Bisht &amp; Roshan Kumar</b></td><td><a href="https://jrasb.com/index.php/jrasb/article/view/192" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>57</td><td>Assessment of Ichthyofaunal Diversity in River Asan, Garhwal Himalaya, India</td><td>Ashu Chaudhary, <b>Nidhi Chatterjee</b> et al.</td><td><a href="https://pubs.thesciencein.org/journal/index.php/jist/article/view/a807" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>58</td><td>Isolation and Screening of Microorganisms for Biosorption of Cadmium and Lead</td><td><b>Meenu Butola, Neelesh Babu &amp; Vishal Kumar Deshwal</b></td><td><a href="https://www.sagens.org/journal/agens/article/view/s2023010105" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>59</td><td>Covid-19: Impact of Lockdown &mdash; Comparative Study in Asian, European and American Continent</td><td><b>Vishal Kumar Deshwal</b></td><td><a href="https://www.ijirset.com/upload/2020/may/168_COVID_NC.PDF" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>60</td><td>Impact of Amoxicillin and Gentamicin on Staphylococcus Aureus and Streptococcus Pyogenes</td><td><b>Vishal Kumar Deshwal, Harpreet Singh, Eeshtee Sood &amp; Aditi</b></td><td><a href="http://www.ijsred.com/volume3/issue3/IJSRED-V3I3P19.pdf" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>61</td><td>Inhibitory Effect of Different Hand Sanitizer Against Staphylococcus Aureus</td><td>Pranavi Kakroo, <b>Vishal Kumar Deshwal</b> et al.</td><td><a href="http://www.ijsred.com/volume3/issue3/IJSRED-V3I3P36.pdf" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>62</td><td>COVID 19: Analysis Disease Pattern, Treatment And Use Of Advance Technology</td><td><b>Vishal Kumar Deshwal</b></td><td><a href="https://storage.googleapis.com/journal-uploads/ejpmr/article_issue/1588152699.pdf" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>63</td><td>Unstoppable COVID 19: A Comparative Study On Top 13 Affected Countries</td><td><b>Vishal Kumar Deshwal</b></td><td><a href="https://www.wjpr.net/abstract_file/14423" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>64</td><td>Evaluate Impact of Dual Antibiotics on Staphylococcus Aureus and Streptococcus Pyogenes</td><td><b>Vishal Kumar Deshwal</b>, Harpreet Singh &amp; Pooja Bisht</td><td><a href="https://www.ijirset.com/upload/2020/may/54_Evaluate_NC.PDF" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>65</td><td>COVID 19: A Comparative Study of Asian, European, American Continent</td><td><b>Vishal Kumar Deshwal</b></td><td><a href="http://www.ijsred.com/volume3/issue2/IJSRED-V3I2P63.pdf" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>66</td><td>Antimicrobial Activity Of Citrus Fruits On Certain Pathogenic Microorganism</td><td><b>Vishal Kumar Deshwal</b> &amp; Bhagwant Kaur</td><td><a href="https://jpds.co.in/wp-content/uploads/2020/09/09.-Vishal-Deshwal-1481.pdf" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>67</td><td>Isolation And Characterization Of Antibiotic Producing Actinomycetes</td><td><b>Vishal Kumar Deshwal</b> &amp; Mohd Tarik</td><td><a href="https://jpds.co.in/wp-content/uploads/2020/09/08.-Deshwal-1495.pdf" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>68</td><td>Plant Growth Promoting Pseudomonas Strains Effectively Enhance Growth of Oryza Sativa</td><td><b>Vishal Kumar Deshwal</b> &amp; Niharika Thapliyal</td><td><a href="https://jpds.co.in/wp-content/uploads/2020/09/08.-Vishal-Deshwal-1621.pdf" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>69</td><td>Comparative Study Of Microbial Contamination In Fruit Juice In Local Market At Dehradun</td><td>Sreejoy Saha &amp; <b>Vishal Kumar Deshwal</b></td><td><a href="https://jpds.co.in/wp-content/uploads/2020/09/10.-Vishal-Deshwal-1482.pdf" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>70</td><td>Hydrogeochemical Evaluation of Groundwater for Drinking and Irrigation Purposes</td><td>Kanchan Deoli Bahukhandi, <b>Vishal Kamboj</b> et al.</td><td><a href="https://pubs.acs.org/doi/abs/10.1021/acsestwater.2c00419" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>71</td><td>Groundwater Quality and Potential Health Risk Assessment Near Solid Waste Dumping Sites</td><td>Aditi Bisht, Nitin Kamboj &amp; <b>Vishal Kamboj</b></td><td><a href="https://link.springer.com/article/10.1007/s11270-022-05954-6" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>72</td><td>Evaluating Groundwater Pollution with Heavy Metal Hotspots in Yamuna River Watershed</td><td>Salman Ahmed, <b>Vishal Kamboj</b> et al.</td><td><a href="https://www.sciencedirect.com/science/article/abs/pii/S2215153222001040" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>73</td><td>Air Quality Assessment of Jaipur City After COVID-19 Lockdown</td><td>Mukesh Ruhela, <b>Vishal Kamboj</b> et al.</td><td><a href="https://link.springer.com/article/10.1007/s41324-022-00456-3" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>74</td><td>Current Status of Pesticide Effects on Environment and Eco-Friendly Bioremediation</td><td>Vinay Mohan Pathak, <b>Neelesh Babu</b> et al.</td><td><a href="https://www.frontiersin.org/journals/microbiology" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>75</td><td>Isolation and Screening of Microorganisms from Waste Dumping Sites for Biosorption</td><td>Meenu Butola, <b>Neelesh Babu, Vishal Kumar Deshwal</b></td><td><a href="https://www.sagens.org/journal/agens/index" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>76</td><td>Assessment of Ichthyofaunal Diversity in River Asan, Garhwal Himalaya</td><td>Ashu Chaudhary, <b>Nidhi Chatterjee</b> et al.</td><td><a href="https://pubs.thesciencein.org/journal/index.php/jist/index" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>77</td><td>Lassa Hemorrhagic Fever: A Comprehensive Review on Re-emerging Infectious Diseases</td><td><b>Malik S.</b>, Deep A., Bora J., Rustagi S. et al.</td><td><a href="https://infect-dis-journal.ru/" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                        <tr><td>78</td><td>Biosynthesis of Plant-Based Secondary Metabolites as Potent Drugs &mdash; A Perspective Review</td><td>Jhilam Pramanik, <b>Anchal Trehan</b>, Sumira Malik et al.</td><td><a href="https://www.techscience.com/journal/biocell" target="_blank" rel="noopener noreferrer">View <i class="fas fa-external-link-alt"></i></a></td></tr>
                    </tbody>
                </table>
            </div>
            <p class="text-center mt-3 mb-0" style="font-size:13px;color:#64748b">
                Showing <strong id="rnVisibleCount">78</strong> of <strong>78</strong> research publications <span id="rnFilterCount"></span>
            </p>
        </div>
    </section>

    <!-- ==================== COLLABORATE CTA BAND ==================== -->
    <section class="rn-cta-band">
        <div class="container">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <h3>Collaborate With GNC Research &amp; Innovation Cell</h3>
                    <p>Interested in funded research partnerships, MoUs, or academic collaborations? Connect with our R&amp;D team.</p>
                </div>
                <a href="contact" class="rn-cta-btn"><i class="fas fa-envelope"></i> Contact R&amp;D Cell</a>
            </div>
        </div>
    </section>

</main>

<?php require "common/footer.php"; ?>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

<script>
/* ===== Dynamic Header Offset for Fixed GNC Header ===== */
(function () {
    function syncHeaderOffset() {
        var hdr = document.querySelector('.gnc-header');
        var subnav = document.querySelector('.rn-subnav-wrap');
        if (hdr && subnav) {
            subnav.style.marginTop = hdr.offsetHeight + 'px';
        }
    }
    window.addEventListener('DOMContentLoaded', syncHeaderOffset);
    window.addEventListener('load', syncHeaderOffset);
    window.addEventListener('resize', syncHeaderOffset);
})();

/* ===== Counter Animation ===== */
function rnCount() {
    document.querySelectorAll('[data-count]').forEach(function (el) {
        if (el.dataset.counted) return;
        var rect = el.getBoundingClientRect();
        if (rect.top > window.innerHeight) return;
        el.dataset.counted = '1';
        var target = parseInt(el.dataset.count, 10) || 0;
        var duration = 1400;
        var start = performance.now();
        function tick(now) {
            var p = Math.min((now - start) / duration, 1);
            el.textContent = String(Math.round(target * (1 - Math.pow(1 - p, 3))));
            if (p < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
    });
}
window.addEventListener('scroll', rnCount, { passive: true });
window.addEventListener('load', rnCount);

/* ===== Fade-in Observer ===== */
(function () {
    var fades = document.querySelectorAll('.rn-fade');
    if (!('IntersectionObserver' in window)) {
        fades.forEach(function (el) { el.classList.add('rn-vis'); });
        return;
    }
    var obs = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('rn-vis');
                obs.unobserve(entry.target);
            }
        });
    }, { threshold: 0.08 });
    fades.forEach(function (el) { obs.observe(el); });
})();

/* ===== Swipers (uses Swiper 9 already loaded by common/head.php) ===== */
if (typeof Swiper !== 'undefined') {
    new Swiper('.rnGallerySwiper', {
        loop: true,
        autoplay: { delay: 3400, disableOnInteraction: false },
        effect: 'fade',
        fadeEffect: { crossFade: true }
    });

    new Swiper('.rnMouSwiper', {
        slidesPerView: 1,
        spaceBetween: 22,
        loop: true,
        autoplay: { delay: 3800, disableOnInteraction: false },
        navigation: { nextEl: '.rnMouNext', prevEl: '.rnMouPrev' },
        breakpoints: {
            640: { slidesPerView: 2 },
            992: { slidesPerView: 3 }
        }
    });
}

/* ===== Publication Trends Chart (#0f9af1 & #da6b2a palette) ===== */
(function () {
    var ctx = document.getElementById('rn-pubChart');
    if (!ctx || typeof Chart === 'undefined') return;
    new Chart(ctx.getContext('2d'), {
        type: 'bar',
        data: {
            labels: ['2018', '2019', '2020', '2021', '2022', '2023', '2024'],
            datasets: [{
                label: 'Research Papers',
                data: [3, 3, 9, 3, 21, 35, 4],
                backgroundColor: ['#7ec8f8', '#52b4f5', '#0f9af1', '#0a78bf', '#ea8950', '#da6b2a', '#0f9af1'],
                borderRadius: 5,
                maxBarThickness: 42
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                datalabels: {
                    anchor: 'end',
                    align: 'top',
                    color: '#0f172a',
                    font: { weight: 'bold', size: 13 },
                    formatter: function (v) { return v; }
                }
            },
            scales: {
                y: { beginAtZero: true, suggestedMax: 40, grid: { color: '#e2e8f0' }, ticks: { font: { size: 11 } } },
                x: { grid: { display: false }, ticks: { font: { size: 12, weight: '600' } } }
            }
        },
        plugins: typeof ChartDataLabels !== 'undefined' ? [ChartDataLabels] : []
    });
})();

/* ===== Publications Search & Quick Filter Pills ===== */
(function () {
    var input = document.getElementById('rnSearchInput');
    var pills = document.querySelectorAll('#rnFilterPills .rn-filter-pill');
    var rows = document.querySelectorAll('#rnPaperTable tbody tr');
    var visibleEl = document.getElementById('rnVisibleCount');
    var countEl = document.getElementById('rnFilterCount');
    var activeTopic = '';

    function applyFilter() {
        var q = (input ? input.value : '').trim().toLowerCase();
        var visible = 0;

        rows.forEach(function (row) {
            var txt = row.textContent.toLowerCase();
            var matchSearch = !q || txt.indexOf(q) !== -1;
            var matchTopic = true;

            if (activeTopic === 'drug') {
                matchTopic = /drug|tablet|pharma|medicine|emulsion|microsphere|microsponge|ocular|transdermal|ndds|oil|herbal/.test(txt);
            } else if (activeTopic === 'nano') {
                matchTopic = /nano|crispr|bio|microorganism|actinomycetes|pseudomonas|stem|toxicity|silico/.test(txt);
            } else if (activeTopic === 'covid') {
                matchTopic = /covid|monkey|virus|h5n1|lassa|conjunctivitis|cancer|diabetes|kidney|thyroid/.test(txt);
            } else if (activeTopic === 'water') {
                matchTopic = /water|groundwater|wastewater|air quality|remediation|pesticide|biosorption|river|dumping/.test(txt);
            }

            var show = matchSearch && matchTopic;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        if (visibleEl) visibleEl.textContent = String(visible);
        if (countEl) {
            countEl.textContent = (q || activeTopic) ? ' (filtered)' : '';
        }
    }

    if (input) {
        input.addEventListener('input', applyFilter);
    }

    pills.forEach(function (btn) {
        btn.addEventListener('click', function () {
            pills.forEach(function (p) { p.classList.remove('active'); });
            btn.classList.add('active');
            activeTopic = btn.getAttribute('data-filter') || '';
            applyFilter();
        });
    });
})();
</script>
</body>
</html>

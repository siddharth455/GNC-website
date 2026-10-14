<!DOCTYPE html>
<html lang="en-IN" class="h3d-root">

<head>
  <meta charset="utf-8">
  <script>document.documentElement.classList.add('h3d-js');</script>
  <title>Best College in Dehradun, Uttarakhand | Guru Nanak College</title>
  <meta name="description" content="Guru Nanak College (GNC), Dehradun — NAAC-accredited college for Nursing, Pharmacy, Paramedical, Agriculture, BCA, BBA & B.Tech. Admissions 2026 open." />
  <meta name="keywords" content="Best College in Dehradun, Guru Nanak College Dehradun" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/webp" href="images/logog.webp">
  <meta property="og:locale" content="en_US" />
  <meta property="og:type" content="website" />
  <meta property="og:title" content="Best College in Dehradun, Uttarakhand | Guru Nanak College" />
  <meta property="og:description" content="Guru Nanak College (GNC), Dehradun — NAAC-accredited college for Nursing, Pharmacy, Paramedical, Agriculture, BCA, BBA & B.Tech. Admissions 2026 open." />
  <meta property="og:site_name" content="GNC Dehradun" />
  <meta property="article:publisher" content="https://www.facebook.com/gncmh" />
  <meta property="og:image" content="https://www.gnc.edu.in/upload/about-us-head.webp" />
  <meta property="og:image:width" content="383" />
  <meta property="og:image:height" content="256" />
  <meta property="og:image:type" content="image/webp" />
  <meta name="google-site-verification" content="4oZQLwduQZa07Iq8KyESZJZJnyU7AlZMqXf7u3HqhTA" />
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "WebSite",
    "@id": "https://gnc.edu.in/#website",
    "url": "https://gnc.edu.in/",
    "name": "Guru Nanak College – Best College in Dehradun, Uttarakhand",
    "description": "Official website of Guru Nanak College, Dehradun. Apply for Pharmacy, Nursing, Paramedical, BCA, BBA, Agriculture, and more programs.",
    "publisher": { "@id": "https://gnc.edu.in/#organization" },
    "potentialAction": {
      "@type": "SearchAction",
      "target": { "@type": "EntryPoint", "urlTemplate": "https://gnc.edu.in/search?q={search_term_string}" },
      "query-input": "required name=search_term_string"
    },
    "inLanguage": "en-IN"
  }
  </script>

  <?php require_once __DIR__ . '/common/head.php'; ?>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300..500;1,9..144,300..500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/home-3d.css?v=3">
</head>

<?php
/* ---------------------------------------------------------------------------
 * Page data — kept here so the markup below stays readable.
 * ------------------------------------------------------------------------ */

// Hero wall: 15 frames. The middle one (index 7) becomes the full-screen zoom.
$heroTiles = [
  'upload/infra/gnc.webp',
  'upload/infra/grad-cerem.webp',
  'upload/infra/nursing.webp',
  'upload/infra/sports.webp',
  'upload/infra/pharmacy-image.webp',
  'upload/infra/dandiya-nights.webp',
  'upload/infra/bca.webp',
  'upload/infra/campus-banner.webp',
  'upload/infra/agri-image.webp',
  'upload/infra/convocation.webp',
  'upload/infra/innovative.webp',
  'upload/infra/awards.webp',
  'upload/infra/gobal.webp',
  'upload/infra/life-allied.webp',
  'upload/infra/hm.webp',
];

$accreditLogos = [
  ['images/HNBGMU.webp', 'HNBGMU'],
  ['images/msme.webp', 'MSME'],
  ['images/pci.jpeg', 'Pharmacy Council of India'],
  ['images/sdsuu.webp', 'SDSUU'],
  ['images/UBTER.webp', 'UBTER'],
  ['images/ugc.webp', 'UGC'],
  ['images/Uttarakhand_Technical_University_logo.webp', 'Uttarakhand Technical University'],
  ['images/Aicte-logo.webp', 'AICTE'],
  ['upload/infra/iap-logo.jpeg', 'Indian Association of Physiotherapists'],
  ['upload/infra/inc-logo.png', 'Indian Nursing Council'],
  ['upload/infra/HNBG-new-logo.png', 'HNB Garhwal University'],
  ['images/logo.webp', 'Guru Nanak College'],
];

$approvals = [
  'All India Council for Technical Education (AICTE)',
  'University Grants Commission (UGC)',
  'Ministry of Micro, Small and Medium Enterprises (MSME)',
  'Hemvati Nandan Bahuguna Garhwal University (HNBGU)',
  'Pharmacy Council of India (PCI)',
  'Uttarakhand Board of Technical Education, Roorkee (UBTER)',
  'Uttarakhand Technical University (UTU)',
  'The Indian Association of Physiotherapists (IAP)',
  'The Indian Nursing Council (INC)',
  'Sri Dev Suman Uttarakhand University (SDSUU)',
  'HNB Garhwal Central Govt. University',
];

$stats = [
  [40,  '',  'Programs',  'Industry-oriented academic programs', false],
  [100, '+', 'Stalwarts', 'Industry stalwarts for top-tier mentorship', true],
  [55,  '',  'Faculty',   'Doctoral faculty', false],
  [10,  '',  'Faculty',   'International faculty', false],
  [900, '+', 'Alumni',    'Accomplished alumni across the globe', false],
  [15,  '+', 'Years',     'Of academic excellence since 2009', true],
];

$programs = [
  [
    'title' => 'Paramedical Programs',
    'text'  => 'Hands-on clinical training in diagnostics, imaging, therapy and vision care — built with partner hospitals.',
    'img'   => 'upload/infra/BMRIT.webp',
    'links' => [
      ['https://gnc.edu.in/best-bmlt-college-in-dehradun', 'Bachelor of Medical Laboratory Technology'],
      ['https://gnc.edu.in/best-bmrit-bachelor-in-medical-radio-imagingtechnology-college-in-dehradun', 'Bachelor of Medical Radio Diagnosis And Imaging Technology'],
      ['https://gnc.edu.in/best-operation-theatre-technology-colleges-in-dehradun', 'B.Sc. Operation Theatre'],
      ['https://gnc.edu.in/best-bpt-college-in-dehradun-uttarakhand', 'Bachelor of Physiotherapy'],
      ['https://www.gnc.edu.in/best-bsc-optometry-college-in-dehradun', 'B.Sc. Optometry'],
      ['https://gnc.edu.in/masters-in-lab-technician', 'Master of Medical Laboratory Technology'],
      ['https://gnc.edu.in/best-mpt-master-of-physiotherapy-college', 'Master of Physiotherapy'],
    ],
  ],
  [
    'title' => 'Pharmacy Programs',
    'text'  => 'PCI-approved pharmacy education with modern formulation, pharmacology and pharmaceutics labs.',
    'img'   => 'upload/infra/pharmacy-image.webp',
    'links' => [
      ['https://gnc.edu.in/best-college-for-b-pharmacy-in-dehradun-uttarakhand', 'Bachelor of Pharmacy'],
      ['https://gnc.edu.in/b-pharm-lateral-entry-colleges-in-dehradun-uttarakhand', 'Lateral Entry in B. Pharma'],
      ['https://gnc.edu.in/best-college-for-d-pharm-in-dehradun-uttarakhand', 'Diploma in Pharmacy'],
    ],
  ],
  [
    'title' => 'Nursing Programs',
    'text'  => 'INC-recognised nursing programs that combine compassionate care with rigorous clinical practice.',
    'img'   => 'upload/infra/nursing.webp',
    'links' => [
      ['https://gnc.edu.in/best-b-sc-nursing-colleges-in-dehradun', 'Bachelor of Science in Nursing'],
      ['https://gnc.edu.in/best-gnm-college-in-dehradun', 'General Nursing and Midwifery (GNM)'],
      ['https://gnc.edu.in/post-basic-nursing', 'Post Basic Nursing'],
    ],
  ],
  [
    'title' => 'Health Science',
    'text'  => 'Postgraduate programs for the people who run healthcare — from public health to hospital leadership.',
    'img'   => 'upload/infra/ott.webp',
    'links' => [
      ['https://gnc.edu.in/master-of-public-health', 'Master of Public Health'],
      ['https://gnc.edu.in/master-of-hospital-administration', 'Master of Hospital Administration'],
    ],
  ],
  [
    'title' => 'Life &amp; Allied Sciences',
    'text'  => 'Undergraduate and master\'s programs across the life and physical sciences, rooted in lab research.',
    'img'   => 'upload/infra/life-allied.webp',
    'links' => [
      ['https://gnc.edu.in/bsc-microbiology-colleges-in-dehradun-uttarakhand', 'B.Sc. Microbiology'],
      ['https://gnc.edu.in/bsc-biotechnology', 'B.Sc. Biotechnology'],
      ['https://gnc.edu.in/bsc-food-technology', 'B.Sc. Food Technology'],
      ['https://gnc.edu.in/bsc-pcm-colleges-in-dehradun-uttarakhand', 'B.Sc. PCM'],
      ['https://gnc.edu.in/bsc-cbz', 'B.Sc. CBZ'],
      ['https://gnc.edu.in/bsc-geology', 'B.Sc. Geology'],
      ['https://gnc.edu.in/msc-microbiology-colleges-in-dehradun', 'M.Sc. Microbiology'],
      ['https://gnc.edu.in/msc-food-tech-colleges-in-dehradun-uttarakhand', 'M.Sc. Food Technology'],
      ['https://gnc.edu.in/msc-zoology-colleges-in-dehradun-uttarakhand', 'M.Sc. Zoology'],
      ['https://gnc.edu.in/msc-chemistry-colleges-in-dehradun-uttarakhand', 'M.Sc. Chemistry'],
      ['https://gnc.edu.in/msc-physics-college-in-dehradun-uttarakhand', 'M.Sc. Physics'],
      ['https://gnc.edu.in/msc-botany', 'M.Sc. Botany'],
    ],
  ],
  [
    'title' => 'Agriculture Science',
    'text'  => 'Field-first agriculture and forestry programs in the green heart of the Doon valley.',
    'img'   => 'upload/infra/agri-image.webp',
    'links' => [
      ['https://gnc.edu.in/agriculture-science', 'B.Sc. Agriculture'],
      ['https://gnc.edu.in/best-bsc-forestry-colleges-in-dehradun', 'B.Sc. Forestry'],
      ['https://gnc.edu.in/best-msc-agronomy-colleges-in-dehradun', 'M.Sc. Agronomy'],
      ['https://gnc.edu.in/msc-horticulture', 'M.Sc. Horticulture'],
    ],
  ],
  [
    'title' => 'Computer Science',
    'text'  => 'Industry-ready computing programs with a world-class computer centre and real project work.',
    'img'   => 'upload/infra/bca.webp',
    'links' => [
      ['https://gnc.edu.in/best-college-for-bca-in-dehradun-uttarakhand', 'Bachelor of Computer Applications (BCA)'],
      ['https://gnc.edu.in/best-college-for-btech-computer-science-in-dehradun-uttarakhand', 'B.Tech Computer Science'],
    ],
  ],
  [
    'title' => 'Business School',
    'text'  => 'Management education shaped by seminars, industry visits and mentorship from business leaders.',
    'img'   => 'upload/infra/bba-1.webp',
    'links' => [
      ['https://gnc.edu.in/best-bba-college-in-dehradun', 'Bachelor of Business Administration (BBA)'],
    ],
  ],
  [
    'title' => 'Hotel Management',
    'text'  => 'Practical hospitality training in kitchens, front office and service for a global career.',
    'img'   => 'upload/infra/hm.webp',
    'links' => [
      ['https://www.gnc.edu.in/best-dhm-colleges-in-dehradun', 'Diploma in Hotel Management (DHM)'],
    ],
  ],
];

$campus = [
  ['upload/computer-lab.webp', 'World-class Computer Centre', 'Modern computer education with hands-on training and industry-ready skills for successful IT careers.'],
  ['upload/lib.webp',          'Grand Libraries',             'A well-equipped library with physical and digital resources supporting academic excellence.'],
  ['upload/infra/3l.webp',     'Medical Facilities',          'Prompt and reliable healthcare for students through partnerships with top local hospitals.'],
  ['upload/infra/4l.webp',     'Auditorium',                  'A modern 500-seat auditorium with advanced audio-visual facilities for academic, cultural and professional events.'],
  ['upload/infra/5l.webp',     'Home-like Hostels',           'Safe and comfortable on-campus hostels for boys and girls, with single to four-bed occupancy options.'],
  ['upload/infra/6l.webp',     'Transport',                   'A fleet of well-maintained buses covering multiple city routes for day scholars.'],
];

$why = [
  ['Excellence in Every Endeavour', 'Guru Nanak College strives to cultivate excellence in academics, innovation, and personal growth. Through dedicated faculty, modern infrastructure, and value-based education, students are inspired to achieve their highest potential and contribute meaningfully to society.', 'upload/infra/faq-1.webp'],
  ['Your Career, Our Commitment', 'We focus on guiding students toward fulfilling careers through structured training, expert mentorship, and industry-integrated programs. Our Career Development Cell ensures every student gains confidence and exposure.', 'upload/infra/faq-2.webp'],
  ['Learning Beyond Classrooms', 'Students engage in experiential learning, research, internships, and creative projects that build critical thinking and real-world skills.', 'upload/infra/faq-3.webp'],
  ['Global Outlook, Local Roots', 'Students gain global exposure while staying rooted in strong ethical and cultural values.', 'upload/infra/faq-4.webp'],
  ['Where Potential Meets Opportunity', 'Guru Nanak College provides an environment where talent and opportunity come together to create lifelong success.', 'upload/infra/faq-5.webp'],
];

$life = [
  ['a', 'upload/infra/gobal.webp',       'Global Collaborations',        'Connecting Minds, Creating Futures', 'Global partnerships, cultural exchange, and collaborative learning beyond boundaries.'],
  ['b', 'upload/infra/sports.webp',      'Centre for Sports Excellence', 'Fueling Champions, On and Off the Field', 'Teamwork, discipline, and excellence through vibrant sports and fitness activities.'],
  ['c', 'upload/infra/placement.webp',   'Career Excellence Centre',     'Your Pathway to Professional Success', 'Skills, confidence, and connections to excel in the professional world.'],
  ['d', 'upload/infra/innovative.webp',  'Innovative Learning',          'Think. Create. Innovate.', 'Creativity and critical thinking through modern, experiential learning.'],
  ['e', 'upload/infra/convocation.webp', 'Annual Convocation Ceremony',  'Moments Turned Milestones', 'Celebrating the achievements that define every GNC journey.'],
];

$events = [
  ['upload/infra/awards.webp',         'Recognition', 'Save the Himalayas Awards', 'Honoring the heroes protecting the crown of India — our majestic Himalayas.'],
  ['upload/infra/dandiya-nights.webp', 'Culture',     'Garba &amp; Dandiya Night', 'Twirl into the rhythm of festivity!'],
  ['upload/infra/blood-donation.webp', 'Community',   'Blood Donation Camp',       'Be a hero in someone’s story.'],
  ['upload/infra/plantation.webp',     'Environment', 'Go Green Initiative',       'One tree today, a better tomorrow.'],
];

$placedStudents = ['Ritika Aggarwal', 'Abhishek Pandey', 'Mohd. Ayaan', 'Lucky', 'Jiya', 'Bhagat Singh'];

$placeStats = [
  ['900+', 'Placement offers'],
  ['100+', 'Companies visited'],
  ['54.75 LPA', 'Highest national package'],
  ['12 LPA', 'Average placement package'],
];

$verticals = [
  ['upload/infra/practice.webp',      'Training & Placements'],
  ['upload/infra/integration.webp',   'Work Integrated Programs'],
  ['upload/infra/industrial.webp',    'Industry Collaborations'],
  ['upload/infra/outstanding.webp',   'Centers of Excellence'],
  ['upload/infra/users.webp',         'Executive Development Programs'],
  ['upload/infra/community_1.webp',   'Industry Visits'],
  ['upload/infra/building_1.webp',    'Industry Advisory Board'],
  ['upload/infra/creative-team.webp', 'Career Competencies'],
  ['upload/infra/document.webp',      'Skill Development'],
];

// Recruiter logos live at upload/company/c (N).webp — keys match those file numbers.
$companies = [
  1 => 'Apollo Hospitals', 2 => 'Fortis Healthcare', 3 => 'Max Healthcare', 4 => 'Medanta', 5 => 'Cipla',
  6 => 'Sun Pharma', 7 => 'Ranbaxy', 8 => 'Mankind Pharma', 9 => "Dr. Reddy's Laboratories", 10 => 'Lupin Pharmaceuticals',
  11 => 'Cadila Healthcare', 12 => 'Torrent Pharmaceuticals', 13 => 'Glenmark Pharmaceuticals', 14 => 'Biocon', 15 => 'AstraZeneca',
  16 => 'GlaxoSmithKline', 17 => 'Pfizer', 18 => 'Novartis', 19 => 'Tata Consultancy Services', 20 => 'Infosys',
  21 => 'Wipro', 22 => 'HCL Technologies', 23 => 'Tech Mahindra', 24 => 'Accenture', 25 => 'Cognizant',
  26 => 'Capgemini', 27 => 'IBM', 28 => 'Deloitte', 29 => 'KPMG', 30 => 'L&T Infotech',
  31 => 'Taj Hotels', 32 => 'Oberoi Hotels & Resorts', 33 => 'JW Marriott', 34 => 'Radisson Blu', 35 => 'Hyatt Regency',
  36 => 'ITC Hotels', 37 => 'The Leela Palaces', 38 => 'Patanjali', 39 => 'Nestle',
];

$leaders = [
  ['upload/infra/leaderships-1.webp', 'Mr. Joginder Singh Arora',   'Chairman',      'Empowerment through education leads to limitless possibilities'],
  ['upload/infra/leaderships-2.webp', 'Mrs. Rajendra Kaur Arora',   'Vice Chairman', 'Leadership is not about being in charge. It is about taking care of those in your charge.'],
  ['upload/infra/leaderships-3.webp', 'Mr. Bhupinder Singh Arora',  'CEO',           'Empowering youth today shapes a brighter tomorrow for all'],
  ['upload/infra/leaderships-4.webp', 'Mrs. Vineet Arora',          'COO',           'Empowering students today shapes visionary leaders for tomorrow.'],
  ['upload/infra/leaderships-5.webp', 'Mr. Saithjeet Singh Arora',  'CSO',           'Empowering minds today to build a brighter tomorrow.'],
  ['upload/infra/lalit.jpg',          'Dr. Mohit Gupta',            'Registrar',     'Empowering students today shapes responsible leaders for tomorrow'],
];

$ringImgs = [
  'upload/infra/grad-cerem.webp', 'upload/infra/gnc.webp', 'upload/infra/sports.webp', 'upload/infra/nursing.webp',
  'upload/infra/campus-banner.webp', 'upload/infra/pharmacy-image.webp', 'upload/infra/agri-image.webp',
  'upload/infra/convocation.webp', 'upload/infra/bca.webp', 'upload/infra/dandiya-nights.webp',
];

// Latest blogs pulled from `blog.php` (data only — it prints nothing when included).
require_once __DIR__ . '/blog.php';
$blogs = [];
foreach (array_slice($posts, 0, 5) as $p) {
  $ts = !empty($p['date']) ? strtotime($p['date']) : false;
  $blogs[] = [
    'title' => $p['title'] ?? '',
    'date'  => $ts ? date('d F Y', $ts) : ($p['date'] ?? ''),
    'image' => $p['image'] ?? '',
    'link'  => $p['url'] ?? '',
  ];
}

$e = fn($s) => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
$pad = fn($n) => str_pad($n, 2, '0', STR_PAD_LEFT);
?>

<body class="h3d-body">
  <!-- Preloader (only shown when JS is on — see the inline script in <head>) -->
  <div class="h3d-loader" aria-hidden="true">
    <div class="h3d-loader__top">
      <img src="images/logo.webp" alt="" width="150" height="60">
      <span>Dehradun · Est. 2009</span>
    </div>
    <div class="h3d-loader__num">0</div>
    <div class="h3d-loader__bar"><i></i></div>
  </div>
  <div class="h3d-cursor" aria-hidden="true"><span></span></div>

  <main class="h3d">
    <?php require "common/header.php"; ?>

    <!-- ============ 1. HERO — scattered frames assemble, then zoom-through ============ -->
    <section class="h3d-hero" id="h3dHero">
      <div class="h3d-hero__stage">
        <div class="h3d-hero__scene" aria-hidden="true">
          <div class="h3d-hero__grid">
            <?php foreach ($heroTiles as $i => $src): ?>
              <div class="h3d-tile"><div class="h3d-tile__in"><img src="<?= $src ?>" alt="" width="480" height="360" <?= $i === 7 ? 'fetchpriority="high"' : '' ?> decoding="async"></div></div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="h3d-hero__veil" aria-hidden="true"></div>

        <div class="h3d-hero__head">
          <div>
            <h1>
              <span class="h3d-hero__kicker">Guru Nanak College · Best College in Dehradun, Uttarakhand</span>
              <span class="h3d-hero__big" data-hero-title>Where ambition <em>takes shape</em></span>
            </h1>
            <p class="h3d-hero__sub">NAAC-accredited · Nursing · Pharmacy · Paramedical · Sciences · Management</p>
          </div>
        </div>

        <div class="h3d-hero__full">
          <img src="upload/infra/campus-banner.webp" alt="Guru Nanak College students on campus in Dehradun" width="1920" height="980" decoding="async">
          <div class="h3d-hero__story">
            <h2 class="h3d-title"><span class="h3d-reveal" style="display:block">Since 2009,</span><span class="h3d-reveal" style="display:block">thousands began <em>here.</em></span></h2>
            <div class="h3d-reveal">
              <p>From the serene Doon valley, 900+ GNC professionals now work across the globe — in hospitals, labs, farms, boardrooms and kitchens. Admissions for 2026–27 are open.</p>
              <a class="h3d-btn h3d-btn--orange" data-magnetic href="https://gnc.edu.in/admissions">Apply Now <i>→</i></a>
              <a class="h3d-btn h3d-btn--ghost" data-magnetic href="#programs">Explore programs</a>
            </div>
          </div>
        </div>

        <div class="h3d-hero__hint" aria-hidden="true">Scroll to explore<span></span></div>
        <div class="h3d-hero__bar" aria-hidden="true"></div>
      </div>
    </section>

    <!-- ============ 2. MANIFESTO — slides over the hero like a curtain ============ -->
    <section class="h3d-mani" id="about-gnc">
      <div class="h3d-wrap">
        <div class="h3d-mani__stage" id="h3dMani">
          <div class="h3d-float h3d-float--1" data-from="-1,-1"><img src="upload/infra/nursing-1.webp" alt="Nursing students at Guru Nanak College" width="300" height="400" loading="lazy"></div>
          <div class="h3d-float h3d-float--2" data-from="1,-1"><img src="upload/infra/pharmacy-image.webp" alt="Pharmacy lab session" width="400" height="300" loading="lazy"></div>
          <div class="h3d-float h3d-float--3" data-from="-1,1"><img src="upload/infra/agri-image.webp" alt="Agriculture field training" width="400" height="300" loading="lazy"></div>
          <div class="h3d-float h3d-float--4" data-from="1,1"><img src="upload/infra/student-1.webp" alt="Guru Nanak College student" width="300" height="400" loading="lazy"></div>

          <div class="h3d-mani__text">
            <span class="h3d-eyebrow h3d-eyebrow--c">About Guru Nanak College</span>
            <p class="h3d-mani__statement" data-words>Rooted in the serene Doon valley since 2009, we shape the next generation of <em>pharmacists, nurses and paramedics</em> — and the scientists, technologists and leaders who stand beside them.</p>
          </div>
        </div>

        <div class="h3d-about">
          <div>
            <span class="h3d-eyebrow">Our story</span>
            <h2 class="h3d-title" data-split>Guru Nanak College, <em>Dehradun</em></h2>
            <p class="h3d-about__sub">Best College in Uttarakhand</p>
            <p class="h3d-lead">Guru Nanak College, situated in the serene and academically vibrant city of Dehradun, has established itself as a prestigious center of higher education since its inception under the aegis of NIMS, Dehradun in 2009. Renowned for its specialization in pharmacy education and paramedical studies, the college has rapidly emerged as a top Pharmaceutical and Paramedical College in the region.</p>
            <p class="h3d-lead">The ethos is deeply rooted in fostering the next generation of pharmaceutical professionals, paramedics, and nurses — instilling values of innovation, ethical practice, and academic excellence.</p>
            <h3 class="visually-hidden">Approvals, Accreditation &amp; Memberships</h3>
            <ul class="h3d-approvals">
              <?php foreach ($approvals as $a): ?><li><?= $e($a) ?></li><?php endforeach; ?>
            </ul>
          </div>
          <div class="h3d-orbit" id="h3dOrbit" aria-label="Approvals and accreditations">
            <div class="h3d-orbit__path" aria-hidden="true"></div>
            <?php foreach ($accreditLogos as $i => [$src, $alt]): ?>
              <?php if ($alt === 'Guru Nanak College') continue; ?>
              <div class="h3d-orbit__item"><img src="<?= $src ?>" alt="<?= $e($alt) ?>" width="80" height="80" loading="lazy"></div>
            <?php endforeach; ?>
            <div class="h3d-orbit__core"><img src="images/logo.webp" alt="Guru Nanak College logo" width="200" height="80"></div>
          </div>
        </div>
      </div>
    </section>

    <!-- ============ 3. STATS ============ -->
    <section class="h3d-stats">
      <div class="h3d-wrap">
        <span class="h3d-eyebrow">By the numbers</span>
        <h2 class="h3d-title" data-split style="margin-top:14px">An illustrious legacy we continue to <em>shape</em></h2>
        <div class="h3d-stats__grid">
          <?php foreach ($stats as [$n, $suffix, $label, $desc, $dark]): ?>
            <div class="h3d-stat<?= $dark ? ' h3d-stat--dark' : '' ?>" data-flip>
              <div class="h3d-stat__num"><span data-count="<?= $n ?>"><?= $n ?></span><?php if ($suffix): ?><sup><?= $suffix ?></sup><?php endif; ?></div>
              <div class="h3d-stat__label"><?= $label ?></div>
              <div class="h3d-stat__desc"><?= $desc ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <div class="h3d-marquee" aria-hidden="true">
      <div class="h3d-marquee__skew">
        <?php $words = 'Nursing <i>·</i> Pharmacy <i>·</i> Paramedical <i>·</i> Agriculture <i>·</i> Life Sciences <i>·</i> Computer Science <i>·</i> Management <i>·</i> Hotel Management <i>·</i>'; ?>
        <div class="h3d-marquee__row" data-dir="-1"><span><?= $words ?></span><span><?= $words ?></span></div>
        <div class="h3d-marquee__row h3d-marquee__row--2" data-dir="1"><span><?= $words ?></span><span><?= $words ?></span></div>
      </div>
    </div>

    <!-- ============ 4. PROGRAMS — split layout + vertical 3D wheel ============ -->
    <section class="h3d-prog h3d-dark" id="programs">
      <div class="h3d-prog__stage">
        <div class="h3d-wrap h3d-prog__grid">
          <div class="h3d-prog__left">
            <span class="h3d-eyebrow">Programs</span>
            <h2 class="h3d-title">Nine schools. One place to <em>begin.</em></h2>

            <div class="h3d-prog__info">
              <?php foreach ($programs as $i => $p): ?>
                <article class="h3d-prog__item<?= $i === 0 ? ' is-active' : '' ?>">
                  <div class="h3d-prog__num"><?= $pad($i + 1) ?></div>
                  <h3><?= $p['title'] ?></h3>
                  <p><?= $e($p['text']) ?></p>
                  <ul class="h3d-pills">
                    <?php foreach ($p['links'] as [$href, $name]): ?>
                      <li><a href="<?= $href ?>"><?= $e($name) ?></a></li>
                    <?php endforeach; ?>
                  </ul>
                </article>
              <?php endforeach; ?>
            </div>

            <div class="h3d-prog__nav" aria-label="Schools">
              <?php foreach ($programs as $i => $p): ?>
                <button type="button" class="<?= $i === 0 ? 'is-active' : '' ?>" data-go="<?= $i ?>" aria-label="<?= $e(html_entity_decode($p['title'])) ?>"><span></span></button>
              <?php endforeach; ?>
              <em><b id="h3dProgIdx">01</b> / <?= $pad(count($programs)) ?></em>
            </div>
          </div>

          <div class="h3d-wheel-view" aria-hidden="true">
            <div class="h3d-wheel" id="h3dWheel">
              <?php foreach ($programs as $i => $p): ?>
                <div class="h3d-wheel__panel" data-go="<?= $i ?>">
                  <img src="<?= $p['img'] ?>" alt="" width="640" height="480" loading="lazy" decoding="async">
                  <span><?= $p['title'] ?></span>
                  <div class="h3d-wheel__shade"></div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ============ 5. CAMPUS — page-turning book ============ -->
    <section class="h3d-book-sec" id="h3dBookSec">
      <div class="h3d-book-sec__stage">
        <div class="h3d-book" id="h3dBook">
          <div class="h3d-book__static h3d-book__static--l">
            <span class="h3d-eyebrow">Modern campus</span>
            <h2 class="h3d-title">Facilities &amp; <em>convenient</em> transport</h2>
            <p class="h3d-lead">Turn the pages — six places you will call yours.</p>
          </div>
          <div class="h3d-book__static h3d-book__static--r">
            <div>
              <p class="h3d-serif">Come see it<br>for yourself.</p>
              <a class="h3d-btn h3d-btn--orange" data-magnetic href="https://gnc.edu.in/facilities">All facilities <i>→</i></a>
            </div>
          </div>
          <?php foreach ($campus as $i => [$img, $title, $text]): ?>
            <div class="h3d-page">
              <div class="h3d-page__face h3d-page__front">
                <img src="<?= $img ?>" alt="<?= $e($title) ?> at Guru Nanak College" width="700" height="560" loading="lazy" decoding="async">
                <h3><?= $e($title) ?></h3>
              </div>
              <div class="h3d-page__face h3d-page__back">
                <b><?= $pad($i + 1) ?></b>
                <h3><?= $e($title) ?></h3>
                <p><?= $e($text) ?></p>
              </div>
              <div class="h3d-page__shade"></div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="h3d-book-list">
          <?php foreach ($campus as [$img, $title, $text]): ?>
            <div><img src="<?= $img ?>" alt="" width="400" height="300" loading="lazy"><h3><?= $e($title) ?></h3><p><?= $e($text) ?></p></div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ============ 6. WHY — rotating prism ============ -->
    <section class="h3d-why" id="why-choose">
      <div class="h3d-wrap h3d-why__grid">
        <div class="h3d-why__sticky">
          <div class="h3d-prism-wrap">
            <div class="h3d-prism" id="h3dPrism">
              <?php foreach ($why as $i => [, , $img]): ?>
                <div class="h3d-prism__face" style="--i:<?= $i ?>"><img src="<?= $img ?>" alt="" width="700" height="500" loading="lazy"></div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
        <div>
          <div class="h3d-why__intro">
            <span class="h3d-eyebrow">Why GNC</span>
            <h2 class="h3d-title" data-split>Why should you choose <em>Guru Nanak College?</em></h2>
          </div>
          <?php foreach ($why as $i => [$title, $text, $img]): ?>
            <div class="h3d-why__item<?= $i === 0 ? ' is-active' : '' ?>">
              <span><?= $pad($i + 1) ?></span>
              <h3><?= $e($title) ?></h3>
              <p><?= $e($text) ?></p>
              <img src="<?= $img ?>" alt="<?= $e($title) ?>" width="700" height="440" loading="lazy">
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ============ 7. PLACEMENTS — fanned deck ============ -->
    <section class="h3d-place h3d-dark" id="h3dPlace">
      <div class="h3d-place__stage">
        <div class="h3d-place__head">
          <span class="h3d-eyebrow h3d-eyebrow--c">Placements overview</span>
          <h2 class="h3d-title">The world’s leading companies <em>hire our talent</em></h2>
        </div>
        <div class="h3d-deck">
          <?php foreach ($placedStudents as $i => $name): ?>
            <div class="h3d-deck__card"><img src="upload/infra/placement-<?= $i + 1 ?>.webp" alt="<?= $e($name) ?> — placed student, Guru Nanak College" width="270" height="350" loading="lazy"></div>
          <?php endforeach; ?>
        </div>
        <div class="h3d-place__cta">
          <div class="h3d-place__stats">
            <?php foreach ($placeStats as [$num, $label]): ?>
              <div><b><?= $num ?></b><span><?= $label ?></span></div>
            <?php endforeach; ?>
          </div>
          <a class="h3d-btn h3d-btn--orange" data-magnetic href="https://application.gnc.edu.in/">Apply Now <i>→</i></a>
          <a class="h3d-btn h3d-btn--ghost" data-magnetic href="placement-overview">View placements <i>→</i></a>
        </div>
      </div>
    </section>

    <!-- ============ 7b. PLACEMENT RECORD — verticals + 3D recruiter wall ============ -->
    <section class="h3d-recruit">
      <div class="h3d-wrap">
        <div class="h3d-recruit__head">
          <div>
            <span class="h3d-eyebrow">Placement verticals</span>
            <h2 class="h3d-title" data-split>Bridging the gap by aligning with the <em>industry</em></h2>
          </div>
          <p class="h3d-lead">From the first training session to the final offer letter, nine dedicated verticals prepare every GNC student for the workplace.</p>
        </div>
        <div class="h3d-verticals">
          <?php foreach ($verticals as $i => [$icon, $label]): ?>
            <div class="h3d-vert" data-vert>
              <span class="h3d-vert__num"><?= $pad($i + 1) ?></span>
              <img src="<?= $icon ?>" alt="" width="50" height="50" loading="lazy">
              <h3><?= $e($label) ?></h3>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="h3d-logos">
        <div class="h3d-wrap h3d-logos__head">
          <span class="h3d-eyebrow">Industry collaboration</span>
          <h2 class="h3d-title" data-split>Driving innovation through strategic <em>partnerships</em></h2>
        </div>
        <div class="h3d-logos__stage">
          <div class="h3d-logos__plane" id="h3dLogos">
            <?php foreach (array_chunk($companies, 13, true) as $r => $row): ?>
              <div class="h3d-logos__row" data-dir="<?= $r % 2 ? 1 : -1 ?>">
                <?php for ($copy = 0; $copy < 2; $copy++): ?>
                  <?php foreach ($row as $n => $name): ?>
                    <div class="h3d-logo"<?= $copy ? ' aria-hidden="true"' : '' ?>><img src="upload/company/c (<?= $n ?>).webp" alt="<?= $copy ? '' : $e($name) . ' logo' ?>" width="230" height="106" loading="lazy"></div>
                  <?php endforeach; ?>
                <?php endfor; ?>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>

    <!-- ============ 7c. LEADERSHIP — cards fly in, tilt under the cursor ============ -->
    <section class="h3d-lead-sec h3d-dark" id="intellectual-assets">
      <div class="h3d-wrap">
        <div class="h3d-lead-sec__head">
          <div>
            <span class="h3d-eyebrow">Our intellectual assets</span>
            <h2 class="h3d-title" data-split>Guided by <em>visionaries</em></h2>
          </div>
          <p class="h3d-lead">Guru Nanak College, Dehradun, prides itself on a team of experienced and qualified leadership members from diverse backgrounds — leaders in their fields who inspire students with academic excellence, high moral values and a commitment to holistic development.</p>
        </div>
        <div class="h3d-leaders">
          <?php foreach ($leaders as $i => [$img, $name, $role, $quote]): ?>
            <article class="h3d-leader" data-leader="<?= $i ?>" data-cursor="Read">
              <div class="h3d-leader__card">
                <img src="<?= $img ?>" alt="<?= $e($name) ?>, <?= $e($role) ?> of Guru Nanak College" width="420" height="500" loading="lazy" decoding="async">
                <div class="h3d-leader__glare"></div>
                <div class="h3d-leader__txt">
                  <small><?= $e($role) ?></small>
                  <h3><?= $e($name) ?></h3>
                  <p>“<?= $e($quote) ?>”</p>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
        <div style="text-align:center;margin-top:44px"><a class="h3d-btn h3d-btn--ghost" data-magnetic href="leadership">Meet our leadership <i>→</i></a></div>
      </div>
    </section>

    <!-- ============ 8. LIFE — cards standing on a table lie down ============ -->
    <section class="h3d-life">
      <div class="h3d-wrap">
        <div class="h3d-life__head">
          <span class="h3d-eyebrow h3d-eyebrow--c">Life at GNC</span>
          <h2 class="h3d-title" data-split>Immerse yourself in a truly <em>global</em> learning community</h2>
        </div>
        <div class="h3d-table">
          <div class="h3d-table__plane" id="h3dTable">
            <?php foreach ($life as [$size, $img, $kicker, $title, $text]): ?>
              <div class="h3d-tile2 h3d-tile2--<?= $size ?>" data-cursor="View">
                <img src="<?= $img ?>" alt="<?= $e($kicker) ?>" width="900" height="600" loading="lazy" decoding="async">
                <div class="h3d-tile2__txt">
                  <small><?= $e($kicker) ?></small>
                  <h3><?= $e($title) ?></h3>
                  <p><?= $e($text) ?></p>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>

    <!-- ============ 9. EVENTS — concave panorama ============ -->
    <section class="h3d-pano h3d-dark" id="h3dPano" aria-label="Events showcase">
      <div class="h3d-pano__stage">
        <div class="h3d-pano__head">
          <div>
            <span class="h3d-eyebrow">Happening on campus</span>
            <h2 class="h3d-title">Moments that <em>matter</em></h2>
          </div>
        </div>
        <div class="h3d-pano__track">
          <?php foreach ($events as [$img, $kicker, $title, $text]): ?>
            <article class="h3d-pano__card" data-cursor="Drag">
              <img src="<?= $img ?>" alt="<?= strip_tags($title) ?>" width="1000" height="600" loading="lazy" decoding="async">
              <div class="h3d-pano__txt">
                <small><?= $kicker ?></small>
                <h3><?= $title ?></h3>
                <p><?= $e($text) ?></p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ============ 10. BLOGS ============ -->
    <section class="h3d-blog">
      <div class="h3d-wrap">
        <div class="h3d-blog__head">
          <div>
            <span class="h3d-eyebrow">Journal</span>
            <h2 class="h3d-title" data-split>Latest <em>blogs</em></h2>
          </div>
          <a class="h3d-btn" data-magnetic href="blog">All articles <i>→</i></a>
        </div>
        <div class="h3d-blog__grid">
          <?php foreach ($blogs as $i => $b): ?>
            <a class="h3d-post<?= $i === 0 ? ' h3d-post--feature' : '' ?>" href="<?= $e($b['link']) ?>" data-tilt data-cursor="Read">
              <div class="h3d-post__img"><img src="<?= $e($b['image']) ?>" alt="<?= $e($b['title']) ?>" width="640" height="400" loading="lazy" decoding="async" data-parallax></div>
              <div class="h3d-post__txt">
                <small><?= $e($b['date']) ?></small>
                <h3><?= $e($b['title']) ?></h3>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <?php require "research-sample.php"; ?>
    <?php require "testimoni-2.php"; ?>
    <?php require "application-process.php"; ?>

    <!-- ============ 11. FINAL CTA — orbiting ring ============ -->
    <section class="h3d-final h3d-dark" id="h3dFinal">
      <div class="h3d-final__stage">
        <div class="h3d-ring" id="h3dRing" aria-hidden="true">
          <?php foreach ($ringImgs as $i => $src): ?>
            <div class="h3d-ring__item" data-i="<?= $i ?>"><img src="<?= $src ?>" alt="" width="300" height="225" loading="lazy"></div>
          <?php endforeach; ?>
        </div>
        <div class="h3d-final__copy">
          <span class="h3d-eyebrow h3d-eyebrow--c">Admissions 2026–27</span>
          <h2 class="h3d-title" data-split style="margin-top:18px">Your story<br>starts <em>here.</em></h2>
          <p>Talk to our admission team today, or apply online in minutes.</p>
          <a class="h3d-btn h3d-btn--orange" data-magnetic href="https://gnc.edu.in/admissions">Apply Now <i>→</i></a>
          <a class="h3d-btn h3d-btn--ghost" data-magnetic href="tel:7300900900">Call 7300900900</a>
        </div>
      </div>
    </section>

    <?php require "common/footer.php"; ?>
  </main>

  <script>setTimeout(function () { document.documentElement.classList.add('h3d-loaded'); }, 6000);</script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollTrigger.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/SplitText.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.13/dist/lenis.min.js"></script>
  <script src="js/home-3d.js?v=3"></script>
</body>

</html>

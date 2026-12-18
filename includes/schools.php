<?php
/**
 * Per-school configuration.
 * The only things that differ between the 9 landing pages live here.
 * Key = page file name (without .php).
 */
return [
  'agriculture' => [
    'gtm'       => 'GTM-KGJTL3SJ', // Google Tag Manager container, carried over from the old agriculture page
    'canonical' => 'https://gnc.edu.in/agriculture',
    'name'   => 'School of Agriculture Science',
    'short'  => 'Agriculture',
    'banner' => 'banner-7.webp',
    'hero'   => 'hero/Agriculture-Science.webp',
    'hero_pos' => '55% 60%', // focal point kept in view when the banner is cropped
    'programs_title' => 'Our Agriculture Courses',
    'courses' => [
      ['B.Sc Agriculture', '4 Years', '₹55,000/- year (Included Power Degree Fee)', 'B.Sc Agriculture is a four-year undergraduate course focusing on crop science, soil management, and sustainable farming, training students in modern agricultural practices, agribusiness, and rural development techniques.', 'B.Sc Agri'],
      ['B.Sc. Forestry', '4 Years', '₹55,000 /- year (Included Power Degree Fee)', 'B.Sc Forestry is a four-year undergraduate course centered on forest conservation, biodiversity management, and environmental sustainability, preparing students for careers in forestry services, research, and natural resource management.', 'B.Sc Forestry'],
      ['M.Sc Agriculture', '2 Years', '₹55,000/ (+20,000 optional for Power Degree) year', 'M.Sc Agriculture is a two-year postgraduate course emphasizing advanced agricultural research, crop improvement, and agronomy, training students in sustainable farming practices, soil science, and agri-based innovation strategies.', 'M.Sc Agri'],
    ],
  ],
  'business' => [
    'gtm'       => 'GTM-KGJTL3SJ', // Google Tag Manager container, carried over from the old business page
    'canonical' => 'https://gnc.edu.in/business',
    'name'   => 'School of Business',
    'short'  => 'Business',
    'banner' => 'banner-6.webp',
    'hero'   => 'hero/Business-Management.webp',
    'hero_pos' => '56% 30%', // focal point kept in view when the banner is cropped
    'programs_title' => 'Our Business School Courses',
    'courses' => [
      ['Bachelor of Business Administration (BBA)', '3 Years', '₹45,000 /- year (Included Power Degree Fee)', 'BBA is a three-year undergraduate course designed to build managerial, marketing, and entrepreneurial skills, offering students a strong foundation in business operations, leadership, and corporate decision-making strategies.'],
    ],
  ],
  'computerscience' => [
    'gtm'       => 'GTM-KGJTL3SJ', // Google Tag Manager container, carried over from the old computerscience page
    'canonical' => 'https://gnc.edu.in/computerscience',
    'name'   => 'School of Computer Science',
    'short'  => 'Computer Science',
    'banner' => 'banner-2.webp',
    'hero'   => 'hero/Computer-Sciences.webp',
    'hero_pos' => '52% 30%', // focal point kept in view when the banner is cropped
    'programs_title' => 'Our Computer Science Courses',
    'courses' => [
      ['Bachelor of Computer Application (BCA)', '3 Years', '₹45,000 /- year (Included Power Degree Fee)', 'BCA is a three-year undergraduate course emphasizing computer programming, web development, and database management, preparing students for IT careers in software development, system analysis, and emerging digital technologies.'],
      ['B.Tech Computer Science', '4 Years', '₹85,000 /- year (Included Power Degree Fee)', 'B.Tech in Computer Science is a four-year undergraduate program focused on computer science fundamentals, software engineering, artificial intelligence, data structures, cloud computing, cybersecurity, and emerging technologies.', 'B.Tech CSE'],
    ],
  ],
  'healthscience' => [
    'gtm'       => 'GTM-KGJTL3SJ', // Google Tag Manager container, carried over from the old healthscience page
    'canonical' => 'https://gnc.edu.in/healthscience',
    'name'   => 'School of Health Science',
    'short'  => 'Health Science',
    'banner' => 'banner-5.webp',
    'hero'   => 'hero/Health-Science.webp',
    'hero_pos' => '68% 50%', // focal point kept in view when the banner is cropped
    'programs_title' => 'Our Health Science Courses',
    'courses' => [
      ['Master of Public Health (MPH)', '2 Years', '₹70,000/ (+20,000 optional for Power Degree) year', 'MPH is a two-year postgraduate course focusing on public health policy, epidemiology, and disease prevention, training students to address global health challenges through research, healthcare planning, and community engagement.'],
      ['Master of Hospital Administration (MHA)', '2 Years', '₹70,000/ (+20,000 optional for Power Degree) year', 'MHA is a two-year postgraduate course designed to develop managerial and administrative skills in healthcare operations, preparing students to lead hospitals, clinics, and health organizations with efficiency and professionalism.'],
    ],
  ],
  'life&alliedscience' => [
    'gtm'       => 'GTM-KGJTL3SJ', // Google Tag Manager container, carried over from the old life&alliedscience page
    'canonical' => 'https://gnc.edu.in/lifeandalliedscience',
    'name'   => 'School of Life & Allied Science',
    'short'  => 'Life & Allied Sciences',
    'banner' => 'banner-8.webp',
    'hero'   => 'hero/Life-&-Allied-Science.webp',
    'hero_pos' => '68% 50%', // focal point kept in view when the banner is cropped
    'programs_title' => 'Our Life & Allied Sciences Courses',
    'courses' => [
      ['B.Sc Microbiology', '3 Years', '₹50,000 / year (Included Power Degree Fee)', 'B.Sc Microbiology is a three-year undergraduate course focusing on microorganisms, training students in lab techniques to study bacteria, viruses, and fungi essential for research, healthcare, and biotechnology industries.', 'B.Sc Micro'],
      ['B.Sc Biotechnology', '3 Years', '₹50,000 / year (Included Power Degree Fee)', 'B.Sc Biotechnology is a three-year undergraduate course blending biology and technology to train students in genetic engineering, molecular biology, and bioprocessing for applications in medicine, agriculture, and research.', 'B.Sc Biotech'],
      ['Bachelor of Science in Food Technology', '3 Years', '₹50,000 / year (Included Power Degree Fee)', 'B.Sc Food Technology is a three-year undergraduate course focusing on food production, preservation, and safety, training students to develop nutritious, high-quality food products using scientific and technological methods.', 'B.Sc Food Tech'],
    ],
  ],
  'ManagementStudies' => [
    'gtm'       => 'GTM-KGJTL3SJ', // Google Tag Manager container, carried over from the old ManagementStudies page
    'canonical' => 'https://gnc.edu.in/managementstudies',
    'file'      => 'managementstudies', // page file is lowercase in the GNC-website repo
    'name'   => 'School of Hotel Management',
    'short'  => 'Hotel Management',
    'banner' => 'banner-9.webp',
    'hero'   => 'hero/Hotel-Management.webp',
    'hero_pos' => '52% 30%', // focal point kept in view when the banner is cropped
    'programs_title' => 'Our Hotel Management Courses',
    'courses' => [
      ['Diploma in Hotel Management (DHM)', '1 Year', '₹45,000/year (Included Power Degree Fee)', 'DHM is a diploma course focusing on hospitality operations, food production, and customer service, training students for careers in hotels, restaurants, tourism, and event management industries worldwide.'],
    ],
  ],
  'nursing-college' => [
    'gtm'       => 'GTM-KGJTL3SJ', // Google Tag Manager container, carried over from the old nursing-college page
    'canonical' => 'https://gnc.edu.in/nursing-college',
    'name'   => 'School of Nursing',
    'short'  => 'Nursing',
    'banner' => 'banner-3.webp',
    'hero'   => 'hero/Nursing.webp',
    'hero_pos' => '56% 30%', // focal point kept in view when the banner is cropped
    'programs_title' => 'Our Nursing Courses',
    'courses' => [
      ['Bachelor of Science in Nursing (B.Sc Nursing)', '4 Years', '₹2,50,000 /- year (Included Power Degree Fee)', 'B.Sc Nursing is a four-year undergraduate course preparing students for professional nursing careers through training in patient care, clinical practice, and healthcare management across hospitals and community health settings.'],
      ['General Nursing and Midwifery (GNM)', '3 Years', '₹1,25,000 /- year (Included Power Degree Fee)', 'GNM is a three-year diploma course designed to train students in general nursing, maternity care, and patient assistance, developing essential clinical and interpersonal skills for healthcare and community service roles.'],
      ['Post Basic B.Sc. Nursing', '2 Years', '₹1,00,000 /- year (Included Power Degree Fee)', 'Post Basic B.Sc Nursing is a two-year undergraduate program aimed at registered nurses, enhancing their clinical expertise, leadership, and critical thinking skills for advanced roles in patient care and hospital management.', 'P.B. B.Sc'],
    ],
  ],
  'paramedical-college' => [
    'gtm'       => 'GTM-KGJTL3SJ', // Google Tag Manager container, carried over from the old paramedical-college page
    'canonical' => 'https://gnc.edu.in/paramedical-college',
    'name'   => 'School of Paramedical',
    'short'  => 'Paramedical Science',
    'banner' => 'banner-1.webp',
    'hero'   => 'hero/Paramedical Programs-01.webp',
    'hero_pos' => '70% 40%', // focal point kept in view when the banner is cropped
    'programs_title' => 'Our Paramedical Science Courses',
    'courses' => [
      ['Bachelor of Medical Laboratory Technology (BMLT)', '3+1 Years', '₹65,000 /- (Included Power Degree Fee)', 'BMLT is a four-year undergraduate course training students to become skilled lab technologists proficient in conducting diagnostic tests, analyzing samples, and supporting accurate disease detection and treatment.'],
      ['Bachelor of Medical Radio Diagnosis And Imaging Technology (BMRIT)', '3+0.5 Years', '₹65,000 /- (Included Power Degree Fee)', 'BMRIT is a four-year undergraduate course preparing students to operate imaging equipment, perform diagnostic procedures, and assist physicians in identifying and managing internal medical conditions effectively.'],
      ['Bachelor of Physiotherapy (BPT)', '4+0.5 Years', '₹65,000 /- (Included Power Degree Fee)', 'BPT is a four-year of academic study and a 6-month internship, training in physical rehabilitation, focusing on training students in physical therapy techniques to help patients recover from injuries, improve mobility, and manage pain through personalized rehabilitation.'],
    ],
  ],
  'pharmacy-college' => [
    'gtm'       => 'GTM-KGJTL3SJ', // Google Tag Manager container, carried over from the old pharmacy-college page
    'canonical' => 'https://gnc.edu.in/pharmacy-college',
    'name'   => 'School of Pharmacy',
    'short'  => 'Pharmacy',
    'banner' => 'banner-4.webp',
    'hero'   => 'hero/Pharmacy.webp',
    'hero_pos' => '48% 30%', // focal point kept in view when the banner is cropped
    'programs_title' => 'Our Pharmacy Courses',
    'courses' => [
      ['Bachelor of Pharmacy (B.Pharm)', '4 Years', '₹85,000 /- year (Included Power Degree Fee)', 'B.Pharm is a four-year undergraduate course focused on pharmaceutical sciences, drug formulation, and clinical pharmacy, training students to work in research, manufacturing, and healthcare sectors ensuring safe medicine use.'],
      ['Lateral Entry in Pharmacy (B.Pharm LE)', '3 Years', '₹85,000 /- year (Included Power Degree Fee)', 'B.Pharm Lateral Entry is a three-year undergraduate course for diploma holders, providing advanced training in pharmacology, medicinal chemistry, and industrial pharmacy to enhance career opportunities in pharmaceutical industries.'],
      ['Diploma in Pharmacy (D.Pharm)', '2 Years', '₹65,000 /- year (Included Power Degree Fee)', 'D.Pharm is a two-year diploma course introducing students to the fundamentals of pharmacy, including drug composition, dispensing, and healthcare ethics, preparing them for roles in retail, hospital, and clinical pharmacies.'],
    ],
  ],
];

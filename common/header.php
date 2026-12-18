<?php
/**
 * common/header.php
 * ---------------------------------------------------------------------------
 * Site header markup only. This file is required from inside each page's
 * <body>, so it must not open <html>, <head> or <body> - everything that
 * belongs in <head> now lives in common/head.php.
 */

// Safety net: if a page forgot to include the shared <head>, pull it in here
// so the stylesheets and schema still load.
require_once __DIR__ . '/head.php';

// Start buffering the page so common/footer.php can print a FAQPage block
// generated from the FAQ accordion that is actually on the page.
require_once __DIR__ . '/schema-faq.php';
gnc_faq_buffer_start();
?>
     <header class="gnc-header">
          <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KGJTL3SJ"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

    <div class="gnc-header-inner">
      <!-- Left Logo -->
      <a class="navbar-brand" href="./">
        <img src="assets/img/gnc-logo-header.webp" alt="Guru Nanak College logo" class="logo-default" width="525" height="254">
        <img src="images/logo.webp" alt="Guru Nanak College logo" class="logo-scrolled" width="auto" height="auto">
      </a>

      <!-- Right Two-Row Area -->
      <div class="gnc-header-right">
        <!-- Row 1: Utility Links + Quick Contacts + Social Icons -->
        <div class="top-bar">
          <ul class="top-links">
            <li><a href="https://student.gncdehradun.com/" target="_blank" rel="noopener noreferrer">Student ERP Login</a></li>
            <li><a href="https://staff.gncdehradun.com/AccSoft_GNC" target="_blank" rel="noopener noreferrer">Staff ERP Login</a></li>
            <li><a href="library">Library</a></li>
            <li><a href="careers">Careers</a></li>
            <li><a href="alumni">Alumni</a></li>
            <li><a href="contact">Contact Us</a></li>
            <li><a href="blog">Blog</a></li>
            <li><a href="bank-details">Account Details</a></li>
          </ul>

          <div class="gnc-utility-actions">
            <div class="gnc-quick-links">
              <a href="https://wa.me/917300900900?text=Hi GNC" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp" aria-hidden="true"></i><span>WhatsApp</span></a>
              <a href="tel:+917300900900" aria-label="Give a miss call"><i class="fa fa-phone" aria-hidden="true"></i><span>Call Us</span></a>
              <a href="https://maps.app.goo.gl/WWNhKqccPRahyEya9" target="_blank" rel="noopener noreferrer"><i class="fa fa-location-arrow" aria-hidden="true"></i><span>Campus Map</span></a>
            </div>
            <div class="social-icons">
              <a href="https://www.facebook.com/gncmh" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
              <a href="https://www.instagram.com/gncdehradun/" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
              <a href="https://www.linkedin.com/company/gncdehradun/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
              <a href="https://www.youtube.com/@gncdehradun" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
            </div>
          </div>
        </div>

        <!-- Row 2: Pill Navigation Bar + Helpline + Apply Now -->
        <div class="gnc-main-nav-row">
          <nav class="bottom-menu" aria-label="Main menu">
            <div class="menu-inner">
              <ul>
                <!-- ABOUT -->
                <li class="dropdown-mega dropdown-mega-3">
                  <a href="#">About</a>
                  <div class="dropdown">
                    <div class="gnc-mega-inner">
                      <div class="gnc-mega-intro">
                        <span class="gnc-mega-badge">GNC College</span>
                        <h3 class="gnc-mega-title">About Guru Nanak College</h3>
                        <p class="gnc-mega-desc">Best Educational Institution committed to academic excellence, innovation, and community values.</p>
                        <a href="about-us" class="gnc-mega-cta">Explore About GNC <i class="fa-solid fa-arrow-right"></i></a>
                      </div>
                      <div class="gnc-mega-cols gnc-mega-cols--3">
                        <div class="dropdown-column">
                          <h4>About Guru Nanak College</h4>
                          <ul>
                            <li><a href="about-us">The Guru Nanak College</a></li>
                            <li><a href="leadership">Leadership</a></li>
                            <li><a href="vision-mission">Vision &amp; Mission</a></li>
                            <li><a href="iai">Industry-Academia Interface</a></li>
                            <li><a href="approvals-accreditation-memberships">Approvals, Accreditation &amp; Memberships</a></li>
                          </ul>
                        </div>
                        <div class="dropdown-column">
                          <h4>Related Links</h4>
                          <ul>
                            <li><a href="admissions">Admissions</a></li>
                            <li><a href="scholarships">Scholarships</a></li>
                            <li><a href="campus-life">Campus Life</a></li>
                            <li><a href="contact">How to Reach Us?</a></li>
                          </ul>
                        </div>
                        <div class="dropdown-column">
                          <h4>Our Core Values</h4>
                          <div class="gnc-mega-highlights">
                            <div class="gnc-highlight-chip"><i class="fa-solid fa-handshake"></i><span>Human Dignity</span></div>
                            <div class="gnc-highlight-chip"><i class="fa-solid fa-heart"></i><span>Empathy</span></div>
                            <div class="gnc-highlight-chip"><i class="fa-solid fa-user"></i><span>Humility</span></div>
                            <div class="gnc-highlight-chip"><i class="fa-solid fa-hand-holding-heart"></i><span>Giving</span></div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </li>

                <!-- PROGRAMS -->
                <li class="programs-menu dropdown-mega dropdown-mega-wide">
                  <a href="#">Programs</a>
                  <div class="dropdown">
                    <div class="gnc-mega-inner">
                      <div class="gnc-mega-intro">
                        <span class="gnc-mega-badge">Find Your Path</span>
                        <h3 class="gnc-mega-title">Explore Programs</h3>
                        <p class="gnc-mega-desc">Browse study areas and find a program that fits your interests and career goals.</p>
                        <a href="academic-overview" class="gnc-mega-cta">Explore GNC Programs <i class="fa-solid fa-arrow-right"></i></a>
                      </div>
                      <div class="gnc-mega-cols">
                        <!-- Column 1 -->
                        <div class="dropdown-column">
                          <h4><a href="paramedical-college-in-dehradun-uttarakhand">Paramedical Programs</a></h4>
                          <ul>
                            <li><a href="best-bmrit-bachelor-in-medical-radio-imagingtechnology-college-in-dehradun">Bachelor of Medical Radio Diagnosis And Imaging Technology</a></li>
                            <li><a href="best-bmlt-college-in-dehradun">Bachelor of Medical Laboratory Technology</a></li>
                            <li><a href="best-bpt-college-in-dehradun-uttarakhand">Bachelor of Physiotherapy</a></li>
                            <li><a href="bpt-global">BPT (Global Track)</a></li>
                            <li><a href="best-bsc-optometry-college-in-dehradun">Bachelor of Optometry</a></li>
                            <li><a href="best-operation-theatre-technology-colleges-in-dehradun">Bachelor of Operation Theatre Technology</a></li>
                            <li><a href="masters-in-lab-technician">Master of Medical Laboratory Technology</a></li>
                            <li><a href="best-mpt-master-of-physiotherapy-college">Master of Physiotherapy</a></li>
                            <!-- <li><a href="best-diploma-in-dialysis-technology">Diploma in Dialysis Technology</a></li> -->
                          </ul>
                          <h4 class="mt-group"><a href="top-health-science-college-in-dehradun-uttarakhand">Health Science</a></h4>
                          <ul>
                            <li><a href="master-of-public-health">Master of Public Health</a></li>
                            <li><a href="master-of-hospital-administration">Master of Hospital Administration</a></li>
                          </ul>
                        </div>

                        <!-- Column 2 -->
                        <div class="dropdown-column">
                          <h4><a href="top-college-for-life-and-allied-sciences-in-dehradun-uttarakhand">Life &amp; Allied Science</a></h4>
                          <ul>
                            <li><a href="bsc-microbiology-colleges-in-dehradun-uttarakhand">B.Sc. Microbiology</a></li>
                            <li><a href="bsc-biotechnology">B.Sc. Biotechnology</a></li>
                            <li><a href="bsc-food-technology">B.Sc. Food Technology</a></li>
                            <li><a href="bsc-pcm-colleges-in-dehradun-uttarakhand">B.Sc. PCM</a></li>
                            <li><a href="bsc-cbz">B.Sc. CBZ</a></li>
                            <li><a href="bsc-geology-college-in-dehradun-uttarakhand">B.Sc. Geology</a></li>
                            <li><a href="msc-microbiology-colleges-in-dehradun">M.Sc. Microbiology</a></li>
                            <li><a href="msc-food-tech-colleges-in-dehradun-uttarakhand">M.Sc. Food Technology</a></li>
                            <li><a href="msc-chemistry-colleges-in-dehradun-uttarakhand">M.Sc. Chemistry</a></li>
                            <li><a href="msc-physics-college-in-dehradun-uttarakhand">M.Sc. Physics</a></li>
                            <li><a href="msc-botany-colleges-in-uttarakhand">M.Sc. Botany</a></li>
                            <li><a href="msc-zoology-colleges-in-dehradun-uttarakhand">M.Sc. Zoology</a></li>
                          </ul>
                        </div>

                        <!-- Column 3 -->
                        <div class="dropdown-column">
                          <h4><a href="pharmacy-college-in-dehradun-uttarakhand">Pharmacy Programs</a></h4>
                          <ul>
                            <li><a href="best-college-for-b-pharmacy-in-dehradun-uttarakhand">Bachelor of Pharmacy</a></li>
                            <li><a href="b-pharm-lateral-entry-colleges-in-dehradun-uttarakhand">Lateral Entry in B. Pharma</a></li>
                            <li><a href="best-college-for-d-pharm-in-dehradun-uttarakhand">Diploma in Pharmacy</a></li>
                          </ul>
                          <h4 class="mt-group"><a href="nursing-college-in-dehradun-uttarakhand">Nursing Program</a></h4>
                          <ul>
                            <li><a href="best-b-sc-nursing-colleges-in-dehradun">B.Sc. Nursing</a></li>
                            <li><a href="nursing-global">B.Sc. Nursing (Global Track)</a></li>
                            <li><a href="best-gnm-college-in-dehradun">GNM</a></li>
                            <li><a href="gnm-global">GNM (Global Track)</a></li>
                            <li><a href="post-basic-nursing">Post Basic B.Sc. Nursing</a></li>
                          </ul>
                          <h4 class="mt-group"><a href="best-hotel-management-college-in-dehradun">Hotel Management</a></h4>
                          <ul>
                            <li><a href="best-dhm-colleges-in-dehradun">Diploma in Hotel Management</a></li>
                          </ul>
                        </div>

                        <!-- Column 4 -->
                        <div class="dropdown-column">
                          <h4><a href="best-college-for-computer-science-in-dehradun">Computer Sciences</a></h4>
                          <ul>
                            <li><a href="best-college-for-btech-computer-science-in-dehradun-uttarakhand">B.Tech Computer Science</a></li>
                            <li><a href="best-college-for-bca-in-dehradun-uttarakhand">Bachelor of Computer Applications</a></li>
                          </ul>
                          <h4 class="mt-group"><a href="best-management-college-in-dehradun">Business School</a></h4>
                          <ul>
                            <li><a href="best-bba-college-in-dehradun">Bachelor of Business Administration</a></li>
                          </ul>
                          <h4 class="mt-group"><a href="best-bsc-agriculture-college-in-dehradun-uttarakhand">Agriculture Science</a></h4>
                          <ul>
                            <li><a href="agriculture-science">B.Sc. Agriculture</a></li>
                            <li><a href="best-bsc-forestry-colleges-in-dehradun">B.Sc. Forestry</a></li>
                            <li><a href="best-msc-agronomy-colleges-in-dehradun">M.Sc. Agronomy</a></li>
                            <li><a href="msc-horticulture">M.Sc. Horticulture</a></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                  </div>
                </li>

                <!-- ACADEMICS -->
                <li class="dropdown-mega dropdown-mega-2">
                  <a href="#">Academics</a>
                  <div class="dropdown">
                    <div class="gnc-mega-inner">
                      <div class="gnc-mega-intro">
                        <span class="gnc-mega-badge">Academic Brilliance</span>
                        <h3 class="gnc-mega-title">Academics</h3>
                        <p class="gnc-mega-desc">Building bright futures with quality education, modern laboratories, and dedicated mentorship.</p>
                        <a href="academic-overview" class="gnc-mega-cta">Academics Overview <i class="fa-solid fa-arrow-right"></i></a>
                      </div>
                      <div class="gnc-mega-cols gnc-mega-cols--2">
                        <div class="dropdown-column">
                          <h4>Academics</h4>
                          <ul>
                            <li><a href="academic-overview">Academics Overview</a></li>
                            <li><a href="college-and-department">Colleges &amp; Departments</a></li>
                            <li><a href="library">Libraries</a></li>
                            <li><a href="lab">Lab Infrastructure</a></li>
                            <li><a href="sport">Sports &amp; Adventure</a></li>
                            <li><a href="calendar">Academic Calendar</a></li>
                          </ul>
                        </div>
                        <div class="dropdown-column">
                          <h4>Academic Pillars</h4>
                          <div class="gnc-mega-highlights">
                            <div class="gnc-highlight-chip"><i class="fa-solid fa-graduation-cap"></i><span>Excellence</span></div>
                            <div class="gnc-highlight-chip"><i class="fa-solid fa-book-open"></i><span>Knowledge</span></div>
                            <div class="gnc-highlight-chip"><i class="fa-solid fa-chalkboard-teacher"></i><span>Guidance</span></div>
                            <div class="gnc-highlight-chip"><i class="fa-solid fa-lightbulb"></i><span>Innovation</span></div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </li>

                <!-- ADMISSIONS -->
                <li class="dropdown-mega dropdown-mega-3">
                  <a href="#">Admissions</a>
                  <div class="dropdown">
                    <div class="gnc-mega-inner">
                      <div class="gnc-mega-intro">
                        <span class="gnc-mega-badge">Join GNC Today</span>
                        <h3 class="gnc-mega-title">Admissions</h3>
                        <p class="gnc-mega-desc">Start your journey toward excellence with job-oriented programs and merit scholarships.</p>
                        <a href="admissions" class="gnc-mega-cta">Admission Overview <i class="fa-solid fa-arrow-right"></i></a>
                      </div>
                      <div class="gnc-mega-cols gnc-mega-cols--3">
                        <div class="dropdown-column">
                          <h4>Job Oriented Programs</h4>
                          <ul>
                            <li><a href="after-12">After 12th</a></li>
                            <li><a href="after-graduation">After Graduation</a></li>
                            <li><a href="admissions">Admission Overview</a></li>
                          </ul>
                        </div>
                        <div class="dropdown-column">
                          <h4>Admission</h4>
                          <ul>
                            <li><a href="iai">Industry-Academia Interface</a></li>
                            <li><a href="https://application.gnc.edu.in/">How to Apply</a></li>
                            <li><a href="scholarships">Scholarships</a></li>
                          </ul>
                        </div>
                        <div class="dropdown-column">
                          <h4>Admission Support</h4>
                          <div class="gnc-mega-highlights">
                            <div class="gnc-highlight-chip"><i class="fa-solid fa-file-signature"></i><span>Apply Now</span></div>
                            <div class="gnc-highlight-chip"><i class="fa-solid fa-user-check"></i><span>Eligibility</span></div>
                            <div class="gnc-highlight-chip"><i class="fa-solid fa-calendar-check"></i><span>Important Dates</span></div>
                            <div class="gnc-highlight-chip"><i class="fa-solid fa-envelope-open-text"></i><span>Admission Helpdesk</span></div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </li>

                <!-- CBC-GLOBAL PATHWAYS -->
                <li>
                  <a href="global-learning">CBC-Global Pathways</a>
                </li>

                <!-- CAMPUS LIFE -->
                <li class="dropdown-mega dropdown-mega-2">
                  <a href="#">Campus Life</a>
                  <div class="dropdown">
                    <div class="gnc-mega-inner">
                      <div class="gnc-mega-intro">
                        <span class="gnc-mega-badge">Vibrant Campus Life</span>
                        <h3 class="gnc-mega-title">Campus Life</h3>
                        <p class="gnc-mega-desc">Experience, explore &amp; grow beyond classrooms in a welcoming, vibrant campus community.</p>
                        <a href="campus-life" class="gnc-mega-cta">Campus Life Overview <i class="fa-solid fa-arrow-right"></i></a>
                      </div>
                      <div class="gnc-mega-cols gnc-mega-cols--2">
                        <div class="dropdown-column">
                          <h4>A Home away from Home</h4>
                          <ul>
                            <li><a href="campus-life">Campus Life Overview</a></li>
                            <li><a href="cultural">Cultural Activities</a></li>
                            <li><a href="nss">NSS</a></li>
                            <li><a href="events">Events</a></li>
                          </ul>
                        </div>
                        <div class="dropdown-column">
                          <h4>Life at GNC</h4>
                          <div class="gnc-mega-highlights">
                            <div class="gnc-highlight-chip"><i class="fa-solid fa-people-group"></i><span>Community</span></div>
                            <div class="gnc-highlight-chip"><i class="fa-solid fa-music"></i><span>Events</span></div>
                            <div class="gnc-highlight-chip"><i class="fa-solid fa-dumbbell"></i><span>Sports</span></div>
                            <div class="gnc-highlight-chip"><i class="fa-solid fa-tree"></i><span>Environment</span></div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </li>

                <!-- PLACEMENTS -->
                <li class="dropdown-align-left dropdown-mega dropdown-mega-2">
                  <a href="#">Placements</a>
                  <div class="dropdown">
                    <div class="gnc-mega-inner">
                      <div class="gnc-mega-intro">
                        <span class="gnc-mega-badge">Empowering Careers</span>
                        <h3 class="gnc-mega-title">Placements</h3>
                        <p class="gnc-mega-desc">Bridging talent with global opportunities through strong corporate partnerships and training.</p>
                        <a href="placement-overview" class="gnc-mega-cta">Placement Overview <i class="fa-solid fa-arrow-right"></i></a>
                      </div>
                      <div class="gnc-mega-cols gnc-mega-cols--2">
                        <div class="dropdown-column">
                          <h4>Placements</h4>
                          <ul>
                            <li><a href="placement-overview">Placement Overview</a></li>
                            <li><a href="corporate-partners">Corporate Partners</a></li>
                            <li><a href="industrial-visit">Industrial Visit</a></li>
                          </ul>
                        </div>
                        <div class="dropdown-column">
                          <h4>Career Highlights</h4>
                          <div class="gnc-mega-highlights">
                            <div class="gnc-highlight-chip"><i class="fa-solid fa-briefcase"></i><span>Career</span></div>
                            <div class="gnc-highlight-chip"><i class="fa-solid fa-handshake"></i><span>Opportunities</span></div>
                            <div class="gnc-highlight-chip"><i class="fa-solid fa-chart-line"></i><span>Growth</span></div>
                            <div class="gnc-highlight-chip"><i class="fa-solid fa-user-tie"></i><span>Success</span></div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </li>

                <!-- RESEARCH & INNOVATIONS -->
                <li class="dropdown-align-left dropdown-mega dropdown-mega-2">
                  <a href="#">Research &amp; Innovations</a>
                  <div class="dropdown">
                    <div class="gnc-mega-inner">
                      <div class="gnc-mega-intro">
                        <span class="gnc-mega-badge">Research &amp; Innovation</span>
                        <h3 class="gnc-mega-title">Research &amp; Innovations</h3>
                        <p class="gnc-mega-desc">Advancing knowledge through discovery, research publications, and ethical innovation.</p>
                        <a href="research" class="gnc-mega-cta">Explore Research <i class="fa-solid fa-arrow-right"></i></a>
                      </div>
                      <div class="gnc-mega-cols gnc-mega-cols--2">
                        <div class="dropdown-column">
                          <h4>Research Intensive College</h4>
                          <ul>
                            <li><a href="research">Research Papers</a></li>
                            <li><a href="research-committee">R &amp; D Cell And Code of Ethics</a></li>
                          </ul>
                        </div>
                        <div class="dropdown-column">
                          <h4>Focus Areas</h4>
                          <div class="gnc-mega-highlights">
                            <div class="gnc-highlight-chip"><i class="fa-solid fa-flask"></i><span>Innovation</span></div>
                            <div class="gnc-highlight-chip"><i class="fa-solid fa-microscope"></i><span>Discovery</span></div>
                            <div class="gnc-highlight-chip"><i class="fa-solid fa-brain"></i><span>Creativity</span></div>
                            <div class="gnc-highlight-chip"><i class="fa-solid fa-lightbulb"></i><span>Ideas</span></div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </li>
              </ul>
            </div>
          </nav>

          <button type="button" class="admission-btn" id="openOverlay" title="Explore Schools &amp; Programs">
            <span class="helpline-label">Admission Helpline</span>
            <span class="helpline-number">+91-7300900900</span>
          </button>

          <a href="https://application.gnc.edu.in/" class="admission-apply-btn-link">
            <span class="admission-apply-btn" id="openOverlay-2">Apply Now</span>
          </a>
        </div>
      </div>
    </div>
  </header>

  <!-- Full Page Admission Overlay -->
  <div class="admission-overlay" id="admissionOverlay" aria-hidden="true">
    <span class="close-overlay" id="closeOverlay" title="Close overlay"><i class="fa-solid fa-xmark"></i></span>
    <div class="admission-content" role="dialog" aria-modal="true" aria-label="Admission Helpline">
      <div class="admission-images">
        <img src="upload/Bachelor-of-Optometry.webp" class="active" alt="Paramedical">
        <img src="upload/Bachelor-of-Pharmacy.webp" alt="Pharmacy">
        <img src="upload/Bachelor-of-Science-in-Nursing.webp" alt="Nursing">
        <img src="upload/health-science-head.webp" alt="Health Science">
        <img src="upload/infra/life-allied.webp" alt="Life & Allied Sciences">
        <img src="upload/infra/agri-image.webp" alt="Agriculture Science">
        <img src="upload/infra/bca.webp" alt="Computer Science">
        <img src="upload/hero/mange-1.webp" alt="Business School">
        <img src="upload/Diploma-in-Hotel-Management.webp" alt="Hotel Management">
      </div>
      <div class="admission-list">
        <ul>
          <li><a href="paramedical-college-in-dehradun-uttarakhand">Paramedical Programs</a></li>
          <li><a href="pharmacy-college-in-dehradun-uttarakhand">Pharmacy Programs</a></li>
          <li><a href="nursing-college-in-dehradun-uttarakhand">Nursing Programs</a></li>
          <li><a href="top-health-science-college-in-dehradun-uttarakhand">Health Science</a></li>
          <li><a href="top-college-for-life-and-allied-sciences-in-dehradun-uttarakhand">Life &amp; Allied Sciences Programs</a></li>
          <li><a href="best-bsc-agriculture-college-in-dehradun-uttarakhand">Agriculture Science Programs</a></li>
          <li><a href="best-college-for-computer-science-in-dehradun">Computer Science Programs</a></li>
          <li><a href="best-management-college-in-dehradun">Business School Programs</a></li>
          <li><a href="best-hotel-management-college-in-dehradun">Hotel Management</a></li>
        </ul>
      </div>
    </div>
  </div>
<!-- Bell -->
<!--<div id="admission-bell" class="admission-bell" aria-label="Notifications">-->
<!--  <i class="fa-solid fa-bell"></i>-->
<!--</div>-->

<!-- Popup -->
<!--<a href="https://application.gnc.edu.in/"-->
<!--   id="admission-popup"-->
<!--   class="admission-popup"-->
<!--   aria-label="Admissions Open 2027">-->

<!--  <div class="popup-content">-->
<!--    <strong>Admissions Open 2027</strong>-->
<!--    <p>Click to Apply Now</p>-->
<!--  </div>-->

<!--  <button class="popup-close" aria-label="Close notification">✕</button>-->
<!--</a>-->

<style>
 .admission-bell {
  position: fixed;
  right: 20px;
  bottom: 65px;
  width: 56px;
  height: 56px;
  background: #0f9af1;
  color: #fff;
  border-radius: 50%;
  font-size: 26px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  z-index: 10000;
  box-shadow: 0 8px 20px rgba(0,0,0,.25);
}

/* Popup */
.admission-popup {
  position: fixed;
  right: 20px;
  bottom: 122px;
  width: 260px;
  background: #fff;
  color: #000;
  padding: 14px 16px;
  border-radius: 14px;
  display: none; /* IMPORTANT */
  text-decoration: none;
  z-index: 10000;
  box-shadow: 0 10px 25px rgba(0,0,0,.25);
  display: flex;
  justify-content: space-between;
  gap: 10px;
}

.popup-content p {
  margin: 4px 0 0;
  font-size: 13px;
  color: #555;
}

.popup-close {
  background: none;
  border: none;
  font-size: 18px;
  cursor: pointer;
}

/* Mobile */
@media (max-width: 480px) {
  .admission-popup {
    right: 12px;
    left: 12px;
    bottom:15px;
    width: auto;
  }
  .admission-popup {
  position: fixed;
  left: 120px;
  bottom: 120px;
  width: 250px;
}
}

  </style>
<script>
document.addEventListener("DOMContentLoaded", function () {

  const bell = document.getElementById("admission-bell");
  const popup = document.getElementById("admission-popup");
  const closeBtn = document.querySelector(".popup-close");

  let popupVisible = false;

  // On load: show popup unless user closed it
  if (popup && localStorage.getItem("admissionPopupClosed") !== "true") {
    popup.style.display = "flex";
    popupVisible = true;
  }

  // Bell toggle
  if (bell && popup) {
    bell.addEventListener("click", function () {
      popupVisible = !popupVisible;
      popup.style.display = popupVisible ? "flex" : "none";
    });
  }

  // Close button
  if (closeBtn && popup) {
    closeBtn.addEventListener("click", function (e) {
      e.preventDefault();   // stop link
      e.stopPropagation();  // stop bubbling
      popup.style.display = "none";
      popupVisible = false;
      localStorage.setItem("admissionPopupClosed", "true");
    });
  }

});
</script>

  <script>
    // overlay logic (open, close, hover image swap, close on background click & ESC)
    const openOverlay = document.getElementById('openOverlay');
    const closeOverlay = document.getElementById('closeOverlay');
    const overlay = document.getElementById('admissionOverlay');
    const listItems = overlay.querySelectorAll('.admission-list ul li');
    const images = overlay.querySelectorAll('.admission-images img');

    function openAdmission() {
      overlay.classList.add('show');
      overlay.setAttribute('aria-hidden', 'false');
      document.documentElement.style.overflow = 'hidden';
      document.body.style.overflow = 'hidden';
    }

    function closeAdmission() {
      overlay.classList.remove('show');
      overlay.setAttribute('aria-hidden', 'true');
      document.documentElement.style.overflow = '';
      document.body.style.overflow = '';
    }

    openOverlay.addEventListener('click', openAdmission);
    closeOverlay.addEventListener('click', closeAdmission);

    // hover to change images
    listItems.forEach((item, i) => {
      item.addEventListener('mouseenter', () => {
        images.forEach(img => img.classList.remove('active'));
        if (images[i]) images[i].classList.add('active');
      });
      // support focus for keyboard users
      item.addEventListener('focus', () => {
        images.forEach(img => img.classList.remove('active'));
        if (images[i]) images[i].classList.add('active');
      });
    });

    // close when clicking overlay background (outside content)
    overlay.addEventListener('click', function(e) {
      const content = this.querySelector('.admission-content');
      if (!content.contains(e.target)) {
        closeAdmission();
      }
    });

    // close on ESC
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeAdmission();
    });
  </script>
  <!-- ================= MOBILE HEADER START ================= -->
  <header class="mobile-header">
  <!-- ================== MOBILE HEADER BAR ================== -->
  <div class="mobile-header-bar">
    <!-- Logo -->
    <a class="mobile-logo" href="./">
      <img src="assets/img/gnc-logo-header.webp" alt="Guru Nanak College logo" width="525" height="254">
    </a>
    <!-- Right Actions: Helpline + Apply Now + Hamburger -->
    <div class="mobile-right-actions">
      <a href="tel:+917300900900" class="mobile-admission-btn">
        <span class="mobile-helpline-label">Helpline</span>
        <span class="mobile-helpline-num">+91-7300900900</span>
      </a>
      <a href="https://application.gnc.edu.in/" class="mobile-apply-btn">Apply Now</a>
      <button class="mobile-hamburger" id="mobileHamburger" aria-label="Toggle Menu">
        <i class="fa-solid fa-bars"></i>
      </button>
    </div>
  </div>

  <!-- ================== MOBILE MENU ================== -->
  <nav class="mobile-menu" id="mobileMenu">
    <ul>
      <li>
        <a href="#">About <i class="fa-solid fa-chevron-down arrow-icon"></i></a>
        <ul class="mobile-dropdown">
          <li><a href="about-us">The Guru Nanak College</a></li>
          <li><a href="leadership">Leadership</a></li>
          <li><a href="vision-mission">Vision &amp; Mission</a></li>
          <li><a href="iai">Industry-Academia Interface</a></li>
          <li><a href="approvals-accreditation-memberships">Approvals &amp; Memberships</a></li>
          <li><a href="admissions">Admissions</a></li>
          <li><a href="scholarships">Scholarships</a></li>
          <li><a href="campus-life">Campus Life</a></li>
          <li><a href="contact">How to Reach Us?</a></li>
        </ul>
      </li>

      <li>
        <a href="#">Programs <i class="fa-solid fa-chevron-down arrow-icon"></i></a>
        <ul class="mobile-dropdown">

          <li>
            <a href="paramedical-college-in-dehradun-uttarakhand">Paramedical Programs <i class="fa-solid fa-chevron-down arrow-icon"></i></a>
            <ul class="mobile-sub-dropdown">
              <li><a href="best-bmrit-bachelor-in-medical-radio-imagingtechnology-college-in-dehradun">B.Sc. Medical Radio Diagnosis &amp; Imaging Technology</a></li>
              <li><a href="best-bmlt-college-in-dehradun">B.Sc. Medical Laboratory Technology</a></li>
              <li><a href="best-bpt-college-in-dehradun-uttarakhand">Bachelor of Physiotherapy</a></li>
              <li><a href="bpt-global">BPT (Global Track)</a></li>
              <li><a href="best-bsc-optometry-college-in-dehradun">Bachelor of Optometry</a></li>
              <li><a href="best-operation-theatre-technology-colleges-in-dehradun">Bachelor of Operation Theatre Technology</a></li>
              <li><a href="masters-in-lab-technician">M.Sc. Medical Laboratory Technology</a></li>
              <li><a href="best-mpt-master-of-physiotherapy-college">Master of Physiotherapy</a></li>
              <!-- <li><a href="best-diploma-in-dialysis-technology">Diploma in Dialysis Technology</a></li> -->
            </ul>
          </li>

          <li>
            <a href="pharmacy-college-in-dehradun-uttarakhand">Pharmacy Programs <i class="fa-solid fa-chevron-down arrow-icon"></i></a>
            <ul class="mobile-sub-dropdown">
              <li><a href="best-college-for-b-pharmacy-in-dehradun-uttarakhand">Bachelor of Pharmacy</a></li>
              <li><a href="b-pharm-lateral-entry-colleges-in-dehradun-uttarakhand">Lateral Entry in B. Pharma</a></li>
              <li><a href="best-college-for-d-pharm-in-dehradun-uttarakhand">Diploma in Pharmacy</a></li>
            </ul>
          </li>

          <li>
            <a href="top-health-science-college-in-dehradun-uttarakhand">Health Science <i class="fa-solid fa-chevron-down arrow-icon"></i></a>
            <ul class="mobile-sub-dropdown">
              <li><a href="master-of-public-health">Master of Public Health</a></li>
              <li><a href="master-of-hospital-administration">Master of Hospital Administration</a></li>
            </ul>
          </li>

          <li>
            <a href="nursing-college-in-dehradun-uttarakhand">Nursing Programs <i class="fa-solid fa-chevron-down arrow-icon"></i></a>
            <ul class="mobile-sub-dropdown">
              <li><a href="best-b-sc-nursing-colleges-in-dehradun">B.Sc. Nursing</a></li>
              <li><a href="nursing-global">B.Sc. Nursing (Global Track)</a></li>
              <li><a href="best-gnm-college-in-dehradun">General Nursing &amp; Midwifery</a></li>
              <li><a href="gnm-global">GNM (Global Track)</a></li>
              <li><a href="post-basic-nursing">Post Basic B.Sc. Nursing</a></li>
            </ul>
          </li>

          <li>
            <a href="top-college-for-life-and-allied-sciences-in-dehradun-uttarakhand">Life &amp; Allied Science <i class="fa-solid fa-chevron-down arrow-icon"></i></a>
            <ul class="mobile-sub-dropdown">
              <li><a href="bsc-microbiology-colleges-in-dehradun-uttarakhand">B.Sc. Microbiology</a></li>
              <li><a href="bsc-biotechnology">B.Sc. Biotechnology</a></li>
              <li><a href="bsc-food-technology">B.Sc. Food Technology</a></li>
              <li><a href="bsc-pcm-colleges-in-dehradun-uttarakhand">B.Sc. PCM</a></li>
              <li><a href="bsc-cbz">B.Sc. CBZ</a></li>
              <li><a href="bsc-geology-college-in-dehradun-uttarakhand">B.Sc. Geology</a></li>
              <li><a href="msc-microbiology-colleges-in-dehradun">M.Sc. Microbiology</a></li>
              <li><a href="msc-food-tech-colleges-in-dehradun-uttarakhand">M.Sc. Food Technology</a></li>
              <li><a href="msc-chemistry-colleges-in-dehradun-uttarakhand">M.Sc. Chemistry</a></li>
              <li><a href="msc-physics-college-in-dehradun-uttarakhand">M.Sc. Physics</a></li>
              <li><a href="msc-botany-colleges-in-uttarakhand">M.Sc. Botany</a></li>
              <li><a href="msc-zoology-colleges-in-dehradun-uttarakhand">M.Sc. Zoology</a></li>
            </ul>
          </li>

          <li>
            <a href="best-college-for-computer-science-in-dehradun">Computer Sciences <i class="fa-solid fa-chevron-down arrow-icon"></i></a>
            <ul class="mobile-sub-dropdown">
              <li><a href="best-college-for-btech-computer-science-in-dehradun-uttarakhand">B.Tech Computer Science</a></li>
              <li><a href="best-college-for-bca-in-dehradun-uttarakhand">Bachelor of Computer Applications</a></li>
            </ul>
          </li>

          <li>
            <a href="best-management-college-in-dehradun">Business School <i class="fa-solid fa-chevron-down arrow-icon"></i></a>
            <ul class="mobile-sub-dropdown">
              <li><a href="best-bba-college-in-dehradun">Bachelor of Business Administration</a></li>
            </ul>
          </li>

          <li>
            <a href="best-bsc-agriculture-college-in-dehradun-uttarakhand">Agriculture Science<i class="fa-solid fa-chevron-down arrow-icon"></i></a>
            <ul class="mobile-sub-dropdown">
              <li><a href="agriculture-science">B.Sc. Agriculture</a></li>
              <li><a href="best-bsc-forestry-colleges-in-dehradun">B.Sc. Forestry</a></li>
              <li><a href="best-msc-agronomy-colleges-in-dehradun">M.Sc. Agronomy</a></li>
              <li><a href="msc-horticulture">M.Sc. Horticulture</a></li>
            </ul>
          </li>

          <li>
            <a href="best-hotel-management-college-in-dehradun">Hotel Management<i class="fa-solid fa-chevron-down arrow-icon"></i></a>
            <ul class="mobile-sub-dropdown">
              <li><a href="best-dhm-colleges-in-dehradun">Diploma in Hotel Management</a></li>
            </ul>
          </li>

        </ul>
      </li>

      <li>
        <a href="#">Academics <i class="fa-solid fa-chevron-down arrow-icon"></i></a>
        <ul class="mobile-dropdown">
          <li><a href="academic-overview">Academic Overview</a></li>
          <li><a href="college-and-department">Colleges &amp; Departments</a></li>
          <li><a href="library">Libraries</a></li>
          <li><a href="lab">Lab Infrastructure</a></li>
          <li><a href="sport">Sports &amp; Adventure</a></li>
          <li><a href="calendar">Academic Calendar</a></li>
        </ul>
      </li>

      <li>
        <a href="#">Admissions <i class="fa-solid fa-chevron-down arrow-icon"></i></a>
        <ul class="mobile-dropdown">
          <li><a href="after-12">After 12th</a></li>
          <li><a href="after-graduation">After Graduation</a></li>
          <li><a href="admissions">Admission Overview</a></li>
          <li><a href="scholarships">Scholarships</a></li>
          <li><a href="https://application.gnc.edu.in/">How to Apply</a></li>
        </ul>
      </li>

      <li>
        <a href="#">Campus Life <i class="fa-solid fa-chevron-down arrow-icon"></i></a>
        <ul class="mobile-dropdown">
          <li><a href="campus-life">Campus Life Overview</a></li>
          <li><a href="cultural">Cultural Activities</a></li>
          <li><a href="nss">NSS</a></li>
          <li><a href="events">Events</a></li>
        </ul>
      </li>

      <li>
        <a href="#">Placements <i class="fa-solid fa-chevron-down arrow-icon"></i></a>
        <ul class="mobile-dropdown">
          <li><a href="placement-overview">Placement Overview</a></li>
          <li><a href="corporate-partners">Corporate Partners</a></li>
          <li><a href="industrial-visit">Industrial Visit</a></li>
        </ul>
      </li>

      <li>
        <a href="#">Research &amp; Innovations <i class="fa-solid fa-chevron-down arrow-icon"></i></a>
        <ul class="mobile-dropdown">
          <li><a href="research">Research Papers</a></li>
          <li><a href="research-committee">R &amp; D Cell &amp; Code of Ethics</a></li>
        </ul>
      </li>
      <li><a href="global-learning">CBC-Global Pathways</a></li>
      <li><a href="https://student.gncdehradun.com/AccSoft_GNC/" target="_blank" rel="noopener noreferrer">Student ERP Login</a></li>
      <li><a href="https://staff.gncdehradun.com/AccSoft_GNC/Login.aspx" target="_blank" rel="noopener noreferrer">Staff ERP Login</a></li>
      <li><a href="library">Library</a></li>
      <li><a href="careers">Careers</a></li>
      <li><a href="alumni">Alumni</a></li>
      <li><a href="contact">Contact Us</a></li>
      <li><a href="blog">Blog</a></li>
      <li><a href="bank-details">Account Details</a></li>
    </ul>
  </nav>
</header>
<style>
.arrow-icon {
  margin-left: 6px;
  font-size: 12px;
  transition: transform 0.3s ease;
}

li.active > a .arrow-icon {
  transform: rotate(180deg);
}

.mobile-sub-dropdown {
  display: none;
  background: #f3f4f6;
  padding-left: 16px;
}
.mobile-sub-dropdown a {
  font-size: 13px;
  padding: 9px 18px;
}
.mobile-dropdown li.active > .mobile-sub-dropdown {
  display: block;
}

.mobile-header {
  display: none;
}

@media (max-width: 1023px) {
  .mobile-header {
    display: block;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 9999;
    background: #ffffff;
    border-bottom: 1px solid #ececef;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
    transition: box-shadow 0.3s ease;
  }
  .mobile-header.scrolled {
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
  }

  .mobile-header-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 8px 14px;
    gap: 10px;
  }
  .mobile-logo img {
    height: 44px;
    width: auto;
    display: block;
    object-fit: contain;
  }
  .mobile-right-actions {
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .mobile-admission-btn {
    display: flex;
    flex-direction: column;
    text-decoration: none;
    color: #111111;
    line-height: 1.15;
    padding-right: 4px;
  }
  .mobile-helpline-label {
    font-size: 9.5px;
    color: #555555;
    font-weight: 500;
  }
  .mobile-helpline-num {
    font-size: 13px;
    font-weight: 800;
    color: #000000;
  }
  .mobile-apply-btn {
    background: #da6b2a;
    color: #ffffff !important;
    text-decoration: none !important;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    padding: 9px 14px;
    border-radius: 9999px;
    white-space: nowrap;
    transition: background-color 0.2s ease;
  }
  .mobile-apply-btn:hover {
    background: #0f9af1;
  }
  .mobile-hamburger {
    background: #f4f4f6;
    border: none;
    color: #111111;
    font-size: 20px;
    width: 38px;
    height: 38px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
  }

  .mobile-menu {
    display: none;
    width: 100%;
    max-width: 100%;
    background-color: #ffffff;
    border-top: 1px solid #ececef;
    max-height: 82vh;
    overflow-y: auto;
    overflow-x: hidden;
    box-sizing: border-box;
    scrollbar-width: thin;
    scrollbar-color: #9ca3af transparent;
  }

  .mobile-menu::-webkit-scrollbar {
    width: 6px;
  }
  .mobile-menu::-webkit-scrollbar-thumb {
    background-color: #9ca3af;
    border-radius: 10px;
  }

  .mobile-menu.show {
    display: block;
    animation: slideDown 0.25s ease-in-out;
  }

  @keyframes slideDown {
    from {opacity: 0; transform: translateY(-8px);}
    to {opacity: 1; transform: translateY(0);}
  }

  .mobile-menu a {
    color: #111111;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 18px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    border-bottom: 1px solid #f1f1f4;
  }

  .mobile-menu li.active > a {
    color: #0f9af1;
  }

  .mobile-dropdown {
    display: none;
    background: #f8f8fa;
  }
  .mobile-menu li.active > .mobile-dropdown {
    display: block;
  }
  .mobile-dropdown a {
    padding: 10px 28px;
    font-size: 13.5px;
    font-weight: 500;
  }
}

@media (max-width: 420px) {
  .mobile-admission-btn {
    display: none;
  }
}
</style>

<!-- ================== SCRIPTS ================== -->
<script>
window.addEventListener("scroll", function() {
  const header = document.querySelector(".mobile-header");
  if (window.scrollY > 50) header.classList.add("scrolled");
  else header.classList.remove("scrolled");
});

const mobileHamburger = document.getElementById('mobileHamburger');
const mobileMenu = document.getElementById('mobileMenu');

mobileHamburger.addEventListener('click', () => {
  const isOpen = mobileMenu.classList.toggle('show');
  mobileHamburger.setAttribute('aria-expanded', String(isOpen));
  mobileHamburger.innerHTML = isOpen
    ? '<i class="fa-solid fa-xmark"></i>'
    : '<i class="fa-solid fa-bars"></i>';
});

document.addEventListener('keydown', event => {
  if (event.key === 'Escape' && mobileMenu.classList.contains('show')) {
    mobileMenu.classList.remove('show');
    mobileHamburger.setAttribute('aria-expanded', 'false');
    mobileHamburger.innerHTML = '<i class="fa-solid fa-bars"></i>';
  }
});

// Handle dropdown & sub-dropdowns
document.querySelectorAll('.mobile-menu li > a').forEach(link => {
  link.addEventListener('click', e => {
    const parent = e.target.closest('li');
    const subMenu = parent.querySelector('.mobile-dropdown, .mobile-sub-dropdown');

    if (subMenu) {
      e.preventDefault();

      // Check if already active
      const isActive = parent.classList.contains('active');

      // Close all other open menus at the same level
      const siblings = parent.parentElement.querySelectorAll(':scope > li.active');
      siblings.forEach(sib => {
        if (sib !== parent) sib.classList.remove('active');
      });

      // Toggle the clicked one
      parent.classList.toggle('active', !isActive);
    }
  });
});
</script>

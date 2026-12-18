<style>
    .ap-section {
        padding: 50px 0;
        background: #fff;
        margin-bottom: 10px;
    }
    .ap-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }
    .ap-row {
        display: flex;
        gap: 40px;
        align-items: stretch;
    }

    /* ── Left Column ── */
    .ap-left {
        flex: 1;
        min-width: 0;
    }
    .ap-heading {
        font-size: 28px;
        font-weight: 800;
        color: #1a1a2e;
        margin: 0 0 30px;
        text-align: center;
    }

    /* Step indicators */
    .ap-steps-nav {
        display: flex;
        justify-content: center;
        gap: 0;
        position: relative;
        margin-bottom: 32px;
        padding: 0 10px;
    }
    .ap-step-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        cursor: pointer;
        flex: 1;
        position: relative;
        background: none;
        border: none;
        padding: 0;
    }
    /* Connector line between steps */
    .ap-step-item:not(:last-child)::after {
        content: '';
        position: absolute;
        top: 22px;
        left: calc(50% + 24px);
        width: calc(100% - 48px);
        height: 2px;
        background: #e0e0e0;
        z-index: 0;
    }
    .ap-step-item.active:not(:last-child)::after {
        background: #0f9af1;
    }
    .ap-step-num {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: 700;
        border: 3px solid #e0e0e0;
        background: #f8f9fa;
        color: #999;
        position: relative;
        z-index: 2;
        transition: all 0.3s ease;
    }
    .ap-step-item.active .ap-step-num {
        background: #0f9af1;
        border-color: #0f9af1;
        color: #fff;
        box-shadow: 0 4px 14px rgba(15,154,241,0.35);
    }
    .ap-step-label {
        font-size: 11px;
        font-weight: 700;
        color: #999;
        margin-top: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .ap-step-item.active .ap-step-label {
        color: #0f9af1;
    }
    .ap-step-title {
        font-size: 12px;
        color: #555;
        margin-top: 3px;
        text-align: center;
        line-height: 1.3;
    }

    /* Step content area */
    .ap-step-content {
        display: none;
        animation: apFadeIn 0.4s ease;
    }
    .ap-step-content.active {
        display: block;
    }
    @keyframes apFadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .ap-step-content h3 {
        font-size: 20px;
        font-weight: 700;
        color: #1a1a2e;
        margin: 0 0 10px;
    }
    .ap-step-content p {
        font-size: 15px;
        color: #555;
        line-height: 1.65;
        margin: 0;
    }

    /* ── Right Column – Dynamic Image ── */
    .ap-right {
        flex: 1;
        min-width: 0;
        position: relative;
        border-radius: 14px;
        overflow: hidden;
        min-height: 420px;
    }
    .ap-img-slide {
        position: absolute;
        inset: 0;
        opacity: 0;
        transition: opacity 0.5s ease;
        background-size: cover;
        background-position: center;
    }
    .ap-img-slide.active {
        opacity: 1;
    }
    /* Dark overlay at bottom for CTA */
    .ap-img-slide::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 60%;
        background: linear-gradient(to top, rgba(0,0,0,0.75), transparent);
    }

    /* CTA content overlaid on image */
    .ap-cta-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 28px 28px 24px;
        z-index: 2;
    }
    .ap-cta-overlay h3 {
        color: #fff;
        font-size: 22px;
        font-weight: 800;
        line-height: 1.25;
        margin: 0 0 8px;
        text-shadow: 0 2px 8px rgba(0,0,0,0.3);
    }
    .ap-cta-overlay p {
        color: rgba(255,255,255,0.9);
        font-size: 14px;
        line-height: 1.5;
        margin: 0 0 16px;
    }
    .ap-cta-btns {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    .ap-cta-btn {
        display: inline-block;
        padding: 10px 22px;
        font-size: 14px;
        font-weight: 700;
        color: #fff;
        text-decoration: none;
        border-radius: 6px;
        transition: all 0.3s ease;
    }
    .ap-cta-btn--primary {
        background: #0f9af1;
        box-shadow: 0 4px 12px rgba(15,154,241,0.3);
    }
    .ap-cta-btn--primary:hover {
        background: #fb7b1c;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(251,123,28,0.3);
    }
    .ap-cta-btn--secondary {
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(6px);
        border: 1px solid rgba(255,255,255,0.3);
    }
    .ap-cta-btn--secondary:hover {
        background: rgba(255,255,255,0.25);
        transform: translateY(-2px);
    }

    /* ── Responsive ── */
    @media (max-width: 991px) {
        .ap-row {
            flex-direction: column;
            gap: 24px;
        }
        .ap-right {
            min-height: 350px;
        }
    }
    @media (max-width: 600px) {
        .ap-section { padding: 30px 0; }
        .ap-heading { font-size: 22px; margin-bottom: 20px; }
        .ap-step-num { width: 36px; height: 36px; font-size: 12px; }
        .ap-right { min-height: 300px; }
        .ap-cta-overlay { padding: 20px; }
        .ap-cta-overlay h3 { font-size: 18px; }
        .ap-cta-btns { flex-direction: column; }
        .ap-cta-btn { text-align: center; }
    }
</style>

<section class="ap-section">
    <div class="ap-container">
        <div class="ap-row">

            <!-- ── Left Column: Steps ── -->
            <div class="ap-left">
                <h2 class="ap-heading">How to Apply?</h2>

                <!-- Step Navigation -->
                <div class="ap-steps-nav">
                    <button class="ap-step-item active" data-step="0">
                        <span class="ap-step-num"><i class="fa fa-sign-in"></i></span>
                        <span class="ap-step-label">Step 1</span>
                        <span class="ap-step-title">Registration</span>
                    </button>
                    <button class="ap-step-item" data-step="1">
                        <span class="ap-step-num"><i class="fa fa-file-text"></i></span>
                        <span class="ap-step-label">Step 2</span>
                        <span class="ap-step-title">Application</span>
                    </button>
                    <button class="ap-step-item" data-step="2">
                        <span class="ap-step-num"><i class="fa fa-check-circle"></i></span>
                        <span class="ap-step-label">Step 3</span>
                        <span class="ap-step-title">Verification</span>
                    </button>
                </div>

                <!-- Step Content Panels -->
                <div class="ap-step-content active" data-panel="0">
                    <h3>Step 1 — Registration Form</h3>
                    <p>Begin your journey by filling out the online registration form. Provide your basic details, choose your preferred program, and create your applicant profile. This takes just a few minutes and secures your spot in the admission pipeline.</p>
                </div>
                <div class="ap-step-content" data-panel="1">
                    <h3>Step 2 — Application Form</h3>
                    <p>Complete the detailed application by uploading your academic documents, marksheets, and identity proof. Fill in your educational background, achievements, and preferences. Our team reviews every application carefully to ensure a smooth process.</p>
                </div>
                <div class="ap-step-content" data-panel="2">
                    <h3>Step 3 — Document Verification &amp; Admission</h3>
                    <p>Once your documents are verified by our admissions team, you'll receive your offer letter. Pay the program fee online or at the campus, complete the enrollment formalities, and officially begin your academic journey at Guru Nanak College!</p>
                </div>
            </div>

            <!-- ── Right Column: Dynamic Image + CTA ── -->
            <div class="ap-right">
                <!-- Step 1 image — Guru Nanak College main building exterior -->
                <div class="ap-img-slide active" data-img="0"
                     style="background-image: url('upload/infra/college-building.webp');">
                </div>
                <!-- Step 2 image — elegant college building interior -->
                <div class="ap-img-slide" data-img="1"
                     style="background-image: url('upload/campus-tour.webp');">
                </div>
                <!-- Step 3 image — students exploring campus outdoors -->
                <div class="ap-img-slide" data-img="2"
                     style="background-image: url('upload/admissions-head.webp');">
                </div>

                <!-- CTA overlay (always visible) -->
                <div class="ap-cta-overlay">
                    <h3>Aspire to Inspire:<br>Master Your Field<br>at Guru Nanak College!</h3>
                    <p>Take the first step towards a bright future. Apply now and join a community dedicated to academic excellence.</p>
                    <div class="ap-cta-btns">
                        <a href="https://application.gnc.edu.in/" class="ap-cta-btn ap-cta-btn--primary">Apply Today</a>
                        <a href="upload/Brochure_.pdf" class="ap-cta-btn ap-cta-btn--secondary">Download Brochure</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
(function(){
    const steps = document.querySelectorAll('.ap-step-item');
    const panels = document.querySelectorAll('.ap-step-content');
    const imgs = document.querySelectorAll('.ap-img-slide');
    let current = 0;
    let autoTimer;

    function goTo(idx) {
        steps.forEach(s => s.classList.remove('active'));
        panels.forEach(p => p.classList.remove('active'));
        imgs.forEach(i => i.classList.remove('active'));

        steps[idx].classList.add('active');
        panels[idx].classList.add('active');
        imgs[idx].classList.add('active');
        current = idx;
    }

    // Click navigation
    steps.forEach(btn => {
        btn.addEventListener('click', function(){
            clearInterval(autoTimer);
            goTo(parseInt(this.dataset.step));
            startAuto();
        });
    });

    // Auto-rotate every 4 seconds
    function startAuto() {
        autoTimer = setInterval(function(){
            goTo((current + 1) % steps.length);
        }, 4000);
    }
    startAuto();
})();
</script>

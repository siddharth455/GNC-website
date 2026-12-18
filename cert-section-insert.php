

<!-- ============================================================
     CERTIFICATE VERIFICATION SECTION
     ============================================================ -->

<style>
/* === Certificate Verification Section === */
.cert-verify-section {
    padding: 80px 0;
    background: linear-gradient(135deg, #f0f4ff 0%, #e8f0fe 50%, #f5f0ff 100%);
    position: relative;
    overflow: hidden;
}

.cert-verify-section::before {
    content: '';
    position: absolute;
    top: -60px;
    right: -60px;
    width: 200px;
    height: 200px;
    background: radial-gradient(circle, rgba(37, 99, 235, 0.08) 0%, transparent 70%);
    border-radius: 50%;
}

.cert-verify-section::after {
    content: '';
    position: absolute;
    bottom: -40px;
    left: -40px;
    width: 160px;
    height: 160px;
    background: radial-gradient(circle, rgba(16, 185, 129, 0.08) 0%, transparent 70%);
    border-radius: 50%;
}

.cert-verify-container {
    max-width: 800px;
    margin: 0 auto;
    padding: 0 20px;
    position: relative;
    z-index: 1;
}

/* Header */
.cert-verify-header {
    text-align: center;
    margin-bottom: 40px;
}

.cert-verify-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #fff;
    padding: 8px 20px;
    border-radius: 50px;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    margin-bottom: 20px;
    box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
}

.cert-verify-badge svg {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
}

.cert-verify-header h2 {
    font-size: 32px;
    font-weight: 800;
    color: #1e293b;
    margin: 0 0 12px 0;
    line-height: 1.3;
}

.cert-verify-header p {
    font-size: 16px;
    color: #64748b;
    margin: 0;
    line-height: 1.6;
    max-width: 560px;
    margin: 0 auto;
}

/* Search Card */
.cert-search-card {
    background: #fff;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 4px 25px rgba(0, 0, 0, 0.06), 0 1px 3px rgba(0, 0, 0, 0.04);
    border: 1px solid rgba(37, 99, 235, 0.08);
    transition: box-shadow 0.3s ease;
}

.cert-search-card:hover {
    box-shadow: 0 8px 35px rgba(0, 0, 0, 0.08), 0 2px 6px rgba(0, 0, 0, 0.04);
}

.cert-search-form {
    display: flex;
    gap: 12px;
    align-items: stretch;
}

.cert-input-wrapper {
    flex: 1;
    position: relative;
}

.cert-input-icon {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    pointer-events: none;
    transition: color 0.3s ease;
}

.cert-input-icon svg {
    width: 20px;
    height: 20px;
}

#certNumberInput {
    width: 100%;
    padding: 16px 16px 16px 48px;
    font-size: 16px;
    font-family: inherit;
    border: 2px solid #e2e8f0;
    border-radius: 14px;
    outline: none;
    color: #1e293b;
    background: #f8fafc;
    transition: all 0.3s ease;
    box-sizing: border-box;
}

#certNumberInput::placeholder {
    color: #94a3b8;
    font-size: 14px;
}

#certNumberInput:focus {
    border-color: #2563eb;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
}

#certNumberInput:focus + .cert-input-icon,
#certNumberInput:focus ~ .cert-input-icon {
    color: #2563eb;
}

.cert-verify-btn {
    padding: 16px 32px;
    font-size: 16px;
    font-weight: 700;
    color: #fff;
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    border: none;
    border-radius: 14px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    white-space: nowrap;
    box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
    font-family: inherit;
}

.cert-verify-btn:hover {
    background: linear-gradient(135deg, #1d4ed8, #1e40af);
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
}

.cert-verify-btn:active {
    transform: translateY(0);
}

.cert-verify-btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
}

.cert-verify-btn svg {
    width: 18px;
    height: 18px;
    flex-shrink: 0;
}

/* Spinner */
.cert-spinner {
    display: none;
    width: 18px;
    height: 18px;
    border: 2px solid rgba(255,255,255,0.3);
    border-top-color: #fff;
    border-radius: 50%;
    animation: certSpin 0.6s linear infinite;
}

@keyframes certSpin {
    to { transform: rotate(360deg); }
}

.cert-verify-btn.loading .cert-btn-text { display: none; }
.cert-verify-btn.loading .cert-btn-icon { display: none; }
.cert-verify-btn.loading .cert-spinner { display: block; }

/* Sample format hint */
.cert-format-hint {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-top: 14px;
    font-size: 13px;
    color: #94a3b8;
}

.cert-format-hint svg {
    width: 14px;
    height: 14px;
    flex-shrink: 0;
}

.cert-format-hint code {
    background: #f1f5f9;
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 12px;
    color: #64748b;
    font-family: 'Courier New', monospace;
}

/* === Result Card === */
.cert-result-area {
    margin-top: 24px;
    display: none;
}

.cert-result-area.show {
    display: block;
    animation: certSlideUp 0.4s ease-out;
}

@keyframes certSlideUp {
    from {
        opacity: 0;
        transform: translateY(16px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Success Result */
.cert-result-card {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 25px rgba(0, 0, 0, 0.06);
}

.cert-result-card.success {
    border: 1px solid rgba(16, 185, 129, 0.2);
}

.cert-result-card.error {
    border: 1px solid rgba(239, 68, 68, 0.2);
}

/* Status Banner */
.cert-status-banner {
    padding: 18px 24px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.cert-status-banner.valid {
    background: linear-gradient(135deg, #ecfdf5, #d1fae5);
}

.cert-status-banner.revoked {
    background: linear-gradient(135deg, #fef3c7, #fde68a);
}

.cert-status-banner.not-found {
    background: linear-gradient(135deg, #fef2f2, #fecaca);
}

.cert-status-icon {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.cert-status-icon.valid {
    background: #10b981;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
}

.cert-status-icon.revoked {
    background: #f59e0b;
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
}

.cert-status-icon.not-found {
    background: #ef4444;
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
}

.cert-status-icon svg {
    width: 22px;
    height: 22px;
    color: #fff;
}

.cert-status-text h4 {
    margin: 0;
    font-size: 17px;
    font-weight: 700;
}

.cert-status-banner.valid .cert-status-text h4 { color: #065f46; }
.cert-status-banner.revoked .cert-status-text h4 { color: #92400e; }
.cert-status-banner.not-found .cert-status-text h4 { color: #991b1b; }

.cert-status-text p {
    margin: 2px 0 0 0;
    font-size: 13px;
}

.cert-status-banner.valid .cert-status-text p { color: #047857; }
.cert-status-banner.revoked .cert-status-text p { color: #b45309; }
.cert-status-banner.not-found .cert-status-text p { color: #dc2626; }

/* Details Grid */
.cert-details-grid {
    padding: 28px 24px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0;
}

.cert-detail-item {
    padding: 14px 0;
    border-bottom: 1px solid #f1f5f9;
}

.cert-detail-item:nth-last-child(-n+2) {
    border-bottom: none;
}

.cert-detail-label {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: #94a3b8;
    margin-bottom: 4px;
}

.cert-detail-value {
    font-size: 15px;
    font-weight: 600;
    color: #1e293b;
    word-break: break-word;
}

/* GNC watermark in result */
.cert-result-footer {
    padding: 14px 24px;
    background: #f8fafc;
    border-top: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.cert-result-footer-text {
    font-size: 12px;
    color: #94a3b8;
    display: flex;
    align-items: center;
    gap: 6px;
}

.cert-result-footer-text svg {
    width: 14px;
    height: 14px;
}

.cert-print-btn {
    padding: 6px 16px;
    font-size: 12px;
    font-weight: 600;
    color: #2563eb;
    background: rgba(37, 99, 235, 0.08);
    border: 1px solid rgba(37, 99, 235, 0.15);
    border-radius: 8px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.2s ease;
    font-family: inherit;
}

.cert-print-btn:hover {
    background: rgba(37, 99, 235, 0.14);
}

.cert-print-btn svg {
    width: 13px;
    height: 13px;
}

/* Error result (not found) */
.cert-error-body {
    padding: 28px 24px;
    text-align: center;
}

.cert-error-body p {
    color: #64748b;
    font-size: 14px;
    margin: 0 0 6px 0;
    line-height: 1.6;
}

.cert-error-body .cert-error-contact {
    font-size: 13px;
    color: #94a3b8;
}

.cert-error-body .cert-error-contact a {
    color: #2563eb;
    text-decoration: none;
    font-weight: 600;
}

.cert-error-body .cert-error-contact a:hover {
    text-decoration: underline;
}

/* Responsive */
@media (max-width: 640px) {
    .cert-verify-section {
        padding: 50px 0;
    }

    .cert-search-card {
        padding: 24px;
        border-radius: 16px;
    }

    .cert-search-form {
        flex-direction: column;
    }

    .cert-verify-btn {
        justify-content: center;
        padding: 14px 24px;
    }

    .cert-verify-header h2 {
        font-size: 24px;
    }

    .cert-verify-header p {
        font-size: 14px;
    }

    .cert-details-grid {
        grid-template-columns: 1fr;
        padding: 20px 18px;
    }

    .cert-detail-item:nth-last-child(2) {
        border-bottom: 1px solid #f1f5f9;
    }

    .cert-detail-item:last-child {
        border-bottom: none;
    }

    .cert-result-footer {
        flex-direction: column;
        text-align: center;
    }
}

/* Print styles */
@media print {
    .cert-verify-section {
        background: #fff !important;
        padding: 20px 0;
    }
    .cert-search-card {
        display: none;
    }
    .cert-verify-header {
        margin-bottom: 20px;
    }
    .cert-print-btn {
        display: none;
    }
    .cert-result-card {
        box-shadow: none;
        border: 2px solid #e2e8f0;
    }
}
</style>

<!-- Certificate Verification Section -->
<section class="cert-verify-section" id="verify-certificate">
    <div class="cert-verify-container">

        <!-- Header -->
        <div class="cert-verify-header">
            <div class="cert-verify-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
                Official Verification
            </div>
            <h2>Verify Your DHM Certificate</h2>
            <p>Enter your certificate number below to verify the authenticity of your Diploma in Hotel Management certificate issued by Guru Nanak College.</p>
        </div>

        <!-- Search Card -->
        <div class="cert-search-card">
            <form class="cert-search-form" id="certVerifyForm" onsubmit="verifyCertificate(event)">
                <div class="cert-input-wrapper">
                    <input
                        type="text"
                        id="certNumberInput"
                        placeholder="Enter Certificate Number"
                        autocomplete="off"
                        maxlength="50"
                        required
                    >
                    <span class="cert-input-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                    </span>
                </div>
                <button type="submit" class="cert-verify-btn" id="certVerifyBtn">
                    <span class="cert-btn-text">Verify</span>
                    <svg class="cert-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="9 11 12 14 22 4"/>
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                    </svg>
                    <span class="cert-spinner"></span>
                </button>
            </form>
            <div class="cert-format-hint">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="16" x2="12" y2="12"/>
                    <line x1="12" y1="8" x2="12.01" y2="8"/>
                </svg>
                Format: <code>GNC/DHM/2024/001</code>
            </div>

            <!-- Result Area -->
            <div class="cert-result-area" id="certResultArea">
                <!-- Dynamically populated by JavaScript -->
            </div>
        </div>

    </div>
</section>

<script>
async function verifyCertificate(e) {
    e.preventDefault();

    const input = document.getElementById('certNumberInput');
    const btn = document.getElementById('certVerifyBtn');
    const resultArea = document.getElementById('certResultArea');
    const certNumber = input.value.trim();

    if (!certNumber) {
        input.focus();
        return;
    }

    // Show loading state
    btn.classList.add('loading');
    btn.disabled = true;
    resultArea.classList.remove('show');

    try {
        const response = await fetch('/verify-certificate.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ certificate_number: certNumber })
        });

        const result = await response.json();

        if (result.success && result.data) {
            const d = result.data;
            const isRevoked = d.status === 'revoked';
            const statusClass = isRevoked ? 'revoked' : 'valid';
            const statusTitle = isRevoked ? 'Certificate Revoked' : 'Certificate Verified';
            const statusDesc = isRevoked
                ? 'This certificate has been revoked by the institution.'
                : 'This certificate is authentic and valid.';
            const statusIcon = isRevoked
                ? '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>'
                : '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>';

            resultArea.innerHTML = `
                <div class="cert-result-card success">
                    <div class="cert-status-banner ${statusClass}">
                        <div class="cert-status-icon ${statusClass}">${statusIcon}</div>
                        <div class="cert-status-text">
                            <h4>${statusTitle}</h4>
                            <p>${statusDesc}</p>
                        </div>
                    </div>
                    <div class="cert-details-grid">
                        <div class="cert-detail-item">
                            <div class="cert-detail-label">Certificate No.</div>
                            <div class="cert-detail-value">${escapeHtml(d.certificate_number)}</div>
                        </div>
                        <div class="cert-detail-item">
                            <div class="cert-detail-label">Student Name</div>
                            <div class="cert-detail-value">${escapeHtml(d.student_name)}</div>
                        </div>
                        <div class="cert-detail-item">
                            <div class="cert-detail-label">Father's Name</div>
                            <div class="cert-detail-value">${escapeHtml(d.father_name)}</div>
                        </div>
                        <div class="cert-detail-item">
                            <div class="cert-detail-label">Program</div>
                            <div class="cert-detail-value">${escapeHtml(d.program)}</div>
                        </div>
                        <div class="cert-detail-item">
                            <div class="cert-detail-label">Roll Number</div>
                            <div class="cert-detail-value">${escapeHtml(d.roll_number || 'N/A')}</div>
                        </div>
                        <div class="cert-detail-item">
                            <div class="cert-detail-label">Batch Year</div>
                            <div class="cert-detail-value">${escapeHtml(d.batch_year)}</div>
                        </div>
                        <div class="cert-detail-item">
                            <div class="cert-detail-label">Passing Year</div>
                            <div class="cert-detail-value">${escapeHtml(d.passing_year)}</div>
                        </div>
                        <div class="cert-detail-item">
                            <div class="cert-detail-label">Grade / Division</div>
                            <div class="cert-detail-value">${escapeHtml(d.grade_or_division || 'N/A')}</div>
                        </div>
                        <div class="cert-detail-item">
                            <div class="cert-detail-label">Issue Date</div>
                            <div class="cert-detail-value">${escapeHtml(d.issue_date)}</div>
                        </div>
                        <div class="cert-detail-item">
                            <div class="cert-detail-label">Status</div>
                            <div class="cert-detail-value" style="color: ${isRevoked ? '#f59e0b' : '#10b981'}; text-transform: uppercase; letter-spacing: 0.5px;">
                                ${isRevoked ? '⚠ REVOKED' : '✓ VALID'}
                            </div>
                        </div>
                    </div>
                    <div class="cert-result-footer">
                        <span class="cert-result-footer-text">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            </svg>
                            Verified by Guru Nanak College, Dehradun
                        </span>
                        <button class="cert-print-btn" onclick="window.print()">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 6 2 18 2 18 9"/>
                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                                <rect x="6" y="14" width="12" height="8"/>
                            </svg>
                            Print
                        </button>
                    </div>
                </div>
            `;
        } else {
            // Not found
            resultArea.innerHTML = `
                <div class="cert-result-card error">
                    <div class="cert-status-banner not-found">
                        <div class="cert-status-icon not-found">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="15" y1="9" x2="9" y2="15"/>
                                <line x1="9" y1="9" x2="15" y2="15"/>
                            </svg>
                        </div>
                        <div class="cert-status-text">
                            <h4>Certificate Not Found</h4>
                            <p>${escapeHtml(result.message)}</p>
                        </div>
                    </div>
                    <div class="cert-error-body">
                        <p>The certificate number you entered does not match our records. Please double-check the number and try again.</p>
                        <p class="cert-error-contact">
                            Need help? Contact us at
                            <a href="mailto:tech@gnc.edu.in">tech@gnc.edu.in</a> or
                            <a href="tel:+918445968084">8445968084</a>
                        </p>
                    </div>
                </div>
            `;
        }

        resultArea.classList.add('show');
        resultArea.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

    } catch (error) {
        resultArea.innerHTML = `
            <div class="cert-result-card error">
                <div class="cert-status-banner not-found">
                    <div class="cert-status-icon not-found">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                    </div>
                    <div class="cert-status-text">
                        <h4>Connection Error</h4>
                        <p>Unable to reach the verification server. Please try again.</p>
                    </div>
                </div>
            </div>
        `;
        resultArea.classList.add('show');
    } finally {
        btn.classList.remove('loading');
        btn.disabled = false;
    }
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>
<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/seo.php';

$pageSeo = getSeoData('static', null, 'about');
require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Banner Section -->
<section class="kef-subpage-hero">
    <div class="container position-relative" style="z-index: 2;">
        <?= generateBreadcrumbs(['Home' => 'index.php', 'About Us' => 'about.php']) ?>
        <div class="row align-items-center mt-3 g-4">
            <div class="col-lg-8">
                <span class="badge bg-white bg-opacity-10 text-warning border border-white border-opacity-20 px-3 py-2 rounded-pill fw-bold text-uppercase mb-3" style="font-size: 11px;">
                    <i class="fa-solid fa-shield-halved me-1"></i> Certified &amp; Ethical Education Consultancy
                </span>
                <h1 class="fw-bold display-5 text-white mb-3">About Krishna Education Foundation</h1>
                <p class="lead text-white-50 mb-4" style="line-height: 1.7;">
                    Empowering Nepalese students to achieve their academic and professional ambitions through transparent admissions counseling, verified university partnerships, and dedicated scholarship facilitation.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <button class="btn btn-kef-asymmetric px-4 py-2.5" data-bs-toggle="modal" data-bs-target="#scholarshipFormModal">
                        <i class="fa-solid fa-user-graduate me-2"></i>Book Free Consultation
                    </button>
                    <a href="<?= h($basePath) ?>contact.php" class="btn btn-outline-light px-4 py-2.5 rounded-pill fw-semibold">
                        <i class="fa-solid fa-location-dot me-2"></i>Visit Biratnagar Office
                    </a>
                </div>
            </div>
            <div class="col-lg-4 d-none d-lg-block text-center">
                <div class="kef-glass-panel p-4">
                    <i class="fa-solid fa-award text-warning display-4 mb-3"></i>
                    <h5 class="fw-bold text-white mb-2">Student-First Approach</h5>
                    <p class="small text-white-50 mb-0">Committed to 100% transparent fee structures, direct university affiliations, and zero hidden processing charges.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission, Vision & Core Values -->
<section class="kef-section bg-cream border-bottom">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 p-4 border rounded-4 shadow-sm bg-white hover-lift">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 54px; height: 54px; background: var(--kef-cream); color: var(--kef-navy);">
                        <i class="fa-solid fa-compass fs-4"></i>
                    </div>
                    <h3 class="fw-bold text-primary fs-5 mb-2">Our Mission</h3>
                    <p class="text-muted small mb-0" style="line-height: 1.7;">
                        To provide accurate, unbiased, and comprehensive academic counseling to Nepalese students, ensuring seamless admissions into accredited institutions in India and overseas with maximum scholarship support.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 p-4 border rounded-4 shadow-sm bg-white hover-lift">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 54px; height: 54px; background: #FFF4EC; color: var(--kef-amber);">
                        <i class="fa-solid fa-eye fs-4"></i>
                    </div>
                    <h3 class="fw-bold text-primary fs-5 mb-2">Our Vision</h3>
                    <p class="text-muted small mb-0" style="line-height: 1.7;">
                        To be recognized as the most reliable, transparent, and student-centric educational advisory bureau in eastern Nepal, setting industry benchmarks for ethical counseling and documentation integrity.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 p-4 border rounded-4 shadow-sm bg-white hover-lift">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 54px; height: 54px; background: #ECFDF5; color: var(--kef-emerald);">
                        <i class="fa-solid fa-handshake-angle fs-4"></i>
                    </div>
                    <h3 class="fw-bold text-primary fs-5 mb-2">Our Values</h3>
                    <p class="text-muted small mb-0" style="line-height: 1.7;">
                        Integrity, transparency, student empathy, and relentless commitment to genuine guidance without commercial bias. We guide based on aptitude, merit, and career suitability.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Who We Are Section -->
<section class="kef-section bg-white border-bottom">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="kef-eyebrow">About Our Foundation</span>
                <h2 class="section-title mb-3">Dedicated to Transforming Dreams into Academic Reality</h2>
                <p class="text-muted mt-2" style="line-height: 1.8;">
                    <strong>Krishna Education Foundation (KEF)</strong> is an education consultancy established in Biratnagar, Nepal. We specialize in providing end-to-end guidance for higher education in recognized universities across India (Delhi NCR, Bangalore, Chennai, Punjab, Gujarat) as well as destinations like Australia, UK, USA, and Canada.
                </p>
                <p class="text-muted" style="line-height: 1.8;">
                    Choosing the right course and college is one of the most critical decisions a student makes. Our team of experienced counselors evaluates each student's academic background (+2, Diploma, or Bachelor's), personal interests, and financial budget to match them with accredited universities recognized by regulatory bodies like UGC, AICTE, INC, NMC, and PCI.
                </p>
                <ul class="list-unstyled text-muted small mb-4 d-flex flex-column gap-2">
                    <li class="d-flex align-items-center"><i class="fa-solid fa-circle-check text-success me-2"></i> Certified counselors with deep knowledge of Indian &amp; global education systems.</li>
                    <li class="d-flex align-items-center"><i class="fa-solid fa-circle-check text-success me-2"></i> Direct tie-ups with 100+ top universities and colleges across India.</li>
                    <li class="d-flex align-items-center"><i class="fa-solid fa-circle-check text-success me-2"></i> Guidance on merit and bilateral scholarships for Nepalese citizens.</li>
                    <li class="d-flex align-items-center"><i class="fa-solid fa-circle-check text-success me-2"></i> Assistance with hostel booking, local guardian setup, and travel orientation.</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <!-- High-Contrast Metric Tiles -->
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-4 rounded-4 text-center shadow h-100" style="background: linear-gradient(135deg, #142B5C 0%, #0B1B3E 100%); color: #ffffff;">
                            <div class="display-5 fw-bold mb-1 text-white">100+</div>
                            <p class="small mb-0 text-white-50 fw-semibold">Partner Universities</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-4 rounded-4 text-center shadow-sm border h-100" style="background: var(--kef-cream); border-color: var(--kef-border) !important;">
                            <div class="display-5 fw-bold mb-1 text-primary">100%</div>
                            <p class="small mb-0 text-muted fw-semibold">Transparent Fees</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-4 rounded-4 text-center shadow-sm border bg-white h-100">
                            <div class="display-5 fw-bold text-crimson mb-1">18+</div>
                            <p class="small mb-0 text-muted fw-semibold">Course Streams</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-4 rounded-4 text-center shadow h-100" style="background: linear-gradient(135deg, #8C151D 0%, #680B12 100%); color: #ffffff;">
                            <div class="display-5 fw-bold mb-1 text-white">24/7</div>
                            <p class="small mb-0 text-white-50 fw-semibold">Student Support</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Grid -->
<section class="kef-section bg-slate-soft">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="kef-eyebrow">Our Distinct Advantages</span>
            <h2 class="section-title text-center">Why Students &amp; Parents Trust KEF</h2>
            <p class="text-muted small mt-2 mb-0">We prioritize honest advisory over sales targets, ensuring every student makes a well-informed academic decision.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="card p-4 h-100 border rounded-4 shadow-sm bg-white hover-lift">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="p-3 rounded-3" style="background: var(--kef-cream); color: var(--kef-navy);"><i class="fa-solid fa-file-signature fs-4"></i></div>
                        <h4 class="fw-bold text-primary fs-6 mb-0">Official Admission Letters</h4>
                    </div>
                    <p class="text-muted small mb-0">Direct provisional offer letters and confirmation directly from university admissions directorates with zero middlemen ambiguity.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card p-4 h-100 border rounded-4 shadow-sm bg-white hover-lift">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="p-3 rounded-3" style="background: #FFF4EC; color: var(--kef-amber);"><i class="fa-solid fa-hand-holding-dollar fs-4"></i></div>
                        <h4 class="fw-bold text-primary fs-6 mb-0">Scholarship Advocacy</h4>
                    </div>
                    <p class="text-muted small mb-0">We assist eligible students in applying for merit-based fee waivers and institutional concessions of up to 50%–100% tuition coverage.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card p-4 h-100 border rounded-4 shadow-sm bg-white hover-lift">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="p-3 rounded-3" style="background: #ECFDF5; color: var(--kef-emerald);"><i class="fa-solid fa-building-columns fs-4"></i></div>
                        <h4 class="fw-bold text-primary fs-6 mb-0">Council Approvals Verification</h4>
                    </div>
                    <p class="text-muted small mb-0">We only recommend colleges whose programs are recognized by Nepal councils: Nepal Medical Council (NMC), Nursing Council (NNC), and Engineering Council (NEC).</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card p-4 h-100 border rounded-4 shadow-sm bg-white hover-lift">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="p-3 rounded-3" style="background: #EFF6FF; color: #2563EB;"><i class="fa-solid fa-bed fs-4"></i></div>
                        <h4 class="fw-bold text-primary fs-6 mb-0">Hostel &amp; Accommodation</h4>
                    </div>
                    <p class="text-muted small mb-0">Assistance with on-campus hygienic hostels (separate for boys &amp; girls) with verified Nepalese/North/South Indian food options.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card p-4 h-100 border rounded-4 shadow-sm bg-white hover-lift">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="p-3 rounded-3" style="background: #FEF2F2; color: var(--kef-crimson);"><i class="fa-solid fa-passport fs-4"></i></div>
                        <h4 class="fw-bold text-primary fs-6 mb-0">Border &amp; Travel Protocols</h4>
                    </div>
                    <p class="text-muted small mb-0">Detailed briefings on student documentation required for Indian border transit (Passport/Citizenship, College Letter) and overseas visa filing.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card p-4 h-100 border rounded-4 shadow-sm bg-white hover-lift">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="p-3 rounded-3" style="background: var(--kef-cream); color: var(--kef-navy);"><i class="fa-solid fa-phone-volume fs-4"></i></div>
                        <h4 class="fw-bold text-primary fs-6 mb-0">Continuous Guardian Support</h4>
                    </div>
                    <p class="text-muted small mb-0">Our support doesn't end at admission. We remain a point of contact for parents throughout the student's study tenure.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="kef-section kef-crimson-band text-center">
    <div class="container position-relative" style="z-index: 2;">
        <h2 class="fw-bold text-white display-6 mb-3">Ready to Discuss Your Academic Future?</h2>
        <p class="text-white-50 max-w-600 mx-auto mb-4">Book a 1-on-1 counseling session with our experienced education advisors at our Biratnagar office or online.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <button class="btn btn-light text-dark fw-bold px-4 py-2.5 rounded-pill shadow" data-bs-toggle="modal" data-bs-target="#scholarshipFormModal">
                <i class="fa-solid fa-paper-plane me-2 text-crimson"></i>Apply for Free Counseling
            </button>
            <?php
            $aboutRawPhone = $siteSettings['contact_phone'] ?? '+977-9907765812 / 977-9700519638';
            $aboutFirstPhone = trim(explode('/', $aboutRawPhone)[0]);
            ?>
            <a href="tel:<?= h(preg_replace('/[^0-9+]/', '', $aboutFirstPhone)) ?>" class="btn btn-outline-light px-4 py-2.5 rounded-pill fw-semibold">
                <i class="fa-solid fa-phone me-2"></i>Call <?= h($aboutRawPhone) ?>
            </a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

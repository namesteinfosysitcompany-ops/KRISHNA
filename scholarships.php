<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/seo.php';

$faqs = [
    [
        'q' => 'What scholarship percentages are available for Nepalese students in India?',
        'a' => 'Eligible Nepalese students can receive 25% to 100% merit-based tuition scholarships depending on +2 / SEE GPA, entrance exam performance, and early-admission institutional quotas across our partner universities.'
    ],
    [
        'q' => 'Do students need to pay extra charges for scholarship processing through KEF?',
        'a' => 'No. Krishna Education Foundation provides 100% free counseling and transparent scholarship guidance with direct official fee structures from partner universities.'
    ],
    [
        'q' => 'Are scholarships available for B.Sc. Nursing, B.Tech, and Management courses?',
        'a' => 'Yes. Most partner universities offer tiered merit waivers across Engineering (B.Tech), Nursing (B.Sc Nursing), Pharmacy (B.Pharm), Management (BBA/MBA), and IT (BCA/MCA).'
    ],
    [
        'q' => 'What documents are required to apply for a merit scholarship?',
        'a' => 'You will need your SEE & +2 academic transcripts/marksheets, character certificate, citizenship/passport copy, and recent passport-sized photographs.'
    ]
];

$pageSeo = getSeoData('static', null, 'scholarships');
$pageSeoExtra = ['faqs' => $faqs];
require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Banner -->
<section class="kef-subpage-hero">
    <div class="container position-relative" style="z-index: 2;">
        <?= generateBreadcrumbs(['Home' => 'index.php', 'Scholarships' => 'scholarships.php']) ?>
        <div class="row align-items-center mt-3 g-4">
            <div class="col-lg-8">
                <span class="badge bg-white bg-opacity-10 text-warning border border-white border-opacity-20 px-3 py-2 rounded-pill fw-bold text-uppercase mb-3" style="font-size: 11px;">
                    <i class="fa-solid fa-award me-1"></i> Merit &amp; Institutional Concessions
                </span>
                <h1 class="fw-bold display-5 text-white mb-3">Scholarships for Nepali Students in India &amp; Abroad</h1>
                <p class="lead text-white-50 mb-4" style="line-height: 1.7;">
                    Access merit-based tuition waivers (up to 50%–100%), bilateral embassy schemes, and early-bird university scholarships with transparent fee verification at Krishna Education Foundation.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <button class="btn btn-kef-asymmetric px-4 py-2.5" data-bs-toggle="modal" data-bs-target="#scholarshipFormModal" data-title="Apply for <span>Scholarship</span>">
                        <i class="fa-solid fa-paper-plane me-2"></i>Check Scholarship Eligibility
                    </button>
                    <a href="<?= h($basePath) ?>cities.php" class="btn btn-outline-light px-4 py-2.5 rounded-pill fw-semibold">
                        Browse Partner Universities
                    </a>
                </div>
            </div>
            <div class="col-lg-4 d-none d-lg-block text-center">
                <div class="kef-glass-panel p-4">
                    <div class="display-4 fw-bold text-warning mb-1">80%</div>
                    <h5 class="fw-bold text-white mb-1">Scholarship Success Rate</h5>
                    <p class="small text-white-50 mb-0">Merit waivers secured across 100+ partner universities in India &amp; global destinations.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Scholarship Categories -->
<section class="kef-section bg-cream border-bottom">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="kef-eyebrow">Funding Pathways</span>
            <h2 class="section-title text-center">Available Scholarship Programs</h2>
            <p class="text-muted mt-2 mb-0">We match your academic grades and stream preference with verified institutional fee waivers.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border rounded-4 p-4 bg-white shadow-sm h-100 hover-lift">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 52px; height: 52px; background: var(--kef-cream); color: var(--kef-crimson);">
                        <i class="fa-solid fa-graduation-cap fs-4"></i>
                    </div>
                    <h4 class="fw-bold text-primary fs-5 mb-2">University Merit Scholarships</h4>
                    <p class="text-muted small mb-0" style="line-height: 1.7;">
                        25% to 100% tuition fee waivers awarded by top Indian universities based on +2 / Diploma aggregate percentages and early enrollment dates.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border rounded-4 p-4 bg-white shadow-sm h-100 hover-lift">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 52px; height: 52px; background: #FFF4EC; color: var(--kef-amber);">
                        <i class="fa-solid fa-landmark fs-4"></i>
                    </div>
                    <h4 class="fw-bold text-primary fs-5 mb-2">Embassy &amp; Bilateral Schemes</h4>
                    <p class="text-muted small mb-0" style="line-height: 1.7;">
                        Guidance on ICCR, Study in India (SII), and bilateral scholarship quotas open to meritorious Nepalese applicants across central &amp; state universities.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border rounded-4 p-4 bg-white shadow-sm h-100 hover-lift">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 52px; height: 52px; background: #ECFDF5; color: var(--kef-emerald);">
                        <i class="fa-solid fa-earth-americas fs-4"></i>
                    </div>
                    <h4 class="fw-bold text-primary fs-5 mb-2">Global Merit Bursaries</h4>
                    <p class="text-muted small mb-0" style="line-height: 1.7;">
                        Vice-Chancellor and international entrance awards for students applying to Australia, UK (£1,500–£5,000), USA, and Canada universities.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="kef-section bg-white">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="kef-eyebrow">Common Questions</span>
            <h2 class="section-title text-center">Scholarship FAQ</h2>
        </div>
        <div class="accordion kef-step-accordion max-w-800 mx-auto" id="faqAccordionScholarships">
            <?php foreach ($faqs as $idx => $f): ?>
                <div class="accordion-item">
                    <h3 class="accordion-header" id="headingSch<?= $idx ?>">
                        <button class="accordion-button <?= $idx !== 0 ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSch<?= $idx ?>" aria-expanded="<?= $idx === 0 ? 'true' : 'false' ?>">
                            <span class="kef-step-num">0<?= $idx + 1 ?></span>
                            <span><?= h($f['q']) ?></span>
                        </button>
                    </h3>
                    <div id="collapseSch<?= $idx ?>" class="accordion-collapse collapse <?= $idx === 0 ? 'show' : '' ?>" data-bs-parent="#faqAccordionScholarships">
                        <div class="accordion-body text-muted small" style="padding-left: 68px; line-height: 1.7;">
                            <?= h($f['a']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

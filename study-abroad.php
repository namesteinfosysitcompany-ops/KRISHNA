<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';

// Fetch study-abroad page content
$pageData = null;
if (isset($pdo)) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM pages WHERE slug = 'study-abroad' LIMIT 1");
        $stmt->execute();
        $pageData = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Fallback
    }
}

// Fallbacks
$pageTitle = $pageData['title'] ?? 'Study Abroad';
$heroTitle = $pageData['hero_title'] ?? 'Study Abroad';
$heroSubtitle = $pageData['hero_subtitle'] ?? 'Launch your global career by securing admissions in top universities and colleges across the world. Discover high-quality learning, multicultural campuses, and immense post-study work opportunities.';
$benefits = [];
$destinations = [];
$steps = [];

if ($pageData && !empty($pageData['content'])) {
    $content = json_decode($pageData['content'], true);
    $benefits = $content['benefits'] ?? [];
    $destinations = $content['destinations'] ?? [];
    $steps = $content['steps'] ?? [];
} else {
    // Defaults
    $benefits = [
        ['title' => 'Academic Excellence', 'icon' => 'fa-graduation-cap', 'text' => 'Gain access to advanced curriculums, cutting-edge labs, and highly distinguished faculty members driving innovation.'],
        ['title' => 'Global Employability', 'icon' => 'fa-briefcase', 'text' => 'Foreign degrees hold massive weight with multinational corporations, equipping you for top salaries and career paths.'],
        ['title' => 'Cross-Cultural Exposure', 'icon' => 'fa-globe', 'text' => 'Build lifelong connections with peers from all continents, developing a truly global outlook and independent life skills.'],
        ['title' => 'Language & Growth', 'icon' => 'fa-language', 'text' => 'Polish your language fluency while gaining standard adaptability traits highly sought in competitive industries.']
    ];
    $destinations = [
        [
            'country' => 'United States of America',
            'code' => 'USA',
            'flag' => 'fa-flag-usa',
            'img' => 'https://images.unsplash.com/photo-1501594907352-04cda38ebc29?w=600&auto=format&fit=crop&q=60',
            'desc' => 'Home to Ivy League universities and world-renowned research facilities offering top-tier STEM and business majors.',
            'benefits' => 'OPT work opportunities, top-ranked institutions, diverse cultural landscape.'
        ],
        [
            'country' => 'United Kingdom',
            'code' => 'UK',
            'flag' => 'fa-landmark',
            'img' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?w=600&auto=format&fit=crop&q=60',
            'desc' => 'Deep academic history with accelerated degree paths (3-year Bachelor, 1-year Master) recognized globally.',
            'benefits' => '2-year post-study work visa (Graduate Route), fast-track graduation, rich culture.'
        ],
        [
            'country' => 'Canada',
            'code' => 'CA',
            'flag' => 'fa-leaf',
            'img' => 'https://images.unsplash.com/photo-1507608869274-d3177c8bb4c7?w=600&auto=format&fit=crop&q=60',
            'desc' => 'Highly welcoming policies, stunning natural environments, and premium quality of life with affordable living.',
            'benefits' => 'Post-Graduation Work Permit (PGWP), pathways to Permanent Residency (PR), safe campus life.'
        ],
        [
            'country' => 'Australia',
            'code' => 'AU',
            'flag' => 'fa-austral-sign',
            'img' => 'https://images.unsplash.com/photo-1523482580672-f109ba8cb9be?w=600&auto=format&fit=crop&q=60',
            'desc' => 'Vibrant cities, world-class teaching standards, and extensive student support with top career prospects.',
            'benefits' => 'Extended post-study work options, sunshine & great beaches, strong economy.'
        ]
    ];
    $steps = [
        ['title' => 'Step 1: Consultation & Target Setting', 'text' => 'Evaluate academic credentials and map them to preferred countries, courses, and financial budgets.'],
        ['title' => 'Step 2: English Proficiency Tests', 'text' => 'Enroll in test prep classes (IELTS/PTE/TOEFL) and secure competitive bands needed for visa requirements.'],
        ['title' => 'Step 3: Document Compilation & Application', 'text' => 'Prepare Statements of Purpose (SOP), letters of recommendation, and submit applications to shortlist universities.'],
        ['title' => 'Step 4: Visa Processing & Flight', 'text' => 'Compile financial documentations, clear visa interviews, attend pre-departure orientations, and fly!']
    ];
}
?>

<?php
$extraCountries = [
    [
        'country'  => 'India',
        'code'     => 'IN',
        'region'   => 'asia',
        'meta'     => 'South Asia &bull; Direct Merit Aid',
        'img'      => 'assets/images/world/india.jpg',
        'url'      => 'study-in-india.php',
        'desc'     => 'Top NAAC &amp; NIRF accredited universities with council-approved Nursing, Medical, Engineering, and Management seats.',
        'benefits' => 'Up to 80%+ merit scholarships, close cultural ties, zero IELTS required.',
    ],
    [
        'country'  => 'Bangladesh',
        'code'     => 'BD',
        'region'   => 'asia',
        'meta'     => 'South Asia &bull; Medical &amp; MBBS',
        'img'      => 'assets/images/world/bangladesh.jpg',
        'url'      => 'study-abroad-detail.php?code=BD',
        'desc'     => 'NMC &amp; BMDC recognized medical colleges offering clinical excellence, English-medium instruction, and affordable tuition.',
        'benefits' => 'SAARC quota seats, streamlined MEC eligibility documentation, practical hospital rotations.',
    ],
    [
        'country'  => 'Europe',
        'code'     => 'EU',
        'region'   => 'europe',
        'meta'     => 'Schengen Area &bull; Research &amp; Tech',
        'img'      => 'assets/images/world/europe.jpg',
        'url'      => 'study-abroad-detail.php?code=EU',
        'desc'     => 'English-taught bachelor and master degrees across Germany, Denmark, and European hubs with low tuition fees.',
        'benefits' => 'Public university fee waivers, Schengen mobility, post-study residence options.',
    ],
];

$visualMap = [
    'USA' => ['url' => 'study-in-usa.php',       'img' => 'assets/images/world/usa.jpg',       'region' => 'english', 'meta' => 'North America &bull; 3-Yr STEM OPT'],
    'US'  => ['url' => 'study-in-usa.php',       'img' => 'assets/images/world/usa.jpg',       'region' => 'english', 'meta' => 'North America &bull; 3-Yr STEM OPT'],
    'UK'  => ['url' => 'study-in-uk.php',        'img' => 'assets/images/world/uk.jpg',        'region' => 'europe',  'meta' => 'United Kingdom &bull; 2-Yr Graduate Visa'],
    'CA'  => ['url' => 'study-in-canada.php',    'img' => 'assets/images/world/canada.jpg',    'region' => 'english', 'meta' => 'North America &bull; Up to 3-Yr PGWP'],
    'AU'  => ['url' => 'study-in-australia.php', 'img' => 'assets/images/world/australia.jpg', 'region' => 'english', 'meta' => 'Oceania &bull; Subclass 485 Rights'],
];

$enrichedDestinations = [];
$seenCodes = [];
foreach ($destinations as $dest) {
    $c = strtoupper(trim((string)($dest['code'] ?? '')));
    $seenCodes[$c] = true;
    $v = $visualMap[$c] ?? ['url' => 'study-abroad-detail.php?code=' . urlencode($c ?: 'USA'), 'img' => $dest['img'], 'region' => 'english', 'meta' => 'Global Partner &bull; Admissions Open'];
    $localRel = $v['img'];
    $imgResolved = (strpos($localRel, 'http') !== 0 && file_exists(__DIR__ . '/' . $localRel))
        ? ($basePath . $localRel)
        : $dest['img'];
    $enrichedDestinations[] = [
        'title'    => $dest['country'] ?? $c,
        'code'     => $c,
        'region'   => $v['region'],
        'meta'     => $v['meta'],
        'img'      => $imgResolved,
        'url'      => $basePath . $v['url'],
        'desc'     => $dest['desc'] ?? '',
        'benefits' => $dest['benefits'] ?? '',
    ];
}

foreach ($extraCountries as $ex) {
    if (!isset($seenCodes[$ex['code']])) {
        $enrichedDestinations[] = [
            'title'    => $ex['country'],
            'code'     => $ex['code'],
            'region'   => $ex['region'],
            'meta'     => $ex['meta'],
            'img'      => $basePath . $ex['img'],
            'url'      => $basePath . $ex['url'],
            'desc'     => $ex['desc'],
            'benefits' => $ex['benefits'],
        ];
    }
}
?>

<!-- High-Contrast Navy-Crimson Subpage Header (Fixes light-on-light contrast cleanly) -->
<section class="kef-subpage-hero">
    <div class="container position-relative" style="z-index: 2;">
        <?= generateBreadcrumbs(['Home' => 'index.php', 'Study Abroad Destinations' => 'study-abroad.php']) ?>
        <div class="row align-items-end mt-3 g-4">
            <div class="col-lg-8">
                <span class="badge bg-white bg-opacity-10 text-warning border border-white border-opacity-25 rounded-pill px-3 py-1.5 mb-2" style="font-size: 11px;">
                    <i class="fa-solid fa-earth-asia me-1"></i> Global Education Pathways
                </span>
                <h1 class="fw-bold display-5 text-white mb-2"><?= h($heroTitle) ?> Destinations</h1>
                <p class="lead text-white-50 mb-0" style="line-height: 1.7; max-width: 660px;">
                    <?= h($heroSubtitle) ?>
                </p>
            </div>
            <div class="col-lg-4 d-flex flex-wrap gap-2 justify-content-lg-end">
                <a href="#explore-universities" class="btn btn-outline-light rounded-pill px-4 py-2 fw-semibold">
                    <i class="fa-solid fa-building-columns me-2"></i>Explore Universities
                </a>
                <button type="button" class="btn btn-kef-asymmetric px-4 py-2" data-bs-toggle="modal" data-bs-target="#scholarshipFormModal">
                    <i class="fa-solid fa-user-graduate me-2"></i>Free Counseling
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Editorial Cream Destination Gallery (Inspired by minimalist destination grid UX) -->
<section class="kef-section bg-cream kef-dest-archive-band">
    <div class="container">
        <!-- Region Filter Toolbar + Counter -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 pb-2 border-bottom border-dark border-opacity-10">
            <div class="kef-dest-filter-group d-flex flex-wrap gap-2" role="tablist" aria-label="Filter study destinations by region">
                <button type="button" class="kef-filter-pill active" data-region="all">All Destinations</button>
                <button type="button" class="kef-filter-pill" data-region="asia">India &amp; South Asia</button>
                <button type="button" class="kef-filter-pill" data-region="english">USA, Canada &amp; Australia</button>
                <button type="button" class="kef-filter-pill" data-region="europe">UK &amp; Europe</button>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-3">
                <div class="small text-muted fw-semibold" id="kefDestCount">
                    Showing <?= count($enrichedDestinations) ?> Study Destinations
                </div>
                <a href="#explore-universities" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                    <i class="fa-solid fa-building-columns me-1"></i>Explore Universities
                </a>
            </div>
        </div>

        <!-- Balanced 3-Column Destination Card Grid -->
        <div class="row g-4" id="kefDestArchiveGrid">
            <?php foreach ($enrichedDestinations as $item): ?>
                <div class="col-12 col-md-6 col-lg-4 kef-dest-col" data-region="<?= h($item['region']) ?>">
                    <a href="<?= h($item['url']) ?>" class="kef-dest-archive-card text-decoration-none" data-country="<?= h($item['title']) ?>">
                        <div class="kef-dest-archive-media">
                            <img src="<?= h($item['img']) ?>" alt="Study in <?= h($item['title']) ?>" loading="lazy" onerror="this.onerror=null;this.src='<?= h($basePath) ?>assets/images/amity.png';">
                            <span class="kef-dest-code-chip"><?= h($item['code']) ?></span>
                        </div>
                        <div class="kef-dest-archive-body">
                            <div class="kef-dest-archive-meta"><?= $item['meta'] ?></div>
                            <h3 class="kef-dest-archive-title"><?= h($item['title']) ?></h3>
                            <?php if (!empty($item['desc'])): ?>
                                <p class="kef-dest-archive-desc mb-3"><?= h(strip_tags(html_entity_decode($item['desc'], ENT_QUOTES, 'UTF-8'))) ?></p>
                            <?php endif; ?>
                            <div class="kef-dest-archive-foot">
                                <span>Explore Admission Guide</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

<?php
require_once __DIR__ . '/includes/study_abroad_requirements.php';
?>
        <!-- About Block inside Main Destinations Showcase -->
        <div class="about-block-wrap mt-5 mb-0">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="kef-eyebrow mb-2"><i class="fa-solid fa-award"></i> Personalized Guidance</span>
                    <h2 class="about-block-title">About <span><?= h($siteSettings['site_name'] ?? 'Krishna Education Foundation') ?></span></h2>
                    <p class="about-block-text mb-3">
                        At <?= h($siteSettings['site_name'] ?? 'Krishna Education Foundation') ?>, we specialize in guiding students and professionals through international higher education. From Biratnagar to leading campuses worldwide, we offer tailored academic shortlisting, scholarship advocacy, and transparent documentation support throughout your study journey.
                    </p>
                    <div class="row g-3 mt-1">
                        <?php foreach (array_slice($benefits, 0, 4) as $ben): ?>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-start gap-3 p-3 rounded-3 bg-white border">
                                    <div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 34px; height: 34px; background: rgba(168,28,36,0.08); color: var(--kef-crimson);">
                                        <i class="fa-solid <?= h($ben['icon'] ?? 'fa-check') ?> small"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-primary" style="font-size: 13px;"><?= h($ben['title']) ?></div>
                                        <div class="text-muted" style="font-size: 11.5px; line-height: 1.45;"><?= h($ben['text']) ?></div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-lg-4 about-block-logo-col text-center">
                    <?php
                    $logoUrl = function_exists('kefResolveExistingLogo')
                        ? kefResolveExistingLogo($siteSettings ?? [], $basePath, false)
                        : $basePath . 'assets/images/logo-full.png';
                    ?>
                    <div class="bg-white rounded-4 p-4 shadow-sm border d-inline-flex flex-column align-items-center gap-3 w-100">
                        <img src="<?= h($logoUrl) ?>" alt="Krishna Education Foundation Logo" class="img-fluid" style="max-height: 72px; width: auto; object-fit: contain;">
                        <button type="button" class="btn btn-kef-asymmetric w-100 py-2.5" data-bs-toggle="modal" data-bs-target="#scholarshipFormModal">
                            Apply Free Counseling <i class="fa-solid fa-arrow-right ms-1"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
// Render Complete Side-by-Side Requirements Comparison, Docs Checklist, Process Steps, FAQs & Consultation
kefRenderStudyAbroadHubSections($basePath, $steps ?? [], $siteSettings ?? []);
?>

<!-- Bottom Intake & Scholarship Newsletter Strip -->
<section class="py-5 bg-white pt-0">
    <div class="container">
        <div class="orange-newsletter-section text-center mb-0">
            <div class="orange-newsletter-waves"></div>
            <div class="newsletter-title-wrap">
                <h2 class="newsletter-title">Subscribe for Intake &amp; Scholarship Alerts</h2>
                <div class="newsletter-title-underline"></div>
            </div>
            <div class="newsletter-form-wrap">
                <form id="subscribe_form">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                    <input type="hidden" name="action" value="subscribe">
                    <div class="newsletter-input-group">
                        <input type="email" name="email" class="newsletter-input" placeholder="Enter your email address" required>
                        <button type="submit" id="submit_subscribe_form" class="newsletter-submit-btn">Subscribe</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Region filter & Modal Country Pre-fill Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.kef-filter-pill[data-region]');
    const destCols = document.querySelectorAll('.kef-dest-col');
    const destCountEl = document.getElementById('kefDestCount');

    filterButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const region = this.getAttribute('data-region') || 'all';
            filterButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            let visible = 0;
            destCols.forEach(col => {
                const match = (region === 'all' || col.getAttribute('data-region') === region);
                col.classList.toggle('d-none', !match);
                if (match) visible++;
            });
            if (destCountEl) {
                destCountEl.textContent = 'Showing ' + visible + ' Study Destination' + (visible === 1 ? '' : 's');
            }
        });
    });

    const countryCards = document.querySelectorAll('.kef-dest-archive-card');
    countryCards.forEach(card => {
        card.addEventListener('click', function() {
            const countryName = this.getAttribute('data-country') || '';
            const countrySelect = document.querySelector('select[name="interested_country"]');
            if (countrySelect && countryName) {
                for (let option of countrySelect.options) {
                    if (option.value.toLowerCase() === countryName.toLowerCase() ||
                        option.text.toLowerCase() === countryName.toLowerCase()) {
                        countrySelect.value = option.value;
                        break;
                    }
                }
            }
        });
    });
});
</script>

<?php
require_once __DIR__ . '/includes/footer.php';
?>

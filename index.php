<?php
require_once __DIR__ . '/includes/db.php';
if (file_exists(__DIR__ . '/includes/seo.php')) { require_once __DIR__ . '/includes/seo.php'; }

$pageSeo = getSeoData('static', null, 'home');
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/institutions.php';

// Fetch data from database (read-only)
$courses = [];
$guides = [];
$funFacts = [];
$countries = [];

if (isset($pdo)) {
    try {
        $stmtC = $pdo->query('SELECT * FROM course_streams ORDER BY display_order ASC, name ASC');
        $courses = $stmtC->fetchAll(PDO::FETCH_ASSOC);

        $stmtG = $pdo->query("SELECT id, title, publish_date as date, image_path as img, slug, summary as `desc` FROM guides WHERE status = 'published' ORDER BY publish_date DESC, id DESC");
        $guides = $stmtG->fetchAll(PDO::FETCH_ASSOC);

        $stmtF = $pdo->query('SELECT * FROM fun_facts ORDER BY display_order ASC');
        $funFacts = $stmtF->fetchAll(PDO::FETCH_ASSOC);

        $stmtCo = $pdo->query('SELECT * FROM countries WHERE is_active = 1 ORDER BY display_order ASC, name ASC');
        $countries = $stmtCo->fetchAll(PDO::FETCH_ASSOC);

        $stmtBa = $pdo->query('SELECT * FROM bank_accounts WHERE is_active = 1 ORDER BY display_order ASC, bank_name ASC');
        $bankAccounts = $stmtBa->fetchAll(PDO::FETCH_ASSOC);

        $stmtRev = $pdo->query("SELECT * FROM reviews WHERE status = 'Approved' ORDER BY created_at DESC");
        $homeReviews = $stmtRev->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Fallback
    }
}
$bankAccounts = $bankAccounts ?? [];
$homeReviews = $homeReviews ?? [];

if (empty($homeReviews)) {
    $homeReviews = [
        [
            'id' => 1,
            'name' => 'Yugandhar Yadav',
            'course_college' => 'B.Tech CSE (SRM University)',
            'rating' => 5,
            'title' => 'Exceptional Guidance & Support!',
            'comment' => 'Krishna Education Foundation guided me through every step of my admission process to SRM University. They helped me secure a scholarship and made the documentation smooth and hassle-free!',
            'avatar' => 'assets/images/counselor.png',
            'created_at' => '2026-05-10 10:00:00'
        ],
        [
            'id' => 2,
            'name' => 'Aayush Shrestha',
            'course_college' => 'B.Sc Nursing (Chandigarh University)',
            'rating' => 5,
            'title' => 'Best Consultancy for India',
            'comment' => 'I am currently studying Nursing in India thanks to KEF. Their admission advisors were available 24/7 to clear all my doubts about fees, hostel facilities, and travel guidance.',
            'avatar' => 'assets/images/kimg.png',
            'created_at' => '2026-04-18 14:30:00'
        ],
        [
            'id' => 3,
            'name' => 'Pooja Karki',
            'course_college' => 'BBA (Lovely Professional University)',
            'rating' => 5,
            'title' => 'Transparent & Very Helpful Team',
            'comment' => 'Transparent advice without any hidden charges. Krishna Education Foundation made my dream of pursuing higher education in India a reality.',
            'avatar' => 'assets/images/counselor.png',
            'created_at' => '2026-03-22 11:15:00'
        ],
        [
            'id' => 4,
            'name' => 'Rohan Sah',
            'course_college' => 'B.Pharm (Bangalore University)',
            'rating' => 5,
            'title' => 'Hassle-free Admission Process',
            'comment' => 'Great experience! Got my college seat reserved quickly with full guidance regarding eligibility and document attestation.',
            'avatar' => 'assets/images/kimg.png',
            'created_at' => '2026-02-14 09:45:00'
        ]
    ];
}

$heroBgUrl = function_exists('kefResolveImageUrl')
    ? kefResolveImageUrl($siteSettings['hero_banner_image'] ?? '', $basePath, 'assets/images/amity.png')
    : ($basePath . 'assets/images/amity.png');
$heroVideoEnabled = !isset($siteSettings['hero_video_enabled']) || $siteSettings['hero_video_enabled'] === '1';
$heroVideoRel = !empty($siteSettings['hero_video_path']) ? trim((string)$siteSettings['hero_video_path']) : 'assets/videos/hero-bg.mp4';
$heroVideoUrl = ($heroVideoEnabled && function_exists('kefResolveVideoUrl'))
    ? kefResolveVideoUrl($heroVideoRel, $basePath, 'assets/videos/hero-bg.mp4')
    : '';
$hasHeroVideo = ($heroVideoEnabled && $heroVideoUrl !== '');
$heroVideoExt = strtolower(pathinfo(parse_url($heroVideoRel, PHP_URL_PATH) ?: '', PATHINFO_EXTENSION));
$heroVideoMime = $heroVideoExt === 'webm' ? 'video/webm' : ($heroVideoExt === 'ogg' ? 'video/ogg' : 'video/mp4');
$heroVideoMuted = !isset($siteSettings['hero_video_muted']) || $siteSettings['hero_video_muted'] === '1';
$heroVideoLoop = !isset($siteSettings['hero_video_loop']) || $siteSettings['hero_video_loop'] === '1';
?>

<!-- 1. Editorial Full-Bleed Video Hero with Frosted Glass Panel & Docked Trust Bar -->
<section class="kef-hero-banner" <?= !$hasHeroVideo ? 'style="background-image: url(\'' . h($heroBgUrl) . '\');"' : '' ?>>
    <?php if ($hasHeroVideo): ?>
        <video class="kef-hero-video" autoplay <?= $heroVideoMuted ? 'muted' : '' ?> <?= $heroVideoLoop ? 'loop' : '' ?> playsinline preload="auto" poster="<?= h($heroBgUrl) ?>" aria-hidden="true">
            <source src="<?= h($heroVideoUrl) ?>" type="<?= h($heroVideoMime) ?>">
        </video>
    <?php endif; ?>
    <div class="kef-hero-overlay"></div>
    <div class="kef-hero-pattern"></div>

    <div class="container kef-hero-content">
        <div class="row align-items-end g-4">
            <!-- Left Editorial Typography & Search Stack -->
            <div class="col-12 col-lg-7 kef-hero-left-col">
                <div class="kef-hero-badge">
                    <span class="kef-cee-live-dot"></span>
                    <span><?= h(!empty($siteSettings['hero_badge_text']) ? $siteSettings['hero_badge_text'] : 'MOEST Approved • Study in India & Global') ?></span>
                </div>

                <h1 class="kef-hero-title">
                    <?php
                        $title = !empty($siteSettings['hero_title']) ? $siteSettings['hero_title'] : "Unlock Your Full\nEducational Potential in India and Abroad";
                        $styledTitle = nl2br(h(trim($title)));
                        $styledTitle = str_replace(
                            ['Educational Potential', 'Study in India'],
                            ['<span class="kef-highlight">Educational Potential</span>', '<span class="kef-highlight">Study in India</span>'],
                            $styledTitle
                        );
                        echo $styledTitle;
                    ?>
                </h1>

                <p class="kef-hero-subtitle">
                    <?= h(!empty($siteSettings['hero_subtitle']) ? $siteSettings['hero_subtitle'] : 'Maximize your potential and reach new academic peaks with our expert guidance, university listings, and scholarships every step of the way.') ?>
                </p>

                <!-- Attractive Frosted-Ring Pill Search Capsule -->
                <form action="<?= h($basePath) ?>cities.php" method="GET" class="kef-hero-search-bar kef-hero-search-grid" id="heroSearchForm">
                    <div class="kef-search-scope-wrap">
                        <select id="heroSearchScope" class="form-select kef-hero-search-select" aria-label="Search Category">
                            <option value="cities.php" selected>Universities</option>
                            <option value="courses.php">Courses</option>
                            <option value="guides.php">Guides</option>
                        </select>
                    </div>
                    <div class="kef-search-input-wrap">
                        <i class="fa-solid fa-magnifying-glass kef-search-leading-icon" aria-hidden="true"></i>
                        <input type="text" name="search" class="form-control kef-hero-search-input" placeholder="Search colleges, courses, cities..." aria-label="Search programs and colleges">
                    </div>
                    <button type="submit" class="btn btn-kef-asymmetric kef-hero-search-btn d-inline-flex align-items-center justify-content-center gap-2">
                        <span>Search</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </form>

                <!-- Quick Discovery Chips -->
                <div class="kef-popular-chips">
                    <span class="small text-white-50 fw-semibold me-1">Popular:</span>
                    <a href="<?= h($basePath) ?>cee-result.php" class="kef-glass-chip kef-chip-cee">
                        <i class="fa-solid fa-square-poll-vertical text-warning"></i>
                        <span>CEE Result 2027</span>
                    </a>
                    <a href="<?= h($basePath) ?>courses.php" class="kef-glass-chip">Engineering</a>
                    <a href="<?= h($basePath) ?>courses.php" class="kef-glass-chip">Nursing</a>
                    <a href="<?= h($basePath) ?>courses.php" class="kef-glass-chip">Management</a>
                    <a href="<?= h($basePath) ?>courses.php" class="kef-glass-chip">IT &amp; CS</a>
                </div>
            </div>

            <!-- Right Open Live-Video Stage + Compact Bottom-Right Frosted Highlight -->
            <?php if (!isset($siteSettings['hero_spotlight_enabled']) || $siteSettings['hero_spotlight_enabled'] === '1'): ?>
            <div class="col-12 col-lg-5 d-none d-lg-flex justify-content-end">
                <div class="kef-hero-spotlight-card">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="kef-cee-live-dot" style="background-color: #4ADE80;"></span>
                        <span class="text-uppercase fw-bold" style="font-size: 10.5px; letter-spacing: 0.08em; color: #FDE68A;"><?= h(!empty($siteSettings['hero_spotlight_badge']) ? $siteSettings['hero_spotlight_badge'] : '2026–27 Admissions') ?></span>
                    </div>
                    <div class="fw-bold text-white mb-1" style="font-size: 16px; line-height: 1.3;">
                        <?= h(!empty($siteSettings['hero_spotlight_title']) ? $siteSettings['hero_spotlight_title'] : 'Up to 80%+ Merit Scholarships') ?>
                    </div>
                    <p class="text-white-50 mb-3" style="font-size: 12px; line-height: 1.5;">
                        <?= h(!empty($siteSettings['hero_spotlight_desc']) ? $siteSettings['hero_spotlight_desc'] : 'Direct offer letters from top NAAC & NIRF accredited Indian universities.') ?>
                    </p>
                    <button type="button" data-bs-toggle="modal" data-bs-target="#scholarshipFormModal" class="btn btn-sm btn-kef-asymmetric px-3 py-1.5 w-100 d-inline-flex align-items-center justify-content-center gap-2" style="font-size: 12.5px;">
                        <span><?= h(!empty($siteSettings['hero_spotlight_btn']) ? $siteSettings['hero_spotlight_btn'] : 'Apply Free Counseling') ?></span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Sleek Edge-to-Edge Frosted Trust Dock -->
    <div class="kef-hero-dock">
        <div class="container">
            <div class="row g-2 g-md-0 align-items-center">
                <div class="col-4">
                    <div class="kef-dock-item">
                        <div class="kef-hero-trust-icon"><i class="fa-solid fa-building-columns"></i></div>
                        <div class="kef-dock-text lh-sm">
                            <div class="fw-bold text-white kef-dock-title"><?= h(!empty($siteSettings['hero_trust_1_title']) ? $siteSettings['hero_trust_1_title'] : '100+ Partner') ?></div>
                            <div class="text-white-50 kef-dock-sub"><?= h(!empty($siteSettings['hero_trust_1_sub']) ? $siteSettings['hero_trust_1_sub'] : 'Top Universities') ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="kef-dock-item kef-dock-mid">
                        <div class="kef-hero-trust-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                        <div class="kef-dock-text lh-sm">
                            <div class="fw-bold text-white kef-dock-title"><?= h(!empty($siteSettings['hero_trust_2_title']) ? $siteSettings['hero_trust_2_title'] : '100% Free') ?></div>
                            <div class="text-white-50 kef-dock-sub"><?= h(!empty($siteSettings['hero_trust_2_sub']) ? $siteSettings['hero_trust_2_sub'] : 'Counseling') ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="kef-dock-item">
                        <div class="kef-hero-trust-icon"><i class="fa-solid fa-award"></i></div>
                        <div class="kef-dock-text lh-sm">
                            <div class="fw-bold text-white kef-dock-title"><?= h(!empty($siteSettings['hero_trust_3_title']) ? $siteSettings['hero_trust_3_title'] : 'Govt. Approved') ?></div>
                            <div class="text-white-50 kef-dock-sub"><?= h(!empty($siteSettings['hero_trust_3_sub']) ? $siteSettings['hero_trust_3_sub'] : 'Consultancy') ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Deep Crimson Intro & Impact Metrics Band -->
<?php if (!isset($siteSettings['about_section_enabled']) || $siteSettings['about_section_enabled'] === '1'):
    $aboutImgUrl = function_exists('kefResolveImageUrl')
        ? kefResolveImageUrl($siteSettings['about_image'] ?? '', $basePath, 'assets/images/kef-promoter-badge.png')
        : ($basePath . 'assets/images/kef-promoter-badge.png');
?>
<section class="kef-section kef-crimson-band" id="about-kef-overview">
    <div class="container position-relative" style="z-index: 2;">
        <div class="row align-items-center g-4 g-lg-5">
            <!-- Left Column: Title, Subtitle & Office Showcase Frame -->
            <div class="col-12 col-lg-5">
                <span class="badge bg-white bg-opacity-10 text-warning border border-white border-opacity-25 rounded-pill px-3 py-1.5 mb-2" style="font-size: 11px;">
                    <i class="fa-solid fa-star me-1"></i> <?= h(!empty($siteSettings['about_badge_text']) ? $siteSettings['about_badge_text'] : 'A Reflection of Our Commitment to Excellence') ?>
                </span>
                <h2 class="kef-section-title text-white mb-1" style="font-size: clamp(1.55rem, 2.3vw, 2.05rem);">
                    <?= h(!empty($siteSettings['about_title']) ? $siteSettings['about_title'] : 'The Best Educational Consultancy in Nepal') ?>
                </h2>
                <p class="text-white-50 mb-3" style="font-size: 14px;">
                    <?= h(!empty($siteSettings['about_subtitle']) ? $siteSettings['about_subtitle'] : ('Unlock Your Potential with ' . ($siteSettings['site_name'] ?? 'Krishna Education Foundation'))) ?>
                </p>

                <div class="kef-promoter-emblem-stage">
                    <div class="kef-promoter-badge-wrap">
                        <img src="<?= h($aboutImgUrl) ?>" alt="<?= h($siteSettings['about_card_title'] ?? 'Krishna Education Foundation') ?>" class="kef-promoter-badge-img">
                    </div>
                    <div class="kef-promoter-meta-bar">
                        <div>
                            <div class="fw-bold text-white" style="font-size: 13px;"><?= h(!empty($siteSettings['about_card_title']) ? $siteSettings['about_card_title'] : 'Krishna Education Foundation') ?></div>
                            <div class="text-white-50" style="font-size: 11px;"><?= h(!empty($siteSettings['about_card_subtitle']) ? $siteSettings['about_card_subtitle'] : 'College Road, Biratnagar, Morang Nepal • Guiding Minds') ?></div>
                        </div>
                        <span class="badge bg-warning text-dark rounded-pill px-2.5 py-1 fw-bold flex-shrink-0" style="font-size: 10px;"><?= h(!empty($siteSettings['about_card_badge']) ? $siteSettings['about_card_badge'] : 'Admissions 2026') ?></span>
                    </div>
                </div>
            </div>

            <!-- Right Column: Narrative, Read More Toggle, 4-Column Impact Row & CTAs -->
            <div class="col-12 col-lg-7">
                <p class="text-white mb-2" style="line-height: 1.78; font-size: 15.5px; color: rgba(255, 255, 255, 0.90) !important;">
                    <?php if (!empty($siteSettings['about_description'])): ?>
                        <?= nl2br(h($siteSettings['about_description'])) ?>
                    <?php else: ?>
                        <?= h($siteSettings['footer_about'] ?? 'Krishna Education Foundation is a premier education consultancy helping Nepalese students pursue quality education in India and abroad. Guiding Minds, Growing Futures.') ?>
                        Backed by experienced admissions advisors in Biratnagar and verified university partnerships across India, Australia, the UK, the USA, Canada, and Bangladesh, we support you through eligibility assessment, transparent fee structures, documentation, and scholarship guidance in one structured pathway.
                    <?php endif; ?>
                </p>

                <div class="collapse" id="kefIntroExtended">
                    <p class="mb-3" style="line-height: 1.75; font-size: 14.5px; color: rgba(255, 255, 255, 0.80);">
                        <?= nl2br(h(!empty($siteSettings['about_extended_text']) ? $siteSettings['about_extended_text'] : 'Over the years, we have helped thousands of Nepalese students earn direct offer letters and council-equivalency assurance (NMC, NEC, NNC, NPC) across Nursing, Engineering, Pharmacy, MBBS, Dental, Management, and Information Technology programs.')) ?>
                    </p>
                </div>

                <div class="mb-4">
                    <a class="text-white fw-semibold text-decoration-underline small d-inline-flex align-items-center gap-1" data-bs-toggle="collapse" href="#kefIntroExtended" role="button" aria-expanded="false" aria-controls="kefIntroExtended" onclick="var t=this.querySelector('span'); if(t){t.textContent = this.getAttribute('aria-expanded')==='true' ? 'Read More' : 'Read Less';}">
                        <span>Read More</span>
                    </a>
                </div>

                <?php
                $impactMetrics = [
                    [
                        'value' => !empty($siteSettings['stat_1_value']) ? $siteSettings['stat_1_value'] : '2000+',
                        'label' => !empty($siteSettings['stat_1_label']) ? $siteSettings['stat_1_label'] : 'Student Guided',
                        'icon'  => !empty($siteSettings['stat_1_icon'])  ? $siteSettings['stat_1_icon']  : 'fa-solid fa-user-graduate',
                    ],
                    [
                        'value' => !empty($siteSettings['stat_2_value']) ? $siteSettings['stat_2_value'] : '50+',
                        'label' => !empty($siteSettings['stat_2_label']) ? $siteSettings['stat_2_label'] : 'Abroad Success',
                        'icon'  => !empty($siteSettings['stat_2_icon'])  ? $siteSettings['stat_2_icon']  : 'fa-solid fa-plane-departure',
                    ],
                    [
                        'value' => !empty($siteSettings['stat_3_value']) ? $siteSettings['stat_3_value'] : '200+',
                        'label' => !empty($siteSettings['stat_3_label']) ? $siteSettings['stat_3_label'] : 'Courses',
                        'icon'  => !empty($siteSettings['stat_3_icon'])  ? $siteSettings['stat_3_icon']  : 'fa-solid fa-book-open',
                    ],
                    [
                        'value' => !empty($siteSettings['stat_4_value']) ? $siteSettings['stat_4_value'] : '500+',
                        'label' => !empty($siteSettings['stat_4_label']) ? $siteSettings['stat_4_label'] : 'Achievers',
                        'icon'  => !empty($siteSettings['stat_4_icon'])  ? $siteSettings['stat_4_icon']  : 'fa-solid fa-award',
                    ],
                ];
                ?>
                <!-- 4-Column Clean Architectural Metrics Row -->
                <div class="row g-3 g-md-4 pt-3 mb-4 kef-metric-inline-row">
                    <?php foreach ($impactMetrics as $metric): ?>
                        <div class="col-6 col-sm-3">
                            <div class="kef-metric-inline">
                                <div class="kef-metric-value"><?= h($metric['value']) ?></div>
                                <div class="kef-metric-label">
                                    <i class="<?= h($metric['icon']) ?> text-warning"></i>
                                    <span><?= h($metric['label']) ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-3 pt-1">
                    <a href="<?= h($basePath) ?>about.php" class="btn kef-btn-crimson-outline">
                        Learn More
                    </a>
                    <button type="button" class="btn btn-light text-dark rounded-pill px-4 py-2.5 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#scholarshipFormModal">
                        <i class="fa-solid fa-user-graduate me-2 text-crimson"></i>Book Free Counseling
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 3. Explore Global Study Destinations Carousel (SmartAcademy Inspired, Brand-Aligned) -->
<?php if (!isset($siteSettings['world_section_enabled']) || $siteSettings['world_section_enabled'] === '1'): ?>
<section class="kef-section kef-world-destinations-band border-bottom" id="explore-world-destinations">
    <div class="container">
        <div class="text-center mx-auto mb-4 mb-md-5" style="max-width: 740px;">
            <span class="kef-eyebrow"><i class="fa-solid fa-earth-asia"></i> <?= h(!empty($siteSettings['world_eyebrow']) ? $siteSettings['world_eyebrow'] : 'Study Destinations') ?></span>
            <h2 class="kef-world-title mb-3"><?= h(!empty($siteSettings['world_title']) ? $siteSettings['world_title'] : 'Explore the World with Your Dream Education') ?></h2>
            <p class="kef-world-subtitle mb-0">
                <?= h(!empty($siteSettings['world_subtitle']) ? $siteSettings['world_subtitle'] : ('At ' . ($siteSettings['site_name'] ?? 'Krishna Education Foundation') . ', we help Nepalese students choose the right study destination based on academic goals, budget, and visa or council requirements. Our Biratnagar advisors guide students toward accredited universities across India, the USA, Canada, the UK, Australia, Bangladesh, and Europe.')) ?>
            </p>
        </div>
    </div>

    <?php
    $worldMeta = [
        'India'      => ['title' => 'Study In India',      'img' => 'assets/images/world/india.jpg',      'url' => 'study-in-india.php'],
        'US'         => ['title' => 'Study In USA',        'img' => 'assets/images/world/usa.jpg',        'url' => 'study-in-usa.php'],
        'USA'        => ['title' => 'Study In USA',        'img' => 'assets/images/world/usa.jpg',        'url' => 'study-in-usa.php'],
        'Canada'     => ['title' => 'Study In Canada',     'img' => 'assets/images/world/canada.jpg',     'url' => 'study-in-canada.php'],
        'UK'         => ['title' => 'Study In UK',         'img' => 'assets/images/world/uk.jpg',         'url' => 'study-in-uk.php'],
        'Australia'  => ['title' => 'Study In Australia',  'img' => 'assets/images/world/australia.jpg',  'url' => 'study-in-australia.php'],
        'Bangladesh' => ['title' => 'Study In Bangladesh', 'img' => 'assets/images/world/bangladesh.jpg', 'url' => 'study-abroad-detail.php?code=BD'],
        'Europe'     => ['title' => 'Study In Europe',     'img' => 'assets/images/world/europe.jpg',     'url' => 'study-abroad-detail.php?code=EU'],
    ];

    $worldCards = [];
    if (!empty($countries)) {
        foreach ($countries as $countryRow) {
            $key = trim((string)($countryRow['name'] ?? ''));
            if (isset($worldMeta[$key])) {
                $worldCards[] = $worldMeta[$key];
            } elseif ($key !== '') {
                $worldCards[] = [
                    'title' => 'Study In ' . $key,
                    'img'   => 'assets/images/world/europe.jpg',
                    'url'   => 'study-abroad.php',
                ];
            }
        }
    }
    if (empty($worldCards)) {
        $worldCards = [
            $worldMeta['India'],
            $worldMeta['US'],
            $worldMeta['Canada'],
            $worldMeta['UK'],
            $worldMeta['Australia'],
            $worldMeta['Bangladesh'],
            $worldMeta['Europe'],
        ];
    }
    ?>

    <div class="kef-world-track" id="kefWorldDestTrack" role="region" aria-label="Study Destinations Carousel">
        <?php foreach ($worldCards as $idx => $card): ?>
            <a href="<?= h($basePath . $card['url']) ?>" class="kef-world-card" data-world-idx="<?= $idx ?>">
                <img src="<?= h($basePath . $card['img']) ?>" alt="<?= h($card['title']) ?>" loading="lazy" onerror="this.onerror=null;this.src='<?= h($basePath) ?>assets/images/amity.png';">
                <div class="kef-world-card-overlay">
                    <span class="kef-world-card-title"><?= h($card['title']) ?></span>
                    <span class="kef-world-card-arrow"><i class="fa-solid fa-arrow-right"></i></span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="container">
        <div class="kef-world-controls d-flex align-items-center justify-content-between mt-3">
            <div class="kef-world-dots" id="kefWorldDots" role="tablist" aria-label="Destination slides">
                <?php foreach ($worldCards as $idx => $card): ?>
                    <button type="button" class="kef-world-dot <?= $idx === 0 ? 'active' : '' ?>" data-slide="<?= $idx ?>" aria-label="Go to <?= h($card['title']) ?>" aria-selected="<?= $idx === 0 ? 'true' : 'false' ?>"></button>
                <?php endforeach; ?>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="kef-world-nav-btn" id="kefWorldPrevBtn" aria-label="Previous destination">
                    <i class="fa-solid fa-arrow-left"></i>
                </button>
                <button type="button" class="kef-world-nav-btn" id="kefWorldNextBtn" aria-label="Next destination">
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>
        <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">
            <a href="<?= h($basePath) ?>study-abroad.php#explore-universities" class="btn btn-kef-asymmetric px-4 py-2">
                <i class="fa-solid fa-building-columns me-2"></i>Explore Universities Abroad
            </a>
            <a href="<?= h($basePath) ?>study-abroad.php" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold">
                All Study Destinations <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 4. Our Comprehensive Services for Students (Deep Crimson Band) -->
<?php if (!isset($siteSettings['services_section_enabled']) || $siteSettings['services_section_enabled'] === '1'): ?>
<section class="kef-section kef-crimson-band kef-services-band" id="comprehensive-services">
    <div class="container position-relative" style="z-index: 2;">
        <div class="text-center mx-auto mb-4 mb-md-5" style="max-width: 760px;">
            <span class="badge bg-white bg-opacity-10 text-warning border border-white border-opacity-25 rounded-pill px-3 py-1.5 mb-2" style="font-size: 11px;">
                <i class="fa-solid fa-compass me-1"></i> <?= h(!empty($siteSettings['services_badge']) ? $siteSettings['services_badge'] : 'End-to-End Student Support') ?>
            </span>
            <h2 class="kef-services-title text-white mb-3"><?= h(!empty($siteSettings['services_title']) ? $siteSettings['services_title'] : 'Our Comprehensive Services for Students') ?></h2>
            <p class="kef-services-subtitle mb-0">
                <?= h(!empty($siteSettings['services_subtitle']) ? $siteSettings['services_subtitle'] : (($siteSettings['site_name'] ?? 'Krishna Education Foundation') . ' delivers trusted educational consultancy in Nepal, guiding students through accredited university selection, direct admission processing, documentation, visa assistance, and test preparation. With personalized academic counseling from our Biratnagar desk, we help Nepali students secure scholarships and placements across India, Australia, the UK, Canada, the USA, Bangladesh, and Europe.')) ?>
            </p>
        </div>
    </div>

    <?php
    $kefServices = [
        [
            'title' => 'Scholarship Assistance',
            'img'   => 'assets/images/services/scholarship.jpg',
            'url'   => 'scholarships.php',
            'alt'   => 'Merit Scholarship Guidance for Nepali Students'
        ],
        [
            'title' => 'Visa Assistance',
            'img'   => 'assets/images/services/visa.jpg',
            'url'   => 'study-abroad.php',
            'alt'   => 'Student Visa Documentation and Filing Assistance'
        ],
        [
            'title' => 'Career Guidance',
            'img'   => 'assets/images/services/career.jpg',
            'url'   => 'contact.php',
            'alt'   => 'Personalized Academic and Career Counseling'
        ],
        [
            'title' => 'Test Preparation',
            'img'   => 'assets/images/services/testprep.jpg',
            'url'   => 'test-preparation.php',
            'alt'   => 'IELTS, PTE, CEE and CTEVT Test Preparation'
        ],
        [
            'title' => 'Admission Guidance',
            'img'   => 'assets/images/services/admission.jpg',
            'url'   => 'study-in-india.php',
            'alt'   => 'Direct Admission Offer Letters and Council Verification'
        ],
        [
            'title' => 'University Selection',
            'img'   => 'assets/images/services/university.jpg',
            'url'   => 'cities.php',
            'alt'   => 'Top Accredited Partner Campuses Selection'
        ],
    ];
    ?>

    <div class="kef-world-track kef-services-track" id="kefServicesTrack" role="region" aria-label="Our Comprehensive Services Carousel">
        <?php foreach ($kefServices as $sIdx => $srv): ?>
            <a href="<?= h($basePath . $srv['url']) ?>" class="kef-service-card" data-service-idx="<?= $sIdx ?>">
                <div class="kef-service-media">
                    <img src="<?= h($basePath . $srv['img']) ?>" alt="<?= h($srv['alt']) ?>" loading="lazy" onerror="this.onerror=null;this.src='<?= h($basePath) ?>assets/images/amity.png';">
                </div>
                <div class="kef-service-caption-row d-flex align-items-center justify-content-between gap-2 mt-2.5">
                    <span class="kef-service-name"><?= h($srv['title']) ?></span>
                    <i class="fa-solid fa-arrow-right kef-service-arrow"></i>
                </div>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="container position-relative" style="z-index: 2;">
        <div class="kef-world-controls kef-services-controls d-flex align-items-center justify-content-between mt-3">
            <div class="kef-world-dots" id="kefServicesDots" role="tablist" aria-label="Service slides">
                <?php foreach ($kefServices as $sIdx => $srv): ?>
                    <button type="button" class="kef-world-dot kef-service-dot <?= $sIdx === 0 ? 'active' : '' ?>" data-slide="<?= $sIdx ?>" aria-label="Go to <?= h($srv['title']) ?>" aria-selected="<?= $sIdx === 0 ? 'true' : 'false' ?>"></button>
                <?php endforeach; ?>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="kef-world-nav-btn kef-service-nav-btn" id="kefServicesPrevBtn" aria-label="Previous service">
                    <i class="fa-solid fa-arrow-left"></i>
                </button>
                <button type="button" class="kef-world-nav-btn kef-service-nav-btn" id="kefServicesNextBtn" aria-label="Next service">
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 5. Split Navy Architectural CTA Banner (SmartAcademy SVG wave aesthetic) -->
<?php if (!isset($siteSettings['cta_section_enabled']) || $siteSettings['cta_section_enabled'] === '1'):
    $ctaImgUrl = function_exists('kefResolveImageUrl')
        ? kefResolveImageUrl($siteSettings['cta_image'] ?? '', $basePath, 'assets/images/counselor.png')
        : ($basePath . 'assets/images/counselor.png');
?>
<section class="kef-section bg-cream py-5">
    <div class="container">
        <div class="kef-cta-card">
            <div class="row g-0 align-items-stretch">
                <div class="col-12 col-lg-7 p-4 p-md-5 d-flex flex-column justify-content-center">
                    <span class="badge text-warning rounded-pill px-3 py-1.5 align-self-start mb-3" style="background: rgba(255, 255, 255, 0.14); border: 1px solid rgba(255, 255, 255, 0.25); font-size: 11.5px;">
                        <i class="fa-solid fa-fire text-warning me-1"></i> <?= h(!empty($siteSettings['cta_badge']) ? $siteSettings['cta_badge'] : 'Admissions Open for 2026!') ?>
                    </span>
                    <h2 class="fw-bold mb-3" style="font-size: clamp(1.5rem, 2.5vw, 2.05rem);">
                        <?= h(!empty($siteSettings['cta_title']) ? $siteSettings['cta_title'] : 'Ready to Secure Your Seat & Up to 80%+ Merit Scholarship?') ?>
                    </h2>
                    <p class="text-white-50 mb-4" style="max-width: 540px; line-height: 1.7;">
                        <?= h(!empty($siteSettings['cta_subtitle']) ? $siteSettings['cta_subtitle'] : "Get personalized career counseling, council equivalency verification (NMC, NEC, NNC, NPC), and direct admission offer letters from India's leading universities.") ?>
                    </p>
                    <div class="d-flex flex-wrap gap-3 align-items-center">
                        <button class="btn btn-kef-asymmetric px-4 py-2.5" data-bs-toggle="modal" data-bs-target="#scholarshipFormModal">
                            <?= h(!empty($siteSettings['cta_btn_text']) ? $siteSettings['cta_btn_text'] : 'Apply for Scholarship') ?> <i class="fa-solid fa-arrow-right ms-2"></i>
                        </button>
                        <a href="<?= h($basePath) ?>scholarships.php" class="text-white fw-semibold text-decoration-underline small">
                            Explore Scholarship Guide
                        </a>
                    </div>
                </div>
                <div class="col-12 col-lg-5 kef-cta-media-col">
                    <svg class="kef-cta-wave-svg" viewBox="0 0 72 320" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,0 L38,0 C62,80 12,160 44,240 C58,275 42,300 28,320 L0,320 Z" fill="#10234E"/>
                        <path d="M38,0 C62,80 12,160 44,240 C58,275 42,300 28,320" fill="none" stroke="#A81C24" stroke-width="5"/>
                    </svg>
                    <img src="<?= h($ctaImgUrl) ?>" alt="Krishna Education Foundation Advisor">
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 6. Explore Available Streams (Cool Slate Band) -->
<?php if (!isset($siteSettings['streams_section_enabled']) || $siteSettings['streams_section_enabled'] === '1'): ?>
<section class="kef-section bg-slate-soft border-top border-bottom">
    <div class="container">
        <div class="d-flex align-items-end justify-content-between flex-wrap gap-3 mb-4">
            <div>
                <span class="kef-eyebrow"><i class="fa-solid fa-layer-group"></i> Career Pathways</span>
                <h2 class="section-title mb-1"><?= h(!empty($siteSettings['streams_title']) ? $siteSettings['streams_title'] : 'Explore Available Streams') ?></h2>
                <p class="text-muted mb-0 mt-2"><?= h(!empty($siteSettings['streams_subtitle']) ? $siteSettings['streams_subtitle'] : 'Choose your field of study from a wide array of accredited career options.') ?></p>
            </div>
            <a href="<?= h($basePath) ?>courses.php" class="btn btn-kef-asymmetric px-4 py-2 kef-view-all-btn">
                View All Streams <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-3 g-md-4">
            <?php foreach (array_slice($courses, 0, 6) as $course):
                $visual = function_exists('kefGetCourseVisual')
                    ? kefGetCourseVisual($course, $basePath)
                    : ['img' => $basePath . 'assets/images/engineering.jpg', 'tag' => 'Degree Pathway', 'icon' => 'fa-graduation-cap'];
            ?>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="<?= h($basePath) ?>course-detail.php?id=<?= $course['id'] ?>" class="kef-stream-card">
                        <div class="kef-stream-img-wrap">
                            <img src="<?= h($visual['img']) ?>" alt="<?= h($course['name']) ?>" loading="lazy" onerror="this.onerror=null;this.src='<?= h($basePath) ?>assets/images/engineering.jpg';">
                        </div>
                        <div class="p-3 pt-0 text-center flex-grow-1 d-flex flex-column justify-content-between align-items-center">
                            <div class="w-100 d-flex flex-column align-items-center">
                                <div class="kef-stream-icon-float mb-2">
                                    <i class="fa-solid <?= h($visual['icon']) ?>"></i>
                                </div>
                                <h6 class="fw-bold text-primary mb-1" style="font-size: 14px; line-height: 1.3;"><?= h($course['name']) ?></h6>
                                <span class="text-muted" style="font-size: 11px;"><?= h($visual['tag']) ?></span>
                            </div>
                            <span class="mt-2 pt-2 border-top w-100 text-crimson fw-semibold" style="font-size: 11.5px;">
                                Explore <i class="fa-solid fa-arrow-right ms-1" style="font-size: 10px;"></i>
                            </span>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 6b. University Partners Strip (Country Filter Tabs + Logo Cards, Warm Cream Band) -->
<?php if (!isset($siteSettings['partners_section_enabled']) || $siteSettings['partners_section_enabled'] === '1'):
    $partnersTitle = !empty($siteSettings['partners_title']) ? $siteSettings['partners_title'] : 'University Partners';
    $partnersSubtitle = !empty($siteSettings['partners_subtitle']) ? $siteSettings['partners_subtitle'] : 'Handpicked programs designed to boost your academic and career journey.';
    $partnersDefaultCountry = !empty($siteSettings['partners_default_country']) ? trim((string)$siteSettings['partners_default_country']) : 'Australia';

    // Pull active top Indian partner institutions directly from DB for the India tab
    $indiaPartners = [];
    if (!empty($institutions)) {
        $topOnly = array_values(array_filter($institutions, static fn($i) => !empty($i['is_top'])));
        $indiaSource = !empty($topOnly) ? $topOnly : $institutions;
        foreach (array_slice($indiaSource, 0, 10) as $inst) {
            $imgUrl = function_exists('kefGetInstitutionVisual')
                ? kefGetInstitutionVisual($inst, $basePath)
                : ($basePath . 'assets/images/amity.png');
            $indiaPartners[] = [
                'name'   => $inst['name'] ?? 'Partner University',
                'meta'   => ($inst['city'] ?? 'India') . ' • Accredited',
                'img'    => $imgUrl,
                'url'    => $basePath . 'college-detail.php?id=' . (int)($inst['id'] ?? 0),
                'color'  => '#A81C24',
                'bg'     => '#FEF2F2',
                'shape'  => 'shield',
                'modal'  => false,
            ];
        }
    }
    if (empty($indiaPartners)) {
        $indiaPartners = [
            ['name' => 'Amity University', 'meta' => 'Noida • NAAC A+', 'img' => $basePath . 'assets/images/amity.png', 'url' => $basePath . 'cities.php', 'color' => '#0B1B3E', 'bg' => '#EFF6FF', 'shape' => 'shield', 'modal' => false],
            ['name' => 'Sharda University', 'meta' => 'Greater Noida • Global Hub', 'img' => $basePath . 'assets/images/sharda.jpg', 'url' => $basePath . 'cities.php', 'color' => '#A81C24', 'bg' => '#FEF2F2', 'shape' => 'crest', 'modal' => false],
            ['name' => 'Chandigarh University', 'meta' => 'Mohali • QS Ranked', 'img' => $basePath . 'assets/images/chandigarh.jpg', 'url' => $basePath . 'cities.php', 'color' => '#B91C1C', 'bg' => '#FEF2F2', 'shape' => 'pillar', 'modal' => false],
            ['name' => 'Lovely Professional University', 'meta' => 'Punjab • NAAC A++', 'img' => $basePath . 'assets/images/cgc_landran.jpg', 'url' => $basePath . 'cities.php', 'color' => '#D97706', 'bg' => '#FFFBEB', 'shape' => 'star', 'modal' => false],
            ['name' => 'Galgotias University', 'meta' => 'Delhi NCR • Engineering & Tech', 'img' => $basePath . 'assets/images/galgotias.jpg', 'url' => $basePath . 'cities.php', 'color' => '#1D4ED8', 'bg' => '#EFF6FF', 'shape' => 'globe', 'modal' => false],
            ['name' => 'Manav Rachna University', 'meta' => 'Faridabad • Delhi NCR', 'img' => $basePath . 'assets/images/manav_rachana.jpg', 'url' => $basePath . 'cities.php', 'color' => '#047857', 'bg' => '#ECFDF5', 'shape' => 'book', 'modal' => false],
        ];
    }

    $partnerCountries = [
        'Australia' => [
            ['name' => 'Australian Institute of Higher Education', 'meta' => 'Sydney • Higher Ed', 'color' => '#047857', 'bg' => '#ECFDF5', 'shape' => 'shield'],
            ['name' => 'Harbour College', 'meta' => 'Sydney CBD • CRICOS', 'color' => '#0369A1', 'bg' => '#F0F9FF', 'shape' => 'crest'],
            ['name' => 'Holborne Academy', 'meta' => 'Melbourne • Pathway', 'color' => '#BE123C', 'bg' => '#FFF1F2', 'shape' => 'book'],
            ['name' => 'Sydney Polytechnic Institute', 'meta' => 'Sydney • IT & Data', 'color' => '#0B1B3E', 'bg' => '#EFF6FF', 'shape' => 'pillar'],
            ['name' => 'Brighton College', 'meta' => 'Perth & Sydney', 'color' => '#EA580C', 'bg' => '#FFF7ED', 'shape' => 'star'],
            ['name' => 'Riverdale Institute', 'meta' => 'Melbourne • CRICOS', 'color' => '#1E3A8A', 'bg' => '#EEF2FF', 'shape' => 'crest'],
            ['name' => 'University of Sydney', 'meta' => 'Sydney • Go8 Top 20', 'color' => '#991B1B', 'bg' => '#FEF2F2', 'shape' => 'shield'],
            ['name' => 'Monash University', 'meta' => 'Melbourne • Go8', 'color' => '#0F766E', 'bg' => '#F0FDFA', 'shape' => 'globe'],
            ['name' => 'Deakin University', 'meta' => 'Melbourne & Geelong', 'color' => '#1D4ED8', 'bg' => '#EFF6FF', 'shape' => 'pillar'],
        ],
        'Canada' => [
            ['name' => 'University of Toronto', 'meta' => 'Toronto, ON • DLI', 'color' => '#1E3A8A', 'bg' => '#EEF2FF', 'shape' => 'crest'],
            ['name' => 'University of British Columbia', 'meta' => 'Vancouver, BC • U15', 'color' => '#0B1B3E', 'bg' => '#EFF6FF', 'shape' => 'shield'],
            ['name' => 'Seneca Polytechnic', 'meta' => 'Toronto, ON • PGWP', 'color' => '#B91C1C', 'bg' => '#FEF2F2', 'shape' => 'pillar'],
            ['name' => 'Humber Polytechnic', 'meta' => 'Toronto, ON • STEM', 'color' => '#0369A1', 'bg' => '#F0F9FF', 'shape' => 'book'],
            ['name' => 'Conestoga College', 'meta' => 'Kitchener • Engineering', 'color' => '#047857', 'bg' => '#ECFDF5', 'shape' => 'star'],
            ['name' => 'University of Alberta', 'meta' => 'Edmonton, AB • Research', 'color' => '#15803D', 'bg' => '#F0FDF4', 'shape' => 'globe'],
            ['name' => 'Dalhousie University', 'meta' => 'Halifax, NS • Maritime', 'color' => '#B45309', 'bg' => '#FFFBEB', 'shape' => 'shield'],
            ['name' => 'Fanshawe College', 'meta' => 'London, ON • DLI', 'color' => '#991B1B', 'bg' => '#FEF2F2', 'shape' => 'crest'],
        ],
        'Germany' => [
            ['name' => 'Technical University of Munich', 'meta' => 'Munich • TU9 Top 30', 'color' => '#1D4ED8', 'bg' => '#EFF6FF', 'shape' => 'pillar'],
            ['name' => 'RWTH Aachen University', 'meta' => 'Aachen • Mechanical & AI', 'color' => '#0F766E', 'bg' => '#F0FDFA', 'shape' => 'shield'],
            ['name' => 'SRH Berlin University', 'meta' => 'Berlin • English Taught', 'color' => '#C2410C', 'bg' => '#FFF7ED', 'shape' => 'star'],
            ['name' => 'GISMA Business School', 'meta' => 'Potsdam & Berlin', 'color' => '#991B1B', 'bg' => '#FEF2F2', 'shape' => 'crest'],
            ['name' => 'TU Berlin', 'meta' => 'Berlin • Public Research', 'color' => '#0B1B3E', 'bg' => '#EFF6FF', 'shape' => 'globe'],
            ['name' => 'Karlsruhe Institute (KIT)', 'meta' => 'Karlsruhe • STEM', 'color' => '#047857', 'bg' => '#ECFDF5', 'shape' => 'book'],
            ['name' => 'IU International University', 'meta' => 'Berlin • Applied Sciences', 'color' => '#4338CA', 'bg' => '#EEF2FF', 'shape' => 'pillar'],
        ],
        'India' => $indiaPartners,
        'Netherlands' => [
            ['name' => 'TU Delft', 'meta' => 'Delft • Engineering Top 15', 'color' => '#0284C7', 'bg' => '#F0F9FF', 'shape' => 'pillar'],
            ['name' => 'University of Amsterdam', 'meta' => 'Amsterdam • Research', 'color' => '#B91C1C', 'bg' => '#FEF2F2', 'shape' => 'crest'],
            ['name' => 'Erasmus University Rotterdam', 'meta' => 'Rotterdam • Business', 'color' => '#047857', 'bg' => '#ECFDF5', 'shape' => 'shield'],
            ['name' => 'Eindhoven University (TU/e)', 'meta' => 'Eindhoven • High Tech', 'color' => '#BE123C', 'bg' => '#FFF1F2', 'shape' => 'star'],
            ['name' => 'Utrecht University', 'meta' => 'Utrecht • Top European', 'color' => '#B45309', 'bg' => '#FFFBEB', 'shape' => 'globe'],
            ['name' => 'Leiden University', 'meta' => 'Leiden • Science & Law', 'color' => '#1E3A8A', 'bg' => '#EEF2FF', 'shape' => 'book'],
            ['name' => 'University of Groningen', 'meta' => 'Groningen • Global Hub', 'color' => '#991B1B', 'bg' => '#FEF2F2', 'shape' => 'crest'],
        ],
        'UK' => [
            ['name' => 'University of Hertfordshire', 'meta' => 'Hatfield • Graduate Route', 'color' => '#1E3A8A', 'bg' => '#EEF2FF', 'shape' => 'shield'],
            ['name' => 'Coventry University', 'meta' => 'Coventry & London', 'color' => '#0284C7', 'bg' => '#F0F9FF', 'shape' => 'crest'],
            ['name' => 'University of West London', 'meta' => 'London • Career University', 'color' => '#7C2D12', 'bg' => '#FFF7ED', 'shape' => 'pillar'],
            ['name' => 'University of Northampton', 'meta' => 'Northampton • Midlands', 'color' => '#991B1B', 'bg' => '#FEF2F2', 'shape' => 'book'],
            ['name' => 'University of Bedfordshire', 'meta' => 'Luton • Near London', 'color' => '#047857', 'bg' => '#ECFDF5', 'shape' => 'star'],
            ['name' => 'University of Chester', 'meta' => 'Chester • North West', 'color' => '#0B1B3E', 'bg' => '#EFF6FF', 'shape' => 'globe'],
            ['name' => 'University of Greenwich', 'meta' => 'London • Maritime Campus', 'color' => '#0F766E', 'bg' => '#F0FDFA', 'shape' => 'shield'],
        ],
        'US' => [
            ['name' => 'Arizona State University', 'meta' => 'Tempe, AZ • STEM OPT', 'color' => '#991B1B', 'bg' => '#FEF2F2', 'shape' => 'star'],
            ['name' => 'University of South Florida', 'meta' => 'Tampa, FL • Tier 1', 'color' => '#047857', 'bg' => '#ECFDF5', 'shape' => 'shield'],
            ['name' => 'UT Arlington', 'meta' => 'Arlington, TX • Engineering', 'color' => '#1D4ED8', 'bg' => '#EFF6FF', 'shape' => 'crest'],
            ['name' => 'Northeastern University', 'meta' => 'Boston, MA • Co-op Hub', 'color' => '#B91C1C', 'bg' => '#FEF2F2', 'shape' => 'pillar'],
            ['name' => 'University of Louisiana Monroe', 'meta' => 'Monroe, LA • Scholarships', 'color' => '#7F1D1D', 'bg' => '#FFF1F2', 'shape' => 'book'],
            ['name' => 'UMass Boston', 'meta' => 'Massachusetts • Public', 'color' => '#0369A1', 'bg' => '#F0F9FF', 'shape' => 'globe'],
            ['name' => 'Troy University', 'meta' => 'Alabama • Affordable Tuition', 'color' => '#881337', 'bg' => '#FFF1F2', 'shape' => 'shield'],
        ],
    ];

    if (!isset($partnerCountries[$partnersDefaultCountry])) {
        $partnersDefaultCountry = 'Australia';
    }

    $renderPartnerSvg = static function (string $shape, string $accent): string {
        switch ($shape) {
            case 'crest':
                return '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 2L4 5.5v6c0 5.1 3.4 9.7 8 11 4.6-1.3 8-5.9 8-11v-6L12 2z" stroke="' . $accent . '" stroke-width="2" fill="' . $accent . '" fill-opacity="0.14"/><path d="M9 11l2 2 4-4" stroke="' . $accent . '" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
            case 'pillar':
                return '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 9l9-5 9 5H3z" stroke="' . $accent . '" stroke-width="2" fill="' . $accent . '" fill-opacity="0.16"/><path d="M6 10v7M10 10v7M14 10v7M18 10v7M4 20h16" stroke="' . $accent . '" stroke-width="2" stroke-linecap="round"/></svg>';
            case 'globe':
                return '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="' . $accent . '" stroke-width="2" fill="' . $accent . '" fill-opacity="0.12"/><ellipse cx="12" cy="12" rx="4" ry="9" stroke="' . $accent . '" stroke-width="1.6"/><path d="M3.5 9h17M3.5 15h17" stroke="' . $accent . '" stroke-width="1.6"/></svg>';
            case 'book':
                return '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 6.5A2.5 2.5 0 016.5 4H12v16H6.5A2.5 2.5 0 004 22V6.5zM20 6.5A2.5 2.5 0 0017.5 4H12v16h5.5A2.5 2.5 0 0120 22V6.5z" stroke="' . $accent . '" stroke-width="1.9" fill="' . $accent . '" fill-opacity="0.13"/></svg>';
            case 'star':
                return '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 2.5l2.7 5.5 6 .9-4.3 4.2 1 6-5.4-2.8-5.4 2.8 1-6L3.3 8.9l6-.9L12 2.5z" stroke="' . $accent . '" stroke-width="1.9" fill="' . $accent . '" fill-opacity="0.16" stroke-linejoin="round"/></svg>';
            default:
                return '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3l8 4v5c0 4.5-3.2 8.4-8 9.8C7.2 20.4 4 16.5 4 12V7l8-4z" stroke="' . $accent . '" stroke-width="2" fill="' . $accent . '" fill-opacity="0.15"/><path d="M8.5 11.5L12 9l3.5 2.5-3.5 2.5-3.5-2.5z" fill="' . $accent . '"/></svg>';
        }
    };
?>
<section class="kef-section bg-cream border-bottom kef-partners-band" id="university-partners">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="section-title text-center fw-bold mb-2"><?= h($partnersTitle) ?></h2>
            <p class="text-muted mb-0" style="font-size: 14.5px;"><?= h($partnersSubtitle) ?></p>
        </div>

        <div class="text-center mb-4">
            <div class="kef-partners-tabs-shell" role="tablist" aria-label="University partner countries">
                <?php foreach (array_keys($partnerCountries) as $countryName):
                    $isActiveCountry = ($countryName === $partnersDefaultCountry);
                ?>
                    <button type="button"
                            class="kef-partner-country-btn <?= $isActiveCountry ? 'active' : '' ?>"
                            data-partner-country="<?= h($countryName) ?>"
                            role="tab"
                            aria-selected="<?= $isActiveCountry ? 'true' : 'false' ?>">
                        <?= h($countryName) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <?php foreach ($partnerCountries as $countryName => $cards):
        $isActiveCountry = ($countryName === $partnersDefaultCountry);
        $countryModalVal = ($countryName === 'Germany' || $countryName === 'Netherlands') ? 'Europe' : $countryName;
    ?>
        <div class="kef-partners-viewport kef-partners-panel <?= $isActiveCountry ? '' : 'd-none' ?>"
             data-partner-panel="<?= h($countryName) ?>"
             role="tabpanel">
            <div class="kef-partners-track">
                <?php for ($loopCopy = 0; $loopCopy < 2; $loopCopy++): ?>
                    <?php foreach ($cards as $card):
                        $isIndiaDirect = !empty($card['url']) && empty($card['modal']);
                    ?>
                        <?php if ($isIndiaDirect): ?>
                            <a href="<?= h($card['url']) ?>"
                               class="kef-partner-logo-card"
                               <?= $loopCopy === 1 ? 'aria-hidden="true" tabindex="-1"' : '' ?>
                               title="<?= h($card['name']) ?>">
                                <div class="kef-partner-emblem" style="background: <?= h($card['bg']) ?>;">
                                    <img src="<?= h($card['img']) ?>" alt="<?= h($card['name']) ?>" loading="lazy" onerror="this.onerror=null;this.src='<?= h($basePath) ?>assets/images/amity.png';">
                                </div>
                                <div class="kef-partner-info">
                                    <div class="kef-partner-name"><?= h($card['name']) ?></div>
                                    <div class="kef-partner-meta"><?= h($card['meta']) ?></div>
                                </div>
                            </a>
                        <?php else: ?>
                            <button type="button"
                                    class="kef-partner-logo-card"
                                    data-bs-toggle="modal"
                                    data-bs-target="#scholarshipFormModal"
                                    data-country="<?= h($countryModalVal) ?>"
                                    data-college="<?= h($card['name']) ?>"
                                    <?= $loopCopy === 1 ? 'aria-hidden="true" tabindex="-1"' : '' ?>
                                    title="Apply for <?= h($card['name']) ?> (<?= h($countryName) ?>)">
                                <div class="kef-partner-emblem" style="background: <?= h($card['bg']) ?>;">
                                    <?= $renderPartnerSvg($card['shape'], $card['color']) ?>
                                </div>
                                <div class="kef-partner-info">
                                    <div class="kef-partner-name"><?= h($card['name']) ?></div>
                                    <div class="kef-partner-meta"><?= h($card['meta']) ?></div>
                                </div>
                            </button>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endfor; ?>
            </div>
        </div>
    <?php endforeach; ?>
</section>
<?php endif; ?>

<!-- 7. Step-by-Step Admission Process Roadmap (White Band) -->
<?php if (!isset($siteSettings['roadmap_section_enabled']) || $siteSettings['roadmap_section_enabled'] === '1'):
    $roadmapImgUrl = function_exists('kefResolveImageUrl')
        ? kefResolveImageUrl($siteSettings['roadmap_image'] ?? '', $basePath, 'assets/images/chandigarh.jpg')
        : ($basePath . 'assets/images/chandigarh.jpg');
?>
<section class="kef-section bg-white border-bottom">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="kef-eyebrow"><i class="fa-solid fa-route"></i> Transparent Pathway</span>
            <h2 class="section-title text-center"><?= h(!empty($siteSettings['roadmap_title']) ? $siteSettings['roadmap_title'] : 'Step-by-Step Process to Study in India & Abroad') ?></h2>
            <p class="text-muted mt-2 mb-0"><?= h(!empty($siteSettings['roadmap_subtitle']) ? $siteSettings['roadmap_subtitle'] : 'From initial academic counseling in Biratnagar to university arrival and hostel setup, we guide you transparently at every step.') ?></p>
        </div>

        <div class="row g-4 align-items-center">
            <div class="col-12 col-lg-7">
                <div class="accordion kef-step-accordion" id="kefRoadmapAccordion">
                    <?php
                    $roadmapSteps = [
                        ['01', 'Free Career & Course Counseling', 'Meet our advisors in Biratnagar or online to evaluate your SEE/+2 grades, career goals, and preferred destinations (India, Australia, UK, USA, or Canada).'],
                        ['02', 'Council-Verified University & Stream Matching', 'We shortlist accredited colleges approved by UGC, AICTE, INC, PCI, and recognized by Nepal Medical, Nursing, Pharmacy, and Engineering Councils.'],
                        ['03', 'Merit Scholarship & Fee Transparency', 'Review clear semester/annual tuition breakdowns with zero hidden fees and apply for merit scholarships covering up to 50%–100% tuition waivers.'],
                        ['04', 'Direct Provisional Offer Letter & Hostel Booking', 'Receive your official admission offer letter directly from the university admissions office along with confirmed on-campus residential hostel arrangements.'],
                        ['05', 'Pre-Departure Briefing & Continuous Support', 'Complete document checklists (citizenship/passport, transcripts, migration) for smooth border transit or visa filing, plus ongoing support throughout your degree.'],
                    ];
                    foreach ($roadmapSteps as $idx => $step):
                    ?>
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="roadmapHeading<?= $idx ?>">
                                <button class="accordion-button <?= $idx !== 0 ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#roadmapCollapse<?= $idx ?>" aria-expanded="<?= $idx === 0 ? 'true' : 'false' ?>">
                                    <span class="kef-step-num"><?= h($step[0]) ?></span>
                                    <span><?= h($step[1]) ?></span>
                                </button>
                            </h3>
                            <div id="roadmapCollapse<?= $idx ?>" class="accordion-collapse collapse <?= $idx === 0 ? 'show' : '' ?>" data-bs-parent="#kefRoadmapAccordion">
                                <div class="accordion-body text-muted small" style="padding-left: 68px; line-height: 1.7;">
                                    <?= h($step[2]) ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="col-12 col-lg-5">
                <div class="p-4 rounded-4 border shadow-sm" style="background: var(--kef-cream-soft); border-color: var(--kef-border) !important;">
                    <div class="rounded-4 overflow-hidden mb-3" style="height: 220px;">
                        <img src="<?= h($roadmapImgUrl) ?>" alt="Partner Campus" class="w-100 h-100 object-fit-cover">
                    </div>
                    <h4 class="fw-bold text-primary mb-2 fs-5"><?= h(!empty($siteSettings['roadmap_side_title']) ? $siteSettings['roadmap_side_title'] : 'Why Students & Parents Choose KEF') ?></h4>
                    <ul class="list-unstyled small text-muted mb-4 d-flex flex-column gap-2">
                        <li><i class="fa-solid fa-circle-check text-success me-2"></i>Direct official university admission letters</li>
                        <li><i class="fa-solid fa-circle-check text-success me-2"></i>100% fee transparency with zero middlemen</li>
                        <li><i class="fa-solid fa-circle-check text-success me-2"></i>Verified hostel &amp; guardian support in India</li>
                        <li><i class="fa-solid fa-circle-check text-success me-2"></i>Test preparation for IELTS, PTE, CEE &amp; CTEVT</li>
                    </ul>
                    <button class="btn btn-kef-asymmetric w-100 py-2.5" data-bs-toggle="modal" data-bs-target="#scholarshipFormModal">
                        Start Your Application Today <i class="fa-solid fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 8. Accreditation Section (Warm Cream Band) -->
<?php if (!isset($siteSettings['accreditation_enabled']) || $siteSettings['accreditation_enabled'] === '1'): ?>
<?php
$accredTitle = !empty($siteSettings['accreditation_title']) ? $siteSettings['accreditation_title'] : 'Accreditation';
$accredSubtitle = !empty($siteSettings['accreditation_subtitle']) ? $siteSettings['accreditation_subtitle'] : 'Trusted excellence backed by top accreditations';

$dbAccreds = [];
if (isset($pdo)) {
    try {
        $stmtAcc = $pdo->query("SELECT * FROM accreditations WHERE is_active = 1 ORDER BY display_order ASC, id ASC");
        $dbAccreds = $stmtAcc->fetchAll(PDO::FETCH_ASSOC);
    } catch (\Throwable $e) {
        $dbAccreds = [];
    }
}

$intAccreds = array_values(array_filter($dbAccreds, function($item) {
    return strtolower($item['category']) === 'international';
}));
$natAccreds = array_values(array_filter($dbAccreds, function($item) {
    return strtolower($item['category']) === 'national';
}));

if (empty($intAccreds)) {
    $intAccreds = [
        ['title' => 'PIER International', 'logo' => 'int1.jpeg'],
        ['title' => 'ICEF Accredited', 'logo' => 'int2.jpeg'],
        ['title' => 'British Council Certified', 'logo' => 'int3.jpeg']
    ];
}
if (empty($natAccreds)) {
    $natAccreds = [
        ['title' => 'Nepal Government / MOEST', 'logo' => 'nat1.svg'],
        ['title' => 'CTEVT Accreditation', 'logo' => 'nat2.svg'],
        ['title' => 'National Council Accreditation', 'logo' => 'nat3.svg']
    ];
}
?>
<section class="kef-section bg-cream border-bottom">
    <div class="container">
        <div class="text-center mb-4">
            <span class="kef-eyebrow"><i class="fa-solid fa-certificate"></i> Verified Recognition</span>
            <h2 class="section-title text-center mb-1"><?= h($accredTitle) ?></h2>
            <p class="text-muted mt-2 mb-0"><?= h($accredSubtitle) ?></p>
        </div>

        <div class="text-center mb-4">
            <div class="kef-pill-tabs" id="accreditation-toggle-group">
                <button type="button" class="kef-pill-tab-btn accreditation-tab-btn active" data-target="international">
                    International
                </button>
                <button type="button" class="kef-pill-tab-btn accreditation-tab-btn" data-target="national">
                    National
                </button>
            </div>
        </div>

        <div class="row g-4 justify-content-center accreditation-content-grid" id="accred-grid-international">
            <?php foreach ($intAccreds as $accred):
                $logoUrl = function_exists('kefResolveImageUrl')
                    ? kefResolveImageUrl($accred['logo'] ?? '', $basePath, 'assets/images/int1.jpeg')
                    : $basePath . 'assets/images/' . ltrim($accred['logo'] ?? '', '/');
            ?>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="kef-accred-card" title="<?= h($accred['title'] ?? 'International Accreditation') ?>">
                        <img src="<?= h($logoUrl) ?>" alt="<?= h($accred['title'] ?? 'International Accreditation') ?>">
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="row g-4 justify-content-center accreditation-content-grid d-none" id="accred-grid-national">
            <?php foreach ($natAccreds as $accred):
                $logoUrl = function_exists('kefResolveImageUrl')
                    ? kefResolveImageUrl($accred['logo'] ?? '', $basePath, 'assets/images/nat1.svg')
                    : $basePath . 'assets/images/' . ltrim($accred['logo'] ?? '', '/');
            ?>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="kef-accred-card" title="<?= h($accred['title'] ?? 'National Accreditation') ?>">
                        <img src="<?= h($logoUrl) ?>" alt="<?= h($accred['title'] ?? 'National Accreditation') ?>">
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const accredBtns = document.querySelectorAll('.accreditation-tab-btn');
        const accredGrids = document.querySelectorAll('.accreditation-content-grid');

        accredBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                accredBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                const target = this.getAttribute('data-target');
                accredGrids.forEach(grid => {
                    grid.classList.toggle('d-none', grid.id !== 'accred-grid-' + target);
                });
            });
        });
    });
    </script>
</section>
<?php endif; ?>

<!-- 9. Recent Guides & Updates (White Band) -->
<?php if (!isset($siteSettings['guides_section_enabled']) || $siteSettings['guides_section_enabled'] === '1'): ?>
<section class="kef-section bg-white border-bottom">
    <div class="container">
        <div class="d-flex align-items-end justify-content-between flex-wrap gap-3 mb-4">
            <div>
                <span class="kef-eyebrow"><i class="fa-solid fa-newspaper"></i> Knowledge Base</span>
                <h2 class="section-title mb-1"><?= h(!empty($siteSettings['guides_title']) ? $siteSettings['guides_title'] : 'Recent Guides & Updates') ?></h2>
                <p class="text-muted mb-0 mt-2"><?= h(!empty($siteSettings['guides_subtitle']) ? $siteSettings['guides_subtitle'] : 'Read resources and step-by-step guides compiled for Nepali students studying in India.') ?></p>
            </div>
            <a href="<?= h($basePath) ?>guides.php" class="btn btn-kef-asymmetric px-4 py-2 kef-view-all-btn">
                View All Guides <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php foreach (array_slice($guides, 0, 3) as $guide):
                $guideImg = function_exists('kefResolveImageUrl')
                    ? kefResolveImageUrl($guide['img'] ?? '', $basePath, 'assets/images/nursing.jpg')
                    : $basePath . 'assets/images/nursing.jpg';
                $formattedDate = !empty($guide['date']) ? date('M d, Y', strtotime($guide['date'])) : 'Recent';
                $excerpt = !empty($guide['desc']) ? mb_strimwidth(strip_tags($guide['desc']), 0, 95, '...') : 'Step-by-step academic guidance, eligibility details, and scholarship advice for students.';
            ?>
                <div class="col-12 col-md-4">
                    <article class="kef-guide-card h-100">
                        <a href="<?= h($basePath) ?>guide-detail.php?id=<?= $guide['id'] ?>" class="kef-guide-img-box d-block">
                            <img src="<?= h($guideImg) ?>" alt="<?= h($guide['title']) ?>" loading="lazy" onerror="this.onerror=null;this.src='<?= h($basePath) ?>assets/images/nursing.jpg';">
                        </a>
                        <div class="p-4 flex-grow-1 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center justify-content-between small mb-2">
                                    <span class="text-crimson fw-semibold">Study Guide</span>
                                    <span class="text-muted"><i class="fa-regular fa-calendar me-1"></i><?= h($formattedDate) ?></span>
                                </div>
                                <h5 class="fw-bold mb-2" style="font-size: 16.5px; line-height: 1.4;">
                                    <a href="<?= h($basePath) ?>guide-detail.php?id=<?= $guide['id'] ?>" class="text-decoration-none text-primary hover-underline"><?= h($guide['title']) ?></a>
                                </h5>
                                <p class="text-muted small mb-3 line-clamp-2"><?= h($excerpt) ?></p>
                            </div>
                            <a href="<?= h($basePath) ?>guide-detail.php?id=<?= $guide['id'] ?>" class="text-crimson fw-bold text-decoration-none small d-inline-flex align-items-center gap-1">
                                Read Full Guide <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 10. Student Testimonials (Warm Cream Band) -->
<?php if (!isset($siteSettings['testimonials_section_enabled']) || $siteSettings['testimonials_section_enabled'] === '1'): ?>
<section class="kef-section bg-cream">
    <div class="container">
        <div class="d-flex align-items-end justify-content-between flex-wrap gap-3 mb-4">
            <div>
                <span class="kef-eyebrow"><i class="fa-solid fa-comments"></i> Our Testimonials</span>
                <h2 class="section-title mb-1"><?= h(!empty($siteSettings['testimonials_title']) ? $siteSettings['testimonials_title'] : 'What Our Students Say About Us') ?></h2>
                <p class="text-muted mb-0 mt-2"><?= h(!empty($siteSettings['testimonials_subtitle']) ? $siteSettings['testimonials_subtitle'] : 'Verified experiences from Nepali scholars admitted to top universities through KEF.') ?></p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <button type="button" class="btn btn-outline-crimson rounded-pill px-3 py-2 btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#homeAddReviewModal">
                    <i class="fa-solid fa-pen-to-square me-1"></i> Write a Review
                </button>
                <a href="<?= h($basePath) ?>reviews.php" class="btn btn-kef-asymmetric px-4 py-2 btn-sm kef-view-all-btn">
                    All Reviews <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <?php
        $primaryReviews = array_slice($homeReviews, 0, 3);
        $extraReviews = array_slice($homeReviews, 3);
        ?>

        <div class="row g-4">
            <?php foreach ($primaryReviews as $rev):
                $revName = h($rev['name']);
                $revCourse = !empty($rev['course_college']) ? h($rev['course_college']) : 'Student';
                $revComment = h($rev['comment']);
                $revDate = !empty($rev['created_at']) ? date('F j, Y', strtotime($rev['created_at'])) : 'Recent';
                $revAvatar = !empty($rev['avatar']) ? (strpos($rev['avatar'], 'http') === 0 ? $rev['avatar'] : $basePath . ltrim($rev['avatar'], '/')) : $basePath . 'assets/images/counselor.png';
                $rating = (int)($rev['rating'] ?? 5);
            ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="kef-testimonial-card">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="kef-quote-icon"><i class="fa-solid fa-quote-left"></i></div>
                                <div class="text-warning small">
                                    <?php for ($s = 1; $s <= 5; $s++): ?>
                                        <i class="fa-<?= $s <= $rating ? 'solid' : 'regular' ?> fa-star"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <?php if (!empty($rev['title'])): ?>
                                <h6 class="fw-bold text-dark mb-2" style="font-size: 15px;"><?= h($rev['title']) ?></h6>
                            <?php endif; ?>
                            <p class="text-muted mb-0" style="font-size: 14px; line-height: 1.65;">
                                "<?= $revComment ?>"
                            </p>
                        </div>

                        <div class="kef-testimonial-footer">
                            <img src="<?= h($revAvatar) ?>" alt="<?= $revName ?>" class="kef-testimonial-avatar" onerror="this.onerror=null;this.src='<?= h($basePath) ?>assets/images/counselor.png';">
                            <div class="lh-sm">
                                <div class="fw-bold text-primary" style="font-size: 14.5px;"><?= $revName ?></div>
                                <div class="text-muted" style="font-size: 12px;"><?= $revCourse ?></div>
                                <div class="text-muted" style="font-size: 11px;"><?= $revDate ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (!empty($extraReviews)): ?>
            <div class="row g-4 mt-1 d-none" id="home-extra-reviews">
                <?php foreach ($extraReviews as $rev):
                    $revName = h($rev['name']);
                    $revCourse = !empty($rev['course_college']) ? h($rev['course_college']) : 'Student';
                    $revComment = h($rev['comment']);
                    $revDate = !empty($rev['created_at']) ? date('F j, Y', strtotime($rev['created_at'])) : 'Recent';
                    $revAvatar = !empty($rev['avatar']) ? (strpos($rev['avatar'], 'http') === 0 ? $rev['avatar'] : $basePath . ltrim($rev['avatar'], '/')) : $basePath . 'assets/images/counselor.png';
                    $rating = (int)($rev['rating'] ?? 5);
                ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="kef-testimonial-card">
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="kef-quote-icon"><i class="fa-solid fa-quote-left"></i></div>
                                    <div class="text-warning small">
                                        <?php for ($s = 1; $s <= 5; $s++): ?>
                                            <i class="fa-<?= $s <= $rating ? 'solid' : 'regular' ?> fa-star"></i>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                <?php if (!empty($rev['title'])): ?>
                                    <h6 class="fw-bold text-dark mb-2" style="font-size: 15px;"><?= h($rev['title']) ?></h6>
                                <?php endif; ?>
                                <p class="text-muted mb-0" style="font-size: 14px; line-height: 1.65;">
                                    "<?= $revComment ?>"
                                </p>
                            </div>

                            <div class="kef-testimonial-footer">
                                <img src="<?= h($revAvatar) ?>" alt="<?= $revName ?>" class="kef-testimonial-avatar" onerror="this.onerror=null;this.src='<?= h($basePath) ?>assets/images/counselor.png';">
                                <div class="lh-sm">
                                    <div class="fw-bold text-primary" style="font-size: 14.5px;"><?= $revName ?></div>
                                    <div class="text-muted" style="font-size: 12px;"><?= $revCourse ?></div>
                                    <div class="text-muted" style="font-size: 11px;"><?= $revDate ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="text-center mt-4">
                <button type="button" class="btn btn-outline-primary rounded-pill px-4 py-2 btn-sm fw-semibold toggle-home-reviews-btn">
                    Show More Reviews <i class="fa-solid fa-chevron-down ms-1"></i>
                </button>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<!-- WRITE REVIEW MODAL (HOME PAGE) -->
<div class="modal fade" id="homeAddReviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
            <div class="modal-header text-white py-3" style="background: linear-gradient(135deg, #142B5C 0%, #680B12 100%);">
                <h5 class="modal-title fw-bold text-white"><i class="fa-solid fa-pen-to-square me-2"></i>Write a Student Review</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="home-review-form" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                <input type="hidden" name="action" value="submit_review">
                <div class="modal-body p-4">
                    <div id="home-review-alert"></div>
                    <div class="row g-3">
                        <div class="col-12 col-md-6 form-group mb-2">
                            <label class="form-label fw-semibold small text-dark">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Yugandhar Yadav" required>
                        </div>
                        <div class="col-12 col-md-6 form-group mb-2">
                            <label class="form-label fw-semibold small text-dark">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" placeholder="e.g. yugandhar@example.com" required>
                        </div>
                        <div class="col-12 col-md-6 form-group mb-2">
                            <label class="form-label fw-semibold small text-dark">Course / College (Subtitle)</label>
                            <input type="text" name="course_college" class="form-control" placeholder="e.g. B.Tech CSE (SRM College)">
                        </div>
                        <div class="col-12 col-md-6 form-group mb-2">
                            <label class="form-label fw-semibold small text-dark">Star Rating <span class="text-danger">*</span></label>
                            <select name="rating" class="form-select">
                                <option value="5" selected>5 Stars - Excellent</option>
                                <option value="4">4 Stars - Very Good</option>
                                <option value="3">3 Stars - Good</option>
                                <option value="2">2 Stars - Fair</option>
                                <option value="1">1 Star - Poor</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6 form-group mb-2">
                            <label class="form-label fw-semibold small text-dark">Upload Profile Photo (Optional)</label>
                            <input type="file" name="avatar_file" class="form-control" accept="image/*">
                        </div>
                        <div class="col-12 col-md-6 form-group mb-2">
                            <label class="form-label fw-semibold small text-dark">Or Photo Image URL (Optional)</label>
                            <input type="text" name="avatar" class="form-control" placeholder="https://example.com/photo.jpg">
                        </div>
                        <div class="col-12 form-group mb-2">
                            <label class="form-label fw-semibold small text-dark">Headline / Short Title</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. Exceptional Guidance & Support!">
                        </div>
                        <div class="col-12 form-group mb-0">
                            <label class="form-label fw-semibold small text-dark">Your Review / Experience <span class="text-danger">*</span></label>
                            <textarea name="comment" class="form-control" rows="4" placeholder="Share your experience studying through Krishna Education Foundation..." required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="home_review_submit_btn" class="btn btn-kef-asymmetric btn-sm px-4">Submit Review</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- 11. Payments & QR Code Section -->
<?php
require_once __DIR__ . '/includes/payment_section.php';
?>

<!-- 12. Contact Us + Newsletter Split Band (Deep Oxblood-Crimson inspired by SmartAcademy) -->
<?php if (!isset($siteSettings['contact_section_enabled']) || $siteSettings['contact_section_enabled'] === '1'):
    $mdImgUrl = function_exists('kefResolveImageUrl')
        ? kefResolveImageUrl($siteSettings['md_image'] ?? '', $basePath, 'assets/images/kimg.png')
        : ($basePath . 'assets/images/kimg.png');
?>
<section class="kef-section kef-crimson-band" id="contact-inquiry">
    <div class="container position-relative" style="z-index: 2;">
        <div class="row g-5 align-items-stretch">
            <!-- Left Column: Glass Info Cards + Advisor + Newsletter -->
            <div class="col-12 col-lg-5 d-flex flex-column justify-content-between gap-3">
                <div>
                    <span class="badge bg-white bg-opacity-10 text-warning border border-white border-opacity-25 rounded-pill px-3 py-1 mb-2" style="font-size: 11px;">
                        <i class="fa-solid fa-headset me-1"></i> Direct Counseling Desk
                    </span>
                    <h2 class="text-white fw-bold mb-2" style="font-size: clamp(1.7rem, 2.5vw, 2.2rem);"><?= h(!empty($siteSettings['contact_section_title']) ? $siteSettings['contact_section_title'] : 'Get in touch with us') ?></h2>
                    <p class="text-white-50 small mb-4" style="line-height: 1.65;">
                        <?= h(!empty($siteSettings['contact_section_subtitle']) ? $siteSettings['contact_section_subtitle'] : 'Fill out the inquiry form, and our education counselor will call you within 24 hours to clarify your questions about programs, fees, and scholarships.') ?>
                    </p>

                    <div class="d-flex flex-column gap-3">
                        <!-- Managing Director Glass Card -->
                        <div class="kef-glass-panel d-flex align-items-center gap-3">
                            <div class="overflow-hidden rounded-circle flex-shrink-0 border border-2 border-warning shadow-sm" style="width: 60px; height: 60px;">
                                <img src="<?= h($mdImgUrl) ?>" alt="<?= h(!empty($siteSettings['md_name']) ? $siteSettings['md_name'] : 'Krishna Jaiswal') ?> - <?= h(!empty($siteSettings['md_role']) ? $siteSettings['md_role'] : 'Managing Director') ?>" class="w-100 h-100 object-fit-cover">
                            </div>
                            <div>
                                <div class="fw-bold text-white fs-6"><?= h(!empty($siteSettings['md_name']) ? $siteSettings['md_name'] : 'Krishna Jaiswal') ?></div>
                                <div class="text-warning small fw-semibold"><i class="fa-solid fa-user-tie me-1"></i><?= h(!empty($siteSettings['md_role']) ? $siteSettings['md_role'] : 'Managing Director') ?></div>
                                <div class="text-white-50" style="font-size: 11.5px;"><i class="fa-solid fa-circle-check text-success me-1"></i><?= h(!empty($siteSettings['md_status']) ? $siteSettings['md_status'] : 'Ready to Assist You!') ?></div>
                            </div>
                        </div>

                        <!-- Step-style Glass Guidance Cards -->
                        <div class="kef-glass-panel">
                            <div class="fw-bold text-white small mb-1"><i class="fa-solid fa-location-dot text-warning me-2"></i>Biratnagar Counseling Hub</div>
                            <div class="text-white-50 small" style="font-size: 12.5px;">
                                <?= h($siteSettings['contact_location'] ?? 'College Road, Biratnagar, Morang Nepal (Opposite side of Sikhshadeep college)') ?>
                            </div>
                        </div>

                        <div class="kef-glass-panel">
                            <div class="fw-bold text-white small mb-1"><i class="fa-solid fa-phone-volume text-warning me-2"></i>Phone &amp; Email</div>
                            <div class="text-white-50 small" style="font-size: 12.5px;">
                                <?= function_exists('kefRenderPhoneLinks') ? kefRenderPhoneLinks($siteSettings['contact_phone'] ?? '+977-9907765812 / 977-9700519638', 'text-white text-decoration-none fw-semibold') : '<a href="tel:+9779907765812" class="text-white text-decoration-none fw-semibold">+977-9907765812 / 977-9700519638</a>' ?>
                                &bull;
                                <a href="mailto:<?= h($siteSettings['contact_email'] ?? 'info.kefnepal@gmail.com') ?>" class="text-white-50 text-decoration-none"><?= h($siteSettings['contact_email'] ?? 'info.kefnepal@gmail.com') ?></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Compact Glass Newsletter Box -->
                <div class="kef-glass-panel mt-2">
                    <div class="fw-bold text-white small mb-1"><i class="fa-solid fa-bell text-warning me-2"></i>Subscribe to Admission &amp; Scholarship Alerts</div>
                    <p class="text-white-50 mb-2" style="font-size: 12px;">Stay informed about admission cycles, CEE updates, and scholarship deadlines.</p>
                    <form id="subscribe_form" class="bg-white rounded-pill p-1 d-flex align-items-center shadow-sm">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                        <input type="email" name="email" placeholder="Enter your email" class="form-control border-0 bg-transparent flex-grow-1 px-3 py-1.5" style="box-shadow:none !important; font-size: 13.5px !important;" required>
                        <button type="submit" id="submit_subscribe_form" class="btn btn-kef-asymmetric btn-sm rounded-pill px-3 py-1.5 text-nowrap">Subscribe</button>
                    </form>
                </div>
            </div>

            <!-- Right Column: Clean White Inquiry Form Card -->
            <div class="col-12 col-lg-7">
                <div class="kef-form-card h-100">
                    <h3 class="fw-bold text-primary mb-1" style="font-size: 1.55rem;">We'd love to hear from you!</h3>
                    <p class="text-muted small mb-4">Submit your inquiry below for personalized university, fee &amp; scholarship recommendations.</p>

                    <form id="contact-form">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                        <div class="row g-3">
                            <div class="col-12 col-sm-6 form-group mb-1">
                                <label>Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="full_name" placeholder="Enter your Full name" required>
                            </div>
                            <div class="col-12 col-sm-6 form-group mb-1">
                                <label>Phone <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="phone_number" placeholder="Phone Number" required>
                            </div>
                            <div class="col-12 col-sm-6 form-group mb-1">
                                <label>Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="email" placeholder="example@email.com" required>
                            </div>
                            <div class="col-12 col-sm-6 form-group mb-1">
                                <label>Address</label>
                                <input type="text" class="form-control" name="address" placeholder="e.g. Biratnagar / Kathmandu">
                            </div>
                            <div class="col-12 col-sm-6 form-group mb-1">
                                <label>Country Interest <span class="text-danger">*</span></label>
                                <select class="form-select" name="country" required>
                                    <option value="" selected>Select Country</option>
                                    <?php if (!empty($countries)): ?>
                                        <?php foreach ($countries as $c): ?>
                                            <option value="<?= h($c['name']) ?>"><?= h($c['name']) ?></option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="India">India</option>
                                        <option value="US">US</option>
                                        <option value="Canada">Canada</option>
                                        <option value="UK">UK</option>
                                        <option value="Australia">Australia</option>
                                        <option value="Europe">Europe</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="col-12 col-sm-6 form-group mb-1">
                                <label>Course Stream</label>
                                <select class="form-select" name="course">
                                    <option value="" selected>Select Course</option>
                                    <?php if (!empty($courses)): ?>
                                        <?php foreach ($courses as $c): ?>
                                            <option value="<?= h($c['name']) ?>"><?= h($c['name']) ?></option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="Nursing">Nursing</option>
                                        <option value="Engineering">Engineering</option>
                                        <option value="Pharmacy">Pharmacy</option>
                                        <option value="Management">Management</option>
                                        <option value="Computer Application / IT">IT &amp; Computer Applications</option>
                                        <option value="Medical">Medical (MBBS)</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="col-12 form-group mb-1">
                                <label>Message</label>
                                <textarea class="form-control" name="message" placeholder="Tell us about your recent qualification and questions..." rows="3"></textarea>
                            </div>
                            <div class="col-12 mt-2">
                                <button type="submit" id="submit-contact-form" class="btn btn-kef-asymmetric w-100 py-3">
                                    Submit Inquiry <i class="fa-solid fa-paper-plane ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Hero Search Scope Routing
    const heroSearchForm = document.getElementById('heroSearchForm');
    const heroSearchScope = document.getElementById('heroSearchScope');
    if (heroSearchForm && heroSearchScope) {
        heroSearchScope.addEventListener('change', function() {
            heroSearchForm.action = '<?= h($basePath) ?>' + this.value;
        });
    }

    // Toggle extra home reviews
    const toggleBtns = document.querySelectorAll('.toggle-home-reviews-btn');
    const extraGrid = document.getElementById('home-extra-reviews');
    if (toggleBtns.length && extraGrid) {
        toggleBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const isHidden = extraGrid.classList.contains('d-none');
                extraGrid.classList.toggle('d-none', !isHidden);
                this.innerHTML = isHidden
                    ? 'Show Less <i class="fa-solid fa-chevron-up ms-1"></i>'
                    : 'Show More Reviews <i class="fa-solid fa-chevron-down ms-1"></i>';
            });
        });
    }

    // Home review AJAX submission
    const homeRevForm = document.getElementById('home-review-form');
    if (homeRevForm) {
        homeRevForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('home_review_submit_btn');
            const alertContainer = document.getElementById('home-review-alert');
            const origText = btn.innerText;
            btn.disabled = true;
            btn.innerText = 'Submitting...';

            fetch('<?= h($basePath) ?>submit_form.php', {
                method: 'POST',
                body: new FormData(this)
            })
            .then(res => res.json())
            .then(data => {
                btn.disabled = false;
                btn.innerText = origText;
                const escHtml = (s) => String(s ?? '').replace(/[&<>"']/g, ch => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[ch]));
                if (data.success) {
                    alertContainer.innerHTML = `<div class="alert alert-success alert-dismissible fade show rounded-3 small mb-3" role="alert"><i class="fa-solid fa-circle-check me-2"></i>${escHtml(data.message)}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`;
                    homeRevForm.reset();
                } else {
                    alertContainer.innerHTML = `<div class="alert alert-danger alert-dismissible fade show rounded-3 small mb-3" role="alert"><i class="fa-solid fa-triangle-exclamation me-2"></i>${escHtml(data.message)}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`;
                }
            })
            .catch(() => {
                btn.disabled = false;
                btn.innerText = origText;
                alertContainer.innerHTML = `<div class="alert alert-danger alert-dismissible fade show rounded-3 small mb-3" role="alert"><i class="fa-solid fa-triangle-exclamation me-2"></i>An error occurred. Please try again.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`;
            });
        });
    }

    // Shared Horizontal Track Carousel initializer (Destinations + Comprehensive Services)
    function initKefTrackCarousel({ trackId, cardSelector, dotsSelector, prevId, nextId }) {
        const track = document.getElementById(trackId);
        const dots = document.querySelectorAll(dotsSelector);
        const prevBtn = document.getElementById(prevId);
        const nextBtn = document.getElementById(nextId);
        if (!track || !dots.length) return;

        const cards = Array.from(track.querySelectorAll(cardSelector));
        if (!cards.length) return;

        let activeSlide = 0;
        let scrollRaf = null;

        const setActiveDot = (activeIdx) => {
            dots.forEach((dot, i) => {
                const isActive = i === activeIdx;
                dot.classList.toggle('active', isActive);
                dot.setAttribute('aria-selected', isActive ? 'true' : 'false');
            });
        };

        const getStepWidth = () => {
            const style = window.getComputedStyle(track);
            const gap = parseFloat(style.columnGap || style.gap || '18') || 18;
            return cards[0].getBoundingClientRect().width + gap;
        };

        const scrollToIndex = (idx) => {
            const clamped = Math.max(0, Math.min(cards.length - 1, idx));
            activeSlide = clamped;
            track.scrollTo({ left: clamped * getStepWidth(), behavior: 'smooth' });
            setActiveDot(clamped);
        };

        track.addEventListener('scroll', () => {
            if (scrollRaf) return;
            scrollRaf = window.requestAnimationFrame(() => {
                scrollRaf = null;
                const step = getStepWidth();
                if (step > 0) {
                    const idx = Math.max(0, Math.min(cards.length - 1, Math.round(track.scrollLeft / step)));
                    activeSlide = idx;
                    setActiveDot(idx);
                }
            });
        }, { passive: true });

        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                scrollToIndex(parseInt(dot.getAttribute('data-slide') || '0', 10));
            });
        });

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                scrollToIndex(activeSlide > 0 ? activeSlide - 1 : cards.length - 1);
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                const maxScroll = track.scrollWidth - track.clientWidth;
                if (track.scrollLeft >= maxScroll - 8) {
                    scrollToIndex(0);
                } else {
                    const step = getStepWidth();
                    const curIdx = step > 0 ? Math.round(track.scrollLeft / step) : activeSlide;
                    scrollToIndex(Math.min(cards.length - 1, curIdx + 1));
                }
            });
        }
    }

    initKefTrackCarousel({
        trackId: 'kefWorldDestTrack',
        cardSelector: '.kef-world-card',
        dotsSelector: '#kefWorldDots .kef-world-dot',
        prevId: 'kefWorldPrevBtn',
        nextId: 'kefWorldNextBtn'
    });

    initKefTrackCarousel({
        trackId: 'kefServicesTrack',
        cardSelector: '.kef-service-card',
        dotsSelector: '#kefServicesDots .kef-world-dot',
        prevId: 'kefServicesPrevBtn',
        nextId: 'kefServicesNextBtn'
    });

    // University Partners country filter tabs
    const partnerTabBtns = document.querySelectorAll('.kef-partner-country-btn[data-partner-country]');
    const partnerPanels = document.querySelectorAll('.kef-partners-panel[data-partner-panel]');
    if (partnerTabBtns.length && partnerPanels.length) {
        partnerTabBtns.forEach((btn) => {
            btn.addEventListener('click', function() {
                const targetCountry = this.getAttribute('data-partner-country');
                partnerTabBtns.forEach((b) => {
                    const active = b.getAttribute('data-partner-country') === targetCountry;
                    b.classList.toggle('active', active);
                    b.setAttribute('aria-selected', active ? 'true' : 'false');
                });
                partnerPanels.forEach((panel) => {
                    const match = panel.getAttribute('data-partner-panel') === targetCountry;
                    panel.classList.toggle('d-none', !match);
                    if (match) {
                        panel.scrollLeft = 0;
                    }
                });
            });
        });
    }
});
</script>

<?php
require_once __DIR__ . '/includes/footer.php';
?>

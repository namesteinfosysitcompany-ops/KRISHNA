<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

// Direct search handler fallback (in case api/ folder is not reachable)
if ((isset($_GET['action']) && $_GET['action'] === 'search') || ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['roll_no']))) {
    $apiFile = __DIR__ . '/api/cee-result-search.php';
    if (file_exists($apiFile)) {
        require $apiFile;
        exit;
    }
}

require_once __DIR__ . '/includes/db.php';
if (file_exists(__DIR__ . '/includes/cee-db-init.php')) {
    require_once __DIR__ . '/includes/cee-db-init.php';
}

$programs = [];
$sessions = [];
$sessionByProgram = [];

if (isset($pdo) && $pdo) {
    try {
        $programs = $pdo->query("SELECT * FROM cee_programs ORDER BY display_order")->fetchAll();
        $sessions = $pdo->query("
            SELECT s.*, p.name AS program_name, p.code AS program_code, p.full_name AS program_full_name
            FROM cee_result_sessions s
            JOIN cee_programs p ON p.id = s.program_id
            WHERE s.status IN ('published','coming_soon')
            ORDER BY p.display_order
        ")->fetchAll();

        foreach ($sessions as $s) {
            $sessionByProgram[$s['program_id']] = $s;
        }
    } catch (PDOException $e) {
        // Safe fallback
    }
}

// Fallback programs if table not yet populated or DB query failed
if (empty($programs)) {
    $programs = [
        ['id' => 1, 'code' => 'MBBS', 'name' => 'MBBS', 'full_name' => 'Bachelor of Medicine and Bachelor of Surgery', 'display_order' => 1],
        ['id' => 2, 'code' => 'BDS', 'name' => 'BDS', 'full_name' => 'Bachelor of Dental Surgery', 'display_order' => 2],
        ['id' => 3, 'code' => 'BSC_NURSING', 'name' => 'BSc Nursing', 'full_name' => 'Bachelor of Science in Nursing', 'display_order' => 3],
        ['id' => 4, 'code' => 'BASLP', 'name' => 'BASLP', 'full_name' => 'Bachelor in Audiology & Speech-Language Pathology', 'display_order' => 4],
        ['id' => 5, 'code' => 'BPERF', 'name' => 'B Perfusion Technology', 'full_name' => 'Bachelor of Perfusion Technology', 'display_order' => 5],
        ['id' => 6, 'code' => 'BAMS', 'name' => 'BAMS', 'full_name' => 'Bachelor of Ayurvedic Medicine and Surgery', 'display_order' => 6],
        ['id' => 7, 'code' => 'BNS', 'name' => 'BNS', 'full_name' => 'Bachelor of Nursing Science', 'display_order' => 7],
        ['id' => 8, 'code' => 'BSC_MLT', 'name' => 'BSc MLT', 'full_name' => 'Bachelor of Science in Medical Laboratory Technology', 'display_order' => 8],
        ['id' => 9, 'code' => 'BSC_MIT', 'name' => 'BSc MIT', 'full_name' => 'Bachelor of Science in Medical Imaging Technology', 'display_order' => 9],
        ['id' => 10, 'code' => 'BPHARM', 'name' => 'BPharm', 'full_name' => 'Bachelor of Pharmacy', 'display_order' => 10],
        ['id' => 11, 'code' => 'BOPTOM', 'name' => 'BOptom', 'full_name' => 'Bachelor of Optometry', 'display_order' => 11],
        ['id' => 12, 'code' => 'BPT', 'name' => 'BPT', 'full_name' => 'Bachelor of Physiotherapy', 'display_order' => 12],
        ['id' => 13, 'code' => 'BPH', 'name' => 'BPH', 'full_name' => 'Bachelor of Public Health', 'display_order' => 13],
        ['id' => 14, 'code' => 'BSC_RT', 'name' => 'BSc Radiotherapy Technology', 'full_name' => 'Bachelor of Science in Radiotherapy Technology', 'display_order' => 14],
    ];
}

// Fallback session for BDS from cache if DB session not loaded
if (empty($sessionByProgram[2])) {
    $bdsCache = __DIR__ . '/cache/cee/program_2.json';
    if (file_exists($bdsCache)) {
        $cd = json_decode(file_get_contents($bdsCache), true);
        if ($cd && ($cd['status'] ?? '') === 'published') {
            $sessionByProgram[2] = [
                'program_id'        => 2,
                'program_name'      => $cd['program_name'] ?? 'BDS',
                'program_code'      => 'BDS',
                'program_full_name' => $cd['full_name'] ?? 'Bachelor of Dental Surgery',
                'exam_year'         => $cd['exam_year'] ?? 'MECEE-BL 2027',
                'status'            => 'published',
                'cutoff_score'      => $cd['cutoff_score'] ?? 62.25,
                'total_candidates'  => $cd['total_candidates'] ?? 6256,
                'official_pdf_path' => $cd['official_pdf'] ?? null
            ];
        }
    }
}

$progIcons = [
    'MBBS'        => 'fa-solid fa-user-doctor',
    'BDS'         => 'fa-solid fa-tooth',
    'BSC_NURSING' => 'fa-solid fa-user-nurse',
    'BASLP'       => 'fa-solid fa-ear-listen',
    'BPERF'       => 'fa-solid fa-heart-pulse',
    'BAMS'        => 'fa-solid fa-leaf',
    'BNS'         => 'fa-solid fa-hand-holding-medical',
    'BSC_MLT'     => 'fa-solid fa-microscope',
    'BSC_MIT'     => 'fa-solid fa-x-ray',
    'BPHARM'      => 'fa-solid fa-prescription-bottle-medical',
    'BOPTOM'      => 'fa-solid fa-eye',
    'BPT'         => 'fa-solid fa-person-walking',
    'BPH'         => 'fa-solid fa-shield-virus',
    'BSC_RT'      => 'fa-solid fa-radiation',
];

$siteLogo = 'assets/images/logo1.png';
if (!file_exists(__DIR__ . '/' . $siteLogo) && file_exists(__DIR__ . '/assets/images/logo.png')) {
    $siteLogo = 'assets/images/logo.png';
}
$faviconPath = 'assets/images/favicon-192x192.png';
if (isset($pdo) && $pdo) {
    try {
        $st = $pdo->query("SELECT `key`, `value` FROM site_settings WHERE `key` IN ('site_logo', 'site_favicon', 'site_name')");
        $stData = $st->fetchAll(PDO::FETCH_KEY_PAIR);
        if (!empty($stData['site_logo']) && file_exists(__DIR__ . '/' . $stData['site_logo'])) {
            $siteLogo = $stData['site_logo'];
        }
        if (!empty($stData['site_favicon']) && file_exists(__DIR__ . '/' . $stData['site_favicon'])) {
            $faviconPath = $stData['site_favicon'];
        }
    } catch(Exception $e){}
}
if (file_exists(__DIR__ . '/includes/media_helpers.php')) {
    require_once __DIR__ . '/includes/media_helpers.php';
}
$ceeSettings = function_exists('kefNormalizeSiteSettings') ? kefNormalizeSiteSettings($stData ?? []) : ($stData ?? []);
$ceeHelpline = $ceeSettings['contact_phone'] ?? '+977-9907765812 / 977-9700519638';
$ceeEmail = $ceeSettings['contact_email'] ?? 'info.kefnepal@gmail.com';
$ceeLocation = $ceeSettings['contact_location'] ?? 'College Road, Biratnagar, Morang Nepal (Opposite side of Sikhshadeep college)';
$ceeWaDigits = preg_replace('/[^0-9]/', '', explode('/', $ceeHelpline)[0]) ?: '9779907765812';
$siteLogoFull = file_exists(__DIR__ . '/assets/images/logo-full.png')
    ? ('assets/images/logo-full.png?v=' . filemtime(__DIR__ . '/assets/images/logo-full.png'))
    : $siteLogo;
$siteLogoLight = file_exists(__DIR__ . '/assets/images/logo-full-light.png')
    ? ('assets/images/logo-full-light.png?v=' . filemtime(__DIR__ . '/assets/images/logo-full-light.png'))
    : $siteLogoFull;
$faviconVer = file_exists(__DIR__ . '/' . $faviconPath) ? ('?v=' . filemtime(__DIR__ . '/' . $faviconPath)) : '';
$icoVer = file_exists(__DIR__ . '/favicon.ico') ? ('?v=' . filemtime(__DIR__ . '/favicon.ico')) : '';
$appleVer = file_exists(__DIR__ . '/assets/images/apple-touch-icon.png') ? ('?v=' . filemtime(__DIR__ . '/assets/images/apple-touch-icon.png')) : '';

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443) || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
$host = $_SERVER['HTTP_HOST'] ?? 'krishnaeducationfoundation.edu.np';
if (strpos($host, 'localhost') !== false || strpos($host, '127.0.0.1') !== false) {
    $canonicalUrl = "https://krishnaeducationfoundation.edu.np/cee-result";
    $ogImageUrl = "https://krishnaeducationfoundation.edu.np/assets/images/cee-banner.jpg";
} else {
    $canonicalUrl = "https://" . $host . '/cee-result';
    $ogImageUrl = "https://" . $host . '/assets/images/cee-banner.jpg';
}

$pageTitle = "MECEE-BL 2027 Entrance Result 2083 | Krishna Education Foundation";
$pageDesc  = "Official MECEE-BL 2027 entrance examination merit results for MBBS, BDS, BSc Nursing & all 14 health science faculties. Fast candidate merit rank & score verification.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= htmlspecialchars($pageTitle) ?></title>
<meta name="title" content="<?= htmlspecialchars($pageTitle) ?>">
<meta name="description" content="<?= htmlspecialchars($pageDesc) ?>">
<link rel="canonical" href="<?= htmlspecialchars($canonicalUrl) ?>">
<link rel="image_src" href="<?= htmlspecialchars($ogImageUrl) ?>">

<!-- Open Graph / WhatsApp / Facebook Preview -->
<meta property="og:type" content="website">
<meta property="og:url" content="<?= htmlspecialchars($canonicalUrl) ?>">
<meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>">
<meta property="og:description" content="<?= htmlspecialchars($pageDesc) ?>">
<meta property="og:image" content="<?= htmlspecialchars($ogImageUrl) ?>">
<meta property="og:image:secure_url" content="<?= htmlspecialchars($ogImageUrl) ?>">
<meta property="og:image:type" content="image/jpeg">
<meta property="og:image:width" content="1024">
<meta property="og:image:height" content="561">
<meta property="og:image:alt" content="Krishna Education Foundation MECEE-BL 2027 / 2083 Result Portal">
<meta property="og:site_name" content="Krishna Education Foundation">

<!-- Twitter / X Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:url" content="<?= htmlspecialchars($canonicalUrl) ?>">
<meta name="twitter:title" content="<?= htmlspecialchars($pageTitle) ?>">
<meta name="twitter:description" content="<?= htmlspecialchars($pageDesc) ?>">
<meta name="twitter:image" content="<?= htmlspecialchars($ogImageUrl) ?>">
<meta name="twitter:image:alt" content="Krishna Education Foundation MECEE-BL 2027 / 2083 Result Portal">

<link rel="icon" type="image/x-icon" href="favicon.ico<?= htmlspecialchars($icoVer) ?>">
<link rel="icon" type="image/png" href="<?= htmlspecialchars($faviconPath . $faviconVer) ?>">
<link rel="shortcut icon" href="favicon.ico<?= htmlspecialchars($icoVer) ?>">
<link rel="apple-touch-icon" sizes="180x180" href="assets/images/apple-touch-icon.png<?= htmlspecialchars($appleVer) ?>">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!-- html2pdf for decorated client-side PDF export -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<style>
:root {
    --navy: #0F294A;
    --teal: #0D9488;
    --teal-dark: #0a7a71;
    --teal-light: #e6f7f6;
    --gold: #f59e0b;
}
* { box-sizing: border-box; }
body {
    background: #f0f4f8;
    font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    color: #1e293b;
}

/* ========================================================
   EXACT BANNER DESIGN (Inspired by Krishna Education Foundation MECEE graphic)
   ======================================================== */
.hero-wrapper {
    background: #eef5fc;
    padding: 1.5rem 0 2rem;
}

.cee-banner-frame {
    background: linear-gradient(135deg, #ffffff 0%, #f4f8fe 45%, #eaf2fd 100%);
    border: 2px solid #0F294A;
    border-radius: 28px;
    box-shadow: 0 20px 50px rgba(15, 41, 74, 0.12), 0 4px 15px rgba(0, 0, 0, 0.04);
    position: relative;
    overflow: hidden;
    padding: 2.25rem 2.25rem 5.5rem;
}

/* Header inside frame */
.cee-frame-header {
    margin-bottom: 2rem;
}
.cee-logo-img {
    height: 54px;
    width: auto;
    object-fit: contain;
}
.auth-office-text {
    font-size: 0.95rem;
    font-weight: 800;
    color: #0F294A;
    line-height: 1.2;
}
.auth-orange-curve {
    width: 80px;
    height: 3.5px;
    background: linear-gradient(90deg, #EA580C, #F97316);
    border-radius: 4px;
    margin-top: 4px;
}

/* Left Typography */
.badge-mecee {
    display: inline-block;
    background: #991b1b;
    color: #fff;
    font-weight: 800;
    font-size: 0.85rem;
    padding: 0.35rem 1.15rem;
    border-radius: 6px;
    letter-spacing: 0.5px;
    box-shadow: 0 4px 10px rgba(153, 27, 27, 0.25);
    margin-bottom: 0.75rem;
}
.cee-banner-title {
    font-size: clamp(2.3rem, 5.5vw, 3.8rem);
    font-weight: 900;
    color: #0F294A;
    line-height: 1.05;
    letter-spacing: -0.03em;
    margin-bottom: 0.6rem;
}
.cee-banner-title .text-orange-year {
    color: #EA580C;
    display: inline-block;
}
.cee-orange-divider {
    width: 90px;
    height: 6px;
    background: #EA580C;
    border-radius: 3px;
    margin-bottom: 1rem;
}
.cee-banner-desc {
    font-size: 1.15rem;
    color: #334155;
    font-weight: 600;
    line-height: 1.45;
    max-width: 480px;
    margin-bottom: 1.5rem;
}
.cee-stat-pill {
    background: #ffffff;
    border: 1.5px solid #dbeafe;
    border-radius: 12px;
    padding: 0.5rem 1rem;
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    box-shadow: 0 2px 8px rgba(15, 41, 74, 0.05);
}
.stat-pill-num {
    font-weight: 800;
    font-size: 1.1rem;
    color: #0F294A;
    line-height: 1.1;
}
.stat-pill-lbl {
    font-size: 0.72rem;
    color: #64748b;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

/* Right Card: OMR & Document Search Card */
.omr-stacked-card {
    position: relative;
    z-index: 5;
}
.omr-sheet-top {
    background: #ffffff;
    border: 1.5px solid #cbd5e1;
    border-bottom: none;
    border-radius: 16px 16px 0 0;
    padding: 0.6rem 1.25rem;
    margin: 0 1rem -0.5rem;
    position: relative;
    z-index: 1;
    box-shadow: 0 -4px 15px rgba(15, 41, 74, 0.04);
}
.omr-sheet-top .omr-title {
    font-weight: 900;
    color: #0F294A;
    font-size: 0.9rem;
    letter-spacing: 1.5px;
    font-family: monospace;
}
.search-document-card {
    background: #ffffff;
    border: 2px solid #e2e8f0;
    border-radius: 20px;
    box-shadow: 0 20px 50px rgba(15, 41, 74, 0.12), 0 2px 8px rgba(0, 0, 0, 0.04);
    padding: 1.75rem;
    position: relative;
    z-index: 2;
}
.mag-badge-header {
    width: 48px;
    height: 48px;
    background: #fee2e2;
    color: #b91c1c;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    box-shadow: 0 4px 12px rgba(185, 28, 28, 0.15);
}
.btn-check-result {
    background: linear-gradient(135deg, #dc2626 0%, #b91c1c 60%, #991b1b 100%);
    color: #ffffff;
    border: none;
    border-radius: 12px;
    font-size: 1.15rem;
    font-weight: 700;
    padding: 0.85rem 2rem;
    letter-spacing: 0.3px;
    box-shadow: 0 8px 24px rgba(185, 28, 28, 0.35);
    transition: all 0.2s ease;
    cursor: pointer;
}
.btn-check-result:hover {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 60%, #b91c1c 100%);
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 12px 30px rgba(185, 28, 28, 0.45);
}
.btn-check-result:active {
    transform: translateY(0);
}
.btn-check-result:disabled {
    opacity: 0.65;
    transform: none;
    cursor: not-allowed;
}

/* Touch-friendly inputs with iOS zoom prevention */
.form-select-responsive, .form-control-responsive {
    font-size: 16px !important;
    min-height: 48px;
    border-radius: 10px;
    border: 1.5px solid #cbd5e1;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}
.form-select-responsive:focus, .form-control-responsive:focus {
    border-color: #0F294A;
    box-shadow: 0 0 0 3px rgba(15, 41, 74, 0.12);
}

/* Bottom Dual Waves */
.cee-frame-waves {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 75px;
    pointer-events: none;
    z-index: 1;
}

/* Responsive Overrides (Android & iOS) */
@media (max-width: 991px) {
    .cee-banner-frame {
        padding: 1.75rem 1.5rem 4.5rem;
        border-radius: 20px;
    }
    .cee-banner-desc {
        max-width: 100%;
    }
}
@media (max-width: 576px) {
    .hero-wrapper {
        padding: 0.75rem 0 1.5rem;
    }
    .cee-banner-frame {
        padding: 1.25rem 1rem 3.8rem;
        border-radius: 16px;
        border-width: 1.5px;
    }
    .cee-logo-img {
        height: 42px;
    }
    .auth-office-text {
        font-size: 0.82rem;
    }
    .search-document-card {
        padding: 1.25rem 1rem;
    }
    .btn-check-result {
        font-size: 1.05rem;
        padding: 0.8rem 1.5rem;
    }
    .cee-frame-waves {
        height: 55px;
    }
}

/* Result display */
.result-wrap { display: none; }
.result-card {
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 8px 32px rgba(0,0,0,.12);
}
.result-header {
    background: linear-gradient(135deg, var(--navy), #1a4a7a);
    color: #fff;
    padding: 1.5rem;
}
.result-header .badge-status {
    font-size: .9rem;
    padding: .4rem 1rem;
    border-radius: 999px;
}
.result-body { background: #fff; padding: 1.5rem; }
.result-stat {
    text-align: center;
    padding: 1rem;
    border-radius: 12px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
}
.result-stat .label { font-size: .78rem; color: #64748b; text-transform: uppercase; letter-spacing: .05em; }
.result-stat .value { font-size: 1.75rem; font-weight: 800; color: var(--navy); line-height: 1.1; }
.result-stat.qualified .value { color: #059669; }
.result-stat.score .value { color: var(--teal); }

/* Not found */
.not-found-card {
    background: #fff5f5;
    border: 1.5px solid #fed7d7;
    border-radius: 14px;
    padding: 1.5rem;
    text-align: center;
}

/* Programs section */
.program-grid { }
.prog-card {
    background: #fff;
    border-radius: 14px;
    padding: 1.25rem;
    border: 1.5px solid #e2e8f0;
    transition: .2s;
    cursor: pointer;
    height: 100%;
    display: flex;
    flex-direction: column;
    gap: .4rem;
}
.prog-card:hover { border-color: var(--teal); box-shadow: 0 4px 16px rgba(13,148,136,.12); transform: translateY(-2px); }
.prog-card .prog-name { font-weight: 700; font-size: 1rem; color: var(--navy); }
.prog-card .prog-full { font-size: .78rem; color: #64748b; }
.prog-card .prog-status { margin-top: auto; }
.prog-card.published { border-left: 4px solid #059669; }
.prog-card.coming-soon { border-left: 4px solid var(--gold); }
.prog-card.not-uploaded { border-left: 4px solid #94a3b8; opacity: .7; }

/* Info sections */
.info-card {
    background: #fff;
    border-radius: 14px;
    padding: 1.5rem;
    box-shadow: 0 2px 12px rgba(0,0,0,.06);
    margin-bottom: 1.5rem;
}
.info-card h5 { color: var(--navy); font-weight: 700; }

/* Spinner */
.spinner { display: none; }

/* Stats bar */
.stats-bar {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.18);
    border-radius: 12px;
    padding: .75rem 1.25rem;
    display: inline-flex;
    gap: 2rem;
    backdrop-filter: blur(8px);
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.1);
}
.stats-bar .stat { text-align: center; }
.stats-bar .stat-num { font-size: 1.4rem; font-weight: 800; color: #fff; }
.stats-bar .stat-lbl { font-size: .72rem; color: rgba(255, 255, 255, 0.75); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }

/* FAQ accordion */
.accordion-button:not(.collapsed) {
    background: var(--teal-light);
    color: var(--navy);
}
.accordion-button:focus { box-shadow: 0 0 0 3px rgba(13,148,136,.2); }

/* Responsive tweaks */
@media (max-width: 767px) {
    .hero { padding: 2rem 0 1.5rem; }
    .search-card { padding: 1.25rem; }
    .stats-bar { gap: 1rem; flex-wrap: wrap; }
}

.section-title {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--navy);
    border-left: 4px solid var(--teal);
    padding-left: .75rem;
    margin-bottom: 1.25rem;
}

.alert-rate-limit {
    background: #fff3cd;
    border: 1px solid #ffc107;
    border-radius: 10px;
    padding: .75rem 1rem;
    font-size: .9rem;
}

@media print {
    body { background: #fff !important; color: #000 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    nav, .hero-wrapper, .cee-banner-frame, .hero, .search-card, .info-card, .row.g-3, .section-title, .accordion, footer, .alert-rate-limit, .floating-cee-widget, .btn, .border-top, #shareWhatsApp, #copySuccessMsg, .actions-bar-wrap {
        display: none !important;
    }
    .result-wrap, #resultSuccess, .result-card, #scorecardPrintArea {
        display: block !important;
        box-shadow: none !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    #scorecardPrintArea {
        border: 2px solid #0F294A !important;
    }
}
</style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg" style="background:var(--navy)">
  <div class="container">
    <a class="navbar-brand text-white fw-bold d-flex align-items-center" href="./">
      <img src="<?= htmlspecialchars($siteLogoLight) ?>" alt="Krishna Education Foundation" style="height: 42px; width: auto; max-width: 175px; object-fit: contain;" onerror="this.style.display='none'">
    </a>
    <button class="navbar-toggler border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon" style="filter:invert(1)"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto gap-1">
        <li class="nav-item"><a class="nav-link text-white-50" href="./">Home</a></li>
        <li class="nav-item"><a class="nav-link text-white fw-semibold" href="cee-result"><i class="fa-solid fa-file-medical me-1" style="color:var(--teal)"></i>CEE Result</a></li>
        <li class="nav-item"><a class="nav-link text-white-50" href="./#colleges">Colleges</a></li>
        <li class="nav-item"><a class="nav-link text-white-50" href="./#contact">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section (Branded MECEE-BL 2027 / 2083 Banner Container) -->
<section class="hero-wrapper">
  <div class="container">
    <div class="cee-banner-frame">
      
      <!-- Top Frame Header: Logo & Nepal Authorized Admission Office -->
      <div class="cee-frame-header d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
          <img src="<?= htmlspecialchars($siteLogoFull) ?>" alt="Krishna Education Foundation" class="cee-logo-img">
          <div class="vr bg-secondary opacity-25 d-none d-sm-block" style="height: 40px;"></div>
          <div>
            <div class="auth-office-text">
              Nepal Authorized Admission Office
            </div>
            <div class="auth-orange-curve"></div>
          </div>
        </div>
        <div class="d-flex align-items-center gap-2">
          <span class="badge rounded-pill text-white px-3 py-2 fw-semibold" style="background:#0F294A; font-size: 0.78rem;">
            <i class="fa-solid fa-shield-halved text-warning me-1"></i> Official Portal
          </span>
          <span class="badge rounded-pill px-3 py-2 fw-semibold text-dark" style="background:#fed7aa; font-size: 0.78rem;">
            <i class="fa-solid fa-bolt text-danger me-1"></i> Live 2083/2027
          </span>
        </div>
      </div>

      <!-- Main Banner Row -->
      <div class="row align-items-center g-4 position-relative" style="z-index: 2;">
        
        <!-- Left Side: MECEE Badges, Big Bold Titles & Stats -->
        <div class="col-lg-6 col-12">
          <div class="badge-mecee">
            MECEE-BL 2027
          </div>
          <h1 class="cee-banner-title">
            CEE Results <span class="text-orange-year">2083</span>
          </h1>
          <div class="cee-orange-divider"></div>
          <p class="cee-banner-desc">
            Latest MEC result update and how to check your entrance merit score and all-Nepal rank instantly across all 14 medical faculties.
          </p>

          <!-- Interactive Stat Pills -->
          <?php
          $publishedCount = count(array_filter($sessionByProgram, fn($s) => $s['status'] === 'published'));
          $totalCands = array_sum(array_column($sessionByProgram, 'total_candidates'));
          ?>
          <div class="d-flex flex-wrap gap-2 mb-3">
            <div class="cee-stat-pill">
              <span class="fs-5" style="color:#0F294A;"><i class="fa-solid fa-graduation-cap"></i></span>
              <div>
                <div class="stat-pill-num"><?= count($programs) ?></div>
                <div class="stat-pill-lbl">Faculties</div>
              </div>
            </div>
            <div class="cee-stat-pill">
              <span class="fs-5 text-success"><i class="fa-solid fa-circle-check"></i></span>
              <div>
                <div class="stat-pill-num"><?= $publishedCount ?> Live</div>
                <div class="stat-pill-lbl">Merit Published</div>
              </div>
            </div>
            <?php if ($totalCands > 0): ?>
            <div class="cee-stat-pill">
              <span class="fs-5" style="color:#EA580C;"><i class="fa-solid fa-users"></i></span>
              <div>
                <div class="stat-pill-num"><?= number_format($totalCands) ?></div>
                <div class="stat-pill-lbl">Candidates</div>
              </div>
            </div>
            <?php endif; ?>
          </div>

          <div class="d-flex flex-wrap align-items-center gap-3 text-muted small mt-2">
            <div><i class="fa-solid fa-circle-check text-success me-1"></i>Official MEC Records</div>
            <div><i class="fa-solid fa-file-pdf text-danger me-1"></i>Decorated PDF Scorecard</div>
            <div><i class="fa-solid fa-headset text-primary me-1"></i>Free Counseling Guidance</div>
          </div>
        </div>

        <!-- Right Side: OMR Document & Check Result Card -->
        <div class="col-lg-6 col-12">
          <div class="omr-stacked-card">
            
            <!-- OMR Sheet Top Header Tab -->
            <div class="omr-sheet-top d-flex align-items-center justify-content-between">
              <div class="d-flex align-items-center gap-2">
                <span class="omr-title">OMR</span>
                <span class="d-flex align-items-center gap-1 text-muted small ms-1">
                  <span class="fw-bold text-dark">1</span> <i class="fa-solid fa-circle text-danger" style="font-size:7px"></i><i class="fa-regular fa-circle" style="font-size:7px"></i><i class="fa-regular fa-circle" style="font-size:7px"></i>
                  &nbsp;<span class="fw-bold text-dark">2</span> <i class="fa-regular fa-circle" style="font-size:7px"></i><i class="fa-solid fa-circle text-danger" style="font-size:7px"></i><i class="fa-regular fa-circle" style="font-size:7px"></i>
                  <span class="d-none d-sm-inline">&nbsp;<span class="fw-bold text-dark">3</span> <i class="fa-regular fa-circle" style="font-size:7px"></i><i class="fa-regular fa-circle" style="font-size:7px"></i><i class="fa-solid fa-circle text-danger" style="font-size:7px"></i></span>
                </span>
              </div>
              <div class="text-muted small" style="letter-spacing: 2px; font-family: monospace; font-size: 11px; opacity: 0.7;">
                ||||||||||||
              </div>
            </div>

            <!-- Search Document Card -->
            <div class="search-document-card">
              
              <div class="d-flex align-items-center gap-3 mb-3 pb-2 border-bottom">
                <div class="mag-badge-header">
                  <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <div>
                  <h5 class="fw-bold mb-0" style="color: #0F294A;">Check Result</h5>
                  <small class="text-muted">Enter your details to view official merit rank</small>
                </div>
              </div>

              <form id="searchForm" novalidate>
                <div class="mb-2">
                  <label class="form-label fw-semibold small text-muted mb-1">
                    <i class="fa-solid fa-phone me-1 text-success"></i> Mobile Number <span class="text-danger">*</span>
                  </label>
                  <div class="input-group">
                    <span class="input-group-text bg-light text-muted" style="border-radius:10px 0 0 10px; border-color:#cbd5e1;">
                      <i class="fa-solid fa-phone-volume"></i>
                    </span>
                    <input type="tel" id="phoneInput" class="form-control form-control-responsive" style="border-radius:0 10px 10px 0;" placeholder="e.g. 9907765812 (WhatsApp / Mobile)" autocomplete="tel" maxlength="15" required>
                  </div>
                </div>

                <div class="mb-2">
                  <label class="form-label fw-semibold small text-muted mb-1">
                    <i class="fa-solid fa-graduation-cap me-1 text-info"></i> Select Program
                  </label>
                  <div class="input-group">
                    <span class="input-group-text bg-light text-muted" style="border-radius:10px 0 0 10px; border-color:#cbd5e1;">
                      <i class="fa-solid fa-book-medical"></i>
                    </span>
                    <select id="programSelect" class="form-select form-select-responsive" style="border-radius:0 10px 10px 0;" required>
                      <option value="">— Choose your program (14 faculties) —</option>
                      <?php foreach ($programs as $prog): ?>
                        <?php $sess = $sessionByProgram[$prog['id']] ?? null; ?>
                        <option value="<?= $prog['id'] ?>"
                          data-status="<?= $sess ? $sess['status'] : 'not_uploaded' ?>"
                          <?= (!$sess || $sess['status'] === 'coming_soon') ? 'disabled' : '' ?>>
                          <?= htmlspecialchars($prog['name']) ?>
                          <?php if (!$sess): ?> (Not Yet Available)
                          <?php elseif ($sess['status'] === 'coming_soon'): ?> (Coming Soon)
                          <?php elseif ($sess['status'] === 'published'): ?> ✓ Live
                          <?php endif; ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>

                <div class="mb-3">
                  <label class="form-label fw-semibold small text-muted mb-1">
                    <i class="fa-solid fa-id-card me-1 text-warning"></i> CEE Roll Number <span class="text-danger">*</span>
                  </label>
                  <div class="input-group">
                    <span class="input-group-text bg-light text-muted" style="border-radius:10px 0 0 10px; border-color:#cbd5e1;">
                      <i class="fa-solid fa-user-graduate"></i>
                    </span>
                    <input type="text" id="rollInput" class="form-control form-control-responsive"
                           style="border-radius:0 10px 10px 0;"
                           placeholder="e.g. 34151 (from admit card)" autocomplete="off"
                           maxlength="20" required>
                  </div>
                  <div class="form-text small text-muted mt-1">
                    <i class="fa-solid fa-circle-info me-1"></i>Enter roll number exactly as printed on admit card
                  </div>
                </div>

                <!-- High-Impact Red Check Result Button (Matching the Reference Graphic) -->
                <button type="submit" class="btn-check-result w-100 d-flex align-items-center justify-content-center gap-2" id="searchBtn">
                  <i class="fa-solid fa-magnifying-glass fs-5"></i>
                  <span>Check Result</span>
                </button>
              </form>

              <!-- Loading spinner -->
              <div class="text-center mt-3 spinner" id="searchSpinner">
                <div class="spinner-border text-danger"></div>
                <div class="text-muted small mt-2">Searching merit records...</div>
              </div>

              <!-- Rate limit alert -->
              <div class="alert-rate-limit mt-3 d-none" id="rateLimitMsg">
                <i class="fa-solid fa-clock me-1"></i>
                Too many searches. Please wait 60 seconds before trying again.
              </div>

            </div>
          </div>
        </div>

      </div>

      <!-- Dual Orange & Navy Wave Footer (SVG matching user graphic) -->
      <svg class="cee-frame-waves" viewBox="0 0 1024 75" preserveAspectRatio="none">
        <path d="M0,45 C200,62 420,20 720,44 C880,56 980,45 1024,30 L1024,75 L0,75 Z" fill="#EA580C"></path>
        <path d="M0,54 C240,72 500,32 790,54 C890,62 990,52 1024,38 L1024,75 L0,75 Z" fill="#0F294A"></path>
        <polygon points="985,55 987,60 992,62 987,64 985,69 983,64 978,62 983,60" fill="#FDBA74"></polygon>
      </svg>

    </div>
  </div>
</section>

<div class="container py-4">

  <!-- RESULT DISPLAY AREA -->
  <div class="result-wrap mb-4" id="resultWrap">

    <!-- SUCCESS RESULT -->
    <div id="resultSuccess" class="d-none">

      <!-- SCORECARD CONTAINER (Used for on-screen & high-res PDF export) -->
      <div id="scorecardPrintArea" class="scorecard-container bg-white rounded-4 shadow-sm overflow-hidden border mb-3">
        
        <!-- Decorated Official Header with Logo -->
        <div class="p-4" style="background: linear-gradient(135deg, #0F294A 0%, #153966 60%, #0D9488 100%); color: #fff;">
          <div class="row align-items-center g-3">
            <div class="col-md-8 col-12 d-flex flex-wrap align-items-center gap-3">
              <img src="<?= htmlspecialchars($siteLogoLight) ?>" alt="Krishna Education Foundation" style="height: 52px; width: auto; max-width: 195px; object-fit: contain;">
              <div>
                <div class="text-white-50 small fw-semibold">Nepal Authorized Admission Office • Biratnagar</div>
                <div class="badge bg-warning text-dark px-2 py-1 mt-1 font-monospace" style="font-size: 0.72rem;">
                  Official MECEE-BL 2027 Entrance Result Summary
                </div>
              </div>
            </div>
            <div class="col-md-4 col-12 text-md-end text-start">
              <div class="small text-white-50">Helpline: <strong class="text-white"><?= htmlspecialchars($ceeHelpline) ?></strong></div>
              <div class="small text-white-50">Email: <?= htmlspecialchars($ceeEmail) ?></div>
              <div class="small text-white-50">Web: krishnaeducationfoundation.edu.np</div>
            </div>
          </div>
        </div>

        <!-- Greeting Card -->
        <div class="p-3 bg-light border-bottom">
          <div class="p-3 rounded-3" style="background: linear-gradient(135deg, #e6f7f6, #ecfdf5); border-left: 5px solid #0D9488;">
            <div class="d-flex align-items-start gap-3">
              <div class="rounded-circle p-2 bg-white shadow-sm text-teal fs-4 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; min-width: 44px; color: #0D9488;">
                <i class="fa-solid fa-graduation-cap"></i>
              </div>
              <div>
                <h5 class="fw-bold mb-1" style="color: #0F294A;">
                  Namaste! 🎓
                </h5>
                <p class="mb-0 small text-muted" id="res-greeting-msg">
                  Warm congratulations on appearing for the MECEE-BL 2027 Entrance Examination! Krishna Education Foundation is proud of your commitment. Below is your official entrance scorecard summary. Our certified medical counseling experts are available to guide you for scholarships and medical admissions in Nepal and abroad.
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- Candidate & Examination Summary -->
        <div class="p-4">
          <div class="row g-3 mb-4">
            <div class="col-md-6 col-12">
              <div class="p-3 rounded-3 border bg-white h-100">
                <div class="text-muted small text-uppercase fw-semibold mb-2" style="font-size:0.75rem;"><i class="fa-solid fa-user-graduate me-1 text-primary"></i>Candidate Examination Details</div>
                <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">CEE Roll Number:</span> <strong id="res-roll-no" class="text-primary font-monospace fs-6">—</strong></div>
                <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Mobile Number:</span> <strong id="res-card-phone" class="text-dark">—</strong></div>
                <div class="d-flex justify-content-between py-1"><span class="text-muted">Exam Batch:</span> <span id="res-exam-year" class="fw-semibold">—</span></div>
              </div>
            </div>
            <div class="col-md-6 col-12">
              <div class="p-3 rounded-3 border bg-white h-100">
                <div class="text-muted small text-uppercase fw-semibold mb-2" style="font-size:0.75rem;"><i class="fa-solid fa-book-medical me-1 text-teal"></i>Program &amp; Cut-Off</div>
                <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Academic Program:</span> <strong id="res-program-name" class="text-dark">—</strong></div>
                <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">50th Percentile Cut-off:</span> <strong id="res-cutoff" class="text-dark">—</strong></div>
                <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Total Candidates:</span> <span id="res-total-cands" class="fw-semibold">—</span></div>
                <div class="d-flex justify-content-between py-1 align-items-center"><span class="text-muted">Qualification:</span> <span class="badge" id="res-status-badge">—</span></div>
              </div>
            </div>
          </div>

          <!-- Score Matrix Cards -->
          <div class="row g-3 mb-4">
            <div class="col-4">
              <div class="p-3 rounded-3 text-center border" style="background:#f0fdfa;">
                <div class="text-muted small text-uppercase fw-semibold" style="font-size:0.75rem;">Total Score</div>
                <div class="fs-2 fw-bold mt-1" style="color:#0D9488;" id="res-score">—</div>
                <div class="text-muted small">Out of 200</div>
              </div>
            </div>
            <div class="col-4">
              <div class="p-3 rounded-3 text-center border" style="background:#fffbeb;">
                <div class="text-muted small text-uppercase fw-semibold" style="font-size:0.75rem;">Common Merit Rank</div>
                <div class="fs-2 fw-bold text-warning mt-1" id="res-rank">—</div>
                <div class="text-muted small">All-Nepal Rank</div>
              </div>
            </div>
            <div class="col-4">
              <div class="p-3 rounded-3 text-center border" style="background:#f0fdf4;">
                <div class="text-muted small text-uppercase fw-semibold" style="font-size:0.75rem;">Result Status</div>
                <div class="fs-4 fw-bold text-success mt-2" id="res-status-text">—</div>
                <div class="text-muted small">Verified Status</div>
              </div>
            </div>
          </div>

          <!-- Official Stamp / Security Footer -->
          <div class="p-3 rounded-3 border bg-light d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
              <div class="seal-icon rounded-circle d-flex align-items-center justify-content-center text-white" style="width:44px; height:44px; min-width:44px; background:linear-gradient(135deg, #0F294A, #0D9488);">
                <i class="fa-solid fa-stamp fs-5"></i>
              </div>
              <div>
                <div class="fw-bold small" style="color:#0F294A;">Official Score Verification — Krishna Education Foundation</div>
                <div class="text-muted" style="font-size:0.72rem;">Extracted from official MEC merit list published at mec.gov.np. Final scorecard: entrance.mec.gov.np</div>
              </div>
            </div>
            <div class="text-md-end text-start">
              <div class="small fw-semibold" style="color:#0D9488;"><i class="fa-solid fa-phone me-1"></i>Helpline: <?= htmlspecialchars($ceeHelpline) ?></div>
              <div class="text-muted" style="font-size:0.72rem;"><?= htmlspecialchars($ceeLocation) ?></div>
            </div>
          </div>

        </div>
      </div>

      <!-- Actions Bar -->
      <div class="actions-bar-wrap d-flex flex-wrap gap-2 align-items-center justify-content-between p-3 rounded-3 bg-white border shadow-sm">
        <div class="d-flex flex-wrap gap-2">
          <button id="btnSavePdf" class="btn btn-sm text-white px-3 fw-semibold" onclick="downloadResultPdf()" style="background:linear-gradient(135deg, #0D9488, #0a7a71);">
            <i class="fa-solid fa-file-pdf me-1"></i>Save as PDF
          </button>
          <button class="btn btn-sm text-white px-3 fw-semibold" onclick="window.print()" style="background:var(--navy);">
            <i class="fa-solid fa-print me-1"></i>Print Scorecard
          </button>
          <div id="res-pdf-wrap" class="d-none">
            <a id="res-pdf-link" href="#" class="btn btn-sm btn-outline-primary" target="_blank">
              <i class="fa-solid fa-file-pdf me-1"></i>Official MEC Notice PDF
            </a>
          </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="https://wa.me/<?= htmlspecialchars($ceeWaDigits) ?>?text=Hello%20Krishna%20Education%20Foundation,%20I%20checked%20my%20CEE%20result%20and%20would%20like%20to%20get%20counselling%20for%20admission." target="_blank" class="btn btn-sm btn-warning text-dark fw-semibold">
            <i class="fa-solid fa-user-doctor me-1"></i>Free Medical Counselling
          </a>
          <button class="btn btn-sm btn-outline-secondary" onclick="resetSearch()">
            <i class="fa-solid fa-rotate-left me-1"></i>Search Again
          </button>
        </div>
      </div>

      <!-- Share card -->
      <div class="info-card mt-3">
        <p class="mb-2 fw-semibold" style="color:var(--navy)"><i class="fa-solid fa-share-nodes me-2" style="color:var(--teal)"></i>Share this result</p>
        <div class="d-flex flex-wrap gap-2">
          <button class="btn btn-sm btn-outline-secondary" onclick="copyResult()">
            <i class="fa-solid fa-copy me-1"></i>Copy Details
          </button>
          <a id="shareWhatsApp" href="#" class="btn btn-sm" style="background:#25d366;color:#fff" target="_blank">
            <i class="fa-brands fa-whatsapp me-1"></i>Share on WhatsApp
          </a>
        </div>
        <div id="copySuccessMsg" class="text-success small mt-2 d-none"><i class="fa-solid fa-check me-1"></i>Copied to clipboard!</div>
      </div>
    </div>

    <!-- NOT FOUND -->
    <div id="resultNotFound" class="d-none">
      <div class="not-found-card">
        <i class="fa-solid fa-circle-xmark text-danger fs-1 mb-3 d-block"></i>
        <h5 class="text-danger fw-bold">Roll Number Not Found</h5>
        <p class="text-muted mb-2" id="notFoundMsg">No result found for this roll number in the selected program.</p>
        <ul class="text-muted text-start small mb-3">
          <li>Double-check your roll number (no spaces, exact as on admit card)</li>
          <li>Make sure you selected the correct program</li>
          <li>Results may not yet be published for all centers</li>
        </ul>
        <button class="btn btn-sm btn-outline-danger" onclick="resetSearch()">
          <i class="fa-solid fa-rotate-left me-1"></i>Try Again
        </button>
      </div>
    </div>

  </div>

  <!-- PROGRAMS GRID -->
  <div class="mb-4">
    <div class="section-title">
      <i class="fa-solid fa-list-check me-2" style="color:var(--teal)"></i>
      All Programs — Result Status
    </div>
    <div class="row g-3">
      <?php foreach ($programs as $prog): ?>
        <?php $sess = $sessionByProgram[$prog['id']] ?? null; ?>
        <?php
          $cardClass = 'not-uploaded';
          $statusBadge = '<span class="badge bg-secondary">Not Yet Available</span>';
          $clickable = false;
          if ($sess) {
              if ($sess['status'] === 'published') {
                  $cardClass = 'published';
                  $statusBadge = '<span class="badge bg-success"><i class="fa-solid fa-circle-check me-1"></i>Result Live</span>';
                  $clickable = true;
              } elseif ($sess['status'] === 'coming_soon') {
                  $cardClass = 'coming-soon';
                  $statusBadge = '<span class="badge" style="background:var(--gold);color:#fff"><i class="fa-solid fa-clock me-1"></i>Coming Soon</span>';
              }
          }
        ?>
        <div class="col-6 col-md-4 col-lg-3">
          <div class="prog-card <?= $cardClass ?>"
               <?= $clickable ? "onclick=\"selectProgram({$prog['id']})\" role='button' tabindex='0'" : '' ?>>
            <div class="d-flex align-items-center gap-2 mb-1">
              <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:32px; height:32px; background:<?= $sess && $sess['status'] === 'published' ? '#d1fae5' : '#f1f5f9' ?>; color:<?= $sess && $sess['status'] === 'published' ? '#059669' : '#64748b' ?>; font-size:14px;">
                <i class="<?= $progIcons[$prog['code']] ?? 'fa-solid fa-stethoscope' ?>"></i>
              </div>
              <div class="prog-name mb-0"><?= htmlspecialchars($prog['name']) ?></div>
            </div>
            <div class="prog-full"><?= htmlspecialchars($prog['full_name'] ?? '') ?></div>
            <?php if ($sess && $sess['total_candidates'] > 0 && $sess['status'] === 'published'): ?>
              <div class="text-muted" style="font-size:.75rem"><i class="fa-solid fa-users me-1"></i><?= number_format($sess['total_candidates']) ?> candidates</div>
            <?php endif; ?>
            <div class="prog-status mt-1"><?= $statusBadge ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- INFO SECTION -->
  <div class="row g-4 mb-4">
    <div class="col-lg-6">
      <div class="info-card">
        <h5><i class="fa-solid fa-circle-info me-2" style="color:var(--teal)"></i>About MECEE-BL</h5>
        <p class="text-muted small mb-2">
          MECEE-BL (Medical Entrance Common Entrance Examination for Bachelor Level) is conducted by the Ministry of Education, Science and Technology of Nepal. It is a unified entrance examination for admission into health science programs at bachelor's level across Nepal.
        </p>
        <p class="text-muted small mb-0">
          The examination covers subjects including Physics, Chemistry, Biology, and English. Results are announced program-wise, and merit lists are prepared separately for each health science discipline.
        </p>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="info-card">
        <h5><i class="fa-solid fa-question-circle me-2" style="color:var(--teal)"></i>How to Check Result</h5>
        <ol class="text-muted small mb-0">
          <li class="mb-1">Select your program from the dropdown (e.g., MBBS, BDS, BSc Nursing)</li>
          <li class="mb-1">Enter your roll number exactly as printed on your admit card</li>
          <li class="mb-1">Click "Search Result" to instantly view your score, rank, and status</li>
          <li class="mb-0">Download the official PDF result sheet if available</li>
        </ol>
      </div>
    </div>
  </div>

  <!-- FAQ -->
  <div class="mb-4">
    <div class="section-title">Frequently Asked Questions</div>
    <div class="accordion" id="faqAccordion">

      <div class="accordion-item border mb-2 rounded-3 overflow-hidden">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
            When will MECEE-BL 2027 results be published?
          </button>
        </h2>
        <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body text-muted small">
            MECEE-BL 2027 results are published program-wise on this portal. Results for different programs may be available at different times. Check the Program Status section above to see which results are currently live.
          </div>
        </div>
      </div>

      <div class="accordion-item border mb-2 rounded-3 overflow-hidden">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
            My roll number is not found. What should I do?
          </button>
        </h2>
        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body text-muted small">
            First, verify that you have selected the correct program and entered your roll number exactly as printed on your admit card (without spaces). If the result is still not found, the result for your program may not yet be published, or your roll number may need verification from the official examination board.
          </div>
        </div>
      </div>

      <div class="accordion-item border mb-2 rounded-3 overflow-hidden">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
            What is the minimum qualifying score (cut-off)?
          </button>
        </h2>
        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body text-muted small">
            The cut-off score varies by program and is determined by the exam authority based on the number of seats available and candidate performance. When viewing your result, the cut-off score for that program will be displayed alongside your score.
          </div>
        </div>
      </div>

      <div class="accordion-item border rounded-3 overflow-hidden">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
            How can I apply to colleges after qualifying?
          </button>
        </h2>
        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body text-muted small">
            After qualifying MECEE-BL, you can apply to affiliated medical colleges through the centralized admission process. Krishna Education Foundation provides free counseling services to help you choose the best college based on your score and preferences. <a href="index.php#contact" class="text-teal" style="color:var(--teal)">Contact us</a> for personalized guidance.
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- CTA -->
  <div class="text-center py-3 mb-4">
    <div style="background: linear-gradient(135deg, var(--navy), #1a4a7a); border-radius:16px; padding:2rem; color:#fff;">
      <h4 class="fw-bold mb-2">Need College Admission Guidance?</h4>
      <p class="mb-3 text-white-50">Get free counseling from our experts to find the best medical college for your score.</p>
      <a href="./#contact" class="btn" style="background:var(--teal);color:#fff;border-radius:10px;padding:.6rem 2rem;font-weight:600">
        <i class="fa-solid fa-phone me-2"></i>Get Free Counseling
      </a>
    </div>
  </div>

</div><!-- /container -->

<!-- Footer -->
<footer class="text-center py-3" style="background:var(--navy);color:rgba(255,255,255,.5);font-size:.8rem">
  <div class="container">
    <p class="mb-1">&copy; <?= date('Y') ?> Krishna Education Foundation. All rights reserved.</p>
    <p class="mb-0">MECEE-BL result data sourced from official examination records. For discrepancies, contact the exam authority.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Store last result for sharing
let lastResult = null;

// Pre-select program from URL
const urlParams = new URLSearchParams(window.location.search);
if (urlParams.get('program')) {
    document.getElementById('programSelect').value = urlParams.get('program');
}

function selectProgram(programId) {
    document.getElementById('programSelect').value = programId;
    document.getElementById('rollInput').focus();
    const target = document.querySelector('.hero-wrapper') || document.querySelector('.cee-banner-frame');
    if (target) target.scrollIntoView({behavior:'smooth', block:'start'});
    setTimeout(() => document.getElementById('rollInput').focus(), 600);
}

document.getElementById('searchForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const phoneNumber = document.getElementById('phoneInput').value.trim();
    const programId = document.getElementById('programSelect').value;
    const rollNo = document.getElementById('rollInput').value.trim();

    if (!phoneNumber || phoneNumber.length < 7) {
        document.getElementById('phoneInput').classList.add('is-invalid');
        document.getElementById('phoneInput').focus();
        setTimeout(() => document.getElementById('phoneInput').classList.remove('is-invalid'), 2500);
        return;
    }
    if (!programId) {
        document.getElementById('programSelect').classList.add('is-invalid');
        document.getElementById('programSelect').focus();
        setTimeout(() => document.getElementById('programSelect').classList.remove('is-invalid'), 2500);
        return;
    }
    if (!rollNo) {
        document.getElementById('rollInput').classList.add('is-invalid');
        document.getElementById('rollInput').focus();
        setTimeout(() => document.getElementById('rollInput').classList.remove('is-invalid'), 2500);
        return;
    }

    // Show loading
    document.getElementById('resultWrap').style.display = 'block';
    document.getElementById('resultSuccess').classList.add('d-none');
    document.getElementById('resultNotFound').classList.add('d-none');
    document.getElementById('rateLimitMsg').classList.add('d-none');
    document.getElementById('searchSpinner').style.display = 'block';
    document.getElementById('searchBtn').disabled = true;

    // Scroll to result area on mobile
    if (window.innerWidth < 768) {
        document.getElementById('resultWrap').scrollIntoView({behavior:'smooth', block:'start'});
    }

    try {
        const fd = new FormData();
        fd.append('phone_number', phoneNumber);
        fd.append('program_id', programId);
        fd.append('roll_no', rollNo);

        let resp = null;
        try {
            resp = await fetch('api/cee-result-search.php', { method: 'POST', body: fd });
        } catch(netErr) {
            resp = null;
        }

        // Automatic fallback to cee-result.php?action=search if api/ path failed or returned 404
        if (!resp || !resp.ok) {
            resp = await fetch('cee-result.php?action=search', { method: 'POST', body: fd });
        }

        const rawText = await resp.text();
        let data = null;
        try {
            data = JSON.parse(rawText);
        } catch(jsonErr) {
            console.error('Invalid server response:', rawText);
            throw new Error('Server returned an unexpected response. Please try again.');
        }

        document.getElementById('searchSpinner').style.display = 'none';
        document.getElementById('searchBtn').disabled = false;

        if (data.rate_limited) {
            document.getElementById('rateLimitMsg').classList.remove('d-none');
            document.getElementById('resultWrap').style.display = 'none';
            return;
        }

        if (data.found) {
            data.phone_number = phoneNumber;
            lastResult = data;
            showResult(data);
        } else {
            showNotFound(data);
        }
    } catch(err) {
        console.error('Search error:', err);
        document.getElementById('searchSpinner').style.display = 'none';
        document.getElementById('searchBtn').disabled = false;
        document.getElementById('resultNotFound').classList.remove('d-none');
        document.getElementById('notFoundMsg').textContent = (err && err.message) ? err.message : 'An error occurred. Please try again.';
    }
});

function showResult(data) {
    const phoneNumber = data.phone_number || document.getElementById('phoneInput').value.trim() || '—';

    const cardPhone = document.getElementById('res-card-phone');
    if (cardPhone) cardPhone.textContent = phoneNumber;

    document.getElementById('res-program-name').textContent = data.program_name || '';
    document.getElementById('res-exam-year').textContent = data.exam_year || '';
    document.getElementById('res-roll-no').textContent = data.roll_no || '';
    document.getElementById('res-score').textContent = data.score !== null ? parseFloat(data.score).toFixed(2) : '—';
    document.getElementById('res-rank').textContent = data.rank ? '#' + data.rank.toLocaleString() : '—';
    document.getElementById('res-cutoff').textContent = data.cutoff_score ? parseFloat(data.cutoff_score).toFixed(2) : '—';
    document.getElementById('res-total-cands').textContent = data.total_candidates ? parseInt(data.total_candidates).toLocaleString() : '—';

    const statusText = data.result_status || 'Qualified';
    const statusEl = document.getElementById('res-status-text');
    const badgeEl = document.getElementById('res-status-badge');
    const greetingMsgEl = document.getElementById('res-greeting-msg');
    statusEl.textContent = statusText;

    const isQualified = statusText === 'Qualified' || statusText.toLowerCase().includes('pass') || statusText.toLowerCase().includes('qualified');
    if (isQualified) {
        statusEl.style.color = '#059669';
        badgeEl.className = 'badge-status badge bg-success';
        badgeEl.innerHTML = '<i class="fa-solid fa-circle-check me-1"></i> Qualified';
        if (greetingMsgEl) {
            greetingMsgEl.textContent = `Warmest congratulations! You have successfully qualified in the MECEE-BL 2027 Entrance Examination. Krishna Education Foundation wishes you a bright and inspiring medical career ahead. Our expert counselors are ready to guide you for top medical college admissions and scholarship seats.`;
        }
    } else {
        statusEl.style.color = '#dc2626';
        badgeEl.className = 'badge-status badge bg-danger';
        badgeEl.innerHTML = '<i class="fa-solid fa-triangle-exclamation me-1"></i> ' + statusText;
        if (greetingMsgEl) {
            greetingMsgEl.textContent = `Thank you for checking your MECEE-BL 2027 entrance status. Don't be disheartened — multiple alternative medical/allied health pathways, scholarship quota counseling, and re-attempt support are available with Krishna Education Foundation.`;
        }
    }

    // PDF link
    if (data.official_pdf) {
        document.getElementById('res-pdf-wrap').classList.remove('d-none');
        document.getElementById('res-pdf-link').href = data.official_pdf;
    } else {
        document.getElementById('res-pdf-wrap').classList.add('d-none');
    }

    // WhatsApp share
    const shareText = encodeURIComponent(
        `🎉 MECEE-BL 2027 Result\nProgram: ${data.program_name}\nRoll No: ${data.roll_no}\nScore: ${parseFloat(data.score || 0).toFixed(2)}\nRank: ${data.rank ? '#'+data.rank : 'N/A'}\nStatus: ${statusText}\n\nCheck your result: ${window.location.href}`
    );
    document.getElementById('shareWhatsApp').href = `https://wa.me/?text=${shareText}`;

    document.getElementById('resultSuccess').classList.remove('d-none');
    document.getElementById('resultWrap').style.display = 'block';
    document.getElementById('resultSuccess').scrollIntoView({behavior:'smooth', block:'nearest'});
}

function downloadResultPdf() {
    if (!lastResult) return;
    const element = document.getElementById('scorecardPrintArea');
    const roll = lastResult.roll_no || 'Scorecard';
    const btn = document.getElementById('btnSavePdf');
    const origHtml = btn ? btn.innerHTML : '';
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Generating PDF...';
    }

    if (window.html2pdf) {
        const opt = {
            margin: [8, 8, 8, 8],
            filename: `MECEE_Result_${roll}.pdf`,
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: { scale: 2, useCORS: true, logging: false },
            jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
        };
        html2pdf().set(opt).from(element).save().then(() => {
            if (btn) { btn.disabled = false; btn.innerHTML = origHtml; }
        }).catch(err => {
            console.error('PDF generation error, fallback to print:', err);
            if (btn) { btn.disabled = false; btn.innerHTML = origHtml; }
            window.print();
        });
    } else {
        if (btn) { btn.disabled = false; btn.innerHTML = origHtml; }
        window.print();
    }
}

function showNotFound(data) {
    let msg = 'No result found for this roll number.';
    if (data.status === 'coming_soon') {
        msg = `Results for ${data.program_name || 'this program'} are not yet published. Please check back later.`;
    } else if (data.status === 'not_uploaded') {
        msg = 'Results for this program have not been uploaded yet. Please check back later.';
    }
    document.getElementById('notFoundMsg').textContent = msg;
    document.getElementById('resultNotFound').classList.remove('d-none');
    document.getElementById('resultWrap').style.display = 'block';
}

function resetSearch() {
    document.getElementById('resultWrap').style.display = 'none';
    document.getElementById('resultSuccess').classList.add('d-none');
    document.getElementById('resultNotFound').classList.add('d-none');
    document.getElementById('rollInput').value = '';
    lastResult = null;
    document.getElementById('rollInput').focus();
}

function copyResult() {
    if (!lastResult) return;
    const text = [
        'MECEE-BL 2027 Result',
        `Program: ${lastResult.program_name}`,
        `Roll No: ${lastResult.roll_no}`,
        `Score: ${parseFloat(lastResult.score || 0).toFixed(2)}`,
        `Rank: ${lastResult.rank ? '#'+lastResult.rank : 'N/A'}`,
        `Status: ${lastResult.result_status}`,
        `Exam Year: ${lastResult.exam_year}`
    ].join('\n');

    navigator.clipboard.writeText(text).then(() => {
        document.getElementById('copySuccessMsg').classList.remove('d-none');
        setTimeout(() => document.getElementById('copySuccessMsg').classList.add('d-none'), 3000);
    });
}

// Keyboard accessibility for program cards
document.querySelectorAll('.prog-card[tabindex]').forEach(card => {
    card.addEventListener('keydown', e => {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); card.click(); }
    });
});

// Auto-uppercase roll number input
document.getElementById('rollInput').addEventListener('input', function() {
    const pos = this.selectionStart;
    this.value = this.value.toUpperCase();
    this.setSelectionRange(pos, pos);
});
</script>
</body>
</html>

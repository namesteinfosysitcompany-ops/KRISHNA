<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    $isSecure = isset($_SERVER['HTTPS']) && ($_SERVER['HTTPS'] === 'on' || $_SERVER['HTTPS'] === '1');
    @ini_set('session.use_strict_mode', '1');
    @ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $isSecure,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

if (!function_exists('h')) {
    function h($s) {
        return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
    }
}

// Safely load database and site settings if available
if (!isset($pdo)) {
    $dbPath = __DIR__ . '/db.php';
    if (file_exists($dbPath)) {
        require_once $dbPath;
    }
}

// Load frontend media helpers
if (file_exists(__DIR__ . '/media_helpers.php')) {
    require_once __DIR__ . '/media_helpers.php';
}

// Load centralized SEO component & check 301 redirects
if (file_exists(__DIR__ . '/seo.php')) {
    require_once __DIR__ . '/seo.php';
}
if (function_exists('checkAndPerformRedirect')) {
    checkAndPerformRedirect();
}

$siteSettings = [];
if (isset($pdo)) {
    try {
        $stmt = $pdo->query('SELECT `key`, `value` FROM site_settings');
        $siteSettings = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    } catch (PDOException $e) {
        // Fallback
    }
}
if (function_exists('kefNormalizeSiteSettings')) {
    $siteSettings = kefNormalizeSiteSettings($siteSettings);
}

// Prepare dynamic SEO data for current page
$pageSeo = $pageSeo ?? getSeoData();
$pageSeoType = $pageSeoType ?? ($pageSeo['schema_type'] ?? 'EducationalOrganization');
$pageSeoExtra = $pageSeoExtra ?? [];

$isAdmin = isset($_SESSION['admin_id']);
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$projectRoot = str_replace('\\', '/', realpath(__DIR__ . '/..'));
$docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])) : '';
$basePath = '/';
if ($docRoot !== '' && strpos($projectRoot, $docRoot) === 0) {
    $basePath = substr($projectRoot, strlen($docRoot));
    if ($basePath === false) {
        $basePath = '/';
    } else {
        $basePath = '/' . trim($basePath, '/') . '/';
    }
}
if ($basePath === '//') {
    $basePath = '/';
}

// Build dynamic navigation menu (read-only query; fallback if empty)
$topMenu = [];
if (isset($pdo) && $pdo) {
    try {
        $stmt = $pdo->query('SELECT * FROM navigation_menu WHERE is_visible = 1 ORDER BY display_order ASC');
        $menuItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $childrenMenu = [];
        foreach ($menuItems as $item) {
            $navUrl = (string)($item['url'] ?? '');
            $navLabel = trim((string)($item['label'] ?? ''));
            if (stripos($navUrl, 'about.php') !== false || preg_match('/^about(\s+us)?$/i', $navLabel)) {
                continue;
            }
            if ($item['parent_id'] === null) {
                $topMenu[$item['id']] = $item;
                $topMenu[$item['id']]['children'] = [];
            } else {
                $childrenMenu[] = $item;
            }
        }
        foreach ($childrenMenu as $item) {
            if (isset($topMenu[$item['parent_id']])) {
                $topMenu[$item['parent_id']]['children'][] = $item;
            }
        }
    } catch (PDOException $e) {
        // Fallback
    }
}

if (empty($topMenu)) {
    $topMenu = [
        1 => ['id' => 1, 'label' => 'Home', 'url' => 'index.php', 'children' => []],
        3 => ['id' => 3, 'label' => 'Study in India', 'url' => 'study-in-india.php', 'children' => []],
        4 => [
            'id' => 4,
            'label' => 'Study Abroad',
            'url' => '#',
            'children' => [
                ['id' => 41, 'label' => 'Study in Australia', 'url' => 'study-in-australia.php'],
                ['id' => 42, 'label' => 'Study in UK', 'url' => 'study-in-uk.php'],
                ['id' => 43, 'label' => 'Study in USA', 'url' => 'study-in-usa.php'],
                ['id' => 44, 'label' => 'Study in Canada', 'url' => 'study-in-canada.php'],
                ['id' => 45, 'label' => 'All Destinations', 'url' => 'study-abroad.php']
            ]
        ],
        5 => ['id' => 5, 'label' => 'Institutions', 'url' => 'cities.php', 'children' => []],
        6 => ['id' => 6, 'label' => 'Courses', 'url' => 'courses.php', 'children' => []],
        7 => [
            'id' => 7,
            'label' => 'Test Prep',
            'url' => '#',
            'children' => [
                ['id' => 71, 'label' => 'IELTS Preparation', 'url' => 'ielts.php'],
                ['id' => 72, 'label' => 'PTE Preparation', 'url' => 'pte.php'],
                ['id' => 73, 'label' => 'CEE Preparation', 'url' => 'cee-preparation.php'],
                ['id' => 76, 'label' => 'CEE Result 2027', 'url' => 'cee-result.php'],
                ['id' => 74, 'label' => 'CTEVT Preparation', 'url' => 'ctevt-preparation.php'],
                ['id' => 75, 'label' => 'All Test Preps', 'url' => 'test-preparation.php']
            ]
        ],
        8 => ['id' => 8, 'label' => 'Scholarships', 'url' => 'scholarships.php', 'children' => []],
        9 => ['id' => 9, 'label' => 'Guides', 'url' => 'guides.php', 'children' => []],
        10 => ['id' => 10, 'label' => 'Reviews', 'url' => 'reviews.php', 'children' => []],
        11 => ['id' => 11, 'label' => 'Contact', 'url' => 'contact.php', 'children' => []]
    ];
}

$currentFilename = basename($_SERVER['PHP_SELF']);
$isHomePage = ($currentFilename === 'index.php');
$brandLogoDarkUrl = function_exists('kefResolveExistingLogo')
    ? kefResolveExistingLogo($siteSettings, $basePath, false, false)
    : $basePath . 'assets/images/logo-full.png';
$brandLogoLightUrl = function_exists('kefResolveExistingLogo')
    ? kefResolveExistingLogo($siteSettings, $basePath, false, true)
    : $brandLogoDarkUrl;

if (php_sapi_name() !== 'cli' && function_exists('kefStripPhpUrlsFromHtml') && !preg_match('#/(jaiswal|api)/#i', $_SERVER['SCRIPT_NAME'] ?? '')) {
    ob_start('kefStripPhpUrlsFromHtml');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0B1B3E">

    <!-- Dynamic Technical & On-Page SEO Meta Tags -->
    <?= generateMetaTags($pageSeo) ?>

    <!-- Dynamic Social Graph Metadata -->
    <?= generateOpenGraphTags($pageSeo) ?>
    <?= generateTwitterCardTags($pageSeo) ?>

    <!-- Schema.org JSON-LD Structured Data -->
    <?= generateSchemaMarkup($pageSeo, $pageSeoType, $pageSeoExtra) ?>

    <!-- Dynamic Favicon & Browser Tab Icon -->
    <?php
    $customFavicon = !empty($siteSettings['site_favicon']) ? trim((string)$siteSettings['site_favicon']) : '';
    $icoFile = __DIR__ . '/../favicon.ico';
    $icoUrl = $basePath . 'favicon.ico' . (file_exists($icoFile) ? '?v=' . filemtime($icoFile) : '');

    if ($customFavicon !== '') {
        $faviconUrl = (strpos($customFavicon, 'http') === 0) ? $customFavicon : $basePath . ltrim($customFavicon, '/');
        $localFaviconFile = __DIR__ . '/../' . ltrim($customFavicon, '/');
        if (strpos($customFavicon, 'http') !== 0 && !file_exists($localFaviconFile)) {
            $customFavicon = '';
        } elseif (file_exists($localFaviconFile)) {
            $faviconUrl .= '?v=' . filemtime($localFaviconFile);
        }
    }

    if ($customFavicon === '') {
        $fav32File = __DIR__ . '/../assets/images/favicon-32x32.png';
        $fav192File = __DIR__ . '/../assets/images/favicon-192x192.png';
        $appleFile = __DIR__ . '/../assets/images/apple-touch-icon.png';
        $fav32Url = $basePath . 'assets/images/favicon-32x32.png' . (file_exists($fav32File) ? '?v=' . filemtime($fav32File) : '');
        $fav192Url = $basePath . 'assets/images/favicon-192x192.png' . (file_exists($fav192File) ? '?v=' . filemtime($fav192File) : '');
        $appleUrl = $basePath . 'assets/images/apple-touch-icon.png' . (file_exists($appleFile) ? '?v=' . filemtime($appleFile) : '');
    ?>
    <link rel="icon" type="image/x-icon" href="<?= h($icoUrl) ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= h($fav32Url) ?>">
    <link rel="icon" type="image/png" sizes="192x192" href="<?= h($fav192Url) ?>">
    <link rel="shortcut icon" href="<?= h($icoUrl) ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= h($appleUrl) ?>">
    <?php } else { ?>
    <link rel="icon" type="image/png" href="<?= h($faviconUrl) ?>">
    <link rel="shortcut icon" type="image/png" href="<?= h($faviconUrl) ?>">
    <link rel="apple-touch-icon" href="<?= h($faviconUrl) ?>">
    <?php } ?>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Google Fonts: Montserrat (Display) + Plus Jakarta Sans (Body/UI) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Custom Style CSS with Cache Busting -->
    <?php
    $cssVersion = '2.0';
    $cssFile = $projectRoot . '/assets/css/style.css';
    if (file_exists($cssFile)) {
        $cssVersion = filemtime($cssFile);
    }
    ?>
    <link rel="stylesheet" href="<?= h($basePath) ?>assets/css/style.css?v=<?= $cssVersion ?>">

    <!-- Google Analytics 4 (GA4) Integration if configured -->
    <?php
    $gaId = $siteSettings['ga_measurement_id'] ?? getenv('GA_MEASUREMENT_ID');
    if (!empty($gaId)): ?>
        <script async src="https://www.googletagmanager.com/gtag/js?id=<?= h($gaId) ?>"></script>
        <script>
          window.dataLayer = window.dataLayer || [];
          function gtag(){dataLayer.push(arguments);}
          gtag('js', new Date());
          gtag('config', '<?= h($gaId) ?>');
        </script>
    <?php endif; ?>

    <?php
    // Honor custom admin brand colors only if they are intentionally customized away from legacy purple defaults
    $legacyDefaults = ['#474ccc', '#5d62e6', '#383cb8'];
    $customPrimary = strtolower(trim((string)($siteSettings['primary_color'] ?? '')));
    $customSecondary = strtolower(trim((string)($siteSettings['secondary_color'] ?? '')));
    if (($customPrimary !== '' && !in_array($customPrimary, $legacyDefaults, true)) || ($customSecondary !== '' && !in_array($customSecondary, $legacyDefaults, true))):
    ?>
    <style>
        :root {
            <?php if ($customPrimary !== '' && !in_array($customPrimary, $legacyDefaults, true)): ?>
            --kef-navy: <?= h($siteSettings['primary_color']) ?>;
            --primary-color: <?= h($siteSettings['primary_color']) ?>;
            <?php endif; ?>
            <?php if ($customSecondary !== '' && !in_array($customSecondary, $legacyDefaults, true)): ?>
            --kef-crimson: <?= h($siteSettings['secondary_color']) ?>;
            --secondary-color: <?= h($siteSettings['secondary_color']) ?>;
            <?php endif; ?>
        }
    </style>
    <?php endif; ?>
</head>
<body>

<?php if (isset($siteSettings['notification_enabled']) && $siteSettings['notification_enabled'] === '1' && !empty($siteSettings['notification_message'])): ?>
    <div class="site-notification-banner d-flex align-items-center justify-content-between">
        <div class="container d-flex align-items-center justify-content-center gap-2 flex-wrap">
            <i class="fa-solid fa-bullhorn text-warning"></i>
            <span><strong><?= h($siteSettings['notification_title'] ?? 'Notice:') ?></strong> <?= h($siteSettings['notification_message']) ?></span>
            <?php if (!empty($siteSettings['notification_link'])): ?>
                <a href="<?= h($siteSettings['notification_link']) ?>" class="btn btn-light btn-sm rounded-pill py-0 px-3 fw-bold text-dark ms-1" style="font-size: 11.5px;">Learn More</a>
            <?php else: ?>
                <button type="button" data-bs-toggle="modal" data-bs-target="#scholarshipFormModal" class="btn btn-light btn-sm rounded-pill py-0 px-3 fw-bold text-dark ms-1" style="font-size: 11.5px;">Apply Now</button>
            <?php endif; ?>
        </div>
        <button type="button" class="btn-close btn-close-white ms-2" onclick="this.parentElement.style.display='none';" aria-label="Close" style="font-size: 10px;"></button>
    </div>
<?php endif; ?>

<header class="susankya-site-header">
    <nav class="navbar navbar-expand-lg fixed-top <?= $isHomePage ? 'kef-navbar-hero' : 'kef-navbar-solid' ?>">
        <div class="container-fluid px-3 px-xl-4">
            <!-- Mobile Hamburger -->
            <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll" aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Brand Identity -->
            <a class="navbar-brand kef-brand-logo-link d-flex align-items-center text-decoration-none me-lg-2 me-xl-3" href="<?= h($basePath) ?>index.php">
                <img src="<?= h($brandLogoLightUrl) ?>" alt="<?= h($siteSettings['site_name'] ?? 'Krishna Education Foundation') ?>" class="kef-navbar-logo kef-logo-on-dark">
                <img src="<?= h($brandLogoDarkUrl) ?>" alt="<?= h($siteSettings['site_name'] ?? 'Krishna Education Foundation') ?>" class="kef-navbar-logo kef-logo-on-light">
            </a>

            <!-- Mobile Right Actions -->
            <div class="d-flex align-items-center gap-2 d-lg-none kef-mobile-header-actions">
                <a href="<?= h($basePath) ?>cee-result.php" class="kef-cee-pill py-1 px-2" style="font-size: 11.5px !important;">
                    <span class="kef-cee-live-dot"></span>
                    <span>CEE Result</span>
                </a>
                <button class="btn btn-kef-asymmetric btn-sm px-3 py-1" style="font-size: 12px;" data-bs-toggle="modal" data-bs-target="#scholarshipFormModal">Enroll</button>
            </div>

            <!-- Navigation Collapse -->
            <div class="collapse navbar-collapse" id="navbarScroll">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 align-items-lg-center">
                    <?php foreach ($topMenu as $item):
                        // Skip duplicate plain CEE Result link on desktop since the dedicated green live pill is right next to it
                        $isCeeMenuLink = (strpos($item['url'], 'cee-result.php') !== false);
                        $hasChildren = !empty($item['children']);
                        $isCurrent = false;

                        $currentSlug = basename((string)$currentFilename, '.php');
                        $rawPath = parse_url((string)($item['url'] ?? ''), PHP_URL_PATH) ?: '';
                        $itemSlug = basename($rawPath, '.php');
                        if ($itemSlug !== '' && $itemSlug === $currentSlug) {
                            $isCurrent = true;
                        } elseif ($item['url'] === '#' && $hasChildren) {
                            foreach ($item['children'] as $child) {
                                $childPath = parse_url((string)($child['url'] ?? ''), PHP_URL_PATH) ?: '';
                                $childSlug = basename($childPath, '.php');
                                if ($childSlug !== '' && $childSlug === $currentSlug) {
                                    $isCurrent = true;
                                    break;
                                }
                            }
                        }

                        if ($hasChildren): ?>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle <?= $isCurrent ? 'active' : '' ?>" href="#" id="navbarDropdown_<?= $item['id'] ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <?= h($item['label']) ?>
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="navbarDropdown_<?= $item['id'] ?>">
                                    <?php foreach ($item['children'] as $child):
                                        $childUrl = (strpos($child['url'], 'http') === 0 || strpos($child['url'], '#') === 0) ? $child['url'] : $basePath . $child['url'];
                                    ?>
                                        <li><a class="dropdown-item" href="<?= h($childUrl) ?>"><?= h($child['label']) ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </li>
                        <?php else:
                            $itemUrl = (strpos($item['url'], 'http') === 0 || strpos($item['url'], '#') === 0) ? $item['url'] : $basePath . $item['url'];
                        ?>
                            <li class="nav-item <?= $isCeeMenuLink ? 'd-lg-none' : '' ?>">
                                <a class="nav-link <?= $isCurrent ? 'active' : '' ?>" href="<?= h($itemUrl) ?>"><?= h($item['label']) ?></a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>

                <div class="action-group d-flex align-items-center gap-2 flex-shrink-0 ms-lg-2">
                    <a href="<?= h($basePath) ?>cee-result.php" class="kef-cee-pill" title="Check MECEE-BL 2027 Entrance Result">
                        <span class="kef-cee-live-dot"></span>
                        <span>CEE Result 2027</span>
                    </a>
                    <button class="btn btn-kef-asymmetric btn-sm px-3 py-2 text-nowrap" data-bs-toggle="modal" data-bs-target="#scholarshipFormModal">
                        Enroll Now
                    </button>

                    <?php if ($isAdmin): ?>
                        <a href="<?= h($basePath) ?>jaiswal/dashboard.php" class="btn btn-outline-primary btn-sm rounded-pill px-3 text-nowrap">
                            <i class="fa-solid fa-gauge me-1"></i>Dashboard
                        </a>
                        <a href="<?= h($basePath) ?>logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3 text-nowrap">
                            <i class="fa-solid fa-sign-out me-1"></i>Logout
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</header>

<div class="site-header-spacer <?= $isHomePage ? 'kef-spacer-none' : '' ?>"></div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var navbar = document.querySelector('.navbar.fixed-top');
    if (navbar) {
        function checkScroll() {
            if (window.scrollY > 24) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        }
        window.addEventListener('scroll', checkScroll, { passive: true });
        checkScroll();
    }
});
</script>

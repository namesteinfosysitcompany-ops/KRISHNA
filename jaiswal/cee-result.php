<?php
require_once __DIR__ . '/../includes/db.php';
kefStartSecureSession();
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../jaiswal@krishna.php');
    exit;
}
require_once __DIR__ . '/../includes/cee-db-init.php';

// Load all programs
$programs = $pdo->query("SELECT * FROM cee_programs ORDER BY display_order")->fetchAll();

// Load published/coming_soon sessions
$sessions = $pdo->query("
    SELECT s.*, p.name AS program_name, p.code AS program_code, p.full_name AS program_full_name
    FROM cee_result_sessions s
    JOIN cee_programs p ON p.id = s.program_id
    WHERE s.status IN ('published','coming_soon')
    ORDER BY p.display_order
")->fetchAll();

$sessionByProgram = [];
foreach ($sessions as $s) {
    $sessionByProgram[$s['program_id']] = $s;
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

$siteLogo = '../assets/images/logo.png';
$faviconPath = '../assets/images/favicon-192x192.png';
if (isset($pdo) && $pdo) {
    try {
        $st = $pdo->query("SELECT `key`, `value` FROM site_settings WHERE `key` IN ('site_logo', 'site_favicon', 'site_name')");
        $stData = $st->fetchAll(PDO::FETCH_KEY_PAIR);
        if (!empty($stData['site_logo']) && file_exists(__DIR__ . '/../' . $stData['site_logo'])) $siteLogo = '../' . $stData['site_logo'];
        if (!empty($stData['site_favicon']) && file_exists(__DIR__ . '/../' . $stData['site_favicon'])) $faviconPath = '../' . $stData['site_favicon'];
    } catch(Exception $e){}
}

$pageTitle = "MECEE-BL Nepal Entrance Result 2027 | Check Your Result";
$pageDesc  = "Check your MECEE-BL 2027 (Medical Entrance CEE) result for MBBS, BDS, Nursing, and 14 other health science programs in Nepal. Fast roll number lookup.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= htmlspecialchars($pageTitle) ?></title>
<meta name="description" content="<?= htmlspecialchars($pageDesc) ?>">
<meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>">
<meta property="og:description" content="<?= htmlspecialchars($pageDesc) ?>">
<meta property="og:type" content="website">
<link rel="icon" type="image/x-icon" href="../favicon.ico">
<link rel="icon" type="image/png" href="<?= htmlspecialchars($faviconPath) ?>">
<link rel="shortcut icon" href="../favicon.ico">
<link rel="apple-touch-icon" href="../assets/images/apple-touch-icon.png">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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

/* Hero */
.hero {
    background: linear-gradient(135deg, var(--navy) 0%, #1a4a7a 50%, #0D9488 100%);
    padding: 3rem 0 2.5rem;
    color: #fff;
    position: relative;
    overflow: hidden;
}
.hero::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 500px;
    height: 500px;
    background: rgba(255,255,255,.04);
    border-radius: 50%;
}
.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: .4rem;
    background: rgba(255,255,255,.12);
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 999px;
    padding: .3rem 1rem;
    font-size: .8rem;
    margin-bottom: 1rem;
    backdrop-filter: blur(4px);
}
.hero h1 {
    font-size: clamp(1.6rem, 4vw, 2.4rem);
    font-weight: 800;
    line-height: 1.2;
    margin-bottom: .6rem;
}
.hero p.lead {
    font-size: 1rem;
    opacity: .85;
    max-width: 540px;
}

/* Search card */
.search-card {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0,0,0,.14);
    padding: 2rem;
    position: relative;
    z-index: 10;
}
.search-card .card-title {
    font-size: 1.15rem;
    font-weight: 700;
    color: var(--navy);
    margin-bottom: 1.25rem;
}
.form-select-lg, .form-control-lg {
    border-radius: 10px;
    border: 1.5px solid #d1dbe8;
    font-size: 1rem;
}
.form-select-lg:focus, .form-control-lg:focus {
    border-color: var(--teal);
    box-shadow: 0 0 0 3px rgba(13,148,136,.15);
}
.btn-search {
    background: linear-gradient(135deg, var(--teal), #0a7a71);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 1rem;
    font-weight: 600;
    padding: .75rem 2rem;
    width: 100%;
    transition: .2s;
}
.btn-search:hover { background: linear-gradient(135deg, #0a7a71, #086358); color: #fff; transform: translateY(-1px); }
.btn-search:disabled { opacity: .6; transform: none; }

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
    background: rgba(255,255,255,.1);
    border-radius: 12px;
    padding: .75rem 1.25rem;
    display: inline-flex;
    gap: 2rem;
    backdrop-filter: blur(4px);
}
.stats-bar .stat { text-align: center; }
.stats-bar .stat-num { font-size: 1.4rem; font-weight: 800; }
.stats-bar .stat-lbl { font-size: .72rem; opacity: .8; }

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
    body { background: #fff !important; color: #000 !important; }
    nav, .hero, .search-card, .info-card, .row.g-3, .section-title, .accordion, footer, .alert-rate-limit, .floating-cee-widget, .btn, .border-top {
        display: none !important;
    }
    .result-wrap, #resultSuccess, .result-card {
        display: block !important;
        box-shadow: none !important;
        border: 2px solid #0F294A !important;
    }
    .result-card::after {
        content: "Official Result Verification Summary — Krishna Education Foundation (krishnaeducationfoundation.edu.np) | MECEE-BL 2027";
        display: block;
        text-align: center;
        padding: 12px;
        font-size: 11px;
        color: #555;
        border-top: 1px solid #ddd;
        margin-top: 15px;
    }
}
</style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg" style="background:var(--navy)">
  <div class="container">
    <a class="navbar-brand text-white fw-bold d-flex align-items-center" href="index.php">
      <img src="<?= htmlspecialchars($siteLogo) ?>" alt="Logo" class="me-2 rounded bg-white p-1" style="height: 38px; width: auto;" onerror="this.style.display='none'">
      <i class="fa-solid fa-stethoscope me-2" style="color:var(--teal)"></i>
      <span>Krishna Education Foundation</span>
    </a>
    <button class="navbar-toggler border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon" style="filter:invert(1)"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto gap-1">
        <li class="nav-item"><a class="nav-link text-white-50" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link text-white fw-semibold" href="cee-result.php"><i class="fa-solid fa-file-medical me-1" style="color:var(--teal)"></i>CEE Result</a></li>
        <li class="nav-item"><a class="nav-link text-white-50" href="index.php#colleges">Colleges</a></li>
        <li class="nav-item"><a class="nav-link text-white-50" href="index.php#contact">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-6">
        <div class="hero-badge">
          <i class="fa-solid fa-circle-check" style="color:#4ade80"></i>
          Official CEE Result Portal
        </div>
        <h1>MECEE-BL 2027<br>Entrance Result</h1>
        <p class="lead">Check your Medical Entrance CEE results for MBBS, BDS, B.Sc Nursing and 14 health science programs across Nepal.</p>
        <div class="stats-bar mt-3">
          <?php
          $publishedCount = count(array_filter($sessionByProgram, fn($s) => $s['status'] === 'published'));
          $totalCands = array_sum(array_column($sessionByProgram, 'total_candidates'));
          ?>
          <div class="stat">
            <div class="stat-num"><?= count($programs) ?></div>
            <div class="stat-lbl">Programs</div>
          </div>
          <div class="stat">
            <div class="stat-num"><?= $publishedCount ?></div>
            <div class="stat-lbl">Results Live</div>
          </div>
          <?php if ($totalCands > 0): ?>
          <div class="stat">
            <div class="stat-num"><?= number_format($totalCands) ?>+</div>
            <div class="stat-lbl">Candidates</div>
          </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Search Card (floated right on desktop) -->
      <div class="col-lg-6">
        <div class="search-card">
          <div class="card-title d-flex align-items-center gap-2 mb-3">
            <div class="rounded-circle p-2 d-flex align-items-center justify-content-center" style="background:var(--teal-light); width:40px; height:40px;">
              <i class="fa-solid fa-square-poll-vertical fs-5" style="color:var(--teal)"></i>
            </div>
            <div>
              <div class="fw-bold fs-5" style="color:var(--navy); line-height: 1.2;">Check Your Result Instantly</div>
              <small class="text-muted fw-normal">Official MECEE-BL 2027 Merit Rank & Score</small>
            </div>
          </div>

          <form id="searchForm" novalidate>
            <div class="mb-3">
              <label class="form-label fw-semibold small text-muted">
                <i class="fa-solid fa-graduation-cap me-1" style="color:var(--teal)"></i> Select Program
              </label>
              <div class="input-group">
                <span class="input-group-text bg-light text-muted" style="border-radius:10px 0 0 10px; border-color:#d1dbe8;">
                  <i class="fa-solid fa-book-medical" style="color:var(--teal)"></i>
                </span>
                <select id="programSelect" class="form-select form-select-lg" style="border-radius:0 10px 10px 0; border-color:#d1dbe8;" required>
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
              <label class="form-label fw-semibold small text-muted">
                <i class="fa-solid fa-id-card me-1" style="color:var(--teal)"></i> Your Roll Number
              </label>
              <div class="input-group">
                <span class="input-group-text bg-light text-muted" style="border-radius:10px 0 0 10px; border-color:#d1dbe8;">
                  <i class="fa-solid fa-user-graduate" style="color:var(--teal)"></i>
                </span>
                <input type="text" id="rollInput" class="form-control form-control-lg"
                       style="border-radius:0 10px 10px 0; border-color:#d1dbe8;"
                       placeholder="e.g. 100001 or admit card roll" autocomplete="off"
                       maxlength="20" required>
              </div>
              <div class="form-text d-flex align-items-center gap-1 mt-1">
                <i class="fa-solid fa-circle-info text-muted"></i>
                <span>Enter exactly as printed on your admit card</span>
              </div>
            </div>

            <button type="submit" class="btn-search shadow-sm d-flex align-items-center justify-content-center gap-2" id="searchBtn">
              <i class="fa-solid fa-square-poll-vertical fs-5"></i>
              <span>Check Result Now</span>
            </button>
          </form>

          <!-- Loading -->
          <div class="text-center mt-3 spinner" id="searchSpinner">
            <div class="spinner-border text-teal" style="color:var(--teal)"></div>
            <div class="text-muted small mt-2">Searching records...</div>
          </div>

          <!-- Error rate limit -->
          <div class="alert-rate-limit mt-3 d-none" id="rateLimitMsg">
            <i class="fa-solid fa-clock me-1"></i>
            Too many searches. Please wait 60 seconds before trying again.
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="container py-4">

  <!-- RESULT DISPLAY AREA -->
  <div class="result-wrap mb-4" id="resultWrap">

    <!-- SUCCESS RESULT -->
    <div id="resultSuccess" class="d-none">
      <div class="result-card">
        <div class="result-header">
          <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div>
              <div class="text-white-50 small mb-1"><i class="fa-solid fa-file-medical me-1"></i>MECEE-BL 2027 Result</div>
              <h4 class="mb-0 fw-bold" id="res-program-name">—</h4>
              <div class="text-white-50 small" id="res-exam-year">—</div>
            </div>
            <span class="badge-status badge" id="res-status-badge">—</span>
          </div>
        </div>
        <div class="result-body">
          <div class="row g-3 mb-3">
            <div class="col-6 col-md-3">
              <div class="result-stat">
                <div class="label"><i class="fa-solid fa-id-card me-1 text-primary"></i>Roll No</div>
                <div class="value fs-5" id="res-roll-no">—</div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="result-stat score">
                <div class="label"><i class="fa-solid fa-award me-1 text-teal"></i>Score</div>
                <div class="value" id="res-score">—</div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="result-stat">
                <div class="label"><i class="fa-solid fa-trophy me-1 text-warning"></i>Rank</div>
                <div class="value" id="res-rank">—</div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="result-stat qualified">
                <div class="label"><i class="fa-solid fa-circle-check me-1 text-success"></i>Status</div>
                <div class="value fs-5" id="res-status-text">—</div>
              </div>
            </div>
          </div>

          <!-- Cutoff info -->
          <div class="d-flex flex-wrap gap-3 align-items-center border-top pt-3">
            <div class="text-muted small">
              <i class="fa-solid fa-chart-line me-1" style="color:var(--teal)"></i>
              Cut-off Score: <strong id="res-cutoff">—</strong>
            </div>
            <div class="text-muted small">
              <i class="fa-solid fa-users me-1" style="color:var(--teal)"></i>
              Total Candidates: <strong id="res-total-cands">—</strong>
            </div>
            <div id="res-pdf-wrap" class="d-none">
              <a id="res-pdf-link" href="#" class="btn btn-sm btn-outline-primary" target="_blank">
                <i class="fa-solid fa-file-pdf me-1"></i>Official PDF Result
              </a>
            </div>
            <button class="btn btn-sm text-white ms-auto" onclick="window.print()" style="background:var(--navy);">
              <i class="fa-solid fa-print me-1"></i>Print Result
            </button>
            <a href="contact.php" class="btn btn-sm btn-warning fw-semibold text-dark">
              <i class="fa-solid fa-user-doctor me-1"></i>Medical Counselling
            </a>
            <button class="btn btn-sm btn-outline-secondary" onclick="resetSearch()">
              <i class="fa-solid fa-rotate-left me-1"></i>Search Again
            </button>
          </div>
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
      <a href="index.php#contact" class="btn" style="background:var(--teal);color:#fff;border-radius:10px;padding:.6rem 2rem;font-weight:600">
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
    document.querySelector('.hero').scrollIntoView({behavior:'smooth', block:'nearest'});
    setTimeout(() => document.getElementById('rollInput').focus(), 600);
}

document.getElementById('searchForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const programId = document.getElementById('programSelect').value;
    const rollNo = document.getElementById('rollInput').value.trim();

    if (!programId) {
        document.getElementById('programSelect').classList.add('is-invalid');
        setTimeout(() => document.getElementById('programSelect').classList.remove('is-invalid'), 2000);
        return;
    }
    if (!rollNo) {
        document.getElementById('rollInput').classList.add('is-invalid');
        setTimeout(() => document.getElementById('rollInput').classList.remove('is-invalid'), 2000);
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
        fd.append('program_id', programId);
        fd.append('roll_no', rollNo);

        const resp = await fetch('api/cee-result-search.php', { method: 'POST', body: fd });
        const data = await resp.json();

        document.getElementById('searchSpinner').style.display = 'none';
        document.getElementById('searchBtn').disabled = false;

        if (data.rate_limited) {
            document.getElementById('rateLimitMsg').classList.remove('d-none');
            document.getElementById('resultWrap').style.display = 'none';
            return;
        }

        if (data.found) {
            lastResult = data;
            showResult(data);
        } else {
            showNotFound(data);
        }
    } catch(err) {
        document.getElementById('searchSpinner').style.display = 'none';
        document.getElementById('searchBtn').disabled = false;
        document.getElementById('resultNotFound').classList.remove('d-none');
        document.getElementById('notFoundMsg').textContent = 'An error occurred. Please try again.';
    }
});

function showResult(data) {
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
    statusEl.textContent = statusText;

    if (statusText === 'Qualified' || statusText.toLowerCase().includes('pass') || statusText.toLowerCase().includes('qualified')) {
        statusEl.style.color = '#059669';
        badgeEl.className = 'badge-status badge bg-success';
        badgeEl.innerHTML = '<i class="fa-solid fa-circle-check me-1"></i> Qualified';
    } else {
        statusEl.style.color = '#dc2626';
        badgeEl.className = 'badge-status badge bg-danger';
        badgeEl.innerHTML = '<i class="fa-solid fa-triangle-exclamation me-1"></i> ' + statusText;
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

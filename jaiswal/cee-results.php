<?php
require_once __DIR__ . '/../includes/db.php';
kefStartSecureSession();
if (file_exists(__DIR__ . '/../includes/cee-db-init.php')) {
    require_once __DIR__ . '/../includes/cee-db-init.php';
}

// Auth guard
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../jaiswal@krishna.php');
    exit;
}

$csrf = $_SESSION['csrf_token'] ?? bin2hex(random_bytes(32));
$_SESSION['csrf_token'] = $csrf;
$adminEmail = htmlspecialchars($_SESSION['admin_email'] ?? 'Admin', ENT_QUOTES, 'UTF-8');

$programs = [];
$sessions = [];
$sessionMap = [];
$dbMissingError = null;

if (isset($pdo) && $pdo) {
    try {
        $programs = $pdo->query("SELECT * FROM cee_programs ORDER BY display_order")->fetchAll();
        $sessions = $pdo->query("
            SELECT s.*, p.name AS program_name, p.code AS program_code
            FROM cee_result_sessions s
            JOIN cee_programs p ON p.id = s.program_id
            ORDER BY p.display_order, s.updated_at DESC
        ")->fetchAll();

        foreach ($sessions as $s) {
            if (!isset($sessionMap[$s['program_id']])) {
                $sessionMap[$s['program_id']] = $s;
            }
        }

        // Load student inquiries
        $inquiries = [];
        $totalInquiriesCount = 0;
        try {
            $inquiriesStmt = $pdo->query("SELECT * FROM cee_inquiries ORDER BY created_at DESC LIMIT 500");
            $inquiries = $inquiriesStmt->fetchAll();
            $totalInquiriesCount = (int)$pdo->query("SELECT COUNT(*) FROM cee_inquiries")->fetchColumn();
        } catch (Exception $e) {
            // Table might not exist yet
        }
    } catch (PDOException $e) {
        error_log('Admin CEE results load error: ' . $e->getMessage());
        $dbMissingError = 'Unable to load CEE results from database.';
    }
} else {
    $dbMissingError = "Database connection unavailable.";
}

// Fallback programs if table not yet seeded or DB error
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>CEE Result Manager — Admin | Krishna Education Foundation</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root{--navy:#0F294A;--teal:#0D9488;--teal-light:#e6f7f6}
body{background:#f0f4f8;font-family:'Segoe UI',sans-serif}
.sidebar{width:260px;min-height:100vh;background:var(--navy);position:fixed;top:0;left:0;z-index:1000;padding-top:1rem}
.sidebar .brand{padding:1rem 1.5rem;border-bottom:1px solid rgba(255,255,255,.1);margin-bottom:.5rem}
.sidebar .brand h5{color:#fff;font-weight:700;font-size:1rem;margin:0}
.sidebar .brand small{color:rgba(255,255,255,.6);font-size:.75rem}
.sidebar .nav-link{color:rgba(255,255,255,.75);padding:.6rem 1.5rem;border-radius:0;font-size:.88rem;transition:.2s}
.sidebar .nav-link:hover,.sidebar .nav-link.active{background:rgba(255,255,255,.1);color:#fff}
.sidebar .nav-link i{width:20px;margin-right:8px}
.main-content{margin-left:260px;padding:2rem}
.topbar{background:#fff;border-radius:12px;padding:1rem 1.5rem;margin-bottom:1.5rem;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 8px rgba(0,0,0,.06)}
.stat-card{background:#fff;border-radius:12px;padding:1.25rem 1.5rem;box-shadow:0 2px 8px rgba(0,0,0,.06);border-left:4px solid var(--teal)}
.upload-zone{border:2px dashed #c0cfe0;border-radius:12px;padding:2.5rem;text-align:center;cursor:pointer;transition:.2s;background:#f8fbff}
.upload-zone:hover,.upload-zone.dragover{border-color:var(--teal);background:var(--teal-light)}
.upload-zone i{font-size:2.5rem;color:var(--teal);margin-bottom:.5rem}
.preview-table-wrap{max-height:300px;overflow-y:auto;border:1px solid #e2e8f0;border-radius:8px}
.badge-published{background:linear-gradient(135deg,#059669,#0D9488);color:#fff}
.badge-coming{background:#f59e0b;color:#fff}
.badge-draft{background:#94a3b8;color:#fff}
.btn-teal{background:var(--teal);color:#fff;border:none}
.btn-teal:hover{background:#0a7a71;color:#fff}
.btn-navy{background:var(--navy);color:#fff;border:none}
.btn-navy:hover{background:#0a1e35;color:#fff}
.program-row td{vertical-align:middle}
.section-card{background:#fff;border-radius:14px;box-shadow:0 2px 10px rgba(0,0,0,.06);padding:1.5rem;margin-bottom:1.5rem}
.section-title{font-size:1.1rem;font-weight:700;color:var(--navy);border-bottom:2px solid var(--teal);padding-bottom:.5rem;margin-bottom:1.25rem}
#progressBar{transition:width .3s ease}
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <div class="brand">
    <h5><i class="fa-solid fa-stethoscope me-2" style="color:var(--teal)"></i>KEF Admin</h5>
    <small><?= htmlspecialchars((string)$adminEmail, ENT_QUOTES, 'UTF-8') ?></small>
  </div>
  <nav class="nav flex-column mt-2">
    <a class="nav-link" href="dashboard.php"><i class="fa-solid fa-gauge"></i>Dashboard</a>
    <a class="nav-link active" href="cee-results.php"><i class="fa-solid fa-file-medical"></i>CEE Results</a>
    <a class="nav-link" href="dashboard.php#institutions"><i class="fa-solid fa-university"></i>Institutions</a>
    <a class="nav-link" href="dashboard.php#inquiries"><i class="fa-solid fa-inbox"></i>Inquiries</a>
    <a class="nav-link" href="../cee-result.php" target="_blank"><i class="fa-solid fa-eye"></i>View Public Portal</a>
    <div class="mt-auto px-3 pb-3" style="position:absolute;bottom:0;width:100%">
      <a class="nav-link text-danger" href="../jaiswal@krishna.php?logout=1"><i class="fa-solid fa-right-from-bracket"></i>Logout</a>
    </div>
  </nav>
</div>

<!-- Main Content -->
<div class="main-content">

  <!-- Topbar -->
  <div class="topbar">
    <div>
      <h4 class="mb-0 fw-bold" style="color:var(--navy)"><i class="fa-solid fa-file-medical me-2" style="color:var(--teal)"></i>MECEE-BL Result Manager</h4>
      <small class="text-muted">Upload &amp; manage CEE entrance results for all 14 medical programs</small>
    </div>
    <div class="d-flex gap-2">
      <a href="../cee-result.php" class="btn btn-sm btn-teal" target="_blank"><i class="fa-solid fa-eye me-1"></i>Public Portal</a>
      <a href="dashboard.php" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-arrow-left me-1"></i>Dashboard</a>
    </div>
  </div>

  <!-- Alert placeholder -->
  <div id="alertBox" class="d-none mb-3"></div>

  <?php if ($dbMissingError): ?>
  <div class="alert alert-warning border-0 shadow-sm d-flex align-items-center mb-4 p-3 rounded-3" role="alert">
    <i class="fa-solid fa-triangle-exclamation fa-2x me-3 text-warning"></i>
    <div class="flex-grow-1">
      <div class="fw-bold">Database Tables Setup Required</div>
      <div class="small text-muted">The CEE database tables need to be created in your database. Please execute the CEE SQL script in phpMyAdmin. (Error: <?= htmlspecialchars($dbMissingError) ?>)</div>
    </div>
  </div>
  <?php endif; ?>

  <!-- Stats Row -->
  <div class="row g-3 mb-3">
    <?php
    $totalPublished = count(array_filter($sessionMap, fn($s) => $s['status'] === 'published'));
    $totalCandidates = array_sum(array_column($sessionMap, 'total_candidates'));
    ?>
    <div class="col-md-3">
      <div class="stat-card">
        <div class="text-muted small">Total Programs</div>
        <div class="fs-4 fw-bold" style="color:var(--navy)"><?= count($programs) ?></div>
        <small class="text-muted">MECEE-BL Programs</small>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card">
        <div class="text-muted small">Published Results</div>
        <div class="fs-4 fw-bold" style="color:var(--teal)"><?= $totalPublished ?></div>
        <small class="text-muted">of <?= count($programs) ?> programs</small>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card">
        <div class="text-muted small">Total Candidates</div>
        <div class="fs-4 fw-bold" style="color:var(--navy)"><?= number_format($totalCandidates) ?></div>
        <small class="text-muted">Records uploaded</small>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card" style="border-left-color: #f59e0b;">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="text-muted small">Student Inquiries (Leads)</div>
            <div class="fs-4 fw-bold" style="color:#d97706"><?= number_format($totalInquiriesCount ?? 0) ?></div>
            <small class="text-muted">Checked results</small>
          </div>
          <a href="#inquiriesSection" class="btn btn-sm btn-outline-warning rounded-pill px-2 py-1"><i class="fa-solid fa-arrow-down"></i></a>
        </div>
      </div>
    </div>
  </div>

  <!-- Program Status Table -->
  <div class="section-card">
    <div class="section-title"><i class="fa-solid fa-list-check me-2" style="color:var(--teal)"></i>All Programs Status</div>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>#</th><th>Program</th><th>Exam Year</th><th>Cut-off</th><th>Candidates</th><th>Status</th><th>Last Updated</th><th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($programs as $prog): ?>
          <?php $sess = $sessionMap[$prog['id']] ?? null; ?>
          <tr class="program-row">
            <td class="text-muted small"><?= $prog['display_order'] ?></td>
            <td>
              <span class="fw-semibold" style="color:var(--navy)"><?= htmlspecialchars($prog['name']) ?></span>
              <br><small class="text-muted"><?= htmlspecialchars($prog['full_name'] ?? '') ?></small>
            </td>
            <td><?= $sess ? htmlspecialchars($sess['exam_year']) : '<span class="text-muted">—</span>' ?></td>
            <td><?= $sess && $sess['cutoff_score'] ? htmlspecialchars((string)$sess['cutoff_score'], ENT_QUOTES, 'UTF-8') : '<span class="text-muted">—</span>' ?></td>
            <td><?= $sess ? number_format($sess['total_candidates']) : '—' ?></td>
            <td>
              <?php if (!$sess): ?>
                <span class="badge badge-draft px-2 py-1">Not Uploaded</span>
              <?php elseif ($sess['status'] === 'published'): ?>
                <span class="badge badge-published px-2 py-1"><i class="fa-solid fa-circle-check me-1"></i>Published</span>
              <?php elseif ($sess['status'] === 'coming_soon'): ?>
                <span class="badge badge-coming px-2 py-1"><i class="fa-solid fa-clock me-1"></i>Coming Soon</span>
              <?php else: ?>
                <span class="badge badge-draft px-2 py-1">Draft</span>
              <?php endif; ?>
            </td>
            <td><small class="text-muted"><?= $sess ? date('d M Y, H:i', strtotime($sess['updated_at'])) : '—' ?></small></td>
            <td>
              <button class="btn btn-sm btn-teal" onclick="openUploadModal(<?= $prog['id'] ?>, '<?= htmlspecialchars($prog['name'],ENT_QUOTES) ?>')">
                <i class="fa-solid fa-upload me-1"></i><?= $sess ? 'Re-upload' : 'Upload' ?>
              </button>
              <?php if ($sess): ?>
                <button class="btn btn-sm btn-outline-danger ms-1" onclick="deleteSession(<?= $sess['id'] ?>, '<?= htmlspecialchars($prog['name'],ENT_QUOTES) ?>')">
                  <i class="fa-solid fa-trash"></i>
                </button>
                <?php if ($sess['status'] !== 'published'): ?>
                <button class="btn btn-sm btn-outline-success ms-1" onclick="toggleStatus(<?= $sess['id'] ?>, 'published')">
                  <i class="fa-solid fa-circle-check"></i> Publish
                </button>
                <?php else: ?>
                <button class="btn btn-sm btn-outline-secondary ms-1" onclick="toggleStatus(<?= $sess['id'] ?>, 'coming_soon')">
                  <i class="fa-solid fa-eye-slash"></i> Unpublish
                </button>
                <?php endif; ?>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- INQUIRIES SECTION -->
  <div class="section-card mt-4" id="inquiriesSection">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
      <div>
        <h5 class="fw-bold mb-0" style="color:var(--navy)">
          <i class="fa-solid fa-users-viewfinder me-2" style="color:var(--teal)"></i>Student Result Inquiries (Leads &amp; Follow-up)
        </h5>
        <small class="text-muted">Real-time log of candidates checking their CEE results with verified Name &amp; Mobile numbers</small>
      </div>
      <div class="d-flex gap-2">
        <a href="export_pdf.php?type=cee_inquiries" id="btnExportInqPdf" target="_blank" class="btn btn-sm btn-outline-danger">
          <i class="fa-solid fa-file-pdf me-1"></i>Export Inquiries to PDF
        </a>
        <a href="export_csv.php?type=cee_inquiries" id="btnExportInqCsv" target="_blank" class="btn btn-sm btn-outline-success">
          <i class="fa-solid fa-file-csv me-1"></i>Export to CSV
        </a>
      </div>
    </div>

    <!-- Filters Row -->
    <div class="row g-2 mb-3">
      <div class="col-md-5">
        <div class="input-group input-group-sm">
          <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
          <input type="text" id="inquirySearch" class="form-control" placeholder="Search by Student Name, Mobile Number, or Roll Number...">
        </div>
      </div>
      <div class="col-md-3">
        <select id="inquiryProgramFilter" class="form-select form-select-sm">
          <option value="">All Programs (<?= count($programs) ?>)</option>
          <?php foreach ($programs as $prog): ?>
            <option value="<?= htmlspecialchars($prog['name']) ?>"><?= htmlspecialchars($prog['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <select id="inquiryStatusFilter" class="form-select form-select-sm">
          <option value="">All Statuses</option>
          <option value="Qualified">Qualified</option>
          <option value="Not Qualified">Not Qualified</option>
          <option value="Not Found">Not Found</option>
        </select>
      </div>
      <div class="col-md-2 text-end">
        <span class="badge bg-light text-dark border p-2 w-100 text-center">
          Matching Leads: <strong id="leadCount" style="color:var(--teal);"><?= count($inquiries) ?></strong>
        </span>
      </div>
    </div>

    <!-- Inquiries Table -->
    <div class="table-responsive" style="max-height: 480px; overflow-y: auto;">
      <table class="table table-hover align-middle mb-0" id="inquiriesTable">
        <thead class="table-light sticky-top">
          <tr>
            <th style="width: 50px;">#</th>
            <th>Candidate Name</th>
            <th>Mobile / WhatsApp</th>
            <th>Faculty / Program</th>
            <th>Roll Number</th>
            <th>Score</th>
            <th>Rank</th>
            <th>Status</th>
            <th>Checked At</th>
            <th class="text-end">Connect</th>
          </tr>
        </thead>
        <tbody id="inquiriesBody">
          <?php if (empty($inquiries)): ?>
            <tr id="noInquiriesRow"><td colspan="10" class="text-center text-muted py-4"><i class="fa-regular fa-folder-open fs-2 mb-2 d-block"></i>No student result inquiries recorded yet.</td></tr>
          <?php else: ?>
            <?php foreach ($inquiries as $idx => $inq): ?>
              <?php 
                $cleanPhone = preg_replace('/[^0-9]/', '', $inq['phone_number']);
                if (strlen($cleanPhone) === 10) $cleanPhone = '977' . $cleanPhone;
                $waMsg = rawurlencode("Hello " . $inq['student_name'] . ", greetings from Krishna Education Foundation! We noticed you checked your " . $inq['program_name'] . " MECEE-BL entrance result (Roll: " . $inq['roll_no'] . "). We are offering free admission & scholarship counseling for top medical/dental colleges in Nepal and abroad. Would you like to connect?");
              ?>
              <tr class="inquiry-row"
                  data-name="<?= htmlspecialchars(strtolower($inq['student_name'])) ?>"
                  data-phone="<?= htmlspecialchars(strtolower($inq['phone_number'])) ?>"
                  data-roll="<?= htmlspecialchars(strtolower($inq['roll_no'])) ?>"
                  data-prog="<?= htmlspecialchars($inq['program_name']) ?>"
                  data-status="<?= htmlspecialchars($inq['result_status'] ?? '') ?>">
                <td class="text-muted small"><?= $idx + 1 ?></td>
                <td>
                  <strong style="color:var(--navy)"><?= htmlspecialchars($inq['student_name']) ?></strong>
                </td>
                <td>
                  <a href="tel:<?= htmlspecialchars($inq['phone_number']) ?>" class="text-decoration-none fw-semibold">
                    <i class="fa-solid fa-phone me-1 small text-muted"></i><?= htmlspecialchars($inq['phone_number']) ?>
                  </a>
                </td>
                <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($inq['program_name']) ?></span></td>
                <td><span class="font-monospace fw-bold text-primary"><?= htmlspecialchars($inq['roll_no']) ?></span></td>
                <td>
                  <?= $inq['score'] !== null ? '<span class="fw-bold" style="color:var(--teal)">' . number_format((float)$inq['score'], 2) . '</span>' : '<span class="text-muted">—</span>' ?>
                </td>
                <td>
                  <?= $inq['rank'] ? '<span class="fw-bold text-warning">#' . number_format((int)$inq['rank']) . '</span>' : '<span class="text-muted">—</span>' ?>
                </td>
                <td>
                  <?php if ($inq['result_status'] === 'Qualified'): ?>
                    <span class="badge bg-success"><i class="fa-solid fa-circle-check me-1"></i>Qualified</span>
                  <?php elseif ($inq['result_status'] === 'Not Qualified'): ?>
                    <span class="badge bg-danger"><i class="fa-solid fa-circle-xmark me-1"></i>Not Qualified</span>
                  <?php else: ?>
                    <span class="badge bg-secondary"><?= htmlspecialchars($inq['result_status'] ?: 'Checked') ?></span>
                  <?php endif; ?>
                </td>
                <td><small class="text-muted"><?= date('d M Y, h:i A', strtotime($inq['created_at'])) ?></small></td>
                <td class="text-end">
                  <a href="https://wa.me/<?= $cleanPhone ?>?text=<?= $waMsg ?>" target="_blank" class="btn btn-sm btn-success px-2 py-1 rounded-pill" title="Chat on WhatsApp">
                    <i class="fa-brands fa-whatsapp me-1"></i>WhatsApp
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div><!-- /main-content -->

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header" style="background:var(--navy);color:#fff">
        <h5 class="modal-title" id="uploadModalLabel"><i class="fa-solid fa-upload me-2"></i>Upload CEE Result — <span id="modalProgramName"></span></h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">

        <!-- Step indicator -->
        <div class="d-flex gap-3 mb-4">
          <div id="step1Ind" class="fw-semibold" style="color:var(--teal)"><span class="badge bg-teal me-1" style="background:var(--teal)">1</span>Upload File</div>
          <div class="text-muted">→</div>
          <div id="step2Ind" class="text-muted"><span class="badge bg-secondary me-1">2</span>Preview &amp; Confirm</div>
        </div>

        <!-- STEP 1: Upload form -->
        <div id="step1">
          <form id="uploadForm" novalidate>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
            <input type="hidden" name="program_id" id="modalProgramId">

            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold">Exam Year / Batch <span class="text-danger">*</span></label>
                <input type="text" name="exam_year" id="examYear" class="form-control" placeholder="e.g. MECEE-BL 2027 (2083)" required>
              </div>
              <div class="col-md-3">
                <label class="form-label fw-semibold">Cut-off Score</label>
                <input type="number" name="cutoff" id="cutoffScore" class="form-control" placeholder="e.g. 56.25" step="0.01" min="0" max="200">
              </div>
              <div class="col-md-3">
                <label class="form-label fw-semibold">Publication Status</label>
                <select name="status" id="resultStatus" class="form-select">
                  <option value="published">&#x2705; Published</option>
                  <option value="coming_soon">&#x1F550; Coming Soon</option>
                  <option value="draft">&#x1F4DD; Draft</option>
                </select>
              </div>
            </div>

            <!-- File Upload Zone -->
            <div class="mb-3">
              <label class="form-label fw-semibold">Result File (CSV/Excel or Official PDF) <span class="text-danger">*</span></label>
              <div class="upload-zone" id="uploadZone">
                <i class="fa-solid fa-cloud-arrow-up d-block"></i>
                <div class="fw-semibold mt-2">Drag &amp; Drop your file here</div>
                <div class="text-muted small mt-1">Supports: <strong>CSV, XLSX, XLS</strong> (auto-parsed) or <strong>PDF</strong> (stored as download)</div>
                <div class="text-muted small">Required columns for CSV/Excel: <code>Roll_No, Score, Rank, Status</code></div>
                <input type="file" id="resultFile" accept=".csv,.xlsx,.xls,.pdf" class="d-none">
                <button type="button" class="btn btn-sm btn-teal mt-3" onclick="document.getElementById('resultFile').click()">
                  <i class="fa-solid fa-folder-open me-1"></i>Browse File
                </button>
              </div>
              <div id="fileInfo" class="mt-2 d-none">
                <div class="alert alert-info d-flex align-items-center gap-2 mb-0 py-2">
                  <i class="fa-solid fa-file-circle-check text-success fs-5"></i>
                  <div>
                    <strong id="fileName"></strong>
                    <span class="text-muted ms-2 small" id="fileSize"></span>
                    <span class="ms-2 badge bg-secondary" id="fileType"></span>
                  </div>
                  <button type="button" class="btn btn-sm btn-outline-danger ms-auto" onclick="clearFile()"><i class="fa-solid fa-xmark"></i></button>
                </div>
              </div>
            </div>

            <!-- PDF-only note -->
            <div id="pdfNote" class="alert alert-warning d-none">
              <i class="fa-solid fa-triangle-exclamation me-2"></i>
              <strong>PDF file detected.</strong> The PDF will be stored as a downloadable attachment. For student lookup, please also upload the data as CSV/Excel. If you proceed with PDF only, students won't be able to search by roll number.
            </div>

            <button type="button" class="btn btn-teal px-4" id="parseBtn" disabled onclick="parseFile()">
              <i class="fa-solid fa-wand-magic-sparkles me-2"></i>Parse &amp; Preview
            </button>
          </form>
        </div>

        <!-- STEP 2: Preview -->
        <div id="step2" class="d-none">
          <div class="alert alert-success d-flex align-items-center gap-3">
            <i class="fa-solid fa-circle-check fs-4"></i>
            <div>
              <strong>File parsed successfully!</strong><br>
              <span id="parseStats"></span>
            </div>
          </div>

          <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <strong>Preview (first 10 rows)</strong>
              <small class="text-muted">Total: <span id="totalRows" class="fw-bold" style="color:var(--teal)"></span> candidates</small>
            </div>
            <div class="preview-table-wrap">
              <table class="table table-sm table-hover mb-0" id="previewTable">
                <thead class="table-light sticky-top">
                  <tr><th>#</th><th>Roll No</th><th>Score</th><th>Rank</th><th>Status</th></tr>
                </thead>
                <tbody id="previewBody"></tbody>
              </table>
            </div>
          </div>

          <!-- Upload progress -->
          <div id="progressWrap" class="d-none mb-3">
            <div class="d-flex justify-content-between mb-1">
              <small>Uploading to database...</small>
              <small id="progressPct">0%</small>
            </div>
            <div class="progress" style="height:8px">
              <div class="progress-bar" id="progressBar" style="width:0%;background:var(--teal)"></div>
            </div>
          </div>

          <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-secondary" onclick="goBack()"><i class="fa-solid fa-arrow-left me-1"></i>Back</button>
            <button type="button" class="btn btn-teal px-4" id="confirmBtn" onclick="confirmUpload()">
              <i class="fa-solid fa-circle-check me-2"></i>Confirm &amp; Publish Result
            </button>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- Delete Confirm Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="modal-header border-0"><h6 class="modal-title text-danger"><i class="fa-solid fa-trash me-2"></i>Delete Result</h6></div>
      <div class="modal-body">
        <p>Delete all result data for <strong id="deleteProgName"></strong>? This cannot be undone.</p>
      </div>
      <div class="modal-footer border-0">
        <button class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-sm btn-danger" id="confirmDeleteBtn">Delete</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- SheetJS for Excel parsing -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<!-- PapaParse for CSV -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/PapaParse/5.4.1/papaparse.min.js"></script>

<script>
let parsedRows = [];
let currentProgramId = null;
let currentPdfFile = null;
let deleteSessionId = null;

const uploadModal = new bootstrap.Modal(document.getElementById('uploadModal'));
const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));

function openUploadModal(programId, programName) {
    currentProgramId = programId;
    document.getElementById('modalProgramName').textContent = programName;
    document.getElementById('modalProgramId').value = programId;
    clearFile();
    document.getElementById('step1').classList.remove('d-none');
    document.getElementById('step2').classList.add('d-none');
    document.getElementById('step1Ind').style.color = 'var(--teal)';
    document.getElementById('step2Ind').className = 'text-muted';
    uploadModal.show();
}

function goBack() {
    document.getElementById('step1').classList.remove('d-none');
    document.getElementById('step2').classList.add('d-none');
}

// Drag & Drop
const zone = document.getElementById('uploadZone');
zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('dragover'); });
zone.addEventListener('dragleave', () => zone.classList.remove('dragover'));
zone.addEventListener('drop', e => {
    e.preventDefault();
    zone.classList.remove('dragover');
    const f = e.dataTransfer.files[0];
    if (f) handleFileSelect(f);
});
document.getElementById('resultFile').addEventListener('change', e => {
    if (e.target.files[0]) handleFileSelect(e.target.files[0]);
});

function handleFileSelect(file) {
    const ext = file.name.split('.').pop().toLowerCase();
    document.getElementById('fileName').textContent = file.name;
    document.getElementById('fileSize').textContent = formatBytes(file.size);
    document.getElementById('fileType').textContent = ext.toUpperCase();
    document.getElementById('fileInfo').classList.remove('d-none');
    document.getElementById('parseBtn').disabled = false;
    currentPdfFile = null;
    document.getElementById('pdfNote').classList.add('d-none');

    if (ext === 'pdf') {
        currentPdfFile = file;
        document.getElementById('parseBtn').textContent = '📎 Attach PDF & Continue';
        document.getElementById('pdfNote').classList.remove('d-none');
    } else {
        document.getElementById('parseBtn').innerHTML = '<i class="fa-solid fa-wand-magic-sparkles me-2"></i>Parse & Preview';
    }
    window._selectedFile = file;
}

function clearFile() {
    document.getElementById('resultFile').value = '';
    document.getElementById('fileInfo').classList.add('d-none');
    document.getElementById('parseBtn').disabled = true;
    document.getElementById('pdfNote').classList.add('d-none');
    parsedRows = [];
    currentPdfFile = null;
    window._selectedFile = null;
}

function formatBytes(bytes) {
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1024*1024) return (bytes/1024).toFixed(1) + ' KB';
    return (bytes/1024/1024).toFixed(2) + ' MB';
}

async function parseFile() {
    const file = window._selectedFile;
    if (!file) return;
    const ext = file.name.split('.').pop().toLowerCase();

    if (ext === 'pdf') {
        parsedRows = [];
        document.getElementById('parseStats').textContent = 'Official MEC PDF selected. Merit list data (Roll No, Score, Rank) will be automatically extracted on save.';
        document.getElementById('totalRows').textContent = 'Auto-extract from PDF';
        document.getElementById('previewBody').innerHTML = '<tr><td colspan="5" class="text-center text-success py-3"><i class="fa-solid fa-file-pdf fa-2x mb-2 text-danger"></i><br><strong>Official MEC PDF Attached</strong><br><span class="text-muted small">Server-side engine will automatically parse and index all candidate merit rows upon clicking "Confirm & Publish".</span></td></tr>';
        showStep2();
        return;
    }

    if (ext === 'csv') {
        Papa.parse(file, {
            header: true,
            skipEmptyLines: true,
            complete: function(result) { processRows(result.data, file.name); },
            error: function(err) { showAlert('danger', 'CSV parse error: ' + err.message); }
        });
    } else if (ext === 'xlsx' || ext === 'xls') {
        const data = await file.arrayBuffer();
        const wb = XLSX.read(data, {type:'array'});
        const ws = wb.Sheets[wb.SheetNames[0]];
        const json = XLSX.utils.sheet_to_json(ws, {defval:''});
        processRows(json, file.name);
    }
}

function processRows(rawRows, filename) {
    parsedRows = [];
    const errors = [];
    const rollSet = new Set();

    rawRows.forEach((row, i) => {
        const keys = Object.keys(row);
        const getVal = (names) => {
            for (const n of names) {
                for (const k of keys) {
                    if (k.trim().toLowerCase() === n.toLowerCase()) return String(row[k]).trim();
                }
            }
            return '';
        };

        const rollNo = getVal(['Roll_No','Roll No','RollNo','roll_no','ROLL_NO','Roll Number']);
        const score  = getVal(['Score','score','SCORE','Total Score','Marks']);
        const rank   = getVal(['Rank','rank','RANK','Merit Rank']);
        const status = getVal(['Status','status','STATUS','Result Status']) || 'Qualified';

        if (!rollNo) { errors.push(`Row ${i+2}: Missing Roll No`); return; }
        if (rollSet.has(rollNo)) { errors.push(`Row ${i+2}: Duplicate Roll No ${rollNo}`); return; }
        rollSet.add(rollNo);

        parsedRows.push({
            roll_no: rollNo,
            score: parseFloat(score) || null,
            rank: parseInt(rank) || null,
            result_status: status || 'Qualified'
        });
    });

    if (parsedRows.length === 0) {
        showAlert('danger', 'No valid rows parsed. Check column headers: Roll_No, Score, Rank, Status');
        return;
    }

    const errMsg = errors.length > 0 ? ` (${errors.length} rows skipped)` : '';
    document.getElementById('parseStats').textContent = `${parsedRows.length} valid candidates parsed from "${filename}"${errMsg}`;
    document.getElementById('totalRows').textContent = parsedRows.length.toLocaleString();

    const tbody = document.getElementById('previewBody');
    tbody.innerHTML = '';
    parsedRows.slice(0, 10).forEach((r, i) => {
        const statusClass = r.result_status === 'Qualified' ? 'text-success' : 'text-danger';
        tbody.innerHTML += `<tr>
            <td>${i+1}</td>
            <td><strong>${r.roll_no}</strong></td>
            <td>${r.score !== null ? r.score : '—'}</td>
            <td>${r.rank !== null ? r.rank : '—'}</td>
            <td class="${statusClass}">${r.result_status}</td>
        </tr>`;
    });
    if (parsedRows.length > 10) {
        tbody.innerHTML += `<tr><td colspan="5" class="text-center text-muted small py-2">... and ${parsedRows.length - 10} more rows</td></tr>`;
    }
    showStep2();
}

function showStep2() {
    document.getElementById('step1').classList.add('d-none');
    document.getElementById('step2').classList.remove('d-none');
    document.getElementById('step1Ind').style.color = '#94a3b8';
    document.getElementById('step2Ind').style.color = 'var(--teal)';
    document.getElementById('step2Ind').className = 'fw-semibold';
}

async function confirmUpload() {
    const btn = document.getElementById('confirmBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i>Uploading...';

    const programId = document.getElementById('modalProgramId').value;
    const examYear = document.getElementById('examYear').value.trim();
    const cutoff = document.getElementById('cutoffScore').value;
    const status = document.getElementById('resultStatus').value;
    const csrf = document.querySelector('[name=csrf_token]').value;

    if (!examYear) {
        showAlert('warning', 'Please fill in the Exam Year field.');
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-circle-check me-2"></i>Confirm & Publish Result';
        goBack();
        return;
    }

    document.getElementById('progressWrap').classList.remove('d-none');

    const fd = new FormData();
    fd.append('csrf_token', csrf);
    fd.append('program_id', programId);
    fd.append('exam_year', examYear);
    fd.append('cutoff', cutoff);
    fd.append('status', status);
    fd.append('rows_json', JSON.stringify(parsedRows));

    if (window._selectedFile && window._selectedFile.name.toLowerCase().endsWith('.pdf')) {
        fd.append('official_pdf', window._selectedFile);
    }

    let pct = 0;
    const progressInterval = setInterval(() => {
        pct = Math.min(pct + 5, 85);
        document.getElementById('progressBar').style.width = pct + '%';
        document.getElementById('progressPct').textContent = pct + '%';
    }, 150);

    try {
        const resp = await fetch('../jaiswal/cee-upload-handler.php', {
            method: 'POST',
            body: fd
        });
        const json = await resp.json();

        clearInterval(progressInterval);
        document.getElementById('progressBar').style.width = '100%';
        document.getElementById('progressPct').textContent = '100%';

        if (json.success) {
            uploadModal.hide();
            showAlert('success', `✅ Result published! ${json.total_rows} candidates saved for ${json.program_name}.`);
            setTimeout(() => location.reload(), 1500);
        } else {
            showAlert('danger', '❌ Upload failed: ' + (json.error || 'Unknown error'));
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-circle-check me-2"></i>Confirm & Publish Result';
        }
    } catch(e) {
        clearInterval(progressInterval);
        showAlert('danger', 'Network error: ' + e.message);
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-circle-check me-2"></i>Confirm & Publish Result';
    }
}

function deleteSession(sessionId, progName) {
    deleteSessionId = sessionId;
    document.getElementById('deleteProgName').textContent = progName;
    deleteModal.show();
}

document.getElementById('confirmDeleteBtn').addEventListener('click', async () => {
    if (!deleteSessionId) return;
    const csrf = '<?= htmlspecialchars($csrf) ?>';
    try {
        const resp = await fetch('../jaiswal/cee-upload-handler.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `action=delete&session_id=${deleteSessionId}&csrf_token=${encodeURIComponent(csrf)}`
        });
        const json = await resp.json();
        deleteModal.hide();
        if (json.success) {
            showAlert('success', '✅ Result data deleted successfully.');
            setTimeout(() => location.reload(), 1200);
        } else {
            showAlert('danger', 'Delete failed: ' + (json.error || 'Unknown error'));
        }
    } catch(e) {
        showAlert('danger', 'Error: ' + e.message);
    }
});

async function toggleStatus(sessionId, newStatus) {
    const csrf = '<?= htmlspecialchars($csrf) ?>';
    try {
        const resp = await fetch('../jaiswal/cee-upload-handler.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `action=toggle_status&session_id=${sessionId}&status=${newStatus}&csrf_token=${encodeURIComponent(csrf)}`
        });
        const json = await resp.json();
        if (json.success) {
            showAlert('success', `Status updated to "${newStatus}".`);
            setTimeout(() => location.reload(), 1000);
        } else {
            showAlert('danger', 'Failed: ' + (json.error || 'Unknown'));
        }
    } catch(e) {
        showAlert('danger', e.message);
    }
}

function showAlert(type, msg) {
    const box = document.getElementById('alertBox');
    const icons = {success:'circle-check', danger:'circle-xmark', warning:'triangle-exclamation', info:'circle-info'};
    const iconName = icons[type] || 'info';
    const safeType = Object.prototype.hasOwnProperty.call(icons, type) ? type : 'info';
    box.className = `alert alert-${safeType} d-flex align-items-center gap-2`;
    box.innerHTML = '';
    const icon = document.createElement('i');
    icon.className = `fa-solid fa-${iconName}`;
    const textWrap = document.createElement('div');
    textWrap.textContent = String(msg ?? '');
    box.append(icon, textWrap);
    box.scrollIntoView({behavior:'smooth', block:'nearest'});
    setTimeout(() => box.classList.add('d-none'), 6000);
}

// Inquiries live filtering & export URL synchronization
function filterInquiries() {
    const q = (document.getElementById('inquirySearch')?.value || '').toLowerCase().trim();
    const prog = document.getElementById('inquiryProgramFilter')?.value || '';
    const status = document.getElementById('inquiryStatusFilter')?.value || '';

    let visibleCount = 0;
    document.querySelectorAll('.inquiry-row').forEach(row => {
        const name = row.getAttribute('data-name') || '';
        const phone = row.getAttribute('data-phone') || '';
        const roll = row.getAttribute('data-roll') || '';
        const rowProg = row.getAttribute('data-prog') || '';
        const rowStatus = row.getAttribute('data-status') || '';

        const matchQ = !q || name.includes(q) || phone.includes(q) || roll.includes(q);
        const matchProg = !prog || rowProg === prog;
        const matchStatus = !status || rowStatus.toLowerCase() === status.toLowerCase();

        if (matchQ && matchProg && matchStatus) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });

    const leadEl = document.getElementById('leadCount');
    if (leadEl) leadEl.textContent = visibleCount;

    // Update export links with active filter params
    const pdfBtn = document.getElementById('btnExportInqPdf');
    const csvBtn = document.getElementById('btnExportInqCsv');
    const qs = `?type=cee_inquiries&search=${encodeURIComponent(q)}&status=${encodeURIComponent(status)}`;
    if (pdfBtn) pdfBtn.href = 'export_pdf.php' + qs;
    if (csvBtn) csvBtn.href = 'export_csv.php' + qs;
}

document.getElementById('inquirySearch')?.addEventListener('input', filterInquiries);
document.getElementById('inquiryProgramFilter')?.addEventListener('change', filterInquiries);
document.getElementById('inquiryStatusFilter')?.addEventListener('change', filterInquiries);
</script>
</body>
</html>

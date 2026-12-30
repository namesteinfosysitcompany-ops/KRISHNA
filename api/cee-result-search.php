<?php
// CEE Result Search API — fast roll number lookup
require_once __DIR__ . '/../includes/db.php';
kefStartSecureSession();

header('Content-Type: application/json; charset=utf-8');
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin !== '') {
    $originHost = strtolower((string)parse_url($origin, PHP_URL_HOST));
    $curHost = strtolower(preg_replace('/:\d+$/', '', (string)($_SERVER['HTTP_HOST'] ?? '')));
    if ($originHost !== '' && ($originHost === $curHost || $originHost === 'krishnaeducationfoundation.edu.np')) {
        header('Access-Control-Allow-Origin: ' . $origin);
        header('Vary: Origin');
    }
}
if (file_exists(__DIR__ . '/../includes/cee-db-init.php')) {
    require_once __DIR__ . '/../includes/cee-db-init.php';
}

$programId   = (int)($_POST['program_id'] ?? $_GET['program_id'] ?? 0);
$rollNo      = strtoupper(trim($_POST['roll_no'] ?? $_GET['roll_no'] ?? ''));
$studentName = trim($_POST['student_name'] ?? $_GET['student_name'] ?? '');
if (empty($studentName)) {
    $studentName = 'Candidate';
}
$phoneNumber = trim($_POST['phone_number'] ?? $_GET['phone_number'] ?? '');

if (empty($phoneNumber) || strlen(preg_replace('/[^0-9]/', '', $phoneNumber)) < 7) {
    echo json_encode(['found' => false, 'error' => 'Please enter a valid Mobile Number (10 digits).']);
    exit;
}

if (!$programId || !$rollNo) {
    echo json_encode(['found' => false, 'error' => 'Please select your program and enter your Roll Number.']);
    exit;
}

// Helper to record inquiry
function saveInquiry($pdo, $name, $phone, $pid, $pname, $roll, $sc, $rk, $status) {
    if (!isset($pdo) || !$pdo) return;
    try {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $ua = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255);
        $stmt = $pdo->prepare("
            INSERT INTO `cee_inquiries` 
            (`student_name`, `phone_number`, `program_id`, `program_name`, `roll_no`, `score`, `rank`, `result_status`, `ip_address`, `user_agent`)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $name, $phone, $pid, $pname, $roll,
            $sc, $rk, $status, $ip, $ua
        ]);
    } catch (\Throwable $e) {
        error_log("CEE Inquiry save error: " . $e->getMessage());
    }
}

// Rate limiting: max 60 searches per minute per IP
$ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
try {
    $rateLimitFile = sys_get_temp_dir() . '/cee_rl_' . md5($ip) . '.json';
    $rl = [];
    if (file_exists($rateLimitFile)) {
        $rl = json_decode(@file_get_contents($rateLimitFile), true) ?: [];
    }
    $rl = array_filter($rl, fn($t) => $t > time() - 60);
    if (count($rl) >= 60) {
        echo json_encode(['found' => false, 'error' => 'Too many requests. Please wait a moment.', 'rate_limited' => true]);
        exit;
    }
    $rl[] = time();
    @file_put_contents($rateLimitFile, json_encode(array_values($rl)));
} catch (\Throwable $e) {
    // Ignore rate limiter file errors
}

// Try cache first (Permanent cache for published results — fast sub-5ms lookup)
$cacheFile = __DIR__ . '/../cache/cee/program_' . $programId . '.json';
if (file_exists($cacheFile)) {
    $cache = json_decode(@file_get_contents($cacheFile), true);
    if ($cache && isset($cache['results'])) {
        if (($cache['status'] ?? '') !== 'published') {
            echo json_encode(['found' => false, 'status' => $cache['status'] ?? 'coming_soon', 'program_name' => $cache['program_name'] ?? '']);
            exit;
        }
        $cleanRoll = preg_replace('/\s+/', '', $rollNo);
        $result = $cache['results'][$rollNo] ?? $cache['results'][$cleanRoll] ?? null;
        if ($result) {
            saveInquiry($pdo, $studentName, $phoneNumber, $programId, $cache['program_name'] ?? 'CEE', $rollNo, $result['score'] ?? null, $result['rank'] ?? null, $result['result_status'] ?? 'Qualified');
            echo json_encode([
                'found'            => true,
                'source'           => 'cache',
                'student_name'     => $studentName,
                'phone_number'     => $phoneNumber,
                'roll_no'          => $rollNo,
                'program_id'       => $programId,
                'program_name'     => $cache['program_name'] ?? '',
                'full_name'        => $cache['full_name'] ?? '',
                'exam_year'        => $cache['exam_year'] ?? 'MECEE-BL 2027',
                'score'            => $result['score'] ?? null,
                'rank'             => $result['rank'] ?? null,
                'result_status'    => $result['result_status'] ?? 'Qualified',
                'cutoff_score'     => $cache['cutoff_score'] ?? null,
                'official_pdf'     => $cache['official_pdf'] ?? null,
                'total_candidates' => $cache['total_candidates'] ?? count($cache['results'])
            ]);
            exit;
        }
        // If not in cache, fallback to DB below
    }
}

// Fallback: DB query
try {
    if (!isset($pdo) || !$pdo) {
        echo json_encode([
            'found'        => false,
            'student_name' => $studentName,
            'phone_number' => $phoneNumber,
            'program_name' => 'Selected Program',
            'status'       => 'not_uploaded',
            'error'        => 'No published result found for this program/roll number.'
        ]);
        exit;
    }
    $stmt = $pdo->prepare("
        SELECT r.roll_no, r.score, r.`rank`, r.result_status,
               s.exam_year, s.cutoff_score, s.status, s.official_pdf_path, s.total_candidates,
               p.name AS program_name, p.full_name
        FROM cee_results r
        JOIN cee_result_sessions s ON s.id = r.session_id
        JOIN cee_programs p ON p.id = r.program_id
        WHERE r.program_id = ? AND UPPER(r.roll_no) = ?
        AND s.status = 'published'
        LIMIT 1
    ");
    $stmt->execute([$programId, $rollNo]);
    $row = $stmt->fetch();

    if ($row) {
        saveInquiry($pdo, $studentName, $phoneNumber, $programId, $row['program_name'], $rollNo, $row['score'], $row['rank'], $row['result_status']);
        echo json_encode([
            'found'            => true,
            'source'           => 'db',
            'student_name'     => $studentName,
            'phone_number'     => $phoneNumber,
            'roll_no'          => $rollNo,
            'program_id'       => $programId,
            'program_name'     => $row['program_name'],
            'full_name'        => $row['full_name'],
            'exam_year'        => $row['exam_year'],
            'score'            => $row['score'],
            'rank'             => $row['rank'],
            'result_status'    => $row['result_status'],
            'cutoff_score'     => $row['cutoff_score'],
            'official_pdf'     => $row['official_pdf_path'],
            'total_candidates' => $row['total_candidates']
        ]);
    } else {
        // Check if program has any published session
        $checkStmt = $pdo->prepare("
            SELECT s.exam_year, s.status, p.name AS program_name
            FROM cee_result_sessions s
            JOIN cee_programs p ON p.id = s.program_id
            WHERE s.program_id = ?
            ORDER BY s.created_at DESC LIMIT 1
        ");
        $checkStmt->execute([$programId]);
        $checkRow = $checkStmt->fetch();

        $progName = $checkRow['program_name'] ?? ('Program ' . $programId);
        saveInquiry($pdo, $studentName, $phoneNumber, $programId, $progName, $rollNo, null, null, 'Not Found');

        echo json_encode([
            'found'        => false,
            'student_name' => $studentName,
            'phone_number' => $phoneNumber,
            'program_name' => $progName,
            'exam_year'    => $checkRow['exam_year'] ?? '',
            'status'       => $checkRow['status'] ?? 'not_uploaded'
        ]);
    }
} catch (PDOException $e) {
    error_log("CEE Search error: " . $e->getMessage());
    echo json_encode(['found' => false, 'error' => 'Database error. Please try again.']);
}

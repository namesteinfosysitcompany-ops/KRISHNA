<?php
// CEE Upload Handler — receives AJAX uploads from admin panel
require_once __DIR__ . '/../includes/db.php';
kefStartSecureSession();

header('Content-Type: application/json; charset=utf-8');

if (file_exists(__DIR__ . '/../includes/cee-db-init.php')) {
    require_once __DIR__ . '/../includes/cee-db-init.php';
}

function jsonResponse(array $data, int $code = 200): void {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
}

// Auth check
if (!isset($_SESSION['admin_id'])) {
    jsonResponse(['success' => false, 'error' => 'Unauthorized'], 401);
}

// CSRF check
$csrfPost = (string)($_POST['csrf_token'] ?? '');
if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $csrfPost)) {
    jsonResponse(['success' => false, 'error' => 'Invalid CSRF token'], 403);
}

$action = $_POST['action'] ?? 'upload';

// ===== DELETE ACTION =====
if ($action === 'delete') {
    $sessionId = (int)($_POST['session_id'] ?? 0);
    if (!$sessionId) jsonResponse(['success' => false, 'error' => 'Invalid session ID']);
    try {
        $sess = $pdo->prepare("SELECT cache_file, official_pdf_path FROM cee_result_sessions WHERE id = ?");
        $sess->execute([$sessionId]);
        $row = $sess->fetch();
        if ($row) {
            if (!empty($row['cache_file'])) kefSafeUploadUnlink($row['cache_file'], ['cache']);
            if (!empty($row['official_pdf_path'])) kefSafeUploadUnlink($row['official_pdf_path'], ['uploads']);
        }
        $pdo->prepare("DELETE FROM cee_results WHERE session_id = ?")->execute([$sessionId]);
        $pdo->prepare("DELETE FROM cee_result_sessions WHERE id = ?")->execute([$sessionId]);
        jsonResponse(['success' => true]);
    } catch (PDOException $e) {
        error_log('CEE session delete error: ' . $e->getMessage());
        jsonResponse(['success' => false, 'error' => 'Failed to delete session'], 500);
    }
}

// ===== TOGGLE STATUS ACTION =====
if ($action === 'toggle_status') {
    $sessionId = (int)($_POST['session_id'] ?? 0);
    $newStatus = in_array($_POST['status'] ?? '', ['published', 'coming_soon', 'draft'], true) ? $_POST['status'] : 'draft';
    try {
        $pdo->prepare("UPDATE cee_result_sessions SET status = ? WHERE id = ?")->execute([$newStatus, $sessionId]);
        $sess = $pdo->prepare("SELECT * FROM cee_result_sessions WHERE id = ?");
        $sess->execute([$sessionId]);
        $s = $sess->fetch();
        if ($s) buildCache($pdo, $s['program_id'], $s['id']);
        jsonResponse(['success' => true]);
    } catch (PDOException $e) {
        error_log('CEE status toggle error: ' . $e->getMessage());
        jsonResponse(['success' => false, 'error' => 'Failed to update session status'], 500);
    }
}

// ===== UPLOAD ACTION =====
$programId = (int)($_POST['program_id'] ?? 0);
$examYear  = trim($_POST['exam_year'] ?? '');
$cutoff    = !empty($_POST['cutoff']) ? (float)$_POST['cutoff'] : null;
$status    = in_array($_POST['status'] ?? '', ['published','coming_soon','draft']) ? $_POST['status'] : 'draft';
$rowsJson  = $_POST['rows_json'] ?? '[]';

if (!$programId || !$examYear) {
    jsonResponse(['success' => false, 'error' => 'Program ID and Exam Year are required']);
}

// Validate program
$progStmt = $pdo->prepare("SELECT * FROM cee_programs WHERE id = ?");
$progStmt->execute([$programId]);
$program = $progStmt->fetch();
if (!$program) jsonResponse(['success' => false, 'error' => 'Invalid program']);

$rows = json_decode($rowsJson, true);
if (!is_array($rows)) $rows = [];

// Handle PDF upload with strict MIME, header & size verification
$pdfRelPath = null;
if (!empty($_FILES['official_pdf']['tmp_name']) && $_FILES['official_pdf']['error'] === UPLOAD_ERR_OK) {
    $tmpPdf = $_FILES['official_pdf']['tmp_name'];
    $pdfSize = (int)($_FILES['official_pdf']['size'] ?? 0);
    $origName = basename($_FILES['official_pdf']['name']);
    $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
    if ($ext !== 'pdf' || $pdfSize <= 0 || $pdfSize > 25 * 1024 * 1024 || !is_uploaded_file($tmpPdf)) {
        jsonResponse(['success' => false, 'error' => 'Only valid PDF files up to 25MB are allowed'], 400);
    }
    if (class_exists('finfo')) {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        if ($finfo->file($tmpPdf) !== 'application/pdf') {
            jsonResponse(['success' => false, 'error' => 'Uploaded file MIME type is not PDF'], 400);
        }
    }
    $head = @file_get_contents($tmpPdf, false, null, 0, 5);
    if ($head !== '%PDF-') {
        jsonResponse(['success' => false, 'error' => 'Uploaded file failed PDF header validation'], 400);
    }

    $uploadDir = __DIR__ . '/../uploads/cee-results/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

    $safeName = 'cee_' . $program['code'] . '_' . preg_replace('/[^a-z0-9]/i', '_', $examYear) . '_' . bin2hex(random_bytes(8)) . '.pdf';
    $destPath = $uploadDir . $safeName;

    if (!move_uploaded_file($tmpPdf, $destPath)) {
        jsonResponse(['success' => false, 'error' => 'PDF upload failed'], 500);
    }
    $pdfRelPath = 'uploads/cee-results/' . $safeName;
}

// If no rows from CSV/Excel, attempt auto-parsing from the uploaded PDF
if (empty($rows)) {
    $pdfToParse = null;
    if ($pdfRelPath && file_exists(__DIR__ . '/../' . $pdfRelPath)) {
        $pdfToParse = __DIR__ . '/../' . $pdfRelPath;
    }
    if ($pdfToParse) {
        $parsedFromPdf = parseMecPdf($pdfToParse);
        if (!empty($parsedFromPdf)) {
            $rows = array_values($parsedFromPdf);
        }
    }
}

try {
    $pdo->beginTransaction();

    // Check if session already exists for this program
    $existStmt = $pdo->prepare("SELECT id, cache_file, official_pdf_path FROM cee_result_sessions WHERE program_id = ? ORDER BY created_at DESC LIMIT 1");
    $existStmt->execute([$programId]);
    $existing = $existStmt->fetch();

    if ($existing) {
        // Delete old results
        $pdo->prepare("DELETE FROM cee_results WHERE session_id = ?")->execute([$existing['id']]);
        // Delete old cache safely inside cache/
        if (!empty($existing['cache_file'])) {
            kefSafeUploadUnlink($existing['cache_file'], ['cache']);
        }
        // Update session
        $pdo->prepare("UPDATE cee_result_sessions SET exam_year=?, cutoff_score=?, status=?, total_candidates=?, official_pdf_path=?, updated_at=NOW() WHERE id=?")
            ->execute([$examYear, $cutoff, $status, count($rows), $pdfRelPath ?: ($existing['official_pdf_path'] ?? null), $existing['id']]);
        $sessionId = $existing['id'];
    } else {
        // Insert new session
        $pdo->prepare("INSERT INTO cee_result_sessions (program_id, exam_year, cutoff_score, status, total_candidates, official_pdf_path, created_by) VALUES (?,?,?,?,?,?,?)")
            ->execute([$programId, $examYear, $cutoff, $status, count($rows), $pdfRelPath, $_SESSION['admin_id']]);
        $sessionId = (int)$pdo->lastInsertId();
    }

    // Bulk insert results in chunks of 500
    if (!empty($rows)) {
        $chunkSize = 500;
        $chunks = array_chunk($rows, $chunkSize);
        foreach ($chunks as $chunk) {
            $placeholders = implode(',', array_fill(0, count($chunk), '(?,?,?,?,?,?)'));
            $params = [];
            foreach ($chunk as $r) {
                $params[] = $sessionId;
                $params[] = $programId;
                $params[] = strtoupper(trim($r['roll_no'] ?? ''));
                $sc = (isset($r['score']) && $r['score'] !== null && $r['score'] !== '') ? (float)$r['score'] : null;
                $params[] = $sc;
                $params[] = (isset($r['rank']) && $r['rank'] !== null && $r['rank'] !== '') ? (int)$r['rank'] : null;
                $st = $r['result_status'] ?? (($cutoff !== null && $sc !== null) ? ($sc >= $cutoff ? 'Qualified' : 'Not Qualified') : 'Qualified');
                $params[] = $st;
            }
            $pdo->prepare("INSERT INTO cee_results (session_id, program_id, roll_no, score, `rank`, result_status) VALUES $placeholders")
                ->execute($params);
        }
    }

    $pdo->commit();

    // Build JSON cache file
    $cacheFile = buildCache($pdo, $programId, $sessionId);

    // Update cache_file path in DB
    $pdo->prepare("UPDATE cee_result_sessions SET cache_file = ? WHERE id = ?")->execute([$cacheFile, $sessionId]);

    jsonResponse([
        'success'      => true,
        'session_id'   => $sessionId,
        'total_rows'   => count($rows),
        'program_name' => $program['name'],
        'cache_file'   => $cacheFile
    ]);

} catch (PDOException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log("CEE Upload error: " . $e->getMessage());
    jsonResponse(['success' => false, 'error' => 'Database error while saving CEE result session'], 500);
}

function buildCache(PDO $pdo, int $programId, int $sessionId): string {
    $cacheDir = __DIR__ . '/../cache/cee/';
    if (!is_dir($cacheDir)) mkdir($cacheDir, 0755, true);

    $cacheFile = $cacheDir . 'program_' . $programId . '.json';

    try {
        $sess = $pdo->prepare("SELECT s.*, p.name AS program_name, p.full_name FROM cee_result_sessions s JOIN cee_programs p ON p.id=s.program_id WHERE s.id = ?");
        $sess->execute([$sessionId]);
        $session = $sess->fetch();

        $res = $pdo->prepare("SELECT roll_no, score, `rank`, result_status FROM cee_results WHERE session_id = ?");
        $res->execute([$sessionId]);
        $results = $res->fetchAll();

        // Build indexed lookup by roll_no (uppercase)
        $indexed = [];
        foreach ($results as $r) {
            $indexed[strtoupper($r['roll_no'])] = $r;
        }

        $cacheData = [
            'program_id'       => $programId,
            'program_name'     => $session['program_name'] ?? '',
            'full_name'        => $session['full_name'] ?? '',
            'exam_year'        => $session['exam_year'] ?? '',
            'cutoff_score'     => $session['cutoff_score'],
            'status'           => $session['status'] ?? 'draft',
            'total_candidates' => count($results),
            'official_pdf'     => $session['official_pdf_path'] ?? null,
            'generated_at'     => date('c'),
            'results'          => $indexed
        ];

        file_put_contents($cacheFile, json_encode($cacheData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    } catch (Exception $e) {
        error_log("Cache build error: " . $e->getMessage());
    }

    return $cacheFile;
}

function parseMecPdf(string $pdfPath): array {
    if (!file_exists($pdfPath)) return [];
    $data = file_get_contents($pdfPath);
    if (!$data) return [];

    $candidates = [];
    if (!preg_match_all('/(\d+)\s+0\s+obj\s*<<(.*?)>>\s*stream\r?\n/s', $data, $matches, PREG_OFFSET_CAPTURE | PREG_SET_ORDER)) {
        return [];
    }

    foreach ($matches as $m) {
        $dictPart = $m[2][0];
        if (!preg_match('/\/Length\s+(\d+)/', $dictPart, $lenM)) continue;
        $length = (int)$lenM[1];
        $streamStart = $m[0][1] + strlen($m[0][0]);
        $streamBytes = substr($data, $streamStart, $length);
        $decomp = @gzuncompress($streamBytes);
        if ($decomp === false) $decomp = @zlib_decode($streamBytes);
        if ($decomp === false || strpos($decomp, 'Tj') === false) continue;

        if (!preg_match_all('/\(((?:\\\(|\\\)|[^\)])*)\)\s*Tj/s', $decomp, $strMatches)) continue;

        $decoded = [];
        foreach ($strMatches[1] as $raw) {
            $clean = str_replace(['\\(', '\\)', '\\\\'], ['(', ')', '\\'], $raw);
            $txt = @mb_convert_encoding($clean, 'UTF-8', 'UTF-16BE');
            if ($txt !== false && $txt !== '') {
                $decoded[] = trim($txt);
            }
        }

        $rankIdx = -1;
        foreach ($decoded as $idx => $val) {
            if (strtolower($val) === 'rank') {
                $rankIdx = $idx;
                break;
            }
        }
        if ($rankIdx === -1) continue;

        $tableItems = array_slice($decoded, $rankIdx + 1);
        $cnt = count($tableItems);
        $i = 0;
        while ($i + 3 < $cnt) {
            $sn = $tableItems[$i];
            $roll = $tableItems[$i+1];
            $score = $tableItems[$i+2];
            $rank = $tableItems[$i+3];

            if (ctype_digit($sn) && ctype_digit($roll)) {
                $sc = is_numeric($score) ? (float)$score : null;
                $rk = ctype_digit($rank) ? (int)$rank : null;
                $candidates[$roll] = [
                    'roll_no' => $roll,
                    'score'   => $sc,
                    'rank'    => $rk
                ];
                $i += 4;
            } else {
                $i += 1;
            }
        }
    }
    return $candidates;
}

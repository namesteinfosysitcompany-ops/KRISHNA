<?php
require_once __DIR__ . '/includes/db.php';

$guide = null;
$rawId = $_GET['id'] ?? null;
$rawSlug = $_GET['slug'] ?? null;

if ($rawId !== null) {
    if (!ctype_digit((string)$rawId) || (int)$rawId <= 0) {
        http_response_code(404);
        require_once __DIR__ . '/404.php';
        exit;
    }
    $id = (int)$rawId;
    if (isset($pdo)) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM guides WHERE id = :id AND status = 'published' LIMIT 1");
            $stmt->execute([':id' => $id]);
            $guide = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Guide detail fetch DB error: " . $e->getMessage());
        }
    }
} elseif (!empty($rawSlug)) {
    $slug = trim((string)$rawSlug);
    if (isset($pdo)) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM guides WHERE slug = :slug AND status = 'published' LIMIT 1");
            $stmt->execute([':slug' => $slug]);
            $guide = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Guide detail fetch DB error: " . $e->getMessage());
        }
    }
}

if (!$guide) {
    http_response_code(404);
    require_once __DIR__ . '/404.php';
    exit;
}

require_once __DIR__ . '/includes/header.php';


// Fetch other recent guides for sidebar list
$recentGuides = [];
if (isset($pdo)) {
    try {
        $stmtRecent = $pdo->prepare("SELECT id, title, slug, publish_date FROM guides WHERE status = 'published' AND id != ? ORDER BY publish_date DESC, id DESC LIMIT 5");
        $stmtRecent->execute([$guide['id']]);
        $recentGuides = $stmtRecent->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Fallback
    }
}

$guideImg = function_exists('kefResolveImageUrl') ? kefResolveImageUrl($guide['image_path'] ?? '', $basePath, 'assets/images/nursing.jpg') : $basePath . 'assets/images/nursing.jpg';
$formattedDate = !empty($guide['publish_date']) ? date('F d, Y', strtotime($guide['publish_date'])) : 'Recent Post';
?>

<!-- Subpage Hero Header -->
<section class="kef-subpage-hero py-4">
    <div class="container position-relative" style="z-index: 2;">
        <?= generateBreadcrumbs(['Home' => 'index.php', 'Guides' => 'guides.php', $guide['title'] => 'guide-detail.php?id=' . $guide['id']]) ?>
    </div>
</section>

<!-- Main content container -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row g-5">
            <!-- Left main column -->
            <div class="col-lg-8">
                <!-- Title -->
                <h1 class="fw-bold text-primary mb-3 display-6" style="line-height: 1.3;"><?= h($guide['title']) ?></h1>
                
                <!-- Meta data -->
                <div class="d-flex flex-wrap align-items-center text-muted small mb-4 gap-3 border-bottom pb-3">
                    <div class="d-flex align-items-center gap-1">
                        <i class="fa-solid fa-calendar-days text-primary"></i>
                        <span>Published on: <strong><?= h($formattedDate) ?></strong></span>
                    </div>
                    <div class="d-flex align-items-center gap-1">
                        <i class="fa-solid fa-user text-primary"></i>
                        <span>Author: <strong>Counseling Expert</strong></span>
                    </div>
                </div>

                <!-- Main banner image -->
                <div class="rounded-4 overflow-hidden shadow-sm mb-4 border border-light-subtle" style="max-height: 420px;">
                    <img src="<?= h($guideImg) ?>" alt="<?= h($guide['title']) ?>" class="w-100 object-fit-cover" style="max-height: 420px;">
                </div>

                <!-- Article content -->
                <article class="text-muted fs-6" style="line-height: 1.8;">
                    <?php if (!empty($guide['summary'])): ?>
                        <div class="lead fw-medium text-dark mb-4" style="line-height: 1.6; border-left: 4px solid var(--bs-warning); padding-left: 15px;">
                            <?= h($guide['summary']) ?>
                        </div>
                    <?php endif; ?>

                    <div class="blog-body-text">
                        <?php 
                        $safeGuideContent = kefSanitizeRichHtml($guide['content'] ?? '');
                        if (strpos($safeGuideContent, '<p>') !== false || strpos($safeGuideContent, '<div>') !== false) {
                            echo $safeGuideContent;
                        } else {
                            echo nl2br($safeGuideContent);
                        }
                        ?>
                    </div>
                </article>
            </div>

            <!-- Right sidebar column -->
            <div class="col-lg-4">
                <!-- Apply / Counsel CTA card -->
                <div class="card border border-light rounded-4 shadow-sm p-4 text-center bg-light mb-4 sticky-top" style="top: 100px; z-index: 10;">
                    <h4 class="fw-bold text-primary mb-2">Study in India Guidance</h4>
                    <p class="text-muted small mb-4">Have questions about admissions, fees, or scholarship structures?</p>
                    
                    <button class="btn btn-secondary w-100 py-3 fw-bold rounded-pill mb-3" data-bs-toggle="modal" data-bs-target="#scholarshipFormModal" data-college="Guide Page: <?= h($guide['title']) ?>">
                        <i class="fa-solid fa-paper-plane me-2"></i>Apply / Request Counsel
                    </button>
                    
                    <hr class="my-3">
                    
                    <div class="text-center">
                        <span class="text-muted small">OR contact us directly at</span>
                        <div class="fw-bold text-primary mt-1"><?= htmlspecialchars($siteSettings['contact_phone'] ?? '+977-9907765812 / 977-9700519638') ?></div>
                    </div>
                </div>

                <!-- Recent Guides sidebar widget -->
                <?php if (!empty($recentGuides)): ?>
                    <div class="card border border-light rounded-4 shadow-sm p-4 bg-white mb-4">
                        <h5 class="fw-bold text-primary mb-3"><i class="fa-solid fa-newspaper text-warning me-2"></i>Recent Guides</h5>
                        <ul class="list-unstyled mb-0 d-flex flex-column gap-3">
                            <?php foreach ($recentGuides as $rg): 
                                $rgDate = !empty($rg['publish_date']) ? date('M d, Y', strtotime($rg['publish_date'])) : 'Recent';
                            ?>
                                <li class="pb-2 border-bottom border-light-subtle last-border-none">
                                    <h6 class="fw-bold mb-1" style="font-size: 14px;">
                                        <a href="guide-detail.php?id=<?= $rg['id'] ?>" class="text-decoration-none text-primary hover-underline"><?= h($rg['title']) ?></a>
                                    </h6>
                                    <span class="text-muted small" style="font-size: 11px;"><i class="fa-solid fa-calendar me-1"></i><?= h($rgDate) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
?>

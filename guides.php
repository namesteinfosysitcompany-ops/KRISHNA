<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';

$guides = [];
if (isset($pdo) && $pdo) {
    try {
        $stmtG = $pdo->query("SELECT id, title, slug, summary as `desc`, image_path as img, publish_date as date FROM guides WHERE status = 'published' ORDER BY publish_date DESC, id DESC");
        $guides = $stmtG->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $guides = [];
    }
}

if (empty($guides)) {
    $guides = [
        [
            'id' => 1,
            'title' => 'Complete Guide for Nepalese Students Studying in India (2026 Edition)',
            'slug' => 'complete-guide-studying-in-india-2026',
            'desc' => 'Explore everything you need to know about pursuing higher education in India: top universities, eligibility, scholarships, fees, and documentation.',
            'img' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=600&auto=format&fit=crop&q=60',
            'date' => '2026-05-15'
        ],
        [
            'id' => 2,
            'title' => 'Top 10 Scholarships in India for Nepalese Citizens',
            'slug' => 'top-10-scholarships-nepali-students-india',
            'desc' => 'A curated breakdown of merit-based, institutional, and Embassy scholarship opportunities available for Nepali scholars in Indian universities.',
            'img' => 'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?w=600&auto=format&fit=crop&q=60',
            'date' => '2026-04-20'
        ],
        [
            'id' => 3,
            'title' => 'B.Sc Nursing in India: Colleges, Inc Recognition & Admissions',
            'slug' => 'bsc-nursing-in-india-guide',
            'desc' => 'Detailed walkthrough on INC recognized nursing colleges in Bangalore, Tamil Nadu, Punjab, and Delhi NCR with hostel facilities and clinical training.',
            'img' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=600&auto=format&fit=crop&q=60',
            'date' => '2026-03-10'
        ]
    ];
}
?>

<!-- Breadcrumbs and Hero Section -->
<section class="kef-subpage-hero">
    <div class="container position-relative" style="z-index: 2;">
        <?= generateBreadcrumbs(['Home' => 'index.php', 'Guides' => 'guides.php']) ?>
        <div class="mt-3">
            <span class="badge bg-white bg-opacity-10 text-warning border border-white border-opacity-20 px-3 py-1.5 rounded-pill fw-bold text-uppercase mb-2" style="font-size: 11px;">
                <i class="fa-solid fa-book-open me-1"></i> Academic Knowledge Base
            </span>
            <h1 class="fw-bold text-white mb-2 display-5">Resource Guides &amp; Blogs</h1>
            <p class="text-white-50 mb-0 max-w-600">Expert articles, admission guidance, exam eligibility criteria, and news reports for Nepalese students planning to study in India.</p>
        </div>
    </div>
</section>

<!-- Guides List Grid -->
<section class="kef-section bg-cream">
    <div class="container py-3">
        <!-- Live search bar for blogs -->
        <div class="row mb-5 justify-content-between align-items-center g-3">
            <div class="col-12 col-md-6 col-lg-4">
                <div class="input-group rounded-pill border border-light shadow-sm overflow-hidden bg-white">
                    <span class="input-group-text bg-transparent border-0 ps-3"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                    <input type="text" id="guides-search-input" class="form-control border-0 bg-transparent py-2" placeholder="Search guides & articles..." style="box-shadow: none; font-size: 14px;">
                </div>
            </div>
            
            <div class="col-12 col-md-auto">
                <span class="text-muted small fw-medium"><i class="fa-solid fa-file-invoice text-warning me-1"></i> Showing <?= count($guides) ?> published guides</span>
            </div>
        </div>

        <div class="row g-4" id="guides-grid-container">
            <?php if (!empty($guides)): ?>
                <?php foreach ($guides as $guide): 
                    $guideImg = function_exists('kefResolveImageUrl') ? kefResolveImageUrl($guide['img'] ?? '', $basePath, 'assets/images/nursing.jpg') : $basePath . 'assets/images/nursing.jpg';
                    $formattedDate = !empty($guide['date']) ? date('M. d, Y', strtotime($guide['date'])) : 'Recent Post';
                    $excerpt = !empty($guide['desc']) ? (strlen($guide['desc']) > 115 ? substr($guide['desc'], 0, 112) . '...' : $guide['desc']) : 'Read expert articles, eligibility updates, and step-by-step guides from our counselors...';
                ?>
                    <div class="col-12 col-md-6 col-lg-4 guide-grid-item" data-title="<?= strtolower(h($guide['title'])) ?>">
                        <div class="kef-guide-card">
                            <a href="guide-detail.php?id=<?= $guide['id'] ?>" class="kef-guide-img-box d-block position-relative">
                                <img src="<?= h($guideImg) ?>" alt="<?= h($guide['title']) ?>" loading="lazy" onerror="this.onerror=null;this.src='<?= h($basePath) ?>assets/images/nursing.jpg';">
                                <div class="position-absolute top-0 start-0 m-3">
                                    <span class="badge bg-white text-primary rounded-pill px-3 py-1.5 small shadow-sm fw-bold"><i class="fa-solid fa-book-open me-1 text-crimson"></i>Resource Guide</span>
                                </div>
                            </a>
                            <div class="p-4 d-flex flex-column justify-content-between flex-grow-1">
                                <div>
                                    <div class="d-flex align-items-center text-muted small mb-2 gap-2" style="font-size: 13px;">
                                        <i class="fa-solid fa-calendar-days text-primary"></i>
                                        <span><?= h($formattedDate) ?></span>
                                    </div>
                                    <h5 class="fw-bold text-primary mb-2" style="line-height: 1.4;">
                                        <a href="guide-detail.php?id=<?= $guide['id'] ?>" class="text-decoration-none text-primary hover-underline"><?= h($guide['title']) ?></a>
                                    </h5>
                                    <p class="text-muted small mb-0"><?= h($excerpt) ?></p>
                                </div>
                                <div class="mt-4 pt-3 border-top d-flex align-items-center justify-content-between">
                                    <a href="guide-detail.php?id=<?= $guide['id'] ?>" class="text-crimson text-decoration-none fw-bold small hover-underline d-inline-flex align-items-center">
                                        Read Full Guide <i class="fa-solid fa-arrow-right ms-1" style="font-size: 11px;"></i>
                                    </a>
                                    <button class="btn btn-outline-primary btn-sm rounded-pill px-3 py-1 fw-semibold" data-bs-toggle="modal" data-bs-target="#scholarshipFormModal" data-college="Guide Interest: <?= h($guide['title']) ?>">
                                        Consult Counsel
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <i class="fa-solid fa-newspaper text-muted display-4 mb-3"></i>
                    <h5 class="fw-bold text-primary mb-1">No resource guides available yet</h5>
                    <p class="text-muted small">Step-by-step documentation and blogs will be uploaded shortly.</p>
                </div>
            <?php endif; ?>

            <!-- Search empty state -->
            <div class="col-12 text-center py-5" id="no-guides-matches" style="display: none;">
                <div class="max-w-400 mx-auto">
                    <i class="fa-solid fa-magnifying-glass-minus text-muted display-4 mb-3"></i>
                    <h5 class="fw-bold text-primary mb-1">No guides matched your search</h5>
                    <p class="text-muted small">Try checking your spelling or search for a different topic name.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Filter Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    var searchInput = document.getElementById('guides-search-input');
    var guideCards = document.querySelectorAll('.guide-grid-item');
    var matchesPlaceholder = document.getElementById('no-guides-matches');

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            var q = searchInput.value.toLowerCase().trim();
            var matchedCount = 0;

            guideCards.forEach(function(card) {
                var title = card.getAttribute('data-title');
                if (title.includes(q)) {
                    card.style.setProperty('display', 'block', 'important');
                    matchedCount++;
                } else {
                    card.style.setProperty('display', 'none', 'important');
                }
            });

            if (guideCards.length > 0) {
                if (matchedCount === 0) {
                    matchesPlaceholder.style.display = 'block';
                } else {
                    matchesPlaceholder.style.display = 'none';
                }
            }
        });
    }
});
</script>

<?php
require_once __DIR__ . '/includes/footer.php';
?>

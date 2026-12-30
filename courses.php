<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/seo.php';

$pageSeo = getSeoData('static', null, 'courses');
require_once __DIR__ . '/includes/header.php';

$courses = [];
if (isset($pdo) && $pdo) {
    try {
        $stmtC = $pdo->query('SELECT * FROM course_streams ORDER BY display_order ASC, name ASC');
        $courses = $stmtC->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $courses = [];
    }
}

if (empty($courses)) {
    $courses = [
        ['id' => 1, 'name' => 'Nursing', 'icon' => 'fa-user-nurse'],
        ['id' => 2, 'name' => 'Engineering', 'icon' => 'fa-gears'],
        ['id' => 3, 'name' => 'Pharmacy', 'icon' => 'fa-pills'],
        ['id' => 4, 'name' => 'Management', 'icon' => 'fa-briefcase'],
        ['id' => 5, 'name' => 'Computer Application / IT', 'icon' => 'fa-laptop-code'],
        ['id' => 6, 'name' => 'Dental', 'icon' => 'fa-tooth'],
        ['id' => 8, 'name' => 'Allied Health Science', 'icon' => 'fa-heart-pulse'],
        ['id' => 9, 'name' => 'Agriculture', 'icon' => 'fa-wheat-awn'],
        ['id' => 10, 'name' => 'Medical', 'icon' => 'fa-stethoscope'],
        ['id' => 11, 'name' => 'Design', 'icon' => 'fa-compass-drafting'],
        ['id' => 16, 'name' => 'Hotel Management', 'icon' => 'fa-bell-concierge'],
        ['id' => 17, 'name' => 'Law', 'icon' => 'fa-scale-balanced']
    ];
}
?>

<!-- Subpage Hero Header -->
<section class="kef-subpage-hero">
    <div class="container position-relative" style="z-index: 2;">
        <?= generateBreadcrumbs(['Home' => 'index.php', 'Courses' => 'courses.php']) ?>
        <div class="row align-items-center mt-3 g-4">
            <div class="col-lg-7">
                <span class="badge bg-white bg-opacity-10 text-warning border border-white border-opacity-20 px-3 py-1.5 rounded-pill fw-bold text-uppercase mb-2" style="font-size: 11px;">
                    <i class="fa-solid fa-book-open me-1"></i> 18+ Accredited Academic Streams
                </span>
                <h1 class="fw-bold display-5 text-white mb-2">Explore Available Courses</h1>
                <p class="text-white-50 mb-0 max-w-600">
                    Discover undergraduate, diploma, and postgraduate career pathways in India and abroad with specialized council-approved programs.
                </p>
            </div>
            <div class="col-lg-5">
                <div class="bg-white rounded-pill p-1.5 shadow d-flex align-items-center">
                    <span class="ps-3 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" id="courses-search-input" class="form-control border-0 bg-transparent py-2" placeholder="Search for available courses..." style="box-shadow: none !important;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Courses Grid Section -->
<section class="kef-section bg-cream">
    <div class="container">
        <div class="row g-4" id="courses-grid-container">
            <?php if (!empty($courses)): ?>
                <?php foreach ($courses as $course):
                    $visual = function_exists('kefGetCourseVisual')
                        ? kefGetCourseVisual($course, $basePath)
                        : ['img' => $basePath . 'assets/images/engineering.jpg', 'tag' => 'Degree Pathway', 'icon' => 'fa-graduation-cap'];
                ?>
                    <div class="col-6 col-md-4 col-lg-3 course-grid-item" data-name="<?= strtolower(h($course['name'])) ?>">
                        <a href="<?= h($basePath) ?>course-detail.php?id=<?= $course['id'] ?>" class="kef-stream-card">
                            <div class="kef-stream-img-wrap" style="height: 165px;">
                                <img src="<?= h($visual['img']) ?>" alt="<?= h($course['name']) ?>" loading="lazy" onerror="this.onerror=null;this.src='<?= h($basePath) ?>assets/images/engineering.jpg';">
                            </div>
                            <div class="p-4 pt-0 text-center flex-grow-1 d-flex flex-column justify-content-between align-items-center">
                                <div class="w-100 d-flex flex-column align-items-center">
                                    <div class="kef-stream-icon-float mb-2">
                                        <i class="fa-solid <?= h($visual['icon']) ?>"></i>
                                    </div>
                                    <h5 class="fw-bold text-primary mb-1" style="font-size: 16px; line-height: 1.35;"><?= h($course['name']) ?></h5>
                                    <span class="text-muted small" style="font-size: 12px;"><?= h($visual['tag']) ?></span>
                                </div>
                                <div class="mt-3 pt-2 border-top w-100">
                                    <span class="text-crimson fw-bold small d-inline-flex align-items-center">
                                        View Colleges <i class="fa-solid fa-arrow-right ms-1" style="font-size: 11px;"></i>
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <i class="fa-solid fa-graduation-cap text-muted display-4 mb-3"></i>
                    <h5 class="fw-bold text-primary mb-1">No course streams available yet</h5>
                    <p class="text-muted small">Academic faculties are being populated. Please check back later.</p>
                </div>
            <?php endif; ?>

            <div class="col-12 text-center py-5" id="no-courses-matches" style="display: none;">
                <div class="max-w-400 mx-auto bg-white p-5 rounded-4 shadow-sm border">
                    <i class="fa-solid fa-magnifying-glass-minus text-muted display-4 mb-3"></i>
                    <h5 class="fw-bold text-primary mb-1">No course streams matched your search</h5>
                    <p class="text-muted small">Try checking your spelling or search for a different faculty name.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var searchInput = document.getElementById('courses-search-input');
    var courseCards = document.querySelectorAll('.course-grid-item');
    var matchesPlaceholder = document.getElementById('no-courses-matches');

    var urlParams = new URLSearchParams(window.location.search);
    var qInit = urlParams.get('search');
    if (qInit && searchInput) {
        searchInput.value = qInit;
    }

    function filterCourses() {
        var q = searchInput ? searchInput.value.toLowerCase().trim() : '';
        var matchedCount = 0;

        courseCards.forEach(function(card) {
            var name = card.getAttribute('data-name') || '';
            if (name.includes(q)) {
                card.style.display = 'block';
                matchedCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (courseCards.length > 0 && matchesPlaceholder) {
            matchesPlaceholder.style.display = (matchedCount === 0) ? 'block' : 'none';
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterCourses);
        if (qInit) filterCourses();
    }
});
</script>

<?php
require_once __DIR__ . '/includes/footer.php';
?>

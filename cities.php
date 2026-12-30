<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/seo.php';

$pageSeo = getSeoData('static', null, 'universities');
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/institutions.php';
?>

<!-- Subpage Hero Header -->
<section class="kef-subpage-hero">
    <div class="container position-relative" style="z-index: 2;">
        <?= generateBreadcrumbs(['Home' => 'index.php', 'Partner Institutions' => 'cities.php']) ?>
        <div class="row align-items-center mt-3 g-3">
            <div class="col-lg-8">
                <span class="badge bg-white bg-opacity-10 text-warning border border-white border-opacity-20 px-3 py-1.5 rounded-pill fw-bold text-uppercase mb-2" style="font-size: 11px;">
                    <i class="fa-solid fa-building-columns me-1"></i> UGC &amp; Council Approved Directory
                </span>
                <h1 class="fw-bold display-5 text-white mb-2">Top Partner Institutions in India</h1>
                <p class="text-white-50 mb-0 max-w-600">
                    Discover and filter top universities and colleges in India. Select any college to inspect courses, fee structures, and apply for scholarships.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <button class="btn btn-kef-asymmetric px-4 py-2.5" data-bs-toggle="modal" data-bs-target="#scholarshipFormModal">
                    <i class="fa-solid fa-graduation-cap me-2"></i>Free College Shortlisting
                </button>
            </div>
        </div>
    </div>
</section>

<section class="kef-section bg-cream">
    <div class="container">
        <!-- Search & Region Filter Controls -->
        <div class="card border rounded-4 p-4 shadow-sm bg-white mb-5">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold text-primary small">Search University or City</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fa-solid fa-search text-muted"></i></span>
                        <input type="text" id="uni-search" class="form-control" placeholder="Search by name or city...">
                    </div>
                </div>
                <div class="col-12 col-md-8">
                    <label class="form-label fw-bold text-primary small d-block">Filter by Region</label>
                    <div class="kef-pill-tabs" id="region-filters">
                        <?php foreach ($regions as $index => $reg): ?>
                            <button type="button" class="kef-pill-tab-btn filter-btn <?= $index === 0 ? 'active' : '' ?>" data-region="<?= h($reg) ?>">
                                <?= h($reg) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Institutions Grid -->
        <div class="row g-4" id="institutions-list">
            <?php foreach ($institutions as $uni): ?>
                <?php
                    $uniImg = function_exists('kefGetInstitutionVisual')
                        ? kefGetInstitutionVisual($uni, $basePath)
                        : $basePath . 'assets/images/amity.png';
                    $searchText = strtolower(trim(($uni['name'] ?? '') . ' ' . ($uni['city'] ?? '') . ' ' . ($uni['region'] ?? '') . ' ' . ($uni['location_detail'] ?? '')));
                ?>
                <div class="col-12 col-md-6 col-lg-4 uni-card-item" data-name="<?= strtolower(h($uni['name'])) ?>" data-city="<?= strtolower(h($uni['city'] ?? '')) ?>" data-region="<?= h($uni['region']) ?>" data-search-text="<?= h($searchText) ?>">
                    <div class="kef-uni-card">
                        <a href="<?= h($basePath) ?>college-detail.php?id=<?= $uni['id'] ?>" class="text-decoration-none text-dark">
                            <div class="kef-uni-media">
                                <img src="<?= h($uniImg) ?>" alt="<?= h($uni['name']) ?>" loading="lazy" onerror="this.onerror=null;this.src='<?= h($basePath) ?>assets/images/amity.png';">
                                <?php if (isset($uni['is_top']) && $uni['is_top'] == 1): ?>
                                    <span class="kef-top-badge">
                                        <i class="fa-solid fa-star text-warning me-1"></i>Top Notch
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div class="p-4">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="badge rounded-pill px-2.5 py-1 fw-semibold" style="background: var(--kef-cream); color: var(--kef-navy); font-size: 11.5px;">
                                        <i class="fa-solid fa-location-dot text-crimson me-1"></i><?= h($uni['city']) ?>
                                    </span>
                                    <span class="text-muted small" style="font-size: 11.5px;"><?= h($uni['region']) ?></span>
                                </div>
                                <h5 class="fw-bold text-primary mb-2" style="font-size: 17px; line-height: 1.4;"><?= h($uni['name']) ?></h5>
                                <?php if (!empty($uni['location_detail'])): ?>
                                    <p class="text-muted small mb-0 line-clamp-2" style="font-size: 12px;"><?= h($uni['location_detail']) ?></p>
                                <?php endif; ?>
                            </div>
                        </a>
                        <div class="p-4 pt-0 d-flex gap-2">
                            <a href="<?= h($basePath) ?>college-detail.php?id=<?= $uni['id'] ?>" class="btn btn-outline-primary flex-grow-1 rounded-pill py-2 btn-sm text-center text-decoration-none">
                                View Details
                            </a>
                            <button class="btn btn-kef-asymmetric flex-grow-1 py-2 btn-sm enroll-btn" data-college="<?= h($uni['name']) ?>" data-bs-toggle="modal" data-bs-target="#scholarshipFormModal">
                                Enroll / Apply
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- No Results Placeholder -->
        <div id="no-results" class="text-center py-5" style="display: none;">
            <div class="max-w-400 mx-auto bg-white p-5 rounded-4 shadow-sm border">
                <i class="fa-solid fa-magnifying-glass-minus text-muted display-4 mb-3"></i>
                <h4 class="fw-bold text-primary mb-2">No Matches Found</h4>
                <p class="text-muted small">We couldn't find any institutions matching your search terms. Try checking your spelling or clearing filters to see all universities.</p>
                <button type="button" class="btn btn-kef-asymmetric btn-sm px-4 mt-2" id="btn-reset-filters">View All Universities</button>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var searchInput = document.getElementById('uni-search');
    var filterButtons = document.querySelectorAll('.filter-btn');
    var cardItems = document.querySelectorAll('.uni-card-item');
    var activeRegion = 'All';

    var urlParams = new URLSearchParams(window.location.search);
    var urlRegion = urlParams.get('region');
    if (urlRegion) {
        var targetBtn = document.querySelector(`.filter-btn[data-region="${urlRegion}"]`);
        if (targetBtn) {
            filterButtons.forEach(b => b.classList.remove('active'));
            targetBtn.classList.add('active');
            activeRegion = urlRegion;
        }
    }

    var urlSearch = urlParams.get('search');
    if (urlSearch && searchInput) {
        searchInput.value = urlSearch;
    }

    filterCards();

    if (searchInput) {
        searchInput.addEventListener('input', filterCards);
    }

    filterButtons.forEach(function(btn) {
        btn.addEventListener('click', function() {
            filterButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            activeRegion = btn.getAttribute('data-region');
            filterCards();
        });
    });

    var resetBtn = document.getElementById('btn-reset-filters');
    if (resetBtn) {
        resetBtn.addEventListener('click', function() {
            if (searchInput) searchInput.value = '';
            activeRegion = 'All';
            filterButtons.forEach(b => b.classList.remove('active'));
            var allBtn = document.querySelector('.filter-btn[data-region="All"]');
            if (allBtn) allBtn.classList.add('active');
            filterCards();
        });
    }

    function filterCards() {
        var query = searchInput ? searchInput.value.toLowerCase().trim() : '';
        var stopWords = ['university', 'univ', 'college', 'colg', 'institute', 'inst', 'of', 'and', 'the', 'group', 'univeristy'];
        var queryWords = query.split(/\s+/).filter(function(w) {
            return w.length > 0 && !stopWords.includes(w);
        });
        if (queryWords.length === 0 && query.length > 0) {
            queryWords = query.split(/\s+/).filter(w => w.length > 0);
        }

        var visibleCount = 0;
        cardItems.forEach(function(item) {
            var searchContent = item.getAttribute('data-search-text') || item.getAttribute('data-name') || '';
            var region = item.getAttribute('data-region');

            var matchesSearch = queryWords.length === 0 || queryWords.every(function(word) {
                return searchContent.includes(word);
            });
            var matchesRegion = (activeRegion === 'All' || region === activeRegion);

            if (matchesSearch && matchesRegion) {
                item.style.display = 'block';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });

        var noResults = document.getElementById('no-results');
        if (noResults) {
            noResults.style.display = (visibleCount === 0) ? 'block' : 'none';
        }
    }
});
</script>

<?php
require_once __DIR__ . '/includes/footer.php';
?>

<?php
if (!isset($basePath)) {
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
}

$dbSocials = [];
$footerBank = null;
if (isset($pdo)) {
    try {
        $stmt = $pdo->query('SELECT * FROM social_links ORDER BY display_order ASC');
        $dbSocials = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!isset($siteSettings) || empty($siteSettings)) {
            $stmtSet = $pdo->query('SELECT `key`, `value` FROM site_settings');
            $siteSettings = $stmtSet->fetchAll(PDO::FETCH_KEY_PAIR);
        }

        $stmtBankFooter = $pdo->query('SELECT bank_name, account_name, account_number FROM bank_accounts WHERE is_active = 1 ORDER BY is_default DESC, display_order ASC, id ASC LIMIT 1');
        $footerBank = $stmtBankFooter->fetch(PDO::FETCH_ASSOC) ?: null;
    } catch (PDOException $e) {
        // Fallback
    }
}
if (function_exists('kefNormalizeSiteSettings')) {
    $siteSettings = kefNormalizeSiteSettings($siteSettings ?? []);
}

$rawPhone = $siteSettings['contact_phone'] ?? '+977-9907765812 / 977-9700519638';
$firstPhone = trim(explode('/', $rawPhone)[0]);
$cleanPhone = preg_replace('/[^0-9+]/', '', $firstPhone);
$waDigits = preg_replace('/[^0-9]/', '', $siteSettings['whatsapp_number'] ?? $firstPhone);
if ($waDigits === '') {
    $waDigits = '9779907765812';
}
$footerBrandLogoLight = function_exists('kefResolveExistingLogo')
    ? kefResolveExistingLogo($siteSettings ?? [], $basePath, false, true)
    : $basePath . 'assets/images/logo-full-light.png';
$footerQrUrl = function_exists('kefResolveImageUrl')
    ? kefResolveImageUrl($siteSettings['qr_code_image'] ?? 'assets/images/siddhartha_qr.png', $basePath, 'assets/images/siddhartha_qr.png')
    : $basePath . 'assets/images/siddhartha_qr.png';
?>
<footer class="susankya-site-footer pt-5">
    <div class="container pb-4">
        <!-- Top Row: Brand Overview + Glass Contact Card + Glass Bank/QR Card -->
        <div class="row g-4 pb-4 border-bottom border-white border-opacity-15 align-items-stretch">
            <div class="col-12 col-lg-4">
                <div class="mb-3">
                    <img src="<?= h($footerBrandLogoLight) ?>" alt="<?= h($siteSettings['site_name'] ?? 'Krishna Education Foundation') ?>" class="kef-footer-logo">
                </div>
                <p class="small mb-3 text-white-50" style="line-height: 1.7;">
                    <?= h($siteSettings['footer_about'] ?? "Krishna Education Foundation is a premier education consultancy helping Nepalese students pursue quality education in India and abroad. Guiding Minds, Growing Futures.") ?>
                </p>
                <div class="d-flex align-items-center gap-2 mt-3 flex-wrap">
                    <?php foreach ($dbSocials as $social): ?>
                        <a href="<?= h($social['url']) ?>" target="_blank" rel="noopener" class="footer-social-btn" title="<?= h($social['platform_name']) ?>">
                            <i class="<?= h($social['icon']) ?> small"></i>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <div class="kef-footer-glass">
                    <h6 class="kef-footer-col-title mb-3">Contact Details</h6>
                    <ul class="list-unstyled small mb-0 d-flex flex-column gap-2.5">
                        <li class="d-flex align-items-start gap-2">
                            <i class="fa-solid fa-location-dot mt-1 text-warning"></i>
                            <span class="text-white-50"><?= h($siteSettings['contact_location'] ?? 'College Road, Biratnagar, Morang Nepal (Opposite side of Sikhshadeep college)') ?></span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-envelope text-warning"></i>
                            <a href="mailto:<?= h($siteSettings['contact_email'] ?? 'info.kefnepal@gmail.com') ?>" class="footer-link"><?= h($siteSettings['contact_email'] ?? 'info.kefnepal@gmail.com') ?></a>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-phone text-warning"></i>
                            <span class="text-white-50"><?= function_exists('kefRenderPhoneLinks') ? kefRenderPhoneLinks($rawPhone, 'footer-link') : '<a href="tel:' . h($cleanPhone) . '" class="footer-link">' . h($rawPhone) . '</a>' ?></span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <div class="kef-footer-glass d-flex align-items-center justify-content-between gap-3">
                    <div class="small lh-base">
                        <h6 class="kef-footer-col-title mb-2">Official Bank &amp; QR</h6>
                        <div class="text-white fw-semibold"><?= h($footerBank['bank_name'] ?? 'Siddhartha Bank Limited') ?></div>
                        <div class="text-white-50" style="font-size: 12px;">A/C: <?= h($footerBank['account_name'] ?? 'KRISHNA EDUCATION FOUNDATION PVT LTD') ?></div>
                        <div class="text-warning fw-bold font-monospace mt-1" style="font-size: 13px;"><?= h($footerBank['account_number'] ?? '55509839020') ?></div>
                    </div>
                    <?php if (($siteSettings['qr_code_enabled'] ?? '1') === '1'): ?>
                    <a href="#qrCodeModal" data-bs-toggle="modal" data-bs-target="#qrCodeModal" class="text-center text-decoration-none flex-shrink-0" title="Enlarge Payment QR">
                        <div class="bg-white p-1.5 rounded-3 shadow-sm" style="width: 78px; height: 78px;">
                            <img src="<?= h($footerQrUrl) ?>" alt="<?= h($siteSettings['qr_code_title'] ?? 'Fonepay QR') ?>" class="w-100 h-100 object-fit-contain">
                        </div>
                        <div class="text-white-50 mt-1" style="font-size: 10px;">Scan QR</div>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Middle Navigation Columns + Study in India Feature Card -->
        <div class="row g-4 pt-4 align-items-start">
            <div class="col-6 col-md-3 col-lg-2">
                <h6 class="kef-footer-col-title">Quick Links</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                    <li><a href="<?= h($basePath) ?>index.php" class="footer-link">Home</a></li>
                    <li><a href="<?= h($basePath) ?>about.php" class="footer-link">About Us</a></li>
                    <li><a href="<?= h($basePath) ?>cities.php" class="footer-link">Institutions</a></li>
                    <li><a href="<?= h($basePath) ?>courses.php" class="footer-link">Courses</a></li>
                    <li><a href="<?= h($basePath) ?>guides.php" class="footer-link">Guides &amp; Blogs</a></li>
                    <li><a href="<?= h($basePath) ?>reviews.php" class="footer-link">Reviews</a></li>
                    <li><a href="<?= h($basePath) ?>contact.php" class="footer-link">Contact Us</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <h6 class="kef-footer-col-title">Top Programs</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                    <li><a href="<?= h($basePath) ?>courses.php" class="footer-link">B.Sc. Nursing</a></li>
                    <li><a href="<?= h($basePath) ?>courses.php" class="footer-link">B.Tech / Engineering</a></li>
                    <li><a href="<?= h($basePath) ?>courses.php" class="footer-link">Pharmacy (B.Pharm)</a></li>
                    <li><a href="<?= h($basePath) ?>courses.php" class="footer-link">BBA / MBA</a></li>
                    <li><a href="<?= h($basePath) ?>courses.php" class="footer-link">MBBS / Dental</a></li>
                    <li><a href="<?= h($basePath) ?>scholarships.php" class="footer-link">Scholarships</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <h6 class="kef-footer-col-title">Study Destinations</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                    <li><a href="<?= h($basePath) ?>study-in-india.php" class="footer-link">Study in India</a></li>
                    <li><a href="<?= h($basePath) ?>study-in-australia.php" class="footer-link">Study in Australia</a></li>
                    <li><a href="<?= h($basePath) ?>study-in-uk.php" class="footer-link">Study in UK</a></li>
                    <li><a href="<?= h($basePath) ?>study-in-usa.php" class="footer-link">Study in USA</a></li>
                    <li><a href="<?= h($basePath) ?>study-in-canada.php" class="footer-link">Study in Canada</a></li>
                    <li><a href="<?= h($basePath) ?>study-abroad.php" class="footer-link">All Destinations</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <h6 class="kef-footer-col-title">Exams &amp; Results</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                    <li><a href="<?= h($basePath) ?>cee-result.php" class="footer-link text-warning fw-semibold">CEE Result 2027</a></li>
                    <li><a href="<?= h($basePath) ?>cee-preparation.php" class="footer-link">CEE Preparation</a></li>
                    <li><a href="<?= h($basePath) ?>ctevt-preparation.php" class="footer-link">CTEVT Preparation</a></li>
                    <li><a href="<?= h($basePath) ?>ielts.php" class="footer-link">IELTS Preparation</a></li>
                    <li><a href="<?= h($basePath) ?>pte.php" class="footer-link">PTE Academic</a></li>
                    <li><a href="<?= h($basePath) ?>test-preparation.php" class="footer-link">All Test Preps</a></li>
                </ul>
            </div>

            <!-- White Study in India Highlight Card (SmartAcademy footer architecture) -->
            <div class="col-12 col-lg-4">
                <div class="kef-footer-promo-card">
                    <div style="height: 118px; overflow: hidden;">
                        <img src="<?= h($basePath) ?>assets/images/amity.png" alt="Study in India Campus" class="w-100 h-100 object-fit-cover">
                    </div>
                    <div class="p-3">
                        <h6 class="fw-bold text-primary mb-1" style="color: var(--kef-navy) !important; font-size: 15px;">Planning to Study in India?</h6>
                        <p class="text-muted small mb-3" style="font-size: 12.5px; line-height: 1.45;">Get expert admission counseling, direct offer letters, and merit scholarships.</p>
                        <div class="d-flex gap-2">
                            <a href="<?= h($basePath) ?>study-in-india.php" class="btn btn-kef-asymmetric btn-sm px-3 py-1.5">Study in India</a>
                            <button class="btn btn-outline-primary btn-sm rounded-pill px-3 py-1.5" data-bs-toggle="modal" data-bs-target="#scholarshipFormModal">Apply Now</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="kef-footer-bottom-bar">
        <div class="container">
            <div class="row align-items-center g-2">
                <div class="col-12 col-md-6 text-center text-md-start">
                    &copy; <?= date('Y') ?> <?= h($siteSettings['site_name'] ?? 'Krishna Education Foundation') ?>. All rights reserved.
                </div>
                <div class="col-12 col-md-6 text-center text-md-end text-white-50">
                    Designed &amp; Optimized for Nepalese Students
                </div>
            </div>
        </div>
    </div>
</footer>

<?php require_once __DIR__ . '/modals.php'; ?>

<!-- Floating WhatsApp Quick Support (Bottom-Right, Clear of Footer & Mobile Nav) -->
<a href="https://wa.me/<?= h($waDigits) ?>" target="_blank" rel="noopener" class="kef-whatsapp-fab" aria-label="Chat on WhatsApp" title="WhatsApp Counseling: <?= h($rawPhone) ?>">
    <i class="fa-brands fa-whatsapp"></i>
</a>

<!-- Mobile Bottom Navigation Bar -->
<div class="mobile-bottom-nav d-flex d-md-none fixed-bottom justify-content-around align-items-center">
    <a href="<?= h($basePath) ?>index.php" class="nav-item text-center <?= (basename($_SERVER['PHP_SELF']) === 'index.php') ? 'active-nav-item' : '' ?>" style="flex: 1;">
        <div class="nav-icon-circle">
            <i class="fa-solid fa-house"></i>
        </div>
        <span class="nav-label">Home</span>
    </a>
    <a href="<?= h($basePath) ?>study-in-india.php" class="nav-item text-center <?= (basename($_SERVER['PHP_SELF']) === 'study-in-india.php') ? 'active-nav-item' : '' ?>" style="flex: 1;">
        <div class="nav-icon-circle">
            <i class="fa-solid fa-flag"></i>
        </div>
        <span class="nav-label">Study in India</span>
    </a>

    <a href="#" data-bs-toggle="modal" data-bs-target="#scholarshipFormModal" class="nav-item text-center mobile-enroll-nav-btn" style="flex: 1;">
        <div class="mobile-enroll-icon-wrap">
            <i class="fa-solid fa-graduation-cap"></i>
        </div>
        <span class="mobile-enroll-text">Enroll Now</span>
    </a>

    <a href="<?= h($basePath) ?>cities.php" class="nav-item text-center <?= (basename($_SERVER['PHP_SELF']) === 'cities.php') ? 'active-nav-item' : '' ?>" style="flex: 1;">
        <div class="nav-icon-circle">
            <i class="fa-solid fa-building-columns"></i>
        </div>
        <span class="nav-label">Institutions</span>
    </a>
    <a href="<?= h($basePath) ?>courses.php" class="nav-item text-center <?= (basename($_SERVER['PHP_SELF']) === 'courses.php') ? 'active-nav-item' : '' ?>" style="flex: 1;">
        <div class="nav-icon-circle">
            <i class="fa-solid fa-book-open"></i>
        </div>
        <span class="nav-label">Courses</span>
    </a>
</div>

<!-- jQuery -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<!-- AJAX Forms & Modal Handlers -->
<script>
$(document).ready(function() {
    // Global Modal Pre-fill Handler
    $(document).on('click', '[data-bs-target="#scholarshipFormModal"]', function() {
        var collegeName = $(this).attr('data-college') || '';
        var courseId = $(this).attr('data-course-id') || '';
        var country = $(this).attr('data-country') || '';
        var modalTitle = $(this).attr('data-title') || '';

        $('#modal_interested_college').val(collegeName);
        if (courseId) {
            $('select[name="faculty"]').val(courseId);
        }
        if (country) {
            $('select[name="interested_country"]').val(country);
        }

        if (modalTitle) {
            $('#scholarshipFormModal .split-modal-right-title').html(modalTitle);
        } else {
            var btnText = $(this).text().trim().toLowerCase();
            if (btnText.indexOf('scholarship') !== -1) {
                $('#scholarshipFormModal .split-modal-right-title').html('Apply for <span>Scholarship</span>');
            } else {
                $('#scholarshipFormModal .split-modal-right-title').html('Enrollment <span>Form</span>');
            }
        }
        updateSelectPlaceholderState();
    });

    // University Details Modal Handler
    $(document).on('click', '[data-bs-target="#uniDetailModal"]', function() {
        var name = $(this).attr('data-name') || '';
        var city = $(this).attr('data-city') || '';
        var region = $(this).attr('data-region') || '';
        var img = $(this).attr('data-img') || '';

        var locationDetail = $(this).attr('data-location-detail') || '';
        if (!locationDetail.trim()) {
            locationDetail = city + ', ' + region;
        }

        var fees = $(this).attr('data-fees') || '';
        if (!fees.trim()) {
            fees = 'Please contact our counseling team for the latest fee structure, custom package rates, and available academic/merit scholarships for Nepali students.';
        }

        var admission = $(this).attr('data-admission') || '';
        if (!admission.trim()) {
            admission = "1. Submit the online enrollment form.\n2. Provide academic transcripts & copy of passport/citizenship.\n3. Participate in direct counseling interview.\n4. Secure provisional admission offer & register.";
        }

        $('#modal-uni-name').text(name);
        $('#modal-uni-city').text(city);
        $('#modal-uni-region').text(region);
        $('#modal-uni-img').attr('src', img).attr('alt', name);
        $('#modal-uni-location-detail').text(locationDetail);
        $('#modal-uni-admission').text(admission);
        $('#modal-apply-btn').attr('data-college', name);

        $('#modal-fee-select').empty().append('<option value="">-- Select Course --</option>');
        $('#modal-course-fee-display').hide().text('');
        $('#modal-scholarships-display').hide().text('');

        var courseFees = {};
        var scholarshipsText = '';

        if (fees.trim()) {
            var lines = fees.split('\n');
            var hasCourses = false;
            lines.forEach(function(line) {
                line = line.trim();
                if (!line) return;

                if (line.toLowerCase().indexOf('scholarship') !== -1) {
                    scholarshipsText += line + '\n';
                } else if (line.indexOf(':') !== -1) {
                    var colonIdx = line.indexOf(':');
                    var courseName = line.substring(0, colonIdx).trim();
                    var feeVal = line.substring(colonIdx + 1).trim();

                    courseFees[courseName] = feeVal;
                    $('#modal-fee-select').append($('<option></option>').val(courseName).text(courseName));
                    hasCourses = true;
                } else {
                    scholarshipsText += line + '\n';
                }
            });

            if (hasCourses) {
                $('#modal-fee-select-container').show();
                $('#modal-uni-fees').hide();
            } else {
                $('#modal-fee-select-container').hide();
                $('#modal-uni-fees').show().text(fees);
            }

            if (scholarshipsText.trim()) {
                $('#modal-scholarships-display').show().text(scholarshipsText.trim());
            }
        } else {
            $('#modal-fee-select-container').hide();
            $('#modal-uni-fees').show().text('Please contact our counseling team for latest details.');
        }

        $('#modal-fee-select').data('course-fees', courseFees);
    });

    $(document).on('change', '#modal-fee-select', function() {
        var selectedCourse = $(this).val();
        var courseFees = $(this).data('course-fees') || {};
        if (selectedCourse && courseFees[selectedCourse]) {
            $('#modal-course-fee-display').show().html('<strong>Fee structure:</strong> ' + courseFees[selectedCourse]);
        } else {
            $('#modal-course-fee-display').hide().text('');
        }
    });

    // Smooth transition from details modal to enrollment modal
    $(document).on('click', '#modal-apply-btn', function() {
        var collegeName = $(this).attr('data-college') || '';
        var detailModal = bootstrap.Modal.getInstance(document.getElementById('uniDetailModal'));
        if (detailModal) {
            detailModal.hide();
        }
        setTimeout(function() {
            var enrollModal = new bootstrap.Modal(document.getElementById('scholarshipFormModal'));
            $('#modal_interested_college').val(collegeName);
            $('#scholarshipFormModal .split-modal-right-title').html('Enrollment <span>Form</span>');
            enrollModal.show();
        }, 350);
    });

    // Contact Form Submission
    $('#contact-form').on('submit', function(e) {
        e.preventDefault();
        var $form = $(this);
        var $btn = $('#submit-contact-form');
        var originalText = $btn.html();

        $btn.prop('disabled', true).text('Submitting...');

        $.ajax({
            url: '<?= h($basePath) ?>submit_form.php',
            type: 'POST',
            data: $form.serialize() + '&action=contact',
            dataType: 'json',
            success: function(response) {
                $btn.prop('disabled', false).html(originalText);
                if (response.success) {
                    var myModal = new bootstrap.Modal(document.getElementById('successModal'));
                    myModal.show();
                    $form[0].reset();
                    updateSelectPlaceholderState();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function() {
                $btn.prop('disabled', false).html(originalText);
                alert('An error occurred. Please try again.');
            }
        });
    });

    // Enrollment Form Submission
    $('#enroll_form').on('submit', function(e) {
        e.preventDefault();
        var form = this;
        var formData = new FormData(form);
        formData.append('action', 'enroll');
        var $btn = $('#submit_enroll_form');
        var originalText = $btn.html();

        $btn.prop('disabled', true).text('Submitting...');

        $.ajax({
            url: '<?= h($basePath) ?>submit_form.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                $btn.prop('disabled', false).html(originalText);
                if (response.success) {
                    bootstrap.Modal.getInstance(document.getElementById('scholarshipFormModal')).hide();
                    var myModal = new bootstrap.Modal(document.getElementById('successModal'));
                    myModal.show();
                    form.reset();
                    updateSelectPlaceholderState();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function() {
                $btn.prop('disabled', false).html(originalText);
                alert('An error occurred. Please try again.');
            }
        });
    });

    // Newsletter Submission
    $('#subscribe_form').on('submit', function(e) {
        e.preventDefault();
        var $form = $(this);
        var $btn = $('#submit_subscribe_form');
        var originalText = $btn.html();

        $btn.prop('disabled', true).text('Subscribing...');

        $.ajax({
            url: '<?= h($basePath) ?>submit_form.php',
            type: 'POST',
            data: $form.serialize() + '&action=subscribe',
            dataType: 'json',
            success: function(response) {
                $btn.prop('disabled', false).html(originalText);
                if (response.success) {
                    var myModal = new bootstrap.Modal(document.getElementById('newsletter_success_modal'));
                    myModal.show();
                    $form[0].reset();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function() {
                $btn.prop('disabled', false).html(originalText);
                alert('An error occurred. Please try again.');
            }
        });
    });

    // Auto-popup enrollment form modal ONLY when explicitly enabled in admin settings
    <?php if (isset($siteSettings['auto_popup_enabled']) && $siteSettings['auto_popup_enabled'] === '1'): ?>
    if (!sessionStorage.getItem("autoPopupClosed")) {
        setTimeout(function() {
            var enrollModalEl = document.getElementById('scholarshipFormModal');
            if (enrollModalEl) {
                var enrollModal = new bootstrap.Modal(enrollModalEl);
                enrollModal.show();
                sessionStorage.setItem("autoPopupClosed", "true");
            }
        }, 1200);
    }
    <?php endif; ?>

    // Clean select placeholder visual state without overriding selected text legibility
    function updateSelectPlaceholderState() {
        $('select.form-select').each(function() {
            if ($(this).val() === '') {
                $(this).addClass('is-placeholder');
            } else {
                $(this).removeClass('is-placeholder');
            }
        });
    }
    updateSelectPlaceholderState();
    $(document).on('change', 'select.form-select', updateSelectPlaceholderState);
    $('#scholarshipFormModal').on('shown.bs.modal', updateSelectPlaceholderState);
});
</script>

</body>
</html>

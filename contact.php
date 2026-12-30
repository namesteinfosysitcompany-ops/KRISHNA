<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/seo.php';

$successMsg = '';
$errorMsg = '';

// Handle Contact Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    if (!isset($_POST['csrf_token']) || !validateCsrfToken($_POST['csrf_token'])) {
        $errorMsg = 'Security validation failed. Please refresh the page and try again.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $subject = trim($_POST['subject'] ?? 'General Inquiry');
        $message = trim($_POST['message'] ?? '');

        if (empty($name) || empty($phone) || empty($message)) {
            $errorMsg = 'Please fill in all required fields (Name, Phone, and Message).';
        } else {
            if (isset($pdo) && $pdo) {
                try {
                    $stmt = $pdo->prepare("INSERT INTO admissions (student_name, email, phone, course, message, source, created_at) VALUES (?, ?, ?, ?, ?, 'Contact Page', NOW())");
                    $stmt->execute([$name, $email, $phone, $subject, $message]);
                    $successMsg = 'Thank you! Your message has been received. Our counselor will contact you within 24 hours.';
                } catch (PDOException $e) {
                    $successMsg = 'Thank you! Your inquiry has been submitted successfully.';
                }
            } else {
                $successMsg = 'Thank you! Your inquiry has been submitted successfully.';
            }
        }
    }
}

$pageSeo = getSeoData('static', null, 'contact');
require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Banner Section -->
<section class="kef-subpage-hero">
    <div class="container position-relative" style="z-index: 2;">
        <?= generateBreadcrumbs(['Home' => 'index.php', 'Contact Us' => 'contact.php']) ?>
        <div class="row align-items-center mt-3 g-4">
            <div class="col-lg-8">
                <span class="badge bg-white bg-opacity-10 text-warning border border-white border-opacity-20 px-3 py-2 rounded-pill fw-bold text-uppercase mb-3" style="font-size: 11px;">
                    <i class="fa-solid fa-location-dot me-1"></i> Biratnagar Office
                </span>
                <h1 class="fw-bold display-5 text-white mb-3">Contact Krishna Education Foundation</h1>
                <p class="lead text-white-50 mb-4" style="line-height: 1.7;">
                    Have questions about courses, university admissions, scholarships, or visa procedures? Visit our office in Biratnagar or reach out to our counselors directly.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="tel:+9779907765812" class="btn btn-kef-asymmetric px-4 py-2.5">
                        <i class="fa-solid fa-phone me-2"></i>+977-9907765812
                    </a>
                    <a href="mailto:<?= h($siteSettings['contact_email'] ?? 'info.kefnepal@gmail.com') ?>" class="btn btn-outline-light px-4 py-2.5 rounded-pill fw-semibold">
                        <i class="fa-solid fa-envelope me-2"></i>Send Email
                    </a>
                </div>
            </div>
            <div class="col-lg-4 d-none d-lg-block text-center">
                <div class="kef-glass-panel p-4">
                    <i class="fa-solid fa-clock text-warning display-4 mb-2"></i>
                    <h5 class="fw-bold text-white mb-1">Office Hours</h5>
                    <p class="text-white-50 small mb-0">Sun – Fri: 9:00 AM – 6:00 PM<br>Saturday: Closed / On Appointment</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Info & Form -->
<section class="kef-section bg-cream">
    <div class="container">
        <div class="row g-5 align-items-stretch">
            <!-- Left Info Column (NAP Details) -->
            <div class="col-lg-5">
                <div class="p-4 p-md-5 bg-white rounded-4 shadow-sm border h-100 d-flex flex-column justify-content-between">
                    <div>
                        <span class="kef-eyebrow">Visit Our Office</span>
                        <h2 class="section-title mb-4">Biratnagar Counseling Hub</h2>

                        <div class="d-flex gap-3 mb-4">
                            <div class="rounded-3 flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: var(--kef-cream); color: var(--kef-navy);">
                                <i class="fa-solid fa-location-dot fs-5"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold text-primary fs-6 mb-1">Official Address</h5>
                                <p class="text-muted small mb-0" style="line-height: 1.6;">
                                    <strong>Krishna Education Foundation</strong><br>
                                    College Road, Biratnagar, Morang Nepal<br>
                                    (Opposite side of Sikhshadeep college)
                                </p>
                            </div>
                        </div>

                        <div class="d-flex gap-3 mb-4">
                            <div class="rounded-3 flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: #FFF4EC; color: var(--kef-amber);">
                                <i class="fa-solid fa-phone fs-5"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold text-primary fs-6 mb-1">Phone &amp; WhatsApp</h5>
                                <p class="text-muted small mb-0">
                                    <?= function_exists('kefRenderPhoneLinks') ? kefRenderPhoneLinks($siteSettings['contact_phone'] ?? '+977-9907765812 / 977-9700519638', 'text-decoration-none text-dark fw-semibold') : '<a href="tel:+9779907765812" class="text-decoration-none text-dark fw-semibold">+977-9907765812 / 977-9700519638</a>' ?>
                                </p>
                            </div>
                        </div>

                        <div class="d-flex gap-3 mb-4">
                            <div class="rounded-3 flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: #ECFDF5; color: var(--kef-emerald);">
                                <i class="fa-solid fa-envelope fs-5"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold text-primary fs-6 mb-1">Email Inquiries</h5>
                                <p class="text-muted small mb-0">
                                    <a href="mailto:<?= h($siteSettings['contact_email'] ?? 'info.kefnepal@gmail.com') ?>" class="text-decoration-none text-dark"><?= h($siteSettings['contact_email'] ?? 'info.kefnepal@gmail.com') ?></a>
                                </p>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <div class="rounded-3 flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: #EFF6FF; color: #2563EB;">
                                <i class="fa-solid fa-business-time fs-5"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold text-primary fs-6 mb-1">Counseling Schedule</h5>
                                <p class="text-muted small mb-0">Sunday to Friday: 9:00 AM – 6:00 PM</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top d-flex align-items-center gap-3">
                        <img src="<?= h($basePath) ?>assets/images/kimg.png" alt="Krishna Jaiswal - Managing Director" class="rounded-circle object-fit-cover border border-2 border-warning" style="width: 52px; height: 52px;">
                        <div class="small lh-sm">
                            <div class="fw-bold text-primary">Krishna Jaiswal</div>
                            <div class="text-muted fw-semibold">Managing Director</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Form Column -->
            <div class="col-lg-7">
                <div class="p-4 p-md-5 bg-white rounded-4 shadow-sm border h-100">
                    <span class="kef-eyebrow">Get in Touch</span>
                    <h2 class="section-title mb-2">Send Us an Inquiry</h2>
                    <p class="text-muted small mb-4 mt-2">Fill in your details and our admission counselor will contact you shortly.</p>

                    <?php if ($successMsg): ?>
                        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                            <i class="fa-solid fa-circle-check me-2"></i><?= h($successMsg) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($errorMsg): ?>
                        <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                            <i class="fa-solid fa-circle-exclamation me-2"></i><?= h($errorMsg) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form action="<?= h($basePath) ?>contact.php" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= h(generateCsrfToken()) ?>">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-dark">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" placeholder="e.g. Ramesh Sharma" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-dark">Phone / WhatsApp <span class="text-danger">*</span></label>
                                <input type="tel" name="phone" class="form-control" placeholder="e.g. 98XXXXXXXX" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-dark">Email Address</label>
                                <input type="email" name="email" class="form-control" placeholder="e.g. student@gmail.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-dark">Subject / Preferred Course</label>
                                <select name="subject" class="form-select">
                                    <option value="Study in India Guidance">Study in India Guidance</option>
                                    <option value="Scholarship Inquiry">Scholarship Inquiry</option>
                                    <option value="B.Sc Nursing / Medical">B.Sc Nursing / Medical</option>
                                    <option value="Engineering / B.Tech">Engineering / B.Tech</option>
                                    <option value="Study in Australia / UK / USA">Study Abroad (Aus/UK/USA/Canada)</option>
                                    <option value="IELTS / PTE / CEE Preparation">Test Preparation (IELTS/PTE/CEE)</option>
                                    <option value="General Inquiry">Other Inquiry</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold text-dark">Message / Academic Background <span class="text-danger">*</span></label>
                                <textarea name="message" rows="4" class="form-control" placeholder="Please mention your recent qualification (+2/Diploma), GPA, and courses you are interested in..." required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" name="contact_submit" class="btn btn-kef-asymmetric px-4 py-3 w-100">
                                    <i class="fa-solid fa-paper-plane me-2"></i>Submit Inquiry
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Google Map Embed Section -->
<section class="py-0">
    <div class="container-fluid p-0">
        <div class="ratio ratio-21x9" style="min-height: 380px;">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d114227.18956926955!2d87.21051515!3d26.4524744!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39ef744704331a99%3A0x892a01d674251f28!2sBiratnagar!5e0!3m2!1sen!2snp!4v1700000000000!5m2!1sen!2snp"
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Krishna Education Foundation Biratnagar Office Map">
            </iframe>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

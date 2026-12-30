<?php
// Dynamic Payment Information Section (QR Code & Bank Accounts)
if (!isset($pdo)) {
    $dbPath = __DIR__ . '/db.php';
    if (file_exists($dbPath)) {
        require_once $dbPath;
    }
}

$paymentSectionEnabled = !isset($siteSettings['payment_section_enabled']) || $siteSettings['payment_section_enabled'] === '1';
if (!$paymentSectionEnabled) {
    return;
}

$qrEnabled = $siteSettings['qr_code_enabled'] ?? '1';
$qrImage = !empty($siteSettings['qr_code_image']) ? $siteSettings['qr_code_image'] : 'assets/images/siddhartha_qr.png';
$qrTitle = !empty($siteSettings['qr_code_title']) ? $siteSettings['qr_code_title'] : 'Fonepay / Mobile Banking QR';
$qrDesc = !empty($siteSettings['qr_code_description']) ? $siteSettings['qr_code_description'] : 'Scan with any mobile banking app, eSewa, Khalti, or Fonepay to pay directly.';
$paymentEyebrow = !empty($siteSettings['payment_section_eyebrow']) ? $siteSettings['payment_section_eyebrow'] : 'Official Payment Channels';
$paymentHeading = !empty($siteSettings['payment_section_title']) ? $siteSettings['payment_section_title'] : 'Payment & Fee Transfer Information';
$paymentSubtitle = !empty($siteSettings['payment_section_subtitle']) ? $siteSettings['payment_section_subtitle'] : 'Make direct payments and tuition fee deposits securely using our official bank accounts or instant Fonepay QR code scanner.';

$qrImageUrl = (strpos($qrImage, 'http') === 0) ? $qrImage : ($basePath . ltrim($qrImage, '/'));
$localQrPath = __DIR__ . '/../' . ltrim($qrImage, '/');
if (file_exists($localQrPath)) {
    $qrImageUrl .= '?v=' . filemtime($localQrPath);
}

$bankAccounts = [];
if (isset($pdo)) {
    try {
        $stmtBank = $pdo->query("SELECT * FROM bank_accounts WHERE is_active = 1 ORDER BY is_default DESC, display_order ASC, id ASC");
        $bankAccounts = $stmtBank->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Fallback
    }
}

if ($qrEnabled !== '1' && empty($bankAccounts)) {
    return;
}
?>

<section class="kef-section bg-slate-soft border-top border-bottom" id="payment-info-section">
    <div class="container">
        <div class="text-center mb-5 max-w-700 mx-auto">
            <span class="kef-eyebrow"><i class="fa-solid fa-shield-halved"></i> <?= h($paymentEyebrow) ?></span>
            <h2 class="section-title text-center fw-bold"><?= h($paymentHeading) ?></h2>
            <p class="text-muted mt-2 mb-0"><?= h($paymentSubtitle) ?></p>
        </div>

        <div class="row g-4 align-items-stretch justify-content-center">
            <?php if (!empty($bankAccounts)): ?>
                <div class="<?= ($qrEnabled === '1') ? 'col-12 col-lg-7 col-xl-8' : 'col-12 col-lg-10' ?>">
                    <div class="d-flex flex-column gap-3 h-100">
                        <?php foreach ($bankAccounts as $acc): ?>
                            <div class="card border rounded-4 shadow-sm p-4 bg-white hover-lift position-relative overflow-hidden">
                                <?php if (!empty($acc['is_default'])): ?>
                                    <div class="position-absolute top-0 end-0 text-white px-3 py-1 fw-bold text-uppercase" style="background: var(--kef-crimson); font-size: 10px; letter-spacing: 0.6px; border-bottom-left-radius: 12px;">
                                        <i class="fa-solid fa-star me-1"></i> Primary Account
                                    </div>
                                <?php endif; ?>

                                <div class="row g-4 align-items-center">
                                    <div class="col-12 col-md-7">
                                        <div class="d-flex align-items-center gap-3 mb-3">
                                            <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px; background: var(--kef-cream); color: var(--kef-crimson);">
                                                <i class="fa-solid fa-building-columns fs-5"></i>
                                            </div>
                                            <div>
                                                <span class="text-muted text-uppercase fw-bold d-block" style="font-size: 10.5px; letter-spacing: 0.6px;">Bank Name</span>
                                                <h4 class="fw-bold text-primary mb-0 fs-5"><?= h($acc['bank_name']) ?></h4>
                                                <?php if (!empty($acc['branch'])): ?>
                                                    <span class="text-muted small"><i class="fa-solid fa-location-dot me-1 text-crimson"></i><?= h($acc['branch']) ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <div class="mb-2">
                                            <span class="text-muted small d-block mb-1"><i class="fa-solid fa-user me-1 text-primary"></i> Account Holder Name</span>
                                            <div class="fw-bold text-dark fs-6 font-monospace"><?= h($acc['account_name']) ?></div>
                                        </div>

                                        <?php if (!empty($acc['instructions']) || !empty($acc['remarks'])): ?>
                                            <div class="p-2 px-3 rounded-3 mt-2 text-muted small" style="background: var(--kef-cream-soft); border: 1px solid var(--kef-border); font-size: 12px;">
                                                <i class="fa-solid fa-circle-info text-primary me-1"></i>
                                                <?= h($acc['instructions'] ?? $acc['remarks']) ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="col-12 col-md-5">
                                        <div class="p-3 rounded-4 border text-center text-md-start" style="background: var(--kef-slate-bg);">
                                            <span class="text-muted small d-block mb-1 fw-semibold">
                                                <i class="fa-solid fa-credit-card me-1 text-success"></i> Account Number
                                            </span>
                                            <div class="fw-bold text-primary fs-4 font-monospace text-break mb-3" id="acc-num-<?= $acc['id'] ?>">
                                                <?= h($acc['account_number']) ?>
                                            </div>

                                            <button class="btn btn-kef-asymmetric w-100 py-2 btn-sm btn-copy-acc d-flex align-items-center justify-content-center gap-2"
                                                    data-acc-num="<?= h($acc['account_number']) ?>"
                                                    type="button">
                                                <i class="fa-solid fa-copy"></i>
                                                <span>Copy Account Number</span>
                                            </button>
                                        </div>

                                        <div class="d-flex flex-wrap gap-2 mt-3 justify-content-center justify-content-md-start">
                                            <?php if (!empty($acc['account_type'])): ?>
                                                <span class="badge bg-white text-dark border" style="font-size: 11px;">Type: <?= h($acc['account_type']) ?></span>
                                            <?php endif; ?>
                                            <?php if (!empty($acc['swift_code'])): ?>
                                                <span class="badge bg-white text-dark border" style="font-size: 11px;">SWIFT: <?= h($acc['swift_code']) ?></span>
                                            <?php endif; ?>
                                            <?php if (!empty($acc['ifsc_code'])): ?>
                                                <span class="badge bg-white text-dark border" style="font-size: 11px;">IFSC: <?= h($acc['ifsc_code']) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($qrEnabled === '1'): ?>
                <div class="<?= !empty($bankAccounts) ? 'col-12 col-lg-5 col-xl-4' : 'col-12 col-md-8 col-lg-5' ?>">
                    <div class="card border rounded-4 shadow-sm h-100 p-4 text-center bg-white hover-lift">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3 mx-auto" style="width: 48px; height: 48px; background: var(--kef-cream); color: var(--kef-navy);">
                            <i class="fa-solid fa-qrcode fs-4"></i>
                        </div>
                        <h4 class="fw-bold text-primary mb-1 fs-5"><?= h($qrTitle) ?></h4>
                        <p class="text-muted small mb-3"><?= h($qrDesc) ?></p>

                        <div class="position-relative mx-auto bg-white p-3 rounded-4 border shadow-sm my-2 group-qr-hover"
                             style="max-width: 250px; cursor: pointer;"
                             data-bs-toggle="modal"
                             data-bs-target="#qrCodeModal"
                             title="Click to expand QR Code">
                            <img src="<?= h($qrImageUrl) ?>"
                                 alt="<?= h($qrTitle) ?>"
                                 class="img-fluid rounded-3 object-fit-contain qr-zoom-img"
                                 loading="lazy"
                                 style="max-height: 210px; width: 100%; transition: transform 0.3s ease;">
                            <div class="position-absolute bottom-0 start-50 translate-middle-x mb-2 bg-dark bg-opacity-75 text-white px-3 py-1 rounded-pill small fw-semibold opacity-0 group-qr-hover-show" style="font-size: 11px; white-space: nowrap; transition: opacity 0.25s ease;">
                                <i class="fa-solid fa-expand me-1"></i> Click to Enlarge
                            </div>
                        </div>

                        <div class="p-3 rounded-3 border my-3 text-start small" style="background: var(--kef-cream-soft); font-size: 12px;">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span class="fw-bold text-primary"><i class="fa-solid fa-building-columns me-1"></i> Siddhartha Bank Limited</span>
                                <span class="badge text-white" style="background: var(--kef-crimson); font-size: 9.5px;">Fonepay QR</span>
                            </div>
                            <div class="text-dark mb-1"><span class="text-muted">A/C Holder:</span> <strong>KRISHNA EDUCATION FOUNDATION PVT LTD</strong></div>
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="text-dark"><span class="text-muted">Account No:</span> <code class="fw-bold text-primary font-monospace" style="font-size: 13px;">55509839020</code></div>
                                <button class="btn btn-sm btn-outline-primary py-0 px-2 btn-copy-acc rounded-pill" data-acc-num="55509839020" style="font-size: 11px;" type="button">
                                    <i class="fa-regular fa-copy"></i> Copy
                                </button>
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-center flex-wrap gap-2 pt-2 border-top">
                            <span class="badge bg-light text-dark border px-2 py-1" style="font-size: 11px;"><i class="fa-solid fa-building-columns me-1 text-primary"></i>Fonepay</span>
                            <span class="badge bg-light text-dark border px-2 py-1" style="font-size: 11px;"><i class="fa-solid fa-wallet me-1 text-success"></i>eSewa</span>
                            <span class="badge bg-light text-dark border px-2 py-1" style="font-size: 11px;"><i class="fa-solid fa-bolt me-1 text-warning"></i>Khalti</span>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Lightbox Modal for QR Code Zoom -->
<?php if ($qrEnabled === '1'): ?>
<div class="modal fade" id="qrCodeModal" tabindex="-1" aria-labelledby="qrCodeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-primary" id="qrCodeModalLabel"><?= h($qrTitle) ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
                <img src="<?= h($qrImageUrl) ?>" alt="<?= h($qrTitle) ?>" class="img-fluid rounded-3 max-w-100 shadow-sm" style="max-height: 380px;">
                <p class="text-muted small mt-3 mb-0"><?= h($qrDesc) ?></p>
            </div>
            <div class="modal-footer border-0 pt-0 justify-content-center">
                <a href="<?= h($qrImageUrl) ?>" download="Krishna_Education_Payment_QR.png" class="btn btn-kef-asymmetric px-4 btn-sm">
                    <i class="fa-solid fa-download me-1"></i> Download QR Image
                </a>
                <button type="button" class="btn btn-light border rounded-pill px-4 btn-sm fw-semibold" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
document.addEventListener("DOMContentLoaded", function() {
    $(document).on('click', '.btn-copy-acc', function() {
        var $btn = $(this);
        var accNum = $btn.attr('data-acc-num') || '';
        var originalHtml = $btn.html();

        function markCopied() {
            $btn.addClass('btn-success').html('<i class="fa-solid fa-check me-1"></i> Copied!');
            setTimeout(function() {
                $btn.removeClass('btn-success').html(originalHtml);
            }, 2200);
        }

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(accNum).then(markCopied).catch(function() {
                fallbackCopy(accNum, markCopied);
            });
        } else {
            fallbackCopy(accNum, markCopied);
        }
    });

    function fallbackCopy(text, onDone) {
        var ta = document.createElement("textarea");
        ta.value = text;
        ta.style.position = "fixed";
        ta.style.top = "-9999px";
        document.body.appendChild(ta);
        ta.select();
        try {
            document.execCommand('copy');
            onDone();
        } catch (err) {
            alert('Account number: ' + text);
        }
        document.body.removeChild(ta);
    }
});
</script>

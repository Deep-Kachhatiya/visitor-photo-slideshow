<?php
/** Upload more photos as an identified visitor + see previous photos. */
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

// "Not me / switch visitor": forget the visitor stored in the session.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'leave') {
    csrf_require();
    unset($_SESSION['visitor_id']);
    flash_set('info', 'You have been signed out of your visitor profile.');
    redirect('register.php');
}

$visitor = current_visitor();
if (!$visitor) {
    flash_set('warning', 'Please register (or enter your Visitor ID) first.');
    redirect('register.php');
}

$st = db()->prepare(
    "SELECT p.*, EXISTS(SELECT 1 FROM deletion_requests d WHERE d.photo_id = p.id AND d.request_status = 'pending') AS del_pending
     FROM photos p WHERE p.visitor_id = ? ORDER BY p.uploaded_at DESC, p.id DESC"
);
$st->execute([$visitor['id']]);
$photos = $st->fetchAll();

$pageTitle = 'My Photos';
$extraScripts = ['assets/js/upload.js'];
require __DIR__ . '/includes/header.php';
?>
<div class="row g-4">
<div class="col-lg-5">
    <div class="card shadow-sm"><div class="card-body p-4">
        <h1 class="h4">Hello, <?= e($visitor['full_name']) ?>!</h1>
        <p class="mb-1 text-muted">Your Visitor ID (keep it safe, you need it next time):</p>
        <div class="visitor-id-box mb-3"><?= e($visitor['unique_visitor_id']) ?></div>

        <h2 class="h6 mt-3">Upload more photos</h2>
        <div class="js-alert d-none" role="alert"></div>
        <form class="js-upload-form" action="<?= e(url('api/upload.php')) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="mode" value="upload">
            <div class="mb-3">
                <input class="form-control" type="file" id="photos" name="photos[]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple required>
                <div class="form-text">JPG, PNG, WEBP &middot; max 5 MB each &middot; up to 10 per upload</div>
            </div>
            <div class="row g-2 mb-3 js-preview"></div>
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" id="consent_public" name="consent_public" value="1" required>
                <label class="form-check-label" for="consent_public">I consent to public display of these photos on the slideshow.</label>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="consent_name" name="consent_name" value="1">
                <label class="form-check-label" for="consent_name">Also show my name with these photos (optional).</label>
            </div>
            <div class="progress mb-3 d-none js-progress"><div class="progress-bar progress-bar-striped progress-bar-animated" style="width:0%"></div></div>
            <button class="btn btn-primary w-100" type="submit"><i class="fa-solid fa-cloud-arrow-up me-2"></i>Upload</button>
        </form>

        <form method="post" class="mt-3 text-center">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="leave">
            <button class="btn btn-link btn-sm text-muted">Not <?= e($visitor['full_name']) ?>? Switch visitor</button>
        </form>
    </div></div>
</div>

<div class="col-lg-7">
    <div class="card shadow-sm"><div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 mb-0">Your previous photos (<?= count($photos) ?>)</h2>
            <?php if ($photos): ?><a class="btn btn-sm btn-outline-danger" href="<?= e(url('delete_request.php')) ?>"><i class="fa-solid fa-trash me-1"></i>Request deletion</a><?php endif; ?>
        </div>
        <?php if (!$photos): ?>
            <p class="text-muted mb-0">You have not uploaded any photos yet.</p>
        <?php else: ?>
            <div class="row g-3">
            <?php foreach ($photos as $p): ?>
                <div class="col-6 col-md-4">
                    <img class="thumb" loading="lazy" src="<?= e(photo_url((int)$p['id'])) ?>" alt="<?= e($p['original_name']) ?>">
                    <div class="small mt-1 text-truncate" title="<?= e($p['original_name']) ?>"><?= e($p['original_name']) ?></div>
                    <?= status_badge($p['approval_status']) ?>
                    <?php if ($p['del_pending']): ?><span class="badge bg-secondary">Deletion requested</span><?php endif; ?>
                </div>
            <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div></div>
</div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

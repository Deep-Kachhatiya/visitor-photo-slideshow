<?php
/** Visitor asks for deletion of their photos (handled by api/delete_request.php). */
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$visitor = current_visitor();
if (!$visitor) {
    flash_set('warning', 'To request deletion, first enter your details and Visitor ID on the registration page.');
    redirect('register.php');
}

$st = db()->prepare(
    "SELECT p.*, EXISTS(SELECT 1 FROM deletion_requests d WHERE d.photo_id = p.id AND d.request_status = 'pending') AS del_pending
     FROM photos p WHERE p.visitor_id = ? ORDER BY p.uploaded_at DESC, p.id DESC"
);
$st->execute([$visitor['id']]);
$photos = $st->fetchAll();

$h = db()->prepare('SELECT * FROM deletion_requests WHERE visitor_id = ? ORDER BY created_at DESC LIMIT 20');
$h->execute([$visitor['id']]);
$history = $h->fetchAll();

$pageTitle = 'Request Photo Deletion';
require __DIR__ . '/includes/header.php';
?>
<div class="card shadow-sm mb-4"><div class="card-body p-4">
    <h1 class="h3"><i class="fa-solid fa-trash-can text-danger me-2"></i>Request photo deletion</h1>
    <p class="text-muted">Select the photos you want removed. They are hidden from the slideshow immediately and deleted once an administrator approves your request.</p>

    <?php if (!$photos): ?>
        <p class="mb-0">You have no photos.</p>
    <?php else: ?>
    <form method="post" action="<?= e(url('api/delete_request.php')) ?>">
        <?= csrf_field() ?>
        <div class="row g-3 mb-3">
        <?php foreach ($photos as $p): ?>
            <div class="col-6 col-md-3">
                <label class="d-block">
                    <img class="thumb" loading="lazy" src="<?= e(photo_url((int)$p['id'])) ?>" alt="<?= e($p['original_name']) ?>">
                    <div class="form-check mt-1">
                        <input class="form-check-input" type="checkbox" name="photo_ids[]" value="<?= (int)$p['id'] ?>" <?= $p['del_pending'] ? 'disabled' : '' ?>>
                        <span class="small"><?= $p['del_pending'] ? 'Already requested' : 'Delete this' ?></span>
                    </div>
                </label>
            </div>
        <?php endforeach; ?>
        </div>
        <div class="mb-3">
            <label class="form-label" for="reason">Reason <small class="text-muted">(optional)</small></label>
            <textarea class="form-control" id="reason" name="reason" rows="2" maxlength="500"></textarea>
        </div>
        <button class="btn btn-danger"><i class="fa-solid fa-paper-plane me-1"></i>Send deletion request</button>
    </form>
    <?php endif; ?>
</div></div>

<?php if ($history): ?>
<div class="card shadow-sm"><div class="card-body p-4">
    <h2 class="h5">Your previous requests</h2>
    <div class="table-responsive"><table class="table align-middle mb-0">
        <thead><tr><th>Photo</th><th>Requested</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($history as $r): ?>
            <tr><td><?= e($r['photo_original_name']) ?></td><td><?= e($r['created_at']) ?></td><td><?= status_badge($r['request_status']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
</div></div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
/** Upload success page: shows the result of EACH uploaded file. */
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$data = $_SESSION['upload_results'] ?? null;
unset($_SESSION['upload_results']);       // show only once
if (!$data) {
    redirect('register.php');
}
$okCount   = count(array_filter($data['results'], fn($r) => $r['ok']));
$failCount = count($data['results']) - $okCount;

$pageTitle = 'Upload Result';
require __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center"><div class="col-lg-8">
<div class="card shadow-sm"><div class="card-body p-4">
    <h1 class="h3">
        <?php if ($okCount > 0): ?><i class="fa-solid fa-circle-check text-success me-2"></i>Upload complete
        <?php else: ?><i class="fa-solid fa-circle-xmark text-danger me-2"></i>No photos were uploaded<?php endif; ?>
    </h1>
    <p class="text-muted">
        <?= $data['status'] === 'new' ? 'Welcome, ' : 'Welcome back, ' ?><strong><?= e($data['name']) ?></strong>.
        <?= (int)$okCount ?> photo(s) saved<?= $failCount ? ', ' . (int)$failCount . ' rejected' : '' ?>.
        Saved photos appear on the TV after admin approval.
    </p>
    <p class="mb-1">Your Visitor ID (use it when you come back):</p>
    <div class="visitor-id-box mb-4"><?= e($data['visitor_uid']) ?></div>

    <ul class="list-group mb-4">
    <?php foreach ($data['results'] as $r): ?>
        <li class="list-group-item d-flex justify-content-between align-items-start">
            <div class="me-2">
                <i class="fa-solid <?= $r['ok'] ? 'fa-check text-success' : 'fa-xmark text-danger' ?> me-2"></i><?= e($r['name']) ?>
                <div class="small <?= $r['ok'] ? 'text-muted' : 'text-danger' ?>"><?= e($r['message']) ?></div>
            </div>
            <span class="badge bg-<?= $r['ok'] ? 'success' : 'danger' ?>"><?= $r['ok'] ? 'OK' : 'Failed' ?></span>
        </li>
    <?php endforeach; ?>
    </ul>

    <a class="btn btn-primary" href="<?= e(url('upload.php')) ?>"><i class="fa-solid fa-images me-1"></i>My photos / upload more</a>
    <a class="btn btn-outline-secondary" href="<?= e(url('slideshow.php')) ?>" target="_blank"><i class="fa-solid fa-tv me-1"></i>TV slideshow</a>
    <a class="btn btn-outline-secondary" href="<?= e(url('index.php')) ?>">Home</a>
</div></div>
</div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>

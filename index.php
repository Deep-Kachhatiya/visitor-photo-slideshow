<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Home';
require __DIR__ . '/includes/header.php';
?>
<section class="hero text-center mb-4 shadow">
    <h1 class="display-5 fw-bold">Visitor Photo Slideshow</h1>
    <p class="lead mb-4">Share your photo and see it on the big screen!</p>
    <a href="<?= e(url('register.php')) ?>" class="btn btn-light btn-lg me-2"><i class="fa-solid fa-camera me-2"></i>Register &amp; Upload</a>
    <a href="<?= e(url('slideshow.php')) ?>" target="_blank" class="btn btn-outline-light btn-lg"><i class="fa-solid fa-tv me-2"></i>Open TV Slideshow</a>
</section>

<div class="row g-4 text-center">
    <div class="col-md-4">
        <div class="card h-100 shadow-sm"><div class="card-body p-4">
            <span class="feature-icon mb-3"><i class="fa-solid fa-user-plus"></i></span>
            <h2 class="h5">1. Register</h2>
            <p class="text-muted mb-0">Enter your name (email or mobile is optional) and receive your personal Visitor ID.</p>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 shadow-sm"><div class="card-body p-4">
            <span class="feature-icon mb-3"><i class="fa-solid fa-cloud-arrow-up"></i></span>
            <h2 class="h5">2. Upload photos</h2>
            <p class="text-muted mb-0">Upload up to 10 JPG, PNG or WEBP photos (5 MB each) and give your consent.</p>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 shadow-sm"><div class="card-body p-4">
            <span class="feature-icon mb-3"><i class="fa-solid fa-circle-check"></i></span>
            <h2 class="h5">3. Get approved</h2>
            <p class="text-muted mb-0">After an administrator approves your photo, it appears automatically on the TV.</p>
        </div></div>
    </div>
</div>

<div class="card shadow-sm mt-4"><div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div><i class="fa-solid fa-shield-halved text-primary me-2"></i>Your photos are only shown with your consent. You can ask for removal at any time.</div>
    <a class="btn btn-outline-primary btn-sm" href="<?= e(url('delete_request.php')) ?>">Request photo deletion</a>
</div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>

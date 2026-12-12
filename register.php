<?php
/** Visitor registration + first upload. Returning visitors enter their Visitor ID. */
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Register & Upload';
$extraScripts = ['assets/js/upload.js'];
require __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center"><div class="col-lg-8">
<div class="card shadow-sm"><div class="card-body p-4">
    <h1 class="h3 mb-1"><i class="fa-solid fa-user-plus text-primary me-2"></i>Register &amp; Upload</h1>
    <p class="text-muted">First visit? Leave the Visitor ID empty. Been here before? Enter your Visitor ID and the same email or mobile.</p>

    <div class="js-alert d-none" role="alert"></div>

    <form class="js-upload-form" action="<?= e(url('api/upload.php')) ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="mode" value="register">

        <div class="mb-3">
            <label class="form-label" for="full_name">Full name <span class="text-danger">*</span></label>
            <input class="form-control" id="full_name" name="full_name" maxlength="100" minlength="2" required>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label" for="email">Email <small class="text-muted">(optional)</small></label>
                <input class="form-control" type="email" id="email" name="email" maxlength="190">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="mobile">Mobile number <small class="text-muted">(optional)</small></label>
                <input class="form-control" type="tel" id="mobile" name="mobile" maxlength="20" placeholder="+911234567890">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label" for="visitor_id">Visitor ID <small class="text-muted">(only if you registered before)</small></label>
            <input class="form-control" id="visitor_id" name="visitor_id" maxlength="20" placeholder="VIS-XXXXXXXX" style="text-transform:uppercase">
        </div>

        <div class="mb-3">
            <label class="form-label" for="photos">Photos <small class="text-muted">(JPG, PNG, WEBP &middot; max 5 MB each &middot; up to 10)</small></label>
            <input class="form-control" type="file" id="photos" name="photos[]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple>
        </div>
        <div class="row g-3 mb-3 js-preview"></div>

        <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" id="consent_public" name="consent_public" value="1">
            <label class="form-check-label" for="consent_public">
                I consent to my photo(s) being displayed publicly on the slideshow screen. <small class="text-muted">(required when uploading photos)</small>
            </label>
        </div>
        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" id="consent_name" name="consent_name" value="1">
            <label class="form-check-label" for="consent_name">I also consent to my <strong>name</strong> being shown with my photo(s). <small class="text-muted">(optional)</small></label>
        </div>

        <div class="progress mb-3 d-none js-progress"><div class="progress-bar progress-bar-striped progress-bar-animated" style="width:0%"></div></div>
        <button class="btn btn-primary btn-lg w-100" type="submit"><i class="fa-solid fa-paper-plane me-2"></i>Submit</button>
    </form>
</div></div>
</div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>

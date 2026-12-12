<?php
/** Public TV slideshow page (dark, full-screen friendly). Data comes from api/slideshow.php. */
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
session_write_close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TV Slideshow | Visitor Photo Slideshow</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="<?= e(url('assets/css/style.css')) ?>" rel="stylesheet">
</head>
<body class="tv-body" data-api="<?= e(url('api/slideshow.php')) ?>">
    <div class="tv-stage">
        <img id="slideA" class="tv-slide" alt="">
        <img id="slideB" class="tv-slide" alt="">
    </div>
    <div id="message" class="tv-message"><div>Loading&hellip;</div></div>
    <div id="caption" class="tv-caption"></div>
    <div id="counter" class="tv-counter"></div>
    <div class="tv-controls">
        <button id="fsBtn" class="btn btn-light btn-lg" title="Full screen (F)"><i class="fa-solid fa-expand"></i></button>
    </div>
    <script src="<?= e(url('assets/js/slideshow.js')) ?>"></script>
</body>
</html>

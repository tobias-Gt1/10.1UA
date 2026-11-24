<?php
/**
 * Ontmoet de Oudegracht – webapplicatie voor bezoekers (digibord / touchscreen).
 * De inhoud komt uit het CMS en wordt als JSON in de pagina gezet.
 */
declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

try {
    $content = Content::forApp();
} catch (Throwable $e) {
    log_error($e);
    http_response_code(503);
    header('Retry-After: 60');
    require APP_ROOT . '/app/views/unavailable.php';
    exit;
}

$s = $content['settings'];
$lang = $s['defaultLang'];
$json = json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
$v = static fn (string $file): string => $file . '?v=' . filemtime(PUBLIC_ROOT . '/' . $file);
?>
<!doctype html>
<html lang="<?= e($lang) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= e($s['title'][$lang]) ?> – Het Utrechts Archief</title>
    <meta name="description" content="<?= e($s['subtitle'][$lang]) ?>">
    <meta name="theme-color" content="#010044">
    <link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="<?= e($v('assets/vendor/leaflet/leaflet.css')) ?>">
    <link rel="stylesheet" href="<?= e($v('assets/css/app.css')) ?>">
</head>
<body class="is-loading">
<a class="skip-link" href="#info" data-i18n="skipToInfo">Ga naar de informatie</a>

<header class="topbar">
    <div class="brand">
        <img class="brand__logo" src="assets/img/hua-logo-wit.svg" alt="Het Utrechts Archief" width="160" height="148">
        <div class="brand__text">
            <h1 class="brand__title" data-content="title"><?= e($s['title'][$lang]) ?></h1>
            <p class="brand__subtitle" data-content="subtitle"><?= e($s['subtitle'][$lang]) ?></p>
        </div>
    </div>
    <nav class="toolbar" aria-label="Opties" data-i18n-label="options">
        <button type="button" class="tool" id="btn-lang" lang="en">
            <svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.7 3.8 5.7 3.8 9s-1.3 6.3-3.8 9c-2.5-2.7-3.8-5.7-3.8-9S9.5 5.7 12 3z"/></svg>
            <span class="tool__label" data-i18n="otherLanguage">English</span>
        </button>
        <button type="button" class="tool" id="btn-sound" aria-pressed="true">
            <svg class="icon icon--sound-on" aria-hidden="true" viewBox="0 0 24 24"><path d="M4 9v6h4l5 4V5L8 9H4z"/><path d="M16.5 8.5a5 5 0 0 1 0 7M19 6a8.5 8.5 0 0 1 0 12"/></svg>
            <svg class="icon icon--sound-off" aria-hidden="true" viewBox="0 0 24 24"><path d="M4 9v6h4l5 4V5L8 9H4z"/><path d="M17 9l5 6M22 9l-5 6"/></svg>
            <span class="tool__label" data-i18n="sound">Geluid</span>
        </button>
        <button type="button" class="tool" id="btn-quiz">
            <svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.3-1 .9-1 1.6V14"/><circle cx="12" cy="17.2" r=".6"/></svg>
            <span class="tool__label" data-i18n="quiz">Quiz</span>
        </button>
        <button type="button" class="tool" id="btn-help">
            <svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M5 4h14v12H9l-4 4z"/><path d="M9 9h6M9 12h4"/></svg>
            <span class="tool__label" data-i18n="help">Uitleg</span>
        </button>
        <button type="button" class="tool" id="btn-colofon">
            <svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 11v6"/><circle cx="12" cy="7.5" r=".6"/></svg>
            <span class="tool__label" data-i18n="about">Colofon</span>
        </button>
    </nav>
</header>

<main class="stage" id="main">
    <section class="film" aria-labelledby="film-heading">
        <h2 id="film-heading" class="visually-hidden" data-i18n="filmHeading">De film uit 1929</h2>
        <div class="video-frame" id="video-frame">
            <video id="video" playsinline muted autoplay loop preload="auto"
                   poster="<?= e($s['poster']) ?>" aria-describedby="video-description">
                <source src="<?= e($s['video']) ?>" type="video/mp4">
            </video>
            <p id="video-description" class="visually-hidden" data-i18n="videoDescription">Stomme film uit 1929, opgenomen vanaf een varende boot op de Oudegracht, van de Gaardbrug tot onder het stadhuis. De tekst naast de film vertelt wat je ziet.</p>
            <div class="now-badge" id="now-badge" aria-hidden="true">
                <span class="code-badge" id="now-code"></span>
                <span class="now-badge__title" id="now-title"></span>
            </div>
            <span class="year-stamp" aria-hidden="true">1929</span>
            <div class="sail-overlay" id="sail-overlay" hidden>
                <svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M3 17h18l-2.5 3.5h-13zM12 3v12M12 4l6 9h-6"/></svg>
                <span id="sail-text"></span>
            </div>
            <div class="play-flash" id="play-flash" aria-hidden="true"></div>
            <p class="drag-hint" aria-hidden="true">
                <span>◀</span><span data-i18n="dragHint">Sleep over de film om te varen</span><span>▶</span>
            </p>
        </div>

        <div class="controls">
            <button type="button" class="control" id="btn-back" data-i18n-label="back10">
                <svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M11 6L5 12l6 6M19 6l-6 6 6 6"/></svg>
            </button>
            <button type="button" class="control control--primary" id="btn-play">
                <svg class="icon icon--pause" aria-hidden="true" viewBox="0 0 24 24"><path d="M8 5v14M16 5v14"/></svg>
                <svg class="icon icon--play" aria-hidden="true" viewBox="0 0 24 24"><path d="M7 4.5v15L19.5 12z"/></svg>
            </button>
            <button type="button" class="control" id="btn-forward" data-i18n-label="forward10">
                <svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M13 6l6 6-6 6M5 6l6 6-6 6"/></svg>
            </button>
            <div class="timeline">
                <input type="range" id="scrub" min="0" max="183" step="0.1" value="0" data-i18n-label="position">
                <div class="timeline__marks" id="timeline-marks" aria-hidden="true"></div>
            </div>
            <p class="time" aria-hidden="true"><span id="time-current">0:00</span> / <span id="time-total">3:03</span></p>
        </div>

        <nav class="chapters" aria-labelledby="chapters-heading">
            <h2 id="chapters-heading" class="chapters__heading" data-i18n="chaptersHeading">Vaar naar</h2>
            <ol class="chapters__list" id="chapter-list"></ol>
        </nav>
    </section>

    <aside class="side">
        <section class="map-panel" aria-labelledby="map-heading">
            <div class="panel-head">
                <h2 id="map-heading" class="panel-title" data-i18n="mapHeading">Waar vaar je?</h2>
                <button type="button" class="chip" id="btn-follow" aria-pressed="true">
                    <svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M12 2v4M12 18v4M2 12h4M18 12h4"/></svg>
                    <span data-i18n="followBoat">Volg de boot</span>
                </button>
            </div>
            <div class="map" id="map"></div>
            <p class="map-help" data-i18n="mapHelp">Tik op een nummer om ernaartoe te varen.</p>
        </section>

        <section class="info-panel" id="info" tabindex="-1" aria-labelledby="info-title">
            <p class="info-kicker" data-i18n="nowPassing">Je vaart nu langs</p>
            <h2 class="info-title" id="info-title"><span class="code-badge" id="info-code"></span> <span id="info-name"></span></h2>
            <div class="info-body" id="info-text"></div>
            <ul class="gallery" id="gallery"></ul>
            <div class="info-nav">
                <button type="button" class="chip" id="btn-prev-loc">
                    <svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M15 5l-7 7 7 7"/></svg>
                    <span data-i18n="previousPlace">Vorige plek</span>
                </button>
                <button type="button" class="chip" id="btn-next-loc">
                    <span data-i18n="nextPlace">Volgende plek</span>
                    <svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </section>
    </aside>
</main>

<div id="live" class="visually-hidden" aria-live="polite" aria-atomic="true"></div>

<!-- Introductie (ook het ‘wachtscherm’ als niemand de applicatie gebruikt) -->
<dialog class="dialog dialog--intro" id="intro-dialog" aria-labelledby="intro-title">
    <div class="dialog__stripes" aria-hidden="true"></div>
    <h2 class="dialog__title" id="intro-title" data-content="introTitle"><?= e($s['introTitle'][$lang]) ?></h2>
    <p class="intro__text" data-content="introText"><?= e($s['introText'][$lang]) ?></p>
    <ol class="steps">
        <li class="step">
            <svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="1"/><path d="M10 9v6l5-3z"/></svg>
            <span data-i18n="step1">Kijk de film van de vaartocht</span>
        </li>
        <li class="step">
            <svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M9 4L3 6v14l6-2 6 2 6-2V4l-6 2-6-2zM9 4v14M15 6v14"/></svg>
            <span data-i18n="step2">Volg de boot op de kaart</span>
        </li>
        <li class="step">
            <svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M9 11V5a1.5 1.5 0 0 1 3 0v5l5.2 1a2 2 0 0 1 1.6 2.3L18 19H10l-4-5 1.2-1.1a1.5 1.5 0 0 1 1.8-.2z"/></svg>
            <span data-i18n="step3">Tik op een nummer en vaar erheen</span>
        </li>
    </ol>
    <div class="dialog__actions">
        <button type="button" class="button button--primary button--large" id="btn-start" data-i18n="start">Start de vaartocht</button>
        <button type="button" class="button button--ghost" id="btn-intro-lang" lang="en" data-i18n="otherLanguageLong">In English</button>
    </div>
    <p class="intro__tap" aria-hidden="true" data-i18n="tapToStart">Tik om te beginnen</p>
</dialog>

<dialog class="dialog" id="colofon-dialog" aria-labelledby="colofon-title">
    <button type="button" class="dialog__close" data-close data-i18n-label="close">
        <svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
    </button>
    <img class="colofon__logo" src="assets/img/hua-logo-paars.svg" alt="Het Utrechts Archief" width="160" height="148">
    <h2 class="dialog__title" id="colofon-title" data-i18n="aboutTitle">Over deze applicatie</h2>
    <div class="colofon__text" id="colofon-text"></div>
</dialog>

<dialog class="dialog dialog--quiz" id="quiz-dialog" aria-labelledby="quiz-title">
    <button type="button" class="dialog__close" data-close data-i18n-label="close">
        <svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
    </button>
    <p class="quiz__progress" id="quiz-progress"></p>
    <h2 class="dialog__title" id="quiz-title"></h2>
    <div class="quiz__answers" id="quiz-answers"></div>
    <p class="quiz__feedback" id="quiz-feedback" role="status"></p>
    <div class="dialog__actions" id="quiz-actions"></div>
</dialog>

<dialog class="dialog dialog--lightbox" id="lightbox" aria-labelledby="lightbox-caption">
    <button type="button" class="dialog__close" data-close data-i18n-label="close">
        <svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
    </button>
    <div class="zoom-stage" id="zoom-stage" tabindex="0" data-i18n-label="zoomStage">
        <img id="lightbox-image" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" alt="" draggable="false">
    </div>
    <div class="lightbox__bar">
        <div class="lightbox__zoom">
            <button type="button" class="control" id="zoom-out" data-i18n-label="zoomOut"><svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5L21 21M7.5 10.5h6"/></svg></button>
            <button type="button" class="control" id="zoom-reset" data-i18n-label="zoomReset"><svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg></button>
            <button type="button" class="control" id="zoom-in" data-i18n-label="zoomIn"><svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5L21 21M7.5 10.5h6M10.5 7.5v6"/></svg></button>
        </div>
        <div class="lightbox__text">
            <p class="lightbox__caption" id="lightbox-caption"></p>
            <p class="lightbox__alt" id="lightbox-alt"></p>
        </div>
        <div class="lightbox__qr" id="lightbox-qr" hidden>
            <div class="qr" id="qr-code"></div>
            <p data-i18n="scanQr">Scan en bekijk dit beeld thuis in het archief</p>
        </div>
        <div class="lightbox__nav">
            <button type="button" class="control" id="lightbox-prev" data-i18n-label="previousImage"><svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M15 5l-7 7 7 7"/></svg></button>
            <span id="lightbox-count" class="lightbox__count"></span>
            <button type="button" class="control" id="lightbox-next" data-i18n-label="nextImage"><svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg></button>
        </div>
    </div>
</dialog>

<noscript><p class="noscript">Deze applicatie heeft JavaScript nodig.</p></noscript>

<script type="application/json" id="app-content"><?= $json ?></script>
<script src="<?= e($v('assets/vendor/leaflet/leaflet.js')) ?>"></script>
<script src="<?= e($v('assets/vendor/qrcode/qrcode.js')) ?>"></script>
<script type="module" src="<?= e($v('assets/js/app.js')) ?>"></script>
</body>
</html>

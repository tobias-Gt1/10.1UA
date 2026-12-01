<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/app/admin.php';

$user = Auth::requireLogin();

$stats = Database::one(
    'SELECT
        (SELECT COUNT(*) FROM locations) AS locations,
        (SELECT COUNT(*) FROM locations WHERE is_published = 1) AS published,
        (SELECT COUNT(*) FROM images WHERE file_path IS NOT NULL) AS images,
        (SELECT COUNT(*) FROM images WHERE file_path IS NULL) AS missing,
        (SELECT COUNT(*) FROM quiz_questions WHERE is_published = 1) AS quiz,
        (SELECT COUNT(*) FROM route_keyframes) AS keyframes'
);
$missing = Database::all(
    'SELECT l.id, l.code, l.title_nl, COUNT(i.id) AS n
     FROM images i JOIN locations l ON l.id = i.location_id
     WHERE i.file_path IS NULL GROUP BY l.id, l.code, l.title_nl ORDER BY l.time_start'
);
$untranslated = Database::all("SELECT id, code, title_nl FROM locations WHERE title_en = '' OR text_en = '' ORDER BY time_start");

admin_header('Overzicht', $user, 'index.php');
?>
<h1>Welkom, <?= e($user['display_name']) ?></h1>
<p class="lead">Hier beheer je de inhoud van de applicatie ‘Ontmoet de Oudegracht’. Wijzigingen zijn direct zichtbaar; het scherm in de tentoonstelling ververst zichzelf als niemand het gebruikt.</p>

<ul class="stats">
    <li class="stat"><span class="stat__number"><?= (int) $stats['published'] ?></span> zichtbare punten <span class="stat__sub">(van <?= (int) $stats['locations'] ?>)</span></li>
    <li class="stat"><span class="stat__number"><?= (int) $stats['images'] ?></span> afbeeldingen</li>
    <li class="stat"><span class="stat__number"><?= (int) $stats['quiz'] ?></span> quizvragen</li>
    <li class="stat"><span class="stat__number"><?= (int) $stats['keyframes'] ?></span> ijkpunten vaarroute</li>
</ul>

<?php if ($missing !== []): ?>
<section class="card card--attention">
    <h2>Nog te doen: archiefbeelden uploaden</h2>
    <p><?= (int) $stats['missing'] ?> archiefbeelden uit het bronmateriaal hebben nog geen bestand. Download het beeld via de link naar de archiefcollectie en upload het bij het punt. Tot die tijd wordt het beeld niet getoond.</p>
    <ul>
        <?php foreach ($missing as $row): ?>
            <li><a href="location-edit.php?id=<?= (int) $row['id'] ?>#afbeeldingen"><?= e($row['code'] . ' – ' . $row['title_nl']) ?></a>: <?= (int) $row['n'] ?> beeld<?= (int) $row['n'] === 1 ? '' : 'en' ?></li>
        <?php endforeach; ?>
    </ul>
</section>
<?php endif; ?>

<?php if ($untranslated !== []): ?>
<section class="card card--attention">
    <h2>Nog te vertalen naar het Engels</h2>
    <ul>
        <?php foreach ($untranslated as $row): ?>
            <li><a href="location-edit.php?id=<?= (int) $row['id'] ?>"><?= e($row['code'] . ' – ' . $row['title_nl']) ?></a></li>
        <?php endforeach; ?>
    </ul>
</section>
<?php endif; ?>

<section class="tiles">
    <a class="tile" href="locations.php"><strong>Punten &amp; afbeeldingen</strong><span>Teksten, tijdstippen, plek op de kaart en beelden per brug of werf.</span></a>
    <a class="tile" href="route.php"><strong>Vaarroute</strong><span>Waar is de boot op welk moment in de film?</span></a>
    <a class="tile" href="quiz.php"><strong>Quiz</strong><span>Vragen voor families, met drie antwoorden.</span></a>
    <a class="tile" href="settings.php"><strong>Teksten &amp; instellingen</strong><span>Introductie, colofon, taal, geluid, wachtscherm en film.</span></a>
</section>
<?php
admin_footer();

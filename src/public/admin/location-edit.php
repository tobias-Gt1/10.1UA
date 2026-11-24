<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/app/admin.php';

$user = Auth::requireLogin();
$id = query_int('id');
$location = $id > 0 ? Database::one('SELECT * FROM locations WHERE id = ?', [$id]) : null;
if ($id > 0 && $location === null) {
    flash('error', 'Dit punt bestaat niet (meer).');
    redirect('locations.php');
}

$values = $location ?? [
    'code' => '', 'title_nl' => '', 'title_en' => '', 'text_nl' => '', 'text_en' => '',
    'time_start' => 0, 'lat' => '', 'lng' => '', 'is_published' => 1,
];
$values['time_text'] = format_time((float) $values['time_start']);
$errors = [];

if (is_post()) {
    Csrf::verify();
    $values = [
        'code'         => post_string('code', 10),
        'title_nl'     => post_string('title_nl', 150),
        'title_en'     => post_string('title_en', 150),
        'text_nl'      => post_string('text_nl', 5000),
        'text_en'      => post_string('text_en', 5000),
        'time_text'    => post_string('time_start', 12),
        'lat'          => post_string('lat', 20),
        'lng'          => post_string('lng', 20),
        'is_published' => isset($_POST['is_published']) ? 1 : 0,
    ];

    if ($values['code'] === '') {
        $errors['code'] = 'Vul een nummer of korte code in, bijvoorbeeld 2 of 2a.';
    }
    if ($values['title_nl'] === '') {
        $errors['title_nl'] = 'Vul een Nederlandse titel in.';
    }
    if ($values['text_nl'] === '') {
        $errors['text_nl'] = 'Vul de Nederlandse informatietekst in.';
    }
    $time = parse_time($values['time_text']);
    if ($time === null || $time > 3600) {
        $errors['time_start'] = 'Vul het tijdstip in als minuten:seconden, bijvoorbeeld 1:20.';
    }
    $lat = parse_coordinate($values['lat'], 50.0, 54.0);
    $lng = parse_coordinate($values['lng'], 3.0, 8.0);
    if ($lat === null || $lng === null) {
        $errors['lat'] = 'Kies de plek op de kaart (klik op de kaart).';
    }

    if ($errors === []) {
        $params = [$values['code'], $values['title_nl'], $values['title_en'], $values['text_nl'], $values['text_en'], $time, $lat, $lng, $values['is_published']];
        try {
            if ($location === null) {
                Database::query(
                    'INSERT INTO locations (code, title_nl, title_en, text_nl, text_en, time_start, lat, lng, is_published) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    $params
                );
                $id = Database::lastId();
                flash('success', 'Het punt is toegevoegd. Voeg nu afbeeldingen toe.');
            } else {
                Database::query(
                    'UPDATE locations SET code = ?, title_nl = ?, title_en = ?, text_nl = ?, text_en = ?, time_start = ?, lat = ?, lng = ?, is_published = ? WHERE id = ?',
                    [...$params, $id]
                );
                flash('success', 'De wijzigingen zijn opgeslagen.');
            }
            redirect('location-edit.php?id=' . $id);
        } catch (Throwable $e) {
            log_error($e);
            $errors['code'] = 'Opslaan is niet gelukt. Probeer het opnieuw.';
        }
    }
}

$images = $location ? Database::all('SELECT * FROM images WHERE location_id = ? ORDER BY sort_order, id', [$id]) : [];
$others = Database::all('SELECT id, code, lat, lng FROM locations WHERE id <> ? ORDER BY time_start', [$id]);
$mapContext = [
    'shape'  => json_decode(Settings::get('route_shape'), true) ?: [],
    'others' => array_map(static fn ($o) => ['code' => $o['code'], 'lat' => (float) $o['lat'], 'lng' => (float) $o['lng']], $others),
];

$title = $location ? 'Punt bewerken: ' . $location['title_nl'] : 'Nieuw punt';
admin_header($title, $user, 'locations.php');
?>
<p><a href="locations.php">← Terug naar alle punten</a></p>
<h1><?= e($title) ?></h1>

<?php error_summary($errors); ?>

<form method="post" class="form" novalidate>
    <?= Csrf::field() ?>

    <section class="card">
        <h2>Tekst</h2>
        <div class="field field--short">
            <label for="code">Nummer / code</label>
            <p class="hint" id="code-hint">Wordt getoond op de kaart, bijvoorbeeld 1, 1a of Start.</p>
            <input type="text" id="code" name="code" maxlength="10" value="<?= e($values['code']) ?>" required aria-describedby="code-hint"<?= invalid_attr($errors, 'code') ?>>
            <?= field_error($errors, 'code') ?>
        </div>
        <div class="columns">
            <fieldset class="lang-block">
                <legend>Nederlands</legend>
                <div class="field">
                    <label for="title_nl">Titel</label>
                    <input type="text" id="title_nl" name="title_nl" maxlength="150" value="<?= e($values['title_nl']) ?>" required<?= invalid_attr($errors, 'title_nl') ?>>
                    <?= field_error($errors, 'title_nl') ?>
                </div>
                <div class="field">
                    <label for="text_nl">Informatietekst</label>
                    <p class="hint">Houd het kort en begrijpelijk voor families. Een lege regel begint een nieuwe alinea.</p>
                    <textarea id="text_nl" name="text_nl" rows="9" maxlength="5000" required data-counter<?= invalid_attr($errors, 'text_nl') ?>><?= e($values['text_nl']) ?></textarea>
                    <?= field_error($errors, 'text_nl') ?>
                </div>
            </fieldset>
            <fieldset class="lang-block" lang="en">
                <legend lang="nl">Engels</legend>
                <div class="field">
                    <label for="title_en" lang="nl">Titel (Engels)</label>
                    <input type="text" id="title_en" name="title_en" maxlength="150" value="<?= e($values['title_en']) ?>">
                </div>
                <div class="field">
                    <label for="text_en" lang="nl">Informatietekst (Engels)</label>
                    <p class="hint" lang="nl">Leeg laten? Dan wordt de Nederlandse tekst getoond.</p>
                    <textarea id="text_en" name="text_en" rows="9" maxlength="5000" data-counter><?= e($values['text_en']) ?></textarea>
                </div>
            </fieldset>
        </div>
    </section>

    <section class="card">
        <h2>Moment in de film</h2>
        <div class="columns">
            <div>
                <video class="preview-video" id="preview-video" src="../<?= e(Settings::get('video_path')) ?>" controls preload="metadata" muted></video>
            </div>
            <div>
                <div class="field field--short">
                    <label for="time_start">Tijdstip (minuten:seconden)</label>
                    <p class="hint" id="time-hint">Vanaf dit moment in de film verschijnt de informatie.</p>
                    <input type="text" id="time_start" name="time_start" inputmode="decimal" value="<?= e($values['time_text']) ?>" required aria-describedby="time-hint"<?= invalid_attr($errors, 'time_start') ?>>
                    <?= field_error($errors, 'time_start') ?>
                </div>
                <div class="button-row">
                    <button type="button" class="button" data-video-take="time_start" data-video="preview-video">Neem tijd van de video over</button>
                    <button type="button" class="button" data-video-show="time_start" data-video="preview-video">Toon dit moment in de video</button>
                </div>
            </div>
        </div>
    </section>

    <section class="card">
        <h2>Plek op de kaart</h2>
        <p class="hint">Klik op de kaart of sleep de speld naar de juiste plek. De stippellijn is de vaarroute.</p>
        <div class="picker-map" data-map-picker data-lat="lat" data-lng="lng" data-context="map-context" role="application" aria-label="Kaart: klik om de plek te kiezen"></div>
        <div class="columns columns--narrow">
            <div class="field">
                <label for="lat">Breedtegraad</label>
                <input type="text" id="lat" name="lat" inputmode="decimal" value="<?= e((string) $values['lat']) ?>"<?= invalid_attr($errors, 'lat') ?>>
                <?= field_error($errors, 'lat') ?>
            </div>
            <div class="field">
                <label for="lng">Lengtegraad</label>
                <input type="text" id="lng" name="lng" inputmode="decimal" value="<?= e((string) $values['lng']) ?>">
            </div>
        </div>
        <script type="application/json" id="map-context"><?= json_for_page($mapContext) ?></script>
    </section>

    <section class="card">
        <div class="field field--check">
            <input type="checkbox" id="is_published" name="is_published" value="1"<?= (int) $values['is_published'] === 1 ? ' checked' : '' ?>>
            <label for="is_published">Zichtbaar in de applicatie</label>
        </div>
        <button type="submit" class="button button--primary"><?= $location ? 'Wijzigingen opslaan' : 'Punt toevoegen' ?></button>
    </section>
</form>

<?php if ($location !== null): ?>
<section class="card" id="afbeeldingen" aria-labelledby="images-heading">
    <h2 id="images-heading">Afbeeldingen</h2>
    <p>Bezoekers kunnen deze afbeeldingen aantikken om ze groot te bekijken en in te zoomen. De eerste afbeelding staat vooraan.</p>

    <?php if ($images !== []): ?>
    <ol class="image-list">
        <?php foreach ($images as $index => $image): ?>
        <li class="image-item<?= $image['file_path'] === null ? ' image-item--missing' : '' ?>">
            <?php if ($image['file_path'] !== null): ?>
                <img src="../<?= e($image['file_path']) ?>" alt="" class="image-item__thumb">
            <?php else: ?>
                <div class="image-item__thumb image-item__thumb--empty"><span>Nog geen bestand</span></div>
            <?php endif; ?>
            <div class="image-item__body">
                <p class="image-item__caption"><?= e($image['caption_nl'] ?: $image['alt_nl']) ?></p>
                <p class="hint">Alt-tekst: <?= e($image['alt_nl']) ?></p>
                <?php if ($image['file_path'] === null): ?>
                    <p class="badge badge--warning">Download dit beeld uit de collectie en upload het via ‘Bewerken’.</p>
                <?php endif; ?>
                <?php if ($image['source_url'] !== ''): ?>
                    <p><a href="<?= e($image['source_url']) ?>" target="_blank" rel="noopener">Bekijk in de archiefcollectie<span class="visually-hidden"> (opent in een nieuw tabblad)</span></a></p>
                <?php endif; ?>
            </div>
            <div class="image-item__actions">
                <a class="button button--small" href="image-edit.php?id=<?= (int) $image['id'] ?>">Bewerken<?= $image['file_path'] === null ? ' / uploaden' : '' ?></a>
                <form method="post" action="images.php" class="inline-form">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="id" value="<?= (int) $image['id'] ?>">
                    <button type="submit" name="action" value="up" class="button button--small"<?= $index === 0 ? ' disabled' : '' ?>>↑<span class="visually-hidden"> Naar voren</span></button>
                    <button type="submit" name="action" value="down" class="button button--small"<?= $index === count($images) - 1 ? ' disabled' : '' ?>>↓<span class="visually-hidden"> Naar achteren</span></button>
                </form>
                <form method="post" action="images.php" class="inline-form" data-confirm="Weet je zeker dat je deze afbeelding wilt verwijderen?">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="id" value="<?= (int) $image['id'] ?>">
                    <button type="submit" name="action" value="delete" class="button button--small button--danger">Verwijderen</button>
                </form>
            </div>
        </li>
        <?php endforeach; ?>
    </ol>
    <?php else: ?>
        <p>Dit punt heeft nog geen afbeeldingen.</p>
    <?php endif; ?>

    <p><a class="button button--primary" href="image-edit.php?location_id=<?= (int) $id ?>">+ Afbeelding toevoegen</a></p>
</section>
<?php endif; ?>
<?php
admin_footer();

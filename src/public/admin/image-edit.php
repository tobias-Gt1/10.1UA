<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/app/admin.php';

$user = Auth::requireLogin();
$id = query_int('id');
$image = $id > 0 ? Database::one('SELECT * FROM images WHERE id = ?', [$id]) : null;
$locationId = $image ? (int) $image['location_id'] : query_int('location_id');
$location = Database::one('SELECT id, code, title_nl FROM locations WHERE id = ?', [$locationId]);

if (($id > 0 && $image === null) || $location === null) {
    flash('error', 'Deze afbeelding of dit punt bestaat niet (meer).');
    redirect('locations.php');
}

$values = $image ?? ['alt_nl' => '', 'alt_en' => '', 'caption_nl' => '', 'caption_en' => '', 'source_url' => '', 'file_path' => null];
$errors = [];

if (is_post()) {
    Csrf::verify();
    $values = [
        'alt_nl'     => post_string('alt_nl', 255),
        'alt_en'     => post_string('alt_en', 255),
        'caption_nl' => post_string('caption_nl', 255),
        'caption_en' => post_string('caption_en', 255),
        'source_url' => post_string('source_url', 255),
        'file_path'  => $image['file_path'] ?? null,
    ];

    if ($values['alt_nl'] === '') {
        $errors['alt_nl'] = 'Beschrijf wat er op de afbeelding te zien is (nodig voor bezoekers die slecht zien).';
    }
    if ($values['source_url'] !== '' && (!filter_var($values['source_url'], FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $values['source_url']))) {
        $errors['source_url'] = 'Vul een volledige link in die begint met https://';
    }
    $hasUpload = Upload::wasSent('file');
    if (!$hasUpload && $values['file_path'] === null && $image === null) {
        $errors['file'] = 'Kies een afbeelding om te uploaden.';
    }

    $newFile = null;
    if ($errors === [] && $hasUpload) {
        try {
            $newFile = Upload::image($_FILES['file']);
        } catch (RuntimeException $e) {
            $errors['file'] = $e->getMessage();
        }
    }

    if ($errors === []) {
        try {
            if ($newFile !== null) {
                Upload::delete($values['file_path']);
                $values['file_path'] = $newFile;
            }
            $params = [$values['file_path'], $values['alt_nl'], $values['alt_en'], $values['caption_nl'], $values['caption_en'], $values['source_url']];
            if ($image === null) {
                $sort = (int) (Database::one('SELECT COALESCE(MAX(sort_order), -1) + 1 AS n FROM images WHERE location_id = ?', [$locationId])['n'] ?? 0);
                Database::query(
                    'INSERT INTO images (file_path, alt_nl, alt_en, caption_nl, caption_en, source_url, location_id, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                    [...$params, $locationId, $sort]
                );
                flash('success', 'De afbeelding is toegevoegd.');
            } else {
                Database::query(
                    'UPDATE images SET file_path = ?, alt_nl = ?, alt_en = ?, caption_nl = ?, caption_en = ?, source_url = ? WHERE id = ?',
                    [...$params, $id]
                );
                flash('success', 'De afbeelding is opgeslagen.');
            }
            redirect('location-edit.php?id=' . $locationId . '#afbeeldingen');
        } catch (Throwable $e) {
            log_error($e);
            Upload::delete($newFile);
            $errors['file'] = 'Opslaan is niet gelukt. Probeer het opnieuw.';
        }
    } elseif ($newFile !== null) {
        Upload::delete($newFile);
    }
}

$title = $image ? 'Afbeelding bewerken' : 'Afbeelding toevoegen';
admin_header($title, $user, 'locations.php');
$maxMb = round((int) config('max_image_bytes', 8 * 1024 * 1024) / 1024 / 1024);
?>
<p><a href="location-edit.php?id=<?= (int) $locationId ?>#afbeeldingen">← Terug naar <?= e($location['code'] . ' ' . $location['title_nl']) ?></a></p>
<h1><?= e($title) ?></h1>
<p class="lead">Bij punt <strong><?= e($location['code'] . ' – ' . $location['title_nl']) ?></strong></p>

<?php error_summary($errors); ?>

<form method="post" enctype="multipart/form-data" class="form" novalidate>
    <?= Csrf::field() ?>
    <section class="card">
        <h2>Bestand</h2>
        <?php if ($values['file_path'] !== null): ?>
            <img src="../<?= e($values['file_path']) ?>" alt="Huidige afbeelding" class="current-image">
        <?php elseif ($values['source_url'] !== ''): ?>
            <p class="notice notice--info">
                Dit archiefbeeld heeft nog geen bestand.
                <a href="<?= e($values['source_url']) ?>" target="_blank" rel="noopener">Open het beeld in de archiefcollectie<span class="visually-hidden"> (opent in een nieuw tabblad)</span></a>,
                download het en upload het hieronder.
            </p>
        <?php endif; ?>
        <div class="field">
            <label for="file"><?= $values['file_path'] !== null ? 'Vervang door een ander bestand (optioneel)' : 'Kies een afbeelding' ?></label>
            <p class="hint" id="file-hint">JPG, PNG of WebP, maximaal <?= (int) $maxMb ?> MB. Grote foto’s worden automatisch verkleind.</p>
            <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp" aria-describedby="file-hint"<?= invalid_attr($errors, 'file') ?>>
            <?= field_error($errors, 'file') ?>
        </div>
    </section>

    <section class="card">
        <h2>Beschrijving</h2>
        <div class="columns">
            <fieldset class="lang-block">
                <legend>Nederlands</legend>
                <div class="field">
                    <label for="alt_nl">Alt-tekst: wat is er te zien?</label>
                    <p class="hint" id="alt-hint">Bijvoorbeeld: ‘Vissers verkopen vis op de Kalisbrug, rond 1900’.</p>
                    <input type="text" id="alt_nl" name="alt_nl" maxlength="255" value="<?= e($values['alt_nl']) ?>" required aria-describedby="alt-hint"<?= invalid_attr($errors, 'alt_nl') ?>>
                    <?= field_error($errors, 'alt_nl') ?>
                </div>
                <div class="field">
                    <label for="caption_nl">Bijschrift (optioneel)</label>
                    <input type="text" id="caption_nl" name="caption_nl" maxlength="255" value="<?= e($values['caption_nl']) ?>">
                </div>
            </fieldset>
            <fieldset class="lang-block">
                <legend>Engels</legend>
                <div class="field">
                    <label for="alt_en">Alt-tekst (Engels)</label>
                    <input type="text" id="alt_en" name="alt_en" maxlength="255" value="<?= e($values['alt_en']) ?>" lang="en">
                </div>
                <div class="field">
                    <label for="caption_en">Bijschrift (Engels)</label>
                    <input type="text" id="caption_en" name="caption_en" maxlength="255" value="<?= e($values['caption_en']) ?>" lang="en">
                </div>
            </fieldset>
        </div>
        <div class="field">
            <label for="source_url">Link naar het beeld in de archiefcollectie (optioneel)</label>
            <p class="hint" id="source-hint">Bezoekers zien hiervan een QR-code, zodat ze het beeld thuis kunnen bekijken.</p>
            <input type="url" id="source_url" name="source_url" maxlength="255" value="<?= e($values['source_url']) ?>" placeholder="https://hetutrechtsarchief.nl/beeld/..." aria-describedby="source-hint"<?= invalid_attr($errors, 'source_url') ?>>
            <?= field_error($errors, 'source_url') ?>
        </div>
        <button type="submit" class="button button--primary">Opslaan</button>
    </section>
</form>
<?php
admin_footer();

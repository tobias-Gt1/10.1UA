<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/app/admin.php';

$user = Auth::requireLogin();
$errors = [];
$textKeys = [
    'site_title_nl' => 150, 'site_title_en' => 150, 'site_subtitle_nl' => 200, 'site_subtitle_en' => 200,
    'intro_title_nl' => 150, 'intro_title_en' => 150, 'intro_text_nl' => 1000, 'intro_text_en' => 1000,
    'colofon_text_nl' => 4000, 'colofon_text_en' => 4000,
];
$values = Settings::all();
const ORIGINAL_VIDEO = 'assets/video/oudegracht-1929.mp4';

if (is_post()) {
    Csrf::verify();
    foreach ($textKeys as $key => $max) {
        $values[$key] = post_string($key, $max);
    }
    $values['idle_timeout'] = (string) post_int('idle_timeout');
    $values['sound_default'] = isset($_POST['sound_default']) ? '1' : '0';
    $values['default_lang'] = post_string('default_lang') === 'en' ? 'en' : 'nl';

    foreach (['site_title_nl' => 'de titel', 'intro_title_nl' => 'de titel van de uitleg', 'intro_text_nl' => 'de uitleg', 'colofon_text_nl' => 'de colofontekst'] as $key => $label) {
        if ($values[$key] === '') {
            $errors[$key] = 'Vul ' . $label . ' in (Nederlands).';
        }
    }
    $idle = (int) $values['idle_timeout'];
    if ($idle < 30 || $idle > 1800) {
        $errors['idle_timeout'] = 'Kies een tijd tussen 30 en 1800 seconden.';
    }

    $newVideo = null;
    if ($errors === [] && Upload::wasSent('video')) {
        try {
            $newVideo = Upload::video($_FILES['video']);
        } catch (RuntimeException $e) {
            $errors['video'] = $e->getMessage();
        }
    }

    if ($errors === []) {
        try {
            foreach (array_keys($textKeys) as $key) {
                Settings::set($key, $values[$key]);
            }
            Settings::set('idle_timeout', $values['idle_timeout']);
            Settings::set('sound_default', $values['sound_default']);
            Settings::set('default_lang', $values['default_lang']);

            $oldVideo = Settings::get('video_path');
            if ($newVideo !== null) {
                Settings::set('video_path', $newVideo);
                Upload::delete($oldVideo);
            } elseif (isset($_POST['restore_video']) && $oldVideo !== ORIGINAL_VIDEO) {
                Settings::set('video_path', ORIGINAL_VIDEO);
                Upload::delete($oldVideo);
            }
            flash('success', 'De instellingen zijn opgeslagen.');
            redirect('settings.php');
        } catch (Throwable $e) {
            log_error($e);
            Upload::delete($newVideo);
            $errors['site_title_nl'] = 'Opslaan is niet gelukt. Probeer het opnieuw.';
        }
    } elseif ($newVideo !== null) {
        Upload::delete($newVideo);
    }
}

/** Tekstveld (input of textarea) voor één instelling. */
function setting_field(string $key, string $label, array $values, array $errors, int $rows = 0, string $hint = ''): void
{
    $lang = str_ends_with($key, '_en') ? ' lang="en"' : '';
    echo '<div class="field">';
    echo '<label for="' . e($key) . '">' . e($label) . '</label>';
    if ($hint !== '') {
        echo '<p class="hint">' . e($hint) . '</p>';
    }
    if ($rows > 0) {
        echo '<textarea id="' . e($key) . '" name="' . e($key) . '" rows="' . $rows . '" data-counter' . $lang . invalid_attr($errors, $key) . '>' . e($values[$key]) . '</textarea>';
    } else {
        echo '<input type="text" id="' . e($key) . '" name="' . e($key) . '" value="' . e($values[$key]) . '"' . $lang . invalid_attr($errors, $key) . '>';
    }
    echo field_error($errors, $key);
    echo '</div>';
}

admin_header('Teksten & instellingen', $user, 'settings.php');
$uploadLimit = ini_get('upload_max_filesize');
?>
<h1>Teksten &amp; instellingen</h1>
<?php error_summary($errors); ?>

<form method="post" enctype="multipart/form-data" class="form" novalidate>
    <?= Csrf::field() ?>

    <section class="card">
        <h2>Titel</h2>
        <div class="columns">
            <fieldset class="lang-block"><legend>Nederlands</legend>
                <?php setting_field('site_title_nl', 'Titel', $values, $errors); ?>
                <?php setting_field('site_subtitle_nl', 'Ondertitel', $values, $errors); ?>
            </fieldset>
            <fieldset class="lang-block"><legend>Engels</legend>
                <?php setting_field('site_title_en', 'Titel (Engels)', $values, $errors); ?>
                <?php setting_field('site_subtitle_en', 'Ondertitel (Engels)', $values, $errors); ?>
            </fieldset>
        </div>
    </section>

    <section class="card">
        <h2>Uitleg bij het opstarten</h2>
        <p class="hint">Deze uitleg verschijnt bij de start en als het scherm een tijd niet is gebruikt.</p>
        <div class="columns">
            <fieldset class="lang-block"><legend>Nederlands</legend>
                <?php setting_field('intro_title_nl', 'Titel', $values, $errors); ?>
                <?php setting_field('intro_text_nl', 'Tekst', $values, $errors, 6); ?>
            </fieldset>
            <fieldset class="lang-block"><legend>Engels</legend>
                <?php setting_field('intro_title_en', 'Titel (Engels)', $values, $errors); ?>
                <?php setting_field('intro_text_en', 'Tekst (Engels)', $values, $errors, 6); ?>
            </fieldset>
        </div>
    </section>

    <section class="card">
        <h2>Colofon</h2>
        <p class="hint">Algemene informatie over Het Utrechts Archief, de applicatie en de makers. Een lege regel begint een nieuwe alinea.</p>
        <div class="columns">
            <fieldset class="lang-block"><legend>Nederlands</legend>
                <?php setting_field('colofon_text_nl', 'Colofontekst', $values, $errors, 12); ?>
            </fieldset>
            <fieldset class="lang-block"><legend>Engels</legend>
                <?php setting_field('colofon_text_en', 'Colofontekst (Engels)', $values, $errors, 12); ?>
            </fieldset>
        </div>
    </section>

    <section class="card">
        <h2>Gedrag van het scherm</h2>
        <div class="columns columns--narrow">
            <div class="field">
                <label for="idle_timeout">Terug naar het wachtscherm na (seconden)</label>
                <p class="hint" id="idle-hint">Als niemand het scherm aanraakt. Advies: 120.</p>
                <input type="number" id="idle_timeout" name="idle_timeout" min="30" max="1800" value="<?= e($values['idle_timeout']) ?>" aria-describedby="idle-hint"<?= invalid_attr($errors, 'idle_timeout') ?>>
                <?= field_error($errors, 'idle_timeout') ?>
            </div>
            <div class="field">
                <label for="default_lang">Standaardtaal</label>
                <select id="default_lang" name="default_lang">
                    <option value="nl"<?= $values['default_lang'] === 'nl' ? ' selected' : '' ?>>Nederlands</option>
                    <option value="en"<?= $values['default_lang'] === 'en' ? ' selected' : '' ?>>Engels</option>
                </select>
            </div>
        </div>
        <div class="field field--check">
            <input type="checkbox" id="sound_default" name="sound_default" value="1"<?= $values['sound_default'] === '1' ? ' checked' : '' ?>>
            <label for="sound_default">Geluidseffecten staan standaard aan</label>
        </div>
    </section>

    <section class="card">
        <h2>Film</h2>
        <p>Huidige film: <code><?= e($values['video_path']) ?></code></p>
        <div class="field">
            <label for="video">Vervang de film (optioneel)</label>
            <p class="hint" id="video-hint">Alleen MP4 (H.264). De server accepteert bestanden tot <?= e($uploadLimit) ?>. De punten en de vaarroute zijn gekoppeld aan tijdstippen in de film: controleer die na het vervangen.</p>
            <input type="file" id="video" name="video" accept="video/mp4" aria-describedby="video-hint"<?= invalid_attr($errors, 'video') ?>>
            <?= field_error($errors, 'video') ?>
        </div>
        <?php if ($values['video_path'] !== ORIGINAL_VIDEO): ?>
        <div class="field field--check">
            <input type="checkbox" id="restore_video" name="restore_video" value="1">
            <label for="restore_video">Zet de originele film uit 1929 terug</label>
        </div>
        <?php endif; ?>
    </section>

    <button type="submit" class="button button--primary button--sticky">Instellingen opslaan</button>
</form>
<?php
admin_footer();

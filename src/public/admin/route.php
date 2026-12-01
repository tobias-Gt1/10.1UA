<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/app/admin.php';

$user = Auth::requireLogin();
$errors = [];

if (is_post()) {
    Csrf::verify();
    $rows = $_POST['rows'] ?? [];
    $clean = [];
    if (is_array($rows)) {
        foreach ($rows as $key => $row) {
            if (!is_array($row) || isset($row['delete'])) {
                continue;
            }
            $timeText = trim((string) ($row['time'] ?? ''));
            $latText = trim((string) ($row['lat'] ?? ''));
            $lngText = trim((string) ($row['lng'] ?? ''));
            if ($key === 'new' && $timeText === '' && $latText === '' && $lngText === '') {
                continue; // lege nieuwe rij overslaan
            }
            $time = parse_time($timeText);
            $lat = parse_coordinate($latText, 50.0, 54.0);
            $lng = parse_coordinate($lngText, 3.0, 8.0);
            $label = mb_substr(trim((string) ($row['label'] ?? '')), 0, 100);
            if ($time === null || $lat === null || $lng === null) {
                $errors['route'] = 'Controleer ijkpunt ‘' . ($label !== '' ? $label : $timeText) . '’: vul een geldige tijd (m:ss) in en kies de plek op de kaart.';
                break;
            }
            $clean[] = [$time, $lat, $lng, $label];
        }
    }
    if ($errors === [] && count($clean) < 2) {
        $errors['route'] = 'Er zijn minimaal twee ijkpunten nodig: het begin en het einde van de film.';
    }

    if ($errors === []) {
        $pdo = Database::pdo();
        try {
            $pdo->beginTransaction();
            $pdo->exec('DELETE FROM route_keyframes');
            foreach ($clean as $row) {
                Database::query('INSERT INTO route_keyframes (time_sec, lat, lng, label) VALUES (?, ?, ?, ?)', $row);
            }
            $pdo->commit();
            flash('success', 'De vaarroute is opgeslagen.');
            redirect('route.php');
        } catch (Throwable $e) {
            $pdo->rollBack();
            log_error($e);
            $errors['route'] = 'Opslaan is niet gelukt. Probeer het opnieuw.';
        }
    }
}

$keyframes = Database::all('SELECT * FROM route_keyframes ORDER BY time_sec');
$mapContext = [
    'shape'     => json_decode(Settings::get('route_shape'), true) ?: [],
    'keyframes' => array_map(static fn ($k) => ['lat' => (float) $k['lat'], 'lng' => (float) $k['lng'], 'label' => format_time((float) $k['time_sec'])], $keyframes),
    'others'    => array_map(static fn ($o) => ['code' => $o['code'], 'lat' => (float) $o['lat'], 'lng' => (float) $o['lng']], Database::all('SELECT code, lat, lng FROM locations ORDER BY time_start')),
];

admin_header('Vaarroute', $user, 'route.php');
?>
<h1>Vaarroute</h1>
<p class="lead">De boot op de kaart beweegt mee met de film. Met ijkpunten leg je vast waar de boot op een bepaald moment is, bijvoorbeeld precies onder een brug. Tussen twee ijkpunten vaart de boot gelijkmatig langs de gracht.</p>

<?php error_summary($errors); ?>

<form method="post" class="form" novalidate>
    <?= Csrf::field() ?>
    <div class="columns">
        <section class="card">
            <h2>Film</h2>
            <video class="preview-video" id="preview-video" src="../<?= e(Settings::get('video_path')) ?>" controls preload="metadata" muted></video>
            <p class="hint">Tip: zet de video op het moment dat de boot onder een brug vaart, klik bij het nieuwe ijkpunt op ‘Neem tijd over’ en klik daarna op die brug op de kaart.</p>
        </section>
        <section class="card">
            <h2>Kaart</h2>
            <div class="picker-map" data-map-picker data-lat="new-lat" data-lng="new-lng" data-context="map-context" role="application" aria-label="Kaart: klik om de plek van het nieuwe ijkpunt te kiezen"></div>
            <script type="application/json" id="map-context"><?= json_for_page($mapContext) ?></script>
        </section>
    </div>

    <section class="card">
        <h2 id="route">IJkpunten</h2>
        <div class="table-wrap">
        <table class="table table--form">
            <caption class="visually-hidden">IJkpunten van de vaarroute</caption>
            <thead>
            <tr>
                <th scope="col">Tijd (m:ss)</th>
                <th scope="col">Breedtegraad</th>
                <th scope="col">Lengtegraad</th>
                <th scope="col">Omschrijving</th>
                <th scope="col">Verwijderen</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($keyframes as $i => $k): ?>
                <tr>
                    <td><input type="text" name="rows[<?= $i ?>][time]" value="<?= e(format_time((float) $k['time_sec'])) ?>" aria-label="Tijd van ijkpunt <?= $i + 1 ?>" inputmode="decimal" size="7"></td>
                    <td><input type="text" name="rows[<?= $i ?>][lat]" value="<?= e($k['lat']) ?>" aria-label="Breedtegraad van ijkpunt <?= $i + 1 ?>" inputmode="decimal" size="10"></td>
                    <td><input type="text" name="rows[<?= $i ?>][lng]" value="<?= e($k['lng']) ?>" aria-label="Lengtegraad van ijkpunt <?= $i + 1 ?>" inputmode="decimal" size="10"></td>
                    <td><input type="text" name="rows[<?= $i ?>][label]" value="<?= e($k['label']) ?>" aria-label="Omschrijving van ijkpunt <?= $i + 1 ?>" maxlength="100"></td>
                    <td class="center"><input type="checkbox" name="rows[<?= $i ?>][delete]" value="1" aria-label="Verwijder ijkpunt <?= $i + 1 ?>"></td>
                </tr>
            <?php endforeach; ?>
            <tr class="row-new">
                <td>
                    <input type="text" id="new-time" name="rows[new][time]" aria-label="Tijd van nieuw ijkpunt" inputmode="decimal" size="7" placeholder="0:00">
                    <button type="button" class="button button--small" data-video-take="new-time" data-video="preview-video">Neem tijd over</button>
                </td>
                <td><input type="text" id="new-lat" name="rows[new][lat]" aria-label="Breedtegraad van nieuw ijkpunt" inputmode="decimal" size="10" placeholder="klik op kaart"></td>
                <td><input type="text" id="new-lng" name="rows[new][lng]" aria-label="Lengtegraad van nieuw ijkpunt" inputmode="decimal" size="10"></td>
                <td><input type="text" name="rows[new][label]" aria-label="Omschrijving van nieuw ijkpunt" maxlength="100" placeholder="Nieuw ijkpunt"></td>
                <td></td>
            </tr>
            </tbody>
        </table>
        </div>
        <button type="submit" class="button button--primary">Vaarroute opslaan</button>
    </section>
</form>
<?php
admin_footer();

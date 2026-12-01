<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/app/admin.php';

$user = Auth::requireLogin();

if (is_post()) {
    Csrf::verify();
    $id = post_int('id');
    $action = post_string('action');
    try {
        if ($action === 'delete' && $id > 0) {
            $location = Database::one('SELECT title_nl FROM locations WHERE id = ?', [$id]);
            if ($location !== null) {
                foreach (Database::all('SELECT file_path FROM images WHERE location_id = ?', [$id]) as $image) {
                    Upload::delete($image['file_path']);
                }
                Database::query('DELETE FROM locations WHERE id = ?', [$id]);
                flash('success', '‘' . $location['title_nl'] . '’ is verwijderd.');
            }
        } elseif ($action === 'toggle' && $id > 0) {
            Database::query('UPDATE locations SET is_published = 1 - is_published WHERE id = ?', [$id]);
            flash('success', 'De zichtbaarheid is aangepast.');
        }
    } catch (Throwable $e) {
        log_error($e);
        flash('error', 'Dat is niet gelukt. Probeer het opnieuw.');
    }
    redirect('locations.php');
}

$locations = Database::all(
    'SELECT l.*, COUNT(i.id) AS image_count, SUM(i.file_path IS NULL) AS missing_count
     FROM locations l LEFT JOIN images i ON i.location_id = l.id
     GROUP BY l.id ORDER BY l.time_start, l.id'
);

admin_header('Punten & afbeeldingen', $user, 'locations.php');
?>
<div class="page-head">
    <h1>Punten &amp; afbeeldingen</h1>
    <a class="button button--primary" href="location-edit.php">+ Nieuw punt toevoegen</a>
</div>
<p class="lead">Elk punt verschijnt op de kaart en in de tijdlijn. Op het ingestelde tijdstip in de film verschijnt de informatie in beeld. De volgorde wordt bepaald door het tijdstip.</p>

<div class="table-wrap">
<table class="table">
    <caption class="visually-hidden">Alle punten langs de route</caption>
    <thead>
    <tr>
        <th scope="col">Tijd in film</th>
        <th scope="col">Nr.</th>
        <th scope="col">Titel</th>
        <th scope="col">Afbeeldingen</th>
        <th scope="col">Zichtbaar</th>
        <th scope="col"><span class="visually-hidden">Acties</span></th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($locations as $location): ?>
        <tr>
            <td><?= e(format_time((float) $location['time_start'])) ?></td>
            <td><span class="code-badge"><?= e($location['code']) ?></span></td>
            <td><a href="location-edit.php?id=<?= (int) $location['id'] ?>"><?= e($location['title_nl']) ?></a></td>
            <td>
                <?= (int) $location['image_count'] - (int) $location['missing_count'] ?>
                <?php if ((int) $location['missing_count'] > 0): ?>
                    <span class="badge badge--warning"><?= (int) $location['missing_count'] ?> nog uploaden</span>
                <?php endif; ?>
            </td>
            <td>
                <form method="post" class="inline-form">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="id" value="<?= (int) $location['id'] ?>">
                    <input type="hidden" name="action" value="toggle">
                    <button type="submit" class="toggle" aria-pressed="<?= (int) $location['is_published'] === 1 ? 'true' : 'false' ?>">
                        <?= (int) $location['is_published'] === 1 ? 'Ja' : 'Nee' ?>
                        <span class="visually-hidden">, wijzig zichtbaarheid van <?= e($location['title_nl']) ?></span>
                    </button>
                </form>
            </td>
            <td class="actions">
                <a class="button button--small" href="location-edit.php?id=<?= (int) $location['id'] ?>">Bewerken<span class="visually-hidden"> <?= e($location['title_nl']) ?></span></a>
                <form method="post" class="inline-form" data-confirm="Weet je zeker dat je ‘<?= e($location['title_nl']) ?>’ en alle afbeeldingen ervan wilt verwijderen? Dit kan niet ongedaan worden gemaakt.">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="id" value="<?= (int) $location['id'] ?>">
                    <input type="hidden" name="action" value="delete">
                    <button type="submit" class="button button--small button--danger">Verwijderen<span class="visually-hidden"> <?= e($location['title_nl']) ?></span></button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if ($locations === []): ?>
        <tr><td colspan="6">Er zijn nog geen punten. Voeg het eerste punt toe.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>
<?php
admin_footer();

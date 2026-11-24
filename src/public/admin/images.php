<?php
/**
 * Acties op afbeeldingen: verwijderen en de volgorde wijzigen.
 */
declare(strict_types=1);

require dirname(__DIR__, 2) . '/app/admin.php';

Auth::requireLogin();

if (!is_post()) {
    redirect('locations.php');
}
Csrf::verify();

$id = post_int('id');
$action = post_string('action');
$image = Database::one('SELECT * FROM images WHERE id = ?', [$id]);
if ($image === null) {
    flash('error', 'Deze afbeelding bestaat niet (meer).');
    redirect('locations.php');
}
$back = 'location-edit.php?id=' . (int) $image['location_id'] . '#afbeeldingen';

try {
    if ($action === 'delete') {
        Database::query('DELETE FROM images WHERE id = ?', [$id]);
        Upload::delete($image['file_path']);
        flash('success', 'De afbeelding is verwijderd.');
    } elseif ($action === 'up' || $action === 'down') {
        // Nummer de afbeeldingen opnieuw en wissel deze met de buur.
        $ids = array_map('intval', array_column(
            Database::all('SELECT id FROM images WHERE location_id = ? ORDER BY sort_order, id', [$image['location_id']]),
            'id'
        ));
        $pos = array_search($id, $ids, true);
        $swap = $action === 'up' ? $pos - 1 : $pos + 1;
        if ($pos !== false && isset($ids[$swap])) {
            [$ids[$pos], $ids[$swap]] = [$ids[$swap], $ids[$pos]];
            $pdo = Database::pdo();
            $pdo->beginTransaction();
            foreach ($ids as $order => $imageId) {
                Database::query('UPDATE images SET sort_order = ? WHERE id = ?', [$order, $imageId]);
            }
            $pdo->commit();
            flash('success', 'De volgorde is aangepast.');
        }
    }
} catch (Throwable $e) {
    if (Database::pdo()->inTransaction()) {
        Database::pdo()->rollBack();
    }
    log_error($e);
    flash('error', 'Dat is niet gelukt. Probeer het opnieuw.');
}

redirect($back);

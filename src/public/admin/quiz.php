<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/app/admin.php';

$user = Auth::requireLogin();

if (is_post()) {
    Csrf::verify();
    $id = post_int('id');
    try {
        if (post_string('action') === 'delete' && $id > 0) {
            Database::query('DELETE FROM quiz_questions WHERE id = ?', [$id]);
            flash('success', 'De vraag is verwijderd.');
        }
    } catch (Throwable $e) {
        log_error($e);
        flash('error', 'Dat is niet gelukt. Probeer het opnieuw.');
    }
    redirect('quiz.php');
}

$questions = Database::all(
    'SELECT q.*, l.code, l.title_nl AS location_title FROM quiz_questions q
     LEFT JOIN locations l ON l.id = q.location_id ORDER BY q.sort_order, q.id'
);

admin_header('Quiz', $user, 'quiz.php');
?>
<div class="page-head">
    <h1>Quiz</h1>
    <a class="button button--primary" href="quiz-edit.php">+ Nieuwe vraag</a>
</div>
<p class="lead">Bezoekers openen de quiz met de knop ‘Quiz’ bovenin. Elke vraag heeft drie antwoorden, waarvan één goed is. De vragen worden in deze volgorde gesteld.</p>

<div class="table-wrap">
<table class="table">
    <caption class="visually-hidden">Alle quizvragen</caption>
    <thead>
    <tr>
        <th scope="col">Volgorde</th>
        <th scope="col">Vraag</th>
        <th scope="col">Goede antwoord</th>
        <th scope="col">Bij punt</th>
        <th scope="col">Zichtbaar</th>
        <th scope="col"><span class="visually-hidden">Acties</span></th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($questions as $q): ?>
        <tr>
            <td><?= (int) $q['sort_order'] ?></td>
            <td><a href="quiz-edit.php?id=<?= (int) $q['id'] ?>"><?= e($q['question_nl']) ?></a></td>
            <td><?= e($q['answer' . (int) $q['correct_answer'] . '_nl']) ?></td>
            <td><?= $q['code'] !== null ? e($q['code'] . ' ' . $q['location_title']) : '–' ?></td>
            <td><?= (int) $q['is_published'] === 1 ? 'Ja' : 'Nee' ?></td>
            <td class="actions">
                <a class="button button--small" href="quiz-edit.php?id=<?= (int) $q['id'] ?>">Bewerken<span class="visually-hidden"> vraag <?= e($q['question_nl']) ?></span></a>
                <form method="post" class="inline-form" data-confirm="Weet je zeker dat je deze vraag wilt verwijderen?">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="id" value="<?= (int) $q['id'] ?>">
                    <input type="hidden" name="action" value="delete">
                    <button type="submit" class="button button--small button--danger">Verwijderen<span class="visually-hidden"> vraag <?= e($q['question_nl']) ?></span></button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if ($questions === []): ?>
        <tr><td colspan="6">Er zijn nog geen vragen.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>
<?php
admin_footer();

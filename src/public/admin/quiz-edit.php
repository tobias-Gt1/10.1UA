<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/app/admin.php';

$user = Auth::requireLogin();
$id = query_int('id');
$question = $id > 0 ? Database::one('SELECT * FROM quiz_questions WHERE id = ?', [$id]) : null;
if ($id > 0 && $question === null) {
    flash('error', 'Deze vraag bestaat niet (meer).');
    redirect('quiz.php');
}

$fields = ['question_nl', 'question_en', 'answer1_nl', 'answer1_en', 'answer2_nl', 'answer2_en', 'answer3_nl', 'answer3_en', 'explanation_nl', 'explanation_en'];
$values = $question ?? array_fill_keys($fields, '') + [
    'correct_answer' => 1, 'location_id' => null, 'is_published' => 1,
    'sort_order' => (int) (Database::one('SELECT COALESCE(MAX(sort_order), 0) + 1 AS n FROM quiz_questions')['n'] ?? 1),
];
$errors = [];

if (is_post()) {
    Csrf::verify();
    foreach ($fields as $field) {
        $values[$field] = post_string($field, str_starts_with($field, 'answer') ? 150 : 255);
    }
    $values['correct_answer'] = post_int('correct_answer');
    $values['location_id'] = post_int('location_id') ?: null;
    $values['is_published'] = isset($_POST['is_published']) ? 1 : 0;
    $values['sort_order'] = post_int('sort_order');

    if ($values['question_nl'] === '') {
        $errors['question_nl'] = 'Vul de vraag in.';
    }
    foreach ([1, 2, 3] as $n) {
        if ($values["answer{$n}_nl"] === '') {
            $errors["answer{$n}_nl"] = "Vul antwoord {$n} in.";
        }
    }
    if (!in_array($values['correct_answer'], [1, 2, 3], true)) {
        $errors['correct_1'] = 'Kies welk antwoord goed is.';
    }
    if ($values['location_id'] !== null && Database::one('SELECT id FROM locations WHERE id = ?', [$values['location_id']]) === null) {
        $values['location_id'] = null;
    }

    if ($errors === []) {
        $params = array_map(static fn ($f) => $values[$f], $fields);
        $params = [...$params, $values['correct_answer'], $values['location_id'], $values['is_published'], $values['sort_order']];
        try {
            if ($question === null) {
                Database::query(
                    'INSERT INTO quiz_questions (' . implode(', ', $fields) . ', correct_answer, location_id, is_published, sort_order)
                     VALUES (' . implode(', ', array_fill(0, count($fields) + 4, '?')) . ')',
                    $params
                );
                flash('success', 'De vraag is toegevoegd.');
            } else {
                Database::query(
                    'UPDATE quiz_questions SET ' . implode(' = ?, ', $fields) . ' = ?, correct_answer = ?, location_id = ?, is_published = ?, sort_order = ? WHERE id = ?',
                    [...$params, $id]
                );
                flash('success', 'De vraag is opgeslagen.');
            }
            redirect('quiz.php');
        } catch (Throwable $e) {
            log_error($e);
            $errors['question_nl'] = 'Opslaan is niet gelukt. Probeer het opnieuw.';
        }
    }
}

$locations = Database::all('SELECT id, code, title_nl FROM locations ORDER BY time_start');
$title = $question ? 'Vraag bewerken' : 'Nieuwe vraag';
admin_header($title, $user, 'quiz.php');
?>
<p><a href="quiz.php">← Terug naar de quiz</a></p>
<h1><?= e($title) ?></h1>
<?php error_summary($errors); ?>

<form method="post" class="form" novalidate>
    <?= Csrf::field() ?>
    <section class="card">
        <div class="columns">
            <fieldset class="lang-block">
                <legend>Nederlands</legend>
                <div class="field">
                    <label for="question_nl">Vraag</label>
                    <input type="text" id="question_nl" name="question_nl" maxlength="255" value="<?= e($values['question_nl']) ?>" required<?= invalid_attr($errors, 'question_nl') ?>>
                    <?= field_error($errors, 'question_nl') ?>
                </div>
                <?php foreach ([1, 2, 3] as $n): ?>
                <div class="field">
                    <label for="answer<?= $n ?>_nl">Antwoord <?= 'ABC'[$n - 1] ?></label>
                    <input type="text" id="answer<?= $n ?>_nl" name="answer<?= $n ?>_nl" maxlength="150" value="<?= e($values["answer{$n}_nl"]) ?>" required<?= invalid_attr($errors, "answer{$n}_nl") ?>>
                    <?= field_error($errors, "answer{$n}_nl") ?>
                </div>
                <?php endforeach; ?>
                <div class="field">
                    <label for="explanation_nl">Uitleg na het antwoord (optioneel)</label>
                    <input type="text" id="explanation_nl" name="explanation_nl" maxlength="255" value="<?= e($values['explanation_nl']) ?>">
                </div>
            </fieldset>
            <fieldset class="lang-block">
                <legend>Engels</legend>
                <div class="field">
                    <label for="question_en">Vraag (Engels)</label>
                    <input type="text" id="question_en" name="question_en" maxlength="255" value="<?= e($values['question_en']) ?>" lang="en">
                </div>
                <?php foreach ([1, 2, 3] as $n): ?>
                <div class="field">
                    <label for="answer<?= $n ?>_en">Antwoord <?= 'ABC'[$n - 1] ?> (Engels)</label>
                    <input type="text" id="answer<?= $n ?>_en" name="answer<?= $n ?>_en" maxlength="150" value="<?= e($values["answer{$n}_en"]) ?>" lang="en">
                </div>
                <?php endforeach; ?>
                <div class="field">
                    <label for="explanation_en">Uitleg (Engels)</label>
                    <input type="text" id="explanation_en" name="explanation_en" maxlength="255" value="<?= e($values['explanation_en']) ?>" lang="en">
                </div>
            </fieldset>
        </div>
    </section>

    <section class="card">
        <fieldset class="radio-group"<?= isset($errors['correct_1']) ? ' aria-describedby="correct_1-error"' : '' ?>>
            <legend>Welk antwoord is goed?</legend>
            <?php foreach ([1, 2, 3] as $n): ?>
                <div class="field field--check">
                    <input type="radio" id="correct_<?= $n ?>" name="correct_answer" value="<?= $n ?>"<?= (int) $values['correct_answer'] === $n ? ' checked' : '' ?>>
                    <label for="correct_<?= $n ?>">Antwoord <?= 'ABC'[$n - 1] ?></label>
                </div>
            <?php endforeach; ?>
            <?= field_error($errors, 'correct_1') ?>
        </fieldset>
        <div class="columns columns--narrow">
            <div class="field">
                <label for="location_id">Hoort bij punt (optioneel)</label>
                <select id="location_id" name="location_id">
                    <option value="">– Geen –</option>
                    <?php foreach ($locations as $location): ?>
                        <option value="<?= (int) $location['id'] ?>"<?= (int) $values['location_id'] === (int) $location['id'] ? ' selected' : '' ?>><?= e($location['code'] . ' – ' . $location['title_nl']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="sort_order">Volgorde</label>
                <input type="number" id="sort_order" name="sort_order" value="<?= (int) $values['sort_order'] ?>" min="0" max="999">
            </div>
        </div>
        <div class="field field--check">
            <input type="checkbox" id="is_published" name="is_published" value="1"<?= (int) $values['is_published'] === 1 ? ' checked' : '' ?>>
            <label for="is_published">Zichtbaar in de quiz</label>
        </div>
        <button type="submit" class="button button--primary">Opslaan</button>
    </section>
</form>
<?php
admin_footer();

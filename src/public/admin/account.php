<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/app/admin.php';

$user = Auth::requireLogin(allowPasswordChange: true);
$errors = [];

if (is_post()) {
    Csrf::verify();
    $current = (string) ($_POST['current_password'] ?? '');
    $new = (string) ($_POST['new_password'] ?? '');
    $repeat = (string) ($_POST['repeat_password'] ?? '');

    $row = Database::one('SELECT password_hash FROM users WHERE id = ?', [$user['id']]);
    if (!password_verify($current, $row['password_hash'] ?? '')) {
        $errors['current_password'] = 'Je huidige wachtwoord klopt niet.';
    }
    if (($problem = Auth::passwordProblem($new)) !== null) {
        $errors['new_password'] = $problem;
    } elseif ($new === $current) {
        $errors['new_password'] = 'Kies een ander wachtwoord dan je huidige.';
    }
    if ($new !== $repeat) {
        $errors['repeat_password'] = 'De twee nieuwe wachtwoorden zijn niet hetzelfde.';
    }

    if ($errors === []) {
        Database::query('UPDATE users SET password_hash = ?, must_change_password = 0 WHERE id = ?', [password_hash($new, PASSWORD_DEFAULT), $user['id']]);
        session_regenerate_id(true);
        flash('success', 'Je wachtwoord is gewijzigd.');
        redirect('index.php');
    }
}

admin_header('Mijn account', $user, 'account.php');
?>
<h1>Mijn account</h1>
<p>Je bent ingelogd als <strong><?= e($user['username']) ?></strong> (<?= e($user['role']) ?>).</p>

<section class="card">
    <h2>Wachtwoord wijzigen</h2>
    <?php if ((int) $user['must_change_password'] === 1): ?>
        <p class="notice notice--info">Je gebruikt nog een tijdelijk wachtwoord. Kies een eigen wachtwoord om verder te gaan.</p>
    <?php endif; ?>
    <?php error_summary($errors); ?>
    <form method="post" class="form" novalidate>
        <?= Csrf::field() ?>
        <div class="field">
            <label for="current_password">Huidig wachtwoord</label>
            <input type="password" id="current_password" name="current_password" autocomplete="current-password" required<?= invalid_attr($errors, 'current_password') ?>>
            <?= field_error($errors, 'current_password') ?>
        </div>
        <div class="field">
            <label for="new_password">Nieuw wachtwoord</label>
            <p class="hint" id="new_password-hint">Minstens 10 tekens, met letters en cijfers.</p>
            <input type="password" id="new_password" name="new_password" autocomplete="new-password" required aria-describedby="new_password-hint"<?= invalid_attr($errors, 'new_password') ?>>
            <?= field_error($errors, 'new_password') ?>
        </div>
        <div class="field">
            <label for="repeat_password">Herhaal het nieuwe wachtwoord</label>
            <input type="password" id="repeat_password" name="repeat_password" autocomplete="new-password" required<?= invalid_attr($errors, 'repeat_password') ?>>
            <?= field_error($errors, 'repeat_password') ?>
        </div>
        <button type="submit" class="button button--primary">Wachtwoord opslaan</button>
    </form>
</section>
<?php
admin_footer();

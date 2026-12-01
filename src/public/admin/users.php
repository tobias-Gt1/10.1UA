<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/app/admin.php';

$user = Auth::requireRole('beheerder');
$errors = [];
$new = ['username' => '', 'display_name' => '', 'role' => 'redacteur'];

if (is_post()) {
    Csrf::verify();
    $action = post_string('action');
    $id = post_int('id');

    try {
        if ($action === 'create') {
            $new = [
                'username'     => post_string('username', 50),
                'display_name' => post_string('display_name', 100),
                'role'         => post_string('role') === 'beheerder' ? 'beheerder' : 'redacteur',
            ];
            $password = (string) ($_POST['password'] ?? '');
            if (!preg_match('/^[a-z0-9._-]{3,50}$/', $new['username'])) {
                $errors['username'] = 'Gebruik 3 tot 50 kleine letters, cijfers, punten, streepjes of lage streepjes.';
            } elseif (Database::one('SELECT id FROM users WHERE username = ?', [$new['username']]) !== null) {
                $errors['username'] = 'Deze gebruikersnaam bestaat al.';
            }
            if ($new['display_name'] === '') {
                $errors['display_name'] = 'Vul de naam van de medewerker in.';
            }
            if (($problem = Auth::passwordProblem($password)) !== null) {
                $errors['password'] = $problem;
            }
            if ($errors === []) {
                Database::query(
                    'INSERT INTO users (username, display_name, password_hash, role, must_change_password) VALUES (?, ?, ?, ?, 1)',
                    [$new['username'], $new['display_name'], password_hash($password, PASSWORD_DEFAULT), $new['role']]
                );
                flash('success', 'Gebruiker ‘' . $new['username'] . '’ is aangemaakt. Geef het tijdelijke wachtwoord persoonlijk door.');
                redirect('users.php');
            }
        } elseif ($action === 'reset' && $id > 0) {
            $password = (string) ($_POST['password'] ?? '');
            if (($problem = Auth::passwordProblem($password)) !== null) {
                flash('error', $problem);
            } else {
                Database::query('UPDATE users SET password_hash = ?, must_change_password = 1 WHERE id = ?', [password_hash($password, PASSWORD_DEFAULT), $id]);
                flash('success', 'Het tijdelijke wachtwoord is ingesteld. De medewerker moet het bij de volgende keer inloggen wijzigen.');
            }
            redirect('users.php');
        } elseif ($action === 'delete' && $id > 0) {
            $admins = (int) Database::one("SELECT COUNT(*) AS n FROM users WHERE role = 'beheerder'")['n'];
            $target = Database::one('SELECT id, username, role FROM users WHERE id = ?', [$id]);
            if ($target === null) {
                flash('error', 'Deze gebruiker bestaat niet (meer).');
            } elseif ((int) $target['id'] === (int) $user['id']) {
                flash('error', 'Je kunt jezelf niet verwijderen.');
            } elseif ($target['role'] === 'beheerder' && $admins <= 1) {
                flash('error', 'Er moet altijd minstens één beheerder zijn.');
            } else {
                Database::query('DELETE FROM users WHERE id = ?', [$id]);
                flash('success', 'Gebruiker ‘' . $target['username'] . '’ is verwijderd.');
            }
            redirect('users.php');
        }
    } catch (Throwable $e) {
        log_error($e);
        flash('error', 'Dat is niet gelukt. Probeer het opnieuw.');
        redirect('users.php');
    }
}

$users = Database::all('SELECT id, username, display_name, role, must_change_password, last_login_at FROM users ORDER BY display_name');

admin_header('Gebruikers', $user, 'users.php');
?>
<h1>Gebruikers</h1>
<p class="lead">Een <strong>redacteur</strong> kan alle inhoud beheren. Een <strong>beheerder</strong> kan daarnaast gebruikers toevoegen en verwijderen.</p>

<div class="table-wrap">
<table class="table">
    <caption class="visually-hidden">Alle gebruikers van het CMS</caption>
    <thead>
    <tr>
        <th scope="col">Naam</th>
        <th scope="col">Gebruikersnaam</th>
        <th scope="col">Rol</th>
        <th scope="col">Laatst ingelogd</th>
        <th scope="col"><span class="visually-hidden">Acties</span></th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($users as $row): ?>
        <tr>
            <td><?= e($row['display_name']) ?><?= (int) $row['id'] === (int) $user['id'] ? ' <span class="badge">jij</span>' : '' ?></td>
            <td><?= e($row['username']) ?></td>
            <td><?= e($row['role']) ?></td>
            <td><?= $row['last_login_at'] ? e(date('d-m-Y H:i', strtotime($row['last_login_at']))) : 'nog nooit' ?><?= (int) $row['must_change_password'] === 1 ? ' <span class="badge badge--warning">tijdelijk wachtwoord</span>' : '' ?></td>
            <td class="actions">
                <details class="reset">
                    <summary class="button button--small">Wachtwoord resetten<span class="visually-hidden"> voor <?= e($row['username']) ?></span></summary>
                    <form method="post" class="inline-form">
                        <?= Csrf::field() ?>
                        <input type="hidden" name="action" value="reset">
                        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                        <label for="reset-<?= (int) $row['id'] ?>">Tijdelijk wachtwoord</label>
                        <input type="text" id="reset-<?= (int) $row['id'] ?>" name="password" autocomplete="off" minlength="10" required>
                        <button type="submit" class="button button--small">Instellen</button>
                    </form>
                </details>
                <?php if ((int) $row['id'] !== (int) $user['id']): ?>
                <form method="post" class="inline-form" data-confirm="Weet je zeker dat je <?= e($row['display_name']) ?> wilt verwijderen?">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                    <button type="submit" class="button button--small button--danger">Verwijderen<span class="visually-hidden"> <?= e($row['username']) ?></span></button>
                </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>

<section class="card">
    <h2>Nieuwe gebruiker</h2>
    <?php error_summary($errors); ?>
    <form method="post" class="form" novalidate>
        <?= Csrf::field() ?>
        <input type="hidden" name="action" value="create">
        <div class="columns columns--narrow">
            <div class="field">
                <label for="display_name">Naam</label>
                <input type="text" id="display_name" name="display_name" maxlength="100" value="<?= e($new['display_name']) ?>" required<?= invalid_attr($errors, 'display_name') ?>>
                <?= field_error($errors, 'display_name') ?>
            </div>
            <div class="field">
                <label for="username">Gebruikersnaam</label>
                <input type="text" id="username" name="username" maxlength="50" value="<?= e($new['username']) ?>" autocomplete="off" required<?= invalid_attr($errors, 'username') ?>>
                <?= field_error($errors, 'username') ?>
            </div>
            <div class="field">
                <label for="password">Tijdelijk wachtwoord</label>
                <p class="hint" id="password-hint">Minstens 10 tekens met letters en cijfers. De medewerker kiest bij de eerste keer inloggen een eigen wachtwoord.</p>
                <input type="text" id="password" name="password" autocomplete="off" required aria-describedby="password-hint"<?= invalid_attr($errors, 'password') ?>>
                <?= field_error($errors, 'password') ?>
            </div>
            <div class="field">
                <label for="role">Rol</label>
                <select id="role" name="role">
                    <option value="redacteur"<?= $new['role'] === 'redacteur' ? ' selected' : '' ?>>Redacteur</option>
                    <option value="beheerder"<?= $new['role'] === 'beheerder' ? ' selected' : '' ?>>Beheerder</option>
                </select>
            </div>
        </div>
        <button type="submit" class="button button--primary">Gebruiker toevoegen</button>
    </form>
</section>
<?php
admin_footer();

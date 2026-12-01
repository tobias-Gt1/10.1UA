<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/app/admin.php';

if (Auth::user() !== null) {
    redirect('index.php');
}

$error = null;
$username = '';

if (is_post()) {
    if (!Csrf::isValid()) {
        $error = 'Het formulier is verlopen. Probeer het opnieuw.';
    } else {
        $username = post_string('username', 50);
        $password = (string) ($_POST['password'] ?? '');
        if ($username === '' || $password === '') {
            $error = 'Vul je gebruikersnaam en wachtwoord in.';
        } else {
            try {
                $error = Auth::attempt($username, $password);
            } catch (Throwable $e) {
                log_error($e);
                $error = 'Inloggen lukt op dit moment niet. Probeer het later opnieuw.';
            }
            if ($error === null) {
                redirect('index.php');
            }
        }
    }
}

admin_header('Inloggen');
?>
<section class="login card">
    <h1>Inloggen</h1>
    <p>Log in om de inhoud van ‘Ontmoet de Oudegracht’ te beheren.</p>
    <?php if ($error !== null): ?>
        <div class="notice notice--error" role="alert"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="post" action="login.php" class="form" novalidate>
        <?= Csrf::field() ?>
        <div class="field">
            <label for="username">Gebruikersnaam</label>
            <input type="text" id="username" name="username" value="<?= e($username) ?>" autocomplete="username" required autofocus>
        </div>
        <div class="field">
            <label for="password">Wachtwoord</label>
            <input type="password" id="password" name="password" autocomplete="current-password" required>
        </div>
        <button type="submit" class="button button--primary">Inloggen</button>
    </form>
</section>
<?php
admin_footer();

<?php
/**
 * Gedeelde onderdelen voor alle CMS-pagina's: sessie, kop en voet van de pagina.
 */
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

header('Cache-Control: no-store');
start_secure_session();

/** Navigatie van het CMS: [bestand, label, alleen voor beheerder?] */
const ADMIN_NAV = [
    ['index.php', 'Overzicht', false],
    ['locations.php', 'Punten & afbeeldingen', false],
    ['route.php', 'Vaarroute', false],
    ['quiz.php', 'Quiz', false],
    ['settings.php', 'Teksten & instellingen', false],
    ['users.php', 'Gebruikers', true],
];

function admin_header(string $title, ?array $user = null, string $active = ''): void
{
    $flashes = take_flashes();
    $v = static fn (string $file): string => '../' . $file . '?v=' . filemtime(PUBLIC_ROOT . '/' . $file);
    ?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($title) ?> – CMS Ontmoet de Oudegracht</title>
    <link rel="icon" href="../assets/img/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="<?= e($v('assets/vendor/leaflet/leaflet.css')) ?>">
    <link rel="stylesheet" href="<?= e($v('assets/css/admin.css')) ?>">
</head>
<body>
<a class="skip-link" href="#inhoud">Ga naar de inhoud</a>
<header class="cms-header">
    <a class="cms-brand" href="index.php">
        <img src="../assets/img/hua-logo-wit.svg" alt="Het Utrechts Archief" width="80" height="74">
        <span>CMS <strong>Ontmoet de Oudegracht</strong></span>
    </a>
    <?php if ($user !== null): ?>
    <nav class="cms-nav" aria-label="Hoofdmenu">
        <ul>
            <?php foreach (ADMIN_NAV as [$file, $label, $adminOnly]): ?>
                <?php if ($adminOnly && $user['role'] !== 'beheerder') { continue; } ?>
                <li><a href="<?= e($file) ?>"<?= $active === $file ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </nav>
    <div class="cms-user">
        <a href="../" target="_blank" rel="noopener" class="button button--light">Bekijk de applicatie<span class="visually-hidden"> (opent in een nieuw tabblad)</span></a>
        <a href="account.php"<?= $active === 'account.php' ? ' aria-current="page"' : '' ?>><?= e($user['display_name']) ?></a>
        <form method="post" action="logout.php">
            <?= Csrf::field() ?>
            <button type="submit" class="link-button">Uitloggen</button>
        </form>
    </div>
    <?php endif; ?>
</header>
<main id="inhoud" class="cms-main" tabindex="-1">
    <?php foreach ($flashes as $flash): ?>
        <div class="notice notice--<?= e($flash['type']) ?>" role="<?= $flash['type'] === 'error' ? 'alert' : 'status' ?>">
            <?= e($flash['message']) ?>
        </div>
    <?php endforeach; ?>
    <?php
}

function admin_footer(): void
{
    $v = static fn (string $file): string => '../' . $file . '?v=' . filemtime(PUBLIC_ROOT . '/' . $file);
    ?>
</main>
<footer class="cms-footer">
    <p>Hulp nodig? Lees de <a href="help.php">handleiding voor medewerkers</a>.</p>
</footer>
<script src="<?= e($v('assets/vendor/leaflet/leaflet.js')) ?>"></script>
<script type="module" src="<?= e($v('assets/js/admin.js')) ?>"></script>
</body>
</html>
    <?php
}

/** Toont een lijst met validatiefouten bovenaan een formulier. */
function error_summary(array $errors): void
{
    if ($errors === []) {
        return;
    }
    ?>
    <div class="notice notice--error error-summary" role="alert" tabindex="-1" data-autofocus>
        <h2>Er ging iets mis. Controleer het volgende:</h2>
        <ul>
            <?php foreach ($errors as $field => $message): ?>
                <li><a href="#<?= e(is_string($field) ? $field : '') ?>"><?= e($message) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php
}

/** Attributen voor een veld met (mogelijk) een fout. */
function field_error(array $errors, string $field): string
{
    if (!isset($errors[$field])) {
        return '';
    }
    return '<p class="field-error" id="' . e($field) . '-error">' . e($errors[$field]) . '</p>';
}

function invalid_attr(array $errors, string $field): string
{
    return isset($errors[$field]) ? ' aria-invalid="true" aria-describedby="' . e($field) . '-error"' : '';
}

/** JSON veilig in de pagina zetten voor admin.js. */
function json_for_page(mixed $data): string
{
    return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
}

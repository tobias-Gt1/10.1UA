<?php
/**
 * Installeert de database: maakt de tabellen aan en vult ze met de startinhoud.
 *
 *   php bin/install.php           installeert alleen als de database nog leeg is
 *   php bin/install.php --fresh   wist ALLE bestaande inhoud en begint opnieuw
 *
 * Geen opdrachtregel beschikbaar? Importeer dan database/schema.sql en daarna
 * database/seed.sql via phpMyAdmin.
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/app/bootstrap.php';

$fresh = in_array('--fresh', $argv, true);

try {
    $pdo = Database::pdo();
} catch (PDOException $e) {
    fwrite(STDERR, "Kan geen verbinding maken met de database: {$e->getMessage()}\n");
    fwrite(STDERR, "Controleer config/config.php.\n");
    exit(1);
}

$exists = (bool) $pdo->query("SHOW TABLES LIKE 'locations'")->fetch();
if ($exists && !$fresh) {
    fwrite(STDERR, "De database is al geïnstalleerd. Gebruik --fresh om alles te wissen en opnieuw te beginnen.\n");
    exit(1);
}

foreach (['schema.sql', 'seed.sql'] as $file) {
    $sql = file_get_contents(APP_ROOT . '/database/' . $file);
    // Splits op een puntkomma aan het einde van een regel (niet binnen teksten).
    $statements = preg_split('/;\s*\n/', $sql) ?: [];
    foreach ($statements as $statement) {
        $lines = array_filter(explode("\n", $statement), static fn ($l) => !str_starts_with(trim($l), '--'));
        $statement = trim(implode("\n", $lines));
        if ($statement !== '') {
            $pdo->exec($statement);
        }
    }
    echo "✔ {$file} uitgevoerd\n";
}

echo "\nKlaar! Log in op /admin/ met gebruikersnaam 'beheerder' en wachtwoord 'Oudegracht1929!'.\n";
echo "Je wordt direct gevraagd een eigen wachtwoord te kiezen.\n";

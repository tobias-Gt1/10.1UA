<?php
/**
 * Kopieer dit bestand naar config.php en vul de gegevens van de server in.
 * config.php staat in .gitignore: wachtwoorden horen niet in Git.
 *
 * Elke waarde kan ook via een omgevingsvariabele worden gezet
 * (DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS, APP_DEBUG).
 */
return [
    'db' => [
        'host'     => getenv('DB_HOST') ?: '127.0.0.1',
        'port'     => (int) (getenv('DB_PORT') ?: 3306),
        'name'     => getenv('DB_NAME') ?: 'oudegracht',
        'user'     => getenv('DB_USER') ?: 'oudegracht',
        'password' => getenv('DB_PASS') ?: '',
    ],
    // Alleen op een ontwikkelcomputer op true zetten: toont technische foutmeldingen.
    'debug' => filter_var(getenv('APP_DEBUG') ?: false, FILTER_VALIDATE_BOOLEAN),
    // Maximale grootte van een geüploade afbeelding in bytes (8 MB).
    'max_image_bytes' => 8 * 1024 * 1024,
    // Maximale grootte van een geüploade video in bytes (200 MB). Let op: ook
    // upload_max_filesize en post_max_size in php.ini moeten groot genoeg zijn.
    'max_video_bytes' => 200 * 1024 * 1024,
    // Na hoeveel minuten zonder activiteit een CMS-gebruiker wordt uitgelogd.
    'session_timeout_minutes' => 60,
];

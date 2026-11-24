<?php
/**
 * Bescherming tegen Cross-Site Request Forgery: elk formulier in het CMS
 * bevat een geheim token dat bij het versturen wordt gecontroleerd.
 */
declare(strict_types=1);

final class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . e(self::token()) . '">';
    }

    public static function isValid(): bool
    {
        $sent = $_POST['csrf_token'] ?? '';
        return is_string($sent) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $sent);
    }

    /** Stopt het verzoek als het token ontbreekt of onjuist is. */
    public static function verify(): void
    {
        if (!self::isValid()) {
            http_response_code(400);
            flash('error', 'Het formulier is verlopen. Probeer het opnieuw.');
            // Terug naar dezelfde pagina (nooit naar een externe Referer: geen open redirect)
            redirect(basename(parse_url($_SERVER['REQUEST_URI'] ?? 'index.php', PHP_URL_PATH) ?: 'index.php'));
        }
    }
}

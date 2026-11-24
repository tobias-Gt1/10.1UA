<?php
/**
 * Inloggen, uitloggen en rechten in het CMS.
 *
 * Rollen:
 *  - redacteur: beheert inhoud (punten, afbeeldingen, route, quiz, teksten)
 *  - beheerder: alles van de redacteur + gebruikers beheren
 */
declare(strict_types=1);

final class Auth
{
    private const MAX_ATTEMPTS = 5;
    private const LOCK_MINUTES = 15;

    public static function user(): ?array
    {
        static $user = false;
        if ($user === false) {
            $id = (int) ($_SESSION['user_id'] ?? 0);
            $user = $id > 0
                ? Database::one('SELECT id, username, display_name, role, must_change_password FROM users WHERE id = ?', [$id])
                : null;
        }
        return $user;
    }

    public static function isLockedOut(string $username, string $ip): bool
    {
        $row = Database::one(
            'SELECT COUNT(*) AS n FROM login_attempts
             WHERE username = ? AND ip_address = ? AND attempted_at > (NOW() - INTERVAL ' . self::LOCK_MINUTES . ' MINUTE)',
            [$username, $ip]
        );
        return (int) ($row['n'] ?? 0) >= self::MAX_ATTEMPTS;
    }

    /** Probeert in te loggen. Geeft een foutmelding terug, of null bij succes. */
    public static function attempt(string $username, string $password): ?string
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'onbekend';
        if (self::isLockedOut($username, $ip)) {
            return 'Te veel mislukte pogingen. Probeer het over ' . self::LOCK_MINUTES . ' minuten opnieuw.';
        }

        $user = Database::one('SELECT id, password_hash FROM users WHERE username = ?', [$username]);
        // Ook bij een onbekende gebruiker een hash controleren, zodat de responstijd niets verraadt.
        $hash = $user['password_hash'] ?? '$2y$10$Z7tCmDI3yew2Uaa8rOfoJuF.bAYj5.NJlznxMKLmVh30M7N8pKogO';
        if (!password_verify($password, $hash) || $user === null) {
            Database::query('INSERT INTO login_attempts (username, ip_address) VALUES (?, ?)', [$username, $ip]);
            return 'De combinatie van gebruikersnaam en wachtwoord klopt niet.';
        }

        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            Database::query('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($password, PASSWORD_DEFAULT), $user['id']]);
        }
        Database::query('DELETE FROM login_attempts WHERE username = ? AND ip_address = ?', [$username, $ip]);
        Database::query('UPDATE users SET last_login_at = NOW() WHERE id = ?', [$user['id']]);

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['last_activity'] = time();
        return null;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 3600, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    /** Gebruik bovenaan iedere CMS-pagina. */
    public static function requireLogin(bool $allowPasswordChange = false): array
    {
        $timeout = (int) config('session_timeout_minutes', 60) * 60;
        if (isset($_SESSION['last_activity']) && time() - (int) $_SESSION['last_activity'] > $timeout) {
            self::logout();
            start_secure_session();
            flash('info', 'Je bent automatisch uitgelogd omdat je een tijd niets hebt gedaan.');
            redirect('login.php');
        }

        $user = self::user();
        if ($user === null) {
            redirect('login.php');
        }
        $_SESSION['last_activity'] = time();

        if ((int) $user['must_change_password'] === 1 && !$allowPasswordChange) {
            flash('info', 'Kies eerst een nieuw, persoonlijk wachtwoord.');
            redirect('account.php');
        }
        return $user;
    }

    public static function requireRole(string $role): array
    {
        $user = self::requireLogin();
        if ($role === 'beheerder' && $user['role'] !== 'beheerder') {
            http_response_code(403);
            flash('error', 'Alleen een beheerder mag deze pagina gebruiken.');
            redirect('index.php');
        }
        return $user;
    }

    /** Controleert of een wachtwoord sterk genoeg is. Geeft een foutmelding of null. */
    public static function passwordProblem(string $password): ?string
    {
        if (mb_strlen($password) < 10) {
            return 'Het wachtwoord moet minstens 10 tekens lang zijn.';
        }
        if (!preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
            return 'Gebruik in het wachtwoord zowel letters als cijfers.';
        }
        return null;
    }
}

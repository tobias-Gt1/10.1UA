<?php
/**
 * Kleine hulpfuncties die overal worden gebruikt.
 */
declare(strict_types=1);

function config(string $key, mixed $default = null): mixed
{
    return $GLOBALS['config'][$key] ?? $default;
}

/** HTML-escapen: gebruik dit voor ALLE output van gebruikersinvoer (voorkomt XSS). */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}

function redirect(string $url): never
{
    header('Location: ' . $url, true, 303);
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/** Haalt een tekstveld uit $_POST, ontdaan van spaties aan het begin en eind. */
function post_string(string $key, int $maxLength = 0): string
{
    $value = $_POST[$key] ?? '';
    if (!is_string($value)) {
        return '';
    }
    $value = trim(str_replace("\r\n", "\n", $value));
    if ($maxLength > 0 && mb_strlen($value) > $maxLength) {
        $value = mb_substr($value, 0, $maxLength);
    }
    return $value;
}

function query_int(string $key): int
{
    $value = filter_input(INPUT_GET, $key, FILTER_VALIDATE_INT);
    return is_int($value) ? $value : 0;
}

function post_int(string $key): int
{
    $value = filter_var($_POST[$key] ?? null, FILTER_VALIDATE_INT);
    return is_int($value) ? $value : 0;
}

/** Seconden (83.5) naar "1:23.5". */
function format_time(float $seconds): string
{
    $seconds = max(0, $seconds);
    $minutes = (int) floor($seconds / 60);
    $rest = $seconds - $minutes * 60;
    $restText = fmod($rest, 1.0) === 0.0 ? sprintf('%02d', (int) $rest) : sprintf('%04.1f', $rest);
    return $minutes . ':' . $restText;
}

/**
 * Leest een tijd zoals medewerkers die typen: "1:23", "1:23.5", "83" of "83,5".
 * Geeft null terug bij ongeldige invoer.
 */
function parse_time(string $input): ?float
{
    $input = str_replace(',', '.', trim($input));
    if (preg_match('/^(\d{1,3}):([0-5]?\d(?:\.\d)?)$/', $input, $m)) {
        return (int) $m[1] * 60 + (float) $m[2];
    }
    if (preg_match('/^\d{1,4}(?:\.\d)?$/', $input)) {
        return (float) $input;
    }
    return null;
}

function parse_coordinate(string $input, float $min, float $max): ?float
{
    $input = str_replace(',', '.', trim($input));
    if (!is_numeric($input)) {
        return null;
    }
    $value = (float) $input;
    return ($value >= $min && $value <= $max) ? round($value, 6) : null;
}

/** Zet een tekst met lege regels om naar <p>-alinea's (veilig ge-escaped). */
function paragraphs(string $text): string
{
    $parts = preg_split('/\n\s*\n/', trim($text)) ?: [];
    $html = '';
    foreach ($parts as $part) {
        $html .= '<p>' . nl2br(e(trim($part)), false) . '</p>';
    }
    return $html;
}

/* ---------- Flashberichten (meldingen na een actie) ---------- */

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

/** @return array<int, array{type: string, message: string}> */
function take_flashes(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

/** Schrijft een fout weg in het serverlog zonder details aan de gebruiker te tonen. */
function log_error(Throwable $e): void
{
    error_log('[Oudegracht] ' . $e::class . ': ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
}

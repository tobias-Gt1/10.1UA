<?php
/**
 * Router voor de ingebouwde PHP-ontwikkelserver:
 *
 *   php -S localhost:8000 -t public dev-router.php
 *
 * De ingebouwde server ondersteunt geen ‘Range’-verzoeken. Zonder Range kan een
 * browser niet naar een ander moment in de video springen. Deze router levert
 * video's daarom zelf, mét Range-ondersteuning. Alleen bedoeld voor ontwikkeling;
 * Apache en Nginx doen dit op de echte server vanzelf.
 */
declare(strict_types=1);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$file = realpath(__DIR__ . '/public' . $path);
$public = realpath(__DIR__ . '/public');

if ($file === false || !str_starts_with($file, $public) || !is_file($file) || !preg_match('/\.(mp4|m4v|webm)$/i', $file)) {
    return false; // laat de ingebouwde server het verzoek gewoon afhandelen
}

$size = filesize($file);
$start = 0;
$end = $size - 1;

header('Accept-Ranges: bytes');
header('Content-Type: video/mp4');

if (isset($_SERVER['HTTP_RANGE']) && preg_match('/bytes=(\d*)-(\d*)/', $_SERVER['HTTP_RANGE'], $m)) {
    if ($m[1] === '' && $m[2] !== '') {
        $start = max(0, $size - (int) $m[2]);
    } else {
        $start = (int) $m[1];
        if ($m[2] !== '') {
            $end = min($end, (int) $m[2]);
        }
    }
    if ($start > $end || $start >= $size) {
        http_response_code(416);
        header("Content-Range: bytes */$size");
        return true;
    }
    http_response_code(206);
    header("Content-Range: bytes $start-$end/$size");
}

$length = $end - $start + 1;
header('Content-Length: ' . $length);

$handle = fopen($file, 'rb');
fseek($handle, $start);
while ($length > 0 && !feof($handle)) {
    $chunk = fread($handle, (int) min(1024 * 256, $length));
    echo $chunk;
    $length -= strlen($chunk);
    flush();
}
fclose($handle);
return true;

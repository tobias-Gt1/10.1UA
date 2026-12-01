<?php
/**
 * Veilig verwerken van uploads.
 *  - Controle op uploadfouten en bestandsgrootte
 *  - Controle van het echte bestandstype (niet de extensie of wat de browser zegt)
 *  - Afbeeldingen worden opnieuw opgeslagen met GD: verkleind tot max. 2400 px
 *    en ontdaan van metadata en eventuele verstopte code
 *  - Willekeurige bestandsnaam, zodat bestaande bestanden nooit worden overschreven
 */
declare(strict_types=1);

final class Upload
{
    private const IMAGE_TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    private const MAX_DIMENSION = 2400;

    /**
     * @param array<string, mixed> $file een element uit $_FILES
     * @return string pad t.o.v. public/, bijv. "uploads/images/ab12....jpg"
     * @throws RuntimeException met een begrijpelijke melding voor de medewerker
     */
    public static function image(array $file): string
    {
        self::checkUploadError($file, (int) config('max_image_bytes', 8 * 1024 * 1024));

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset(self::IMAGE_TYPES[$mime]) || @getimagesize($file['tmp_name']) === false) {
            throw new RuntimeException('Dit bestand is geen geldige afbeelding. Kies een JPG, PNG of WebP.');
        }

        $source = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($file['tmp_name']),
            'image/png'  => @imagecreatefrompng($file['tmp_name']),
            'image/webp' => @imagecreatefromwebp($file['tmp_name']),
        };
        if ($source === false) {
            throw new RuntimeException('De afbeelding kon niet worden gelezen. Probeer een ander bestand.');
        }

        $width = imagesx($source);
        $height = imagesy($source);
        $scale = min(1, self::MAX_DIMENSION / max($width, $height));
        $newWidth = max(1, (int) round($width * $scale));
        $newHeight = max(1, (int) round($height * $scale));

        $target = imagecreatetruecolor($newWidth, $newHeight);
        if ($mime !== 'image/jpeg') {
            imagealphablending($target, false);
            imagesavealpha($target, true);
        }
        imagecopyresampled($target, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        $extension = self::IMAGE_TYPES[$mime];
        $relative = 'uploads/images/' . bin2hex(random_bytes(16)) . '.' . $extension;
        $absolute = PUBLIC_ROOT . '/' . $relative;
        self::ensureDirectory(dirname($absolute));

        $saved = match ($extension) {
            'jpg'  => imagejpeg($target, $absolute, 85),
            'png'  => imagepng($target, $absolute, 7),
            'webp' => imagewebp($target, $absolute, 85),
        };
        imagedestroy($source);
        imagedestroy($target);

        if (!$saved) {
            throw new RuntimeException('De afbeelding kon niet worden opgeslagen. Neem contact op met de technische beheerder.');
        }
        return $relative;
    }

    /** @param array<string, mixed> $file */
    public static function video(array $file): string
    {
        self::checkUploadError($file, (int) config('max_video_bytes', 200 * 1024 * 1024));

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!in_array($mime, ['video/mp4', 'video/x-m4v'], true)) {
            throw new RuntimeException('Alleen MP4-video\'s zijn toegestaan (H.264), zodat de film op elk apparaat werkt.');
        }

        $relative = 'uploads/video/' . bin2hex(random_bytes(16)) . '.mp4';
        $absolute = PUBLIC_ROOT . '/' . $relative;
        self::ensureDirectory(dirname($absolute));
        if (!move_uploaded_file($file['tmp_name'], $absolute)) {
            throw new RuntimeException('De video kon niet worden opgeslagen.');
        }
        return $relative;
    }

    /** Verwijdert een eerder geüpload bestand (nooit iets buiten uploads/). */
    public static function delete(?string $relative): void
    {
        if ($relative === null || !str_starts_with($relative, 'uploads/') || str_starts_with($relative, 'uploads/seed/')) {
            return;
        }
        $absolute = realpath(PUBLIC_ROOT . '/' . $relative);
        $uploads = realpath(PUBLIC_ROOT . '/uploads');
        if ($absolute !== false && $uploads !== false && str_starts_with($absolute, $uploads . DIRECTORY_SEPARATOR)) {
            @unlink($absolute);
        }
    }

    public static function wasSent(string $field): bool
    {
        return isset($_FILES[$field]) && is_array($_FILES[$field]) && ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
    }

    /** @param array<string, mixed> $file */
    private static function checkUploadError(array $file, int $maxBytes): void
    {
        $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;
        if (is_array($error)) {
            throw new RuntimeException('Upload één bestand tegelijk.');
        }
        switch ($error) {
            case UPLOAD_ERR_OK:
                break;
            case UPLOAD_ERR_NO_FILE:
                throw new RuntimeException('Kies eerst een bestand.');
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                throw new RuntimeException('Het bestand is te groot.');
            default:
                throw new RuntimeException('Het uploaden is mislukt. Probeer het opnieuw.');
        }
        if (!is_uploaded_file($file['tmp_name'])) {
            throw new RuntimeException('Ongeldige upload.');
        }
        if ((int) $file['size'] > $maxBytes) {
            throw new RuntimeException('Het bestand is te groot (maximaal ' . round($maxBytes / 1024 / 1024) . ' MB).');
        }
    }

    private static function ensureDirectory(string $directory): void
    {
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new RuntimeException('De uploadmap kan niet worden aangemaakt. Controleer de maprechten.');
        }
    }
}

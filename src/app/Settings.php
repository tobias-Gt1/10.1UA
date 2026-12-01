<?php
/**
 * Instellingen en vaste teksten (sleutel/waarde-tabel).
 */
declare(strict_types=1);

final class Settings
{
    /** Alle sleutels die het CMS mag beheren, met een standaardwaarde. */
    public const DEFAULTS = [
        'site_title_nl'    => 'Ontmoet de Oudegracht',
        'site_title_en'    => 'Meet the Oudegracht',
        'site_subtitle_nl' => '',
        'site_subtitle_en' => '',
        'intro_title_nl'   => '',
        'intro_title_en'   => '',
        'intro_text_nl'    => '',
        'intro_text_en'    => '',
        'colofon_text_nl'  => '',
        'colofon_text_en'  => '',
        'video_path'       => 'assets/video/oudegracht-1929.mp4',
        'poster_path'      => 'assets/video/poster.jpg',
        'idle_timeout'     => '120',
        'sound_default'    => '1',
        'default_lang'     => 'nl',
        'route_shape'      => '[]',
    ];

    private static ?array $cache = null;

    /** @return array<string, string> */
    public static function all(): array
    {
        if (self::$cache === null) {
            $values = self::DEFAULTS;
            foreach (Database::all('SELECT setting_key, setting_value FROM settings') as $row) {
                $values[$row['setting_key']] = $row['setting_value'];
            }
            self::$cache = $values;
        }
        return self::$cache;
    }

    public static function get(string $key): string
    {
        return self::all()[$key] ?? '';
    }

    public static function set(string $key, string $value): void
    {
        if (!array_key_exists($key, self::DEFAULTS)) {
            throw new InvalidArgumentException('Onbekende instelling: ' . $key);
        }
        Database::query(
            'INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)',
            [$key, $value]
        );
        self::$cache = null;
    }
}

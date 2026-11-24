<?php
/**
 * Stelt alle inhoud samen die de webapplicatie nodig heeft (één JSON-object).
 * Wordt gebruikt door index.php (direct in de pagina) en api/content.php.
 */
declare(strict_types=1);

final class Content
{
    public static function forApp(): array
    {
        $settings = Settings::all();

        $locations = Database::all(
            'SELECT id, code, title_nl, title_en, text_nl, text_en, time_start, lat, lng
             FROM locations WHERE is_published = 1 ORDER BY time_start, id'
        );
        $imagesByLocation = [];
        $images = Database::all(
            'SELECT location_id, file_path, alt_nl, alt_en, caption_nl, caption_en, source_url
             FROM images WHERE file_path IS NOT NULL ORDER BY sort_order, id'
        );
        foreach ($images as $image) {
            $imagesByLocation[(int) $image['location_id']][] = [
                'src'     => $image['file_path'],
                'alt'     => self::pair($image['alt_nl'], $image['alt_en']),
                'caption' => self::pair($image['caption_nl'], $image['caption_en']),
                'source'  => $image['source_url'],
            ];
        }

        $appLocations = [];
        foreach ($locations as $location) {
            $appLocations[] = [
                'id'     => (int) $location['id'],
                'code'   => $location['code'],
                'title'  => self::pair($location['title_nl'], $location['title_en']),
                'text'   => self::pair($location['text_nl'], $location['text_en']),
                'time'   => (float) $location['time_start'],
                'lat'    => (float) $location['lat'],
                'lng'    => (float) $location['lng'],
                'images' => $imagesByLocation[(int) $location['id']] ?? [],
            ];
        }

        $keyframes = array_map(static fn (array $row): array => [
            'time' => (float) $row['time_sec'],
            'lat'  => (float) $row['lat'],
            'lng'  => (float) $row['lng'],
        ], Database::all('SELECT time_sec, lat, lng FROM route_keyframes ORDER BY time_sec'));

        $quiz = [];
        foreach (Database::all('SELECT * FROM quiz_questions WHERE is_published = 1 ORDER BY sort_order, id') as $q) {
            $quiz[] = [
                'question'    => self::pair($q['question_nl'], $q['question_en']),
                'answers'     => [
                    self::pair($q['answer1_nl'], $q['answer1_en']),
                    self::pair($q['answer2_nl'], $q['answer2_en']),
                    self::pair($q['answer3_nl'], $q['answer3_en']),
                ],
                'correct'     => (int) $q['correct_answer'] - 1,
                'explanation' => self::pair($q['explanation_nl'], $q['explanation_en']),
            ];
        }

        $shape = json_decode($settings['route_shape'], true);

        return [
            'settings' => [
                'title'        => self::pair($settings['site_title_nl'], $settings['site_title_en']),
                'subtitle'     => self::pair($settings['site_subtitle_nl'], $settings['site_subtitle_en']),
                'introTitle'   => self::pair($settings['intro_title_nl'], $settings['intro_title_en']),
                'introText'    => self::pair($settings['intro_text_nl'], $settings['intro_text_en']),
                'colofon'      => self::pair($settings['colofon_text_nl'], $settings['colofon_text_en']),
                'video'        => $settings['video_path'],
                'poster'       => $settings['poster_path'],
                'idleTimeout'  => max(30, (int) $settings['idle_timeout']),
                'soundDefault' => $settings['sound_default'] === '1',
                'defaultLang'  => in_array($settings['default_lang'], ['nl', 'en'], true) ? $settings['default_lang'] : 'nl',
            ],
            'locations' => $appLocations,
            'route'     => [
                'shape'     => is_array($shape) ? $shape : [],
                'keyframes' => $keyframes,
            ],
            'quiz'      => $quiz,
        ];
    }

    /** Engelse tekst valt terug op Nederlands als die nog niet is ingevuld. */
    private static function pair(string $nl, string $en): array
    {
        return ['nl' => $nl, 'en' => $en !== '' ? $en : $nl];
    }
}

<?php

namespace App;

/**
 * Published about-page copy and photographs.
 * The words and pictures are the live page at /about/.
 */
class AboutPage
{
    /**
     * @return array<string, mixed>
     */
    public static function data(): array
    {
        static $data = null;

        if ($data === null) {
            $path = __DIR__ . '/../data/about-page.json';
            $data = json_decode((string) file_get_contents($path), true) ?: [];
        }

        return $data;
    }

    public static function image(string $file): string
    {
        return get_theme_file_uri('resources/images/about/' . ltrim($file, '/'));
    }
}

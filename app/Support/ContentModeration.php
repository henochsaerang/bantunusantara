<?php

namespace App\Support;

use Illuminate\Support\Str;

final class ContentModeration
{
    /**
     * Daftar kata provokatif/SARA yang terdeteksi pada teks.
     *
     * @return list<string>
     */
    public static function violations(?string $text): array
    {
        $haystack = Str::lower(strip_tags((string) $text));

        if ($haystack === '') {
            return [];
        }

        $terms = array_map(
            fn (string $term) => Str::lower($term),
            config('bantunusantara.prohibited_terms', [])
        );

        return array_values(array_filter(
            $terms,
            fn (string $term) => $term !== '' && str_contains($haystack, $term)
        ));
    }

    public static function isClean(?string $text): bool
    {
        return self::violations($text) === [];
    }

    /**
     * Sensor kata yang terdeteksi untuk tampilan pratinjau.
     */
    public static function mask(?string $text): string
    {
        $result = (string) $text;

        foreach (config('bantunusantara.prohibited_terms', []) as $term) {
            $result = preg_replace('/'.preg_quote($term, '/').'/iu', str_repeat('*', mb_strlen($term)), $result) ?? $result;
        }

        return $result;
    }
}

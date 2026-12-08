<?php

namespace Database\Seeders\Support;

use RuntimeException;

/**
 * Generator aset demo (foto lapangan, cover, dan dokumen rujukan) berbasis GD
 * agar aplikasi dapat di-seed tanpa bergantung pada file eksternal.
 */
final class DemoImages
{
    /**
     * Foto cover kampanye 16:9.
     */
    public static function cover(string $key, string $theme = 'wamena'): string
    {
        $path = self::path('cover-'.$key.'.jpg');

        if (! is_file($path)) {
            self::scene($path, $theme, 1600, 900, $key);
        }

        return $path;
    }

    /**
     * Foto dokumentasi lapangan (untuk Live Story).
     */
    public static function story(string $key, string $theme = 'wamena'): string
    {
        $path = self::path('story-'.$key.'.jpg');

        if (! is_file($path)) {
            self::scene($path, $theme, 1200, 800, $key);
        }

        return $path;
    }

    /**
     * Dokumen rujukan otoritatif (surat/laporan posko) yang tampil sebagai
     * bukti di panel moderasi.
     *
     * @param  array{organization:string, title:string, post:string, source:string, date:string, fatalities:int, injured:int, displaced:int, number:string}  $meta
     */
    public static function document(string $key, array $meta): string
    {
        $path = self::path('doc-'.$key.'.jpg');

        if (is_file($path)) {
            return $path;
        }

        self::ensureGd();

        $width = 1000;
        $height = 1300;
        $image = imagecreatetruecolor($width, $height);

        $paper = imagecolorallocate($image, 250, 249, 245);
        $ink = imagecolorallocate($image, 30, 41, 59);
        $muted = imagecolorallocate($image, 100, 116, 139);
        $line = imagecolorallocate($image, 203, 213, 225);
        $accent = imagecolorallocate($image, 4, 120, 87);
        $stamp = imagecolorallocatealpha($image, 190, 18, 60, 70);

        imagefilledrectangle($image, 0, 0, $width, $height, $paper);
        imagerectangle($image, 38, 38, $width - 38, $height - 38, $line);

        // Header lembaga
        self::text($image, 19, 80, 100, $ink, strtoupper($meta['organization']), true);
        self::text($image, 13, 80, 130, $muted, 'Sekretariat Posko Tanggap Darurat — Dokumen Rujukan Otoritatif');
        imageline($image, 80, 160, $width - 80, 160, $accent);
        imageline($image, 80, 164, $width - 80, 164, $line);

        self::text($image, 22, 80, 230, $ink, $meta['title'], true);
        self::text($image, 13, 80, 268, $muted, 'Rekap data agregat — tanpa nama korban, NIK, atau alamat rumah (UU PDP No. 27/2022).');

        // Kotak metadata
        imagefilledrectangle($image, 80, 315, $width - 80, 505, imagecolorallocate($image, 241, 245, 249));
        $rows = [
            'Nomor Dokumen' => $meta['number'],
            'Nama Posko / RS' => $meta['post'],
            'Sumber Data' => $meta['source'],
            'Tanggal Rekap' => $meta['date'],
        ];
        $y = 345;
        foreach ($rows as $label => $value) {
            self::text($image, 12, 105, $y, $muted, $label);
            self::text($image, 13, 300, $y, $ink, $value, true);
            $y += 40;
        }

        // Tabel dampak
        self::text($image, 16, 80, 570, $ink, 'REKAPITULASI DAMPAK (AGREGAT)', true);
        $tableTop = 610;
        $colW = 220;
        $headers = ['Korban Jiwa', 'Luka-Luka', 'Pengungsi'];
        $values = [
            number_format($meta['fatalities'], 0, ',', '.').' jiwa',
            number_format($meta['injured'], 0, ',', '.').' orang',
            number_format($meta['displaced'], 0, ',', '.').' orang',
        ];

        imagefilledrectangle($image, 80, $tableTop, $width - 80, $tableTop + 46, imagecolorallocate($image, 15, 23, 42));
        foreach ($headers as $index => $header) {
            self::text($image, 13, 100 + ($index * 280), $tableTop + 30, imagecolorallocate($image, 255, 255, 255), $header, true);
        }
        imagerectangle($image, 80, $tableTop, $width - 80, $tableTop + 140, $line);
        foreach ($values as $index => $value) {
            self::text($image, 18, 100 + ($index * 280), $tableTop + 100, $ink, $value, true);
            if ($index > 0) {
                imageline($image, 80 + ($index * 280), $tableTop, 80 + ($index * 280), $tableTop + 140, $line);
            }
        }
        imageline($image, 80, $tableTop + 140, $width - 80, $tableTop + 140, $line);

        // Paragraf keterangan
        $paragraphs = [
            'Berdasarkan verifikasi lapangan dan koordinasi dengan instansi berwenang, data di atas',
            'merupakan rekap agregat sementara. Angka dapat berubah seiring proses pendataan lanjutan.',
            '',
            'Data pribadi korban dan pengungsi tidak dicatat dalam sistem ini. Segala bentuk penyebaran',
            'informasi yang tidak bersumber dari dokumen resmi dapat dikenai ketentuan UU ITE.',
        ];
        $y = 820;
        foreach ($paragraphs as $paragraph) {
            if ($paragraph !== '') {
                self::text($image, 13, 80, $y, $ink, $paragraph);
            }
            $y += 34;
        }

        // Stempel verifikasi
        $cx = 770;
        $cy = 1080;
        imagefilledellipse($image, $cx, $cy, 230, 230, $stamp);
        imageellipse($image, $cx, $cy, 230, 230, $stamp);
        imageellipse($image, $cx, $cy, 190, 190, $stamp);
        self::text($image, 20, $cx - 78, $cy - 5, $stamp, 'DOKUMEN', true);
        self::text($image, 17, $cx - 66, $cy + 35, $stamp, 'RUJUKAN', true);

        // Tanda tangan
        imageline($image, 120, 1140, 400, 1140, $line);
        self::text($image, 12, 120, 1170, $muted, 'Koordinator Posko / Instansi Rujukan');
        self::text($image, 12, 80, 1240, $muted, 'Dokumen ini diunggah ke BantuNusantara sebagai bukti sumber sebelum verifikasi admin.');

        imagejpeg($image, $path, 86);
        imagedestroy($image);

        return $path;
    }

    private static function scene(string $path, string $theme, int $width, int $height, string $seed): void
    {
        self::ensureGd();

        $palette = self::palette($theme);
        $image = imagecreatetruecolor($width, $height);

        mt_srand(crc32($seed));

        // Langit bergradasi
        for ($y = 0; $y < $height; $y++) {
            $ratio = $y / max(1, $height - 1);
            [$r, $g, $b] = self::lerp($palette['sky_top'], $palette['sky_bottom'], $ratio);
            imageline($image, 0, $y, $width, $y, imagecolorallocate($image, $r, $g, $b));
        }

        // Cahaya matahari / haze
        $sunX = (int) ($width * (0.62 + (mt_rand(-10, 10) / 100)));
        $sunY = (int) ($height * 0.30);
        for ($i = 26; $i >= 1; $i--) {
            $radius = (int) ($i * ($width / 34));
            $alpha = 118 - ($i * 3);
            $color = imagecolorallocatealpha($image, $palette['glow'][0], $palette['glow'][1], $palette['glow'][2], max(0, $alpha));
            imagefilledellipse($image, $sunX, $sunY, $radius, $radius, $color);
        }
        imagefilledellipse($image, $sunX, $sunY, (int) ($width * 0.055), (int) ($width * 0.055), imagecolorallocate($image, ...$palette['glow']));

        // Awan tipis
        for ($i = 0; $i < 7; $i++) {
            $cloudColor = imagecolorallocatealpha($image, 255, 255, 255, mt_rand(100, 118));
            $cloudY = (int) ($height * (0.10 + (mt_rand(0, 25) / 100)));
            $cloudW = (int) ($width * (0.16 + (mt_rand(0, 20) / 100)));
            imagefilledellipse($image, mt_rand(0, $width), $cloudY, $cloudW, (int) ($cloudW * 0.12), $cloudColor);
        }

        // Pegunungan berlapis
        $far = imagecolorallocatealpha($image, $palette['mountain_far'][0], $palette['mountain_far'][1], $palette['mountain_far'][2], 26);
        $mid = imagecolorallocate($image, ...$palette['mountain_mid']);
        $near = imagecolorallocate($image, ...$palette['mountain_near']);

        $ridge = [
            [0, (int) ($height * 0.56)],
            [(int) ($width * 0.10), (int) ($height * 0.45)],
            [(int) ($width * 0.22), (int) ($height * 0.53)],
            [(int) ($width * 0.34), (int) ($height * 0.40)],
            [(int) ($width * 0.48), (int) ($height * 0.52)],
            [(int) ($width * 0.63), (int) ($height * 0.42)],
            [(int) ($width * 0.78), (int) ($height * 0.54)],
            [(int) ($width * 0.90), (int) ($height * 0.47)],
            [$width, (int) ($height * 0.55)],
            [$width, $height],
            [0, $height],
        ];
        self::polygon($image, $ridge, $far);

        $midRidge = [
            [0, (int) ($height * 0.68)],
            [(int) ($width * 0.16), (int) ($height * 0.58)],
            [(int) ($width * 0.30), (int) ($height * 0.68)],
            [(int) ($width * 0.45), (int) ($height * 0.56)],
            [(int) ($width * 0.60), (int) ($height * 0.66)],
            [(int) ($width * 0.76), (int) ($height * 0.57)],
            [(int) ($width * 0.92), (int) ($height * 0.69)],
            [$width, (int) ($height * 0.64)],
            [$width, $height],
            [0, $height],
        ];
        self::polygon($image, $midRidge, $mid);

        // Tanah depan
        $ground = [
            [0, (int) ($height * 0.83)],
            [(int) ($width * 0.20), (int) ($height * 0.78)],
            [(int) ($width * 0.42), (int) ($height * 0.84)],
            [(int) ($width * 0.65), (int) ($height * 0.79)],
            [(int) ($width * 0.84), (int) ($height * 0.85)],
            [$width, (int) ($height * 0.81)],
            [$width, $height],
            [0, $height],
        ];
        self::polygon($image, $ground, $near);

        // Kabut hangat di horizon
        for ($i = 0; $i < 4; $i++) {
            $mist = imagecolorallocatealpha($image, $palette['glow'][0], $palette['glow'][1], $palette['glow'][2], 112);
            imagefilledellipse($image, (int) ($width * 0.55), (int) ($height * 0.70), (int) ($width * 0.9), (int) ($height * 0.10), $mist);
        }

        // Tenda pengungsian dengan cahaya hangat
        $tentBaseY = (int) ($height * 0.88);
        $tents = [
            ['x' => 0.16, 'w' => 0.16, 'h' => 0.14],
            ['x' => 0.34, 'w' => 0.13, 'h' => 0.11],
            ['x' => 0.52, 'w' => 0.18, 'h' => 0.15],
        ];
        foreach ($tents as $index => $tent) {
            $tw = (int) ($width * $tent['w']);
            $th = (int) ($height * $tent['h']);
            $tx = (int) ($width * $tent['x']);
            $ty = $tentBaseY - $th;

            // glow
            for ($g = 3; $g >= 1; $g--) {
                $glowColor = imagecolorallocatealpha($image, 251, 191, 36, 110 - ($g * 12));
                imagefilledellipse($image, $tx + (int) ($tw / 2), $tentBaseY - 10, $tw + ($g * 60), (int) ($th * 0.7), $glowColor);
            }

            // badan tenda
            self::polygon($image, [
                [$tx, $tentBaseY],
                [$tx + (int) ($tw * 0.12), $ty],
                [$tx + (int) ($tw * 0.88), $ty],
                [$tx + $tw, $tentBaseY],
            ], imagecolorallocate($image, 226, 232, 240));

            // atap
            self::polygon($image, [
                [$tx - 10, $ty],
                [$tx + (int) ($tw / 2), $ty - (int) ($th * 0.55)],
                [$tx + $tw + 10, $ty],
            ], imagecolorallocate($image, 248, 250, 252));

            // pintu bercahaya
            imagefilledrectangle($image, $tx + (int) ($tw * 0.42), $tentBaseY - (int) ($th * 0.55), $tx + (int) ($tw * 0.58), $tentBaseY, imagecolorallocate($image, 253, 186, 116));

            // garis tenda
            imageline($image, $tx + (int) ($tw * 0.5), $ty - (int) ($th * 0.55), $tx + (int) ($tw * 0.5), $ty, imagecolorallocate($image, 203, 213, 225));

            if ($index === 2) {
                // bendera kecil
                imageline($image, $tx + $tw + 14, $ty - 8, $tx + $tw + 14, $ty - 80, imagecolorallocate($image, 226, 232, 240));
                self::polygon($image, [
                    [$tx + $tw + 14, $ty - 80],
                    [$tx + $tw + 58, $ty - 68],
                    [$tx + $tw + 14, $ty - 56],
                ], imagecolorallocate($image, 225, 29, 72));
            }
        }

        // Siluet relawan / warga
        for ($i = 0; $i < 7; $i++) {
            $px = (int) ($width * (0.64 + (mt_rand(0, 100) / 400)));
            $py = $tentBaseY + mt_rand(-8, 22);
            $scale = mt_rand(10, 16);
            $person = imagecolorallocatealpha($image, 8, 20, 26, 20);
            imagefilledellipse($image, $px, $py - ($scale * 3), $scale, $scale, $person);
            self::polygon($image, [
                [$px - (int) ($scale * 0.7), $py],
                [$px + (int) ($scale * 0.7), $py],
                [$px + (int) ($scale * 0.5), $py - (int) ($scale * 2.4)],
                [$px - (int) ($scale * 0.5), $py - (int) ($scale * 2.4)],
            ], $person);
        }

        // Vignette lembut
        for ($i = 0; $i < 90; $i++) {
            $vignette = imagecolorallocatealpha($image, 2, 6, 12, 118);
            imagerectangle($image, $i, $i, $width - $i, $height - $i, $vignette);
        }

        // Grain halus
        for ($i = 0; $i < 2200; $i++) {
            $grain = imagecolorallocatealpha($image, mt_rand(180, 255), mt_rand(180, 255), mt_rand(180, 255), 116);
            imagesetpixel($image, mt_rand(0, $width - 1), mt_rand(0, $height - 1), $grain);
        }

        imagejpeg($image, $path, 88);
        imagedestroy($image);
    }

    /**
     * @return array<string, array{0:int,1:int,2:int}>
     */
    private static function palette(string $theme): array
    {
        return match ($theme) {
            'cianjur' => [
                'sky_top' => [26, 24, 48],
                'sky_bottom' => [122, 63, 72],
                'glow' => [250, 176, 102],
                'mountain_far' => [92, 58, 70],
                'mountain_mid' => [58, 36, 46],
                'mountain_near' => [26, 18, 24],
            ],
            'demak' => [
                'sky_top' => [8, 32, 48],
                'sky_bottom' => [64, 122, 138],
                'glow' => [188, 226, 228],
                'mountain_far' => [40, 92, 110],
                'mountain_mid' => [20, 60, 76],
                'mountain_near' => [8, 30, 42],
            ],
            default => [ // wamena
                'sky_top' => [8, 32, 40],
                'sky_bottom' => [80, 132, 128],
                'glow' => [244, 190, 120],
                'mountain_far' => [54, 100, 102],
                'mountain_mid' => [28, 68, 72],
                'mountain_near' => [10, 30, 34],
            ],
        };
    }

    /**
     * @param  array{0:int,1:int,2:int}  $from
     * @param  array{0:int,1:int,2:int}  $to
     * @return array{0:int,1:int,2:int}
     */
    private static function lerp(array $from, array $to, float $ratio): array
    {
        return [
            (int) round($from[0] + (($to[0] - $from[0]) * $ratio)),
            (int) round($from[1] + (($to[1] - $from[1]) * $ratio)),
            (int) round($from[2] + (($to[2] - $from[2]) * $ratio)),
        ];
    }

    /**
     * @param  array<int, array{0:int|float,1:int|float}>  $points
     */
    private static function polygon($image, array $points, int $color): void
    {
        $flat = [];

        foreach ($points as $point) {
            $flat[] = (int) $point[0];
            $flat[] = (int) $point[1];
        }

        if (count($flat) >= 6) {
            imagefilledpolygon($image, $flat, $color);
        }
    }

    private static function text($image, int $size, int $x, int $y, int $color, string $text, bool $bold = false): void
    {
        $font = self::fontPath($bold);

        if ($font !== null) {
            imagettftext($image, $size, 0, $x, $y, $color, $font, $text);

            return;
        }

        imagestring($image, 5, $x, $y - 12, $text, $color);
    }

    private static function fontPath(bool $bold): ?string
    {
        $candidates = $bold
            ? ['C:/Windows/Fonts/arialbd.ttf', 'C:/Windows/Fonts/segoeuib.ttf', '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf']
            : ['C:/Windows/Fonts/arial.ttf', 'C:/Windows/Fonts/segoeui.ttf', '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf'];

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    private static function path(string $filename): string
    {
        $directory = storage_path('app/demo-media');

        if (! is_dir($directory) && ! mkdir($directory, 0775, true) && ! is_dir($directory)) {
            throw new RuntimeException('Tidak dapat membuat direktori aset demo: '.$directory);
        }

        return $directory.DIRECTORY_SEPARATOR.$filename;
    }

    private static function ensureGd(): void
    {
        if (! function_exists('imagecreatetruecolor')) {
            throw new RuntimeException('Ekstensi PHP GD diperlukan untuk membuat aset demo. Aktifkan extension=gd.');
        }
    }
}

<?php

namespace App\Support;

final class ImageMemory
{
    /** Cukup untuk gambar 6000 x 6000 piksel yang harus diputar. */
    private const Limit = '512M';

    /** Menaikkan batas memori dan waktu permintaan ini saja, sebelum mengolah gambar besar. */
    public static function raise(): void
    {
        $current = ini_parse_quantity((string) ini_get('memory_limit'));

        if ($current > 0 && $current < ini_parse_quantity(self::Limit)) {
            ini_set('memory_limit', self::Limit);
        }

        set_time_limit(120);
    }
}

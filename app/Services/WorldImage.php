<?php

namespace App\Services;

use App\Models\SiteProfile;
use App\Support\ImageMemory;
use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Menyiapkan gambar Dunia untuk halaman depan.
 *
 * Dunia berputar di belakang layar, jadi gambarnya harus menutup sampai ke sudut. Tepinya disambung dengan
 * pantulannya sendiri, lalu sambungannya dikaburkan dan digelapkan supaya tidak terbaca.
 */
class WorldImage
{
    /** Gambar asli disimpan tertutup, supaya ukuran daratannya bisa disesuaikan lagi tanpa mengunggah ulang. */
    public const OriginalDisk = 'local';

    private const Folder = 'world';

    private const LargeSide = 2800;

    private const SmallSide = 1400;

    private const LargeMaxBytes = 600 * 1024;

    private const SmallMaxBytes = 250 * 1024;

    /** Jari-jari daratan yang pas dengan susunan layar pertama, dibanding setengah lebar hasil. */
    private const TargetHorizon = 0.41;

    /** Tempat sambungan mulai dikaburkan dan sampai sepenuhnya kabur, dibanding setengah lebar gambar asli. */
    private const BlendFrom = 0.93;

    private const BlendTo = 1.05;

    /**
     * Mengganti gambar Dunia, atau mengolah ulang gambar yang sudah ada dengan ukuran daratan baru.
     *
     * @param  int  $horizon  Jari-jari daratan di gambar asli, dalam persen dari setengah lebarnya
     */
    public function save(SiteProfile $profile, int $horizon, ?UploadedFile $upload = null): void
    {
        $originals = Storage::disk(self::OriginalDisk);
        $images = Storage::disk(WebImages::Disk);
        $contents = $upload?->getContent() ?? $originals->get((string) $profile->world_original);

        if (! is_string($contents)) {
            throw new RuntimeException('Gambar asli Dunia tidak ditemukan.');
        }

        $built = $this->build($contents, $horizon);
        $old = $profile->only(['world_original', 'world_large', 'world_small']);
        $name = self::Folder.'/'.Str::random(40);

        $images->put("{$name}.webp", $built['large']);
        $images->put("{$name}-small.webp", $built['small']);

        $profile->forceFill([
            'world_original' => $upload?->store(self::Folder, self::OriginalDisk) ?? $old['world_original'],
            'world_large' => "{$name}.webp",
            'world_small' => "{$name}-small.webp",
            'world_horizon' => $horizon,
        ])->save();

        $images->delete(array_filter([$old['world_large'], $old['world_small']]));

        if ($upload !== null && $old['world_original'] !== null) {
            $originals->delete($old['world_original']);
        }
    }

    /**
     * @param  string  $contents  Isi file gambar asli
     * @param  int  $horizon  Jari-jari daratan di gambar asli, dalam persen dari setengah lebarnya
     * @return array{large: string, small: string} Isi file WebP untuk desktop dan HP
     */
    private function build(string $contents, int $horizon): array
    {
        ImageMemory::raise();

        $tile = $this->squareTile($contents, (int) round(self::LargeSide * self::TargetHorizon / ($horizon / 100)));
        $world = $this->mirrorOutwards($tile);
        $this->hideSeams($world, imagesx($tile) / 2);

        return [
            'large' => $this->encode($world, 80, self::LargeMaxBytes),
            'small' => $this->encode($this->resized($world, self::SmallSide), 74, self::SmallMaxBytes),
        ];
    }

    /** Memotong gambar menjadi persegi dari tengah, lalu menyesuaikan ukuran daratannya. */
    private function squareTile(string $contents, int $side): GdImage
    {
        $source = @imagecreatefromstring($contents);

        if ($source === false) {
            throw new RuntimeException('Gambar Dunia tidak bisa dibaca.');
        }

        $width = imagesx($source);
        $height = imagesy($source);
        $crop = min($width, $height);
        $tile = $this->canvas($side);

        imagecopyresampled(
            $tile, $source,
            0, 0, intdiv($width - $crop, 2), intdiv($height - $crop, 2),
            $side, $side, $crop, $crop,
        );

        return $tile;
    }

    /** Mengisi kanvas dengan gambar di tengah dan pantulannya di sekeliling. */
    private function mirrorOutwards(GdImage $tile): GdImage
    {
        $side = imagesx($tile);
        $start = intdiv(self::LargeSide - $side, 2);
        $world = $this->canvas(self::LargeSide);

        $place = function (int ...$steps) use ($world, $tile, $side, $start): void {
            foreach (array_chunk($steps, 2) as [$column, $row]) {
                imagecopy($world, $tile, $start + $column * $side, $start + $row * $side, 0, 0, $side, $side);
            }
        };

        // Membalik gambar yang sama berturut-turut, jadi tidak perlu salinan untuk tiap sisi.
        $place(0, 0);
        imageflip($tile, IMG_FLIP_HORIZONTAL);
        $place(-1, 0, 1, 0);
        imageflip($tile, IMG_FLIP_VERTICAL);
        $place(-1, -1, 1, -1, -1, 1, 1, 1);
        imageflip($tile, IMG_FLIP_HORIZONTAL);
        $place(0, -1, 0, 1);

        return $world;
    }

    /**
     * Dikerjakan bingkai demi bingkai dari tepi ke dalam, karena mengolah jutaan piksel satu per satu di PHP terlalu lambat.
     */
    private function hideSeams(GdImage $world, float $tileRadius): void
    {
        $radius = self::LargeSide / 2;
        $blurred = $this->blurred($world);

        for ($inset = 0; $inset < $radius; $inset++) {
            $distance = ($radius - $inset) / $tileRadius;
            $strength = min(1, ($distance - self::BlendFrom) / (self::BlendTo - self::BlendFrom));

            if ($strength <= 0) {
                break;
            }

            $end = self::LargeSide - 1 - $inset;
            $length = $end - $inset + 1;
            $darkness = 0.45 * min(1, max(0, ($distance - 0.95) / 0.45));
            $transparency = max(0, min(127, (int) round(127 * (1 - $darkness))));
            $shade = imagecolorallocatealpha($blurred, 0, 0, 0, $transparency);

            if ($shade !== false) {
                imagerectangle($blurred, $inset, $inset, $end, $end, $shade);
            }

            $percent = (int) round($strength * 100);

            imagecopymerge($world, $blurred, $inset, $inset, $inset, $inset, $length, 1, $percent);
            imagecopymerge($world, $blurred, $inset, $end, $inset, $end, $length, 1, $percent);
            imagecopymerge($world, $blurred, $inset, $inset + 1, $inset, $inset + 1, 1, $length - 2, $percent);
            imagecopymerge($world, $blurred, $end, $inset + 1, $end, $inset + 1, 1, $length - 2, $percent);
        }
    }

    /** Dikaburkan dalam ukuran kecil lalu dibesarkan lagi. Hasilnya sama halus dan jauh lebih cepat. */
    private function blurred(GdImage $image): GdImage
    {
        // Bertahap, karena sekali dibesarkan dari yang terkecil akan terlihat kotak-kotak.
        foreach ([16 => 8, 8 => 6, 4 => 2] as $divisor => $passes) {
            $image = $this->resized($image, intdiv(self::LargeSide, $divisor));

            foreach (range(1, $passes) as $_) {
                imagefilter($image, IMG_FILTER_GAUSSIAN_BLUR);
            }
        }

        return $this->resized($image, self::LargeSide);
    }

    private function resized(GdImage $image, int $side): GdImage
    {
        $copy = $this->canvas($side);
        imagecopyresampled($copy, $image, 0, 0, 0, 0, $side, $side, imagesx($image), imagesy($image));

        return $copy;
    }

    private function canvas(int $side): GdImage
    {
        return imagecreatetruecolor(max(1, $side), max(1, $side))
            ?: throw new RuntimeException('Kanvas gambar Dunia gagal dibuat.');
    }

    /** Menurunkan mutu sedikit demi sedikit sampai ukurannya di bawah batas. */
    private function encode(GdImage $image, int $quality, int $maxBytes): string
    {
        do {
            ob_start();
            imagewebp($image, null, $quality);
            $bytes = (string) ob_get_clean();
            $quality -= 8;
        } while (strlen($bytes) > $maxBytes && $quality >= 40);

        return $bytes;
    }
}

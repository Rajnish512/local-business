<?php

namespace App\Support;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Stores an uploaded photo ready for the web: fixes phone-camera rotation,
 * shrinks it to at most MAX_SIZE px on the long side and saves it as WebP.
 *
 * It uses whatever the server's GD library supports: if GD cannot read the
 * format or write WebP, it falls back to resizing in the original format,
 * and if it cannot read the file at all it stores the upload unchanged.
 */
class ImageOptimizer
{
    public const MAX_SIZE = 1600;

    public const QUALITY = 82;

    /** @return string|false the stored path on the disk */
    public function store(UploadedFile $file, string $directory, string $disk = 'public'): string|false
    {
        $mime = (string) $file->getMimeType();
        $image = $this->load($file->getRealPath(), $mime);

        if (! $image) {
            return $file->store($directory, $disk);
        }

        $image = $this->orient($image, $file->getRealPath(), $mime);
        $resized = $this->shrink($image);
        [$bytes, $extension] = $this->encode($image, $mime);

        // Nothing gained (no resize, same format): keep the original bytes.
        if (! $resized && $extension === $file->guessExtension()) {
            return $file->store($directory, $disk);
        }

        $path = trim($directory, '/').'/'.Str::random(40).'.'.$extension;

        return Storage::disk($disk)->put($path, $bytes) ? $path : false;
    }

    private function load(string $path, string $mime): ?GdImage
    {
        $image = match (true) {
            $mime === 'image/jpeg' && function_exists('imagecreatefromjpeg') => @imagecreatefromjpeg($path),
            $mime === 'image/png' && function_exists('imagecreatefrompng') => @imagecreatefrompng($path),
            $mime === 'image/webp' && function_exists('imagecreatefromwebp') => @imagecreatefromwebp($path),
            default => false,
        };

        return $image ?: null;
    }

    /** Photos from phones are often stored sideways with an EXIF hint; bake the rotation in. */
    private function orient(GdImage $image, string $path, string $mime): GdImage
    {
        if ($mime !== 'image/jpeg' || ! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($path);
        $angle = match ((int) ($exif['Orientation'] ?? 1)) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        return $angle ? (imagerotate($image, $angle, 0) ?: $image) : $image;
    }

    /** Scale down (never up) so the long side is at most MAX_SIZE. */
    private function shrink(GdImage &$image): bool
    {
        $width = imagesx($image);
        $height = imagesy($image);
        $long = max($width, $height);

        if ($long <= self::MAX_SIZE) {
            return false;
        }

        $ratio = self::MAX_SIZE / $long;
        $scaled = imagescale($image, max(1, (int) round($width * $ratio)), max(1, (int) round($height * $ratio)), IMG_BICUBIC);

        if (! $scaled) {
            return false;
        }

        $image = $scaled;

        return true;
    }

    /** @return array{0: string, 1: string} bytes and file extension */
    private function encode(GdImage $image, string $mime): array
    {
        ob_start();

        if (function_exists('imagewebp')) {
            imagepalettetotruecolor($image);
            imagesavealpha($image, true);
            imagewebp($image, null, self::QUALITY);
            $extension = 'webp';
        } elseif ($mime === 'image/jpeg' && function_exists('imagejpeg')) {
            imageinterlace($image, true);
            imagejpeg($image, null, self::QUALITY);
            $extension = 'jpg';
        } else {
            imagesavealpha($image, true);
            imagepng($image, null, 8);
            $extension = 'png';
        }

        return [(string) ob_get_clean(), $extension];
    }
}

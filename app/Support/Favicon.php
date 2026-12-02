<?php

namespace App\Support;

use GdImage;
use Illuminate\Support\Facades\Cache;
use RuntimeException;

/**
 * Draws the site icon (the chosen logo icon on a brand-coloured circle,
 * matching the header mark), so favicons follow a rebrand automatically.
 *
 * Icon artwork lives in resources/brand-icons/ (built by scripts/build-brand-icons.mjs):
 * icons.json holds SVG markup, and <key>.png holds black masks that are tinted here.
 */
class Favicon
{
    public const DEFAULT_ICON = 'droplets';

    public function __construct(private Business $business) {}

    /** @return list<string> */
    public static function icons(): array
    {
        return array_keys(self::markup());
    }

    /** Short hash of colours + icon, used to bust browser caches after a rebrand. */
    public function version(): string
    {
        return substr(md5(implode('|', [...$this->colors(), $this->icon()])), 0, 8);
    }

    public function svg(): string
    {
        [$bg, $fg] = $this->colors();
        $inner = self::markup()[$this->icon()];

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100">
  <circle cx="50" cy="50" r="50" fill="{$bg}"/>
  <g transform="translate(22 22) scale(2.3333)" fill="none" stroke="{$fg}" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">{$inner}</g>
</svg>
SVG;
    }

    /**
     * PNG at the given size. $rounded=false fills the square (iOS rounds it itself).
     *
     * @param  int<1, max>  $size
     */
    public function png(int $size, bool $rounded = true): string
    {
        return Cache::rememberForever(
            "favicon.{$this->version()}.{$size}.".($rounded ? 'r' : 's'),
            fn () => $this->drawPng($size, $rounded),
        );
    }

    /**
     * 1200 x 630 link-preview image (Open Graph) used when no hero photo is set:
     * the logo icon on a light disc, centred on the brand colour.
     */
    public function shareImage(): string
    {
        return Cache::rememberForever("favicon.{$this->version()}.share", function (): string {
            [$bg, $fg] = $this->colors();
            $width = 1200;
            $height = 630;

            $image = imagecreatetruecolor($width, $height) ?: throw new RuntimeException('GD could not create an image.');
            imagefill($image, 0, 0, $this->allocate($image, $bg));

            // Disc in the text colour, supersampled for a smooth edge.
            $disc = 320;
            $big = $this->canvas($disc * 4);
            imagefilledellipse($big, $disc * 2, $disc * 2, $disc * 4, $disc * 4, $this->allocate($big, $fg));
            imagecopyresampled($image, $big, intdiv($width - $disc, 2), intdiv($height - $disc, 2), 0, 0, $disc, $disc, $disc * 4, $disc * 4);

            // Icon in the brand colour on top of the disc.
            $this->stamp($image, $bg, $disc, intdiv($width - $disc, 2), intdiv($height - $disc, 2));

            ob_start();
            imagepng($image);

            return (string) ob_get_clean();
        });
    }

    /** Multi-size .ico (16, 32, 48) with PNG-encoded images, which all current browsers read. */
    public function ico(): string
    {
        $images = array_map(fn (int $s) => [$s, $this->png($s)], [16, 32, 48]);

        $header = pack('vvv', 0, 1, count($images));
        $entries = '';
        $data = '';
        $offset = 6 + 16 * count($images);

        foreach ($images as [$size, $png]) {
            $entries .= pack('CCCCvvVV', $size, $size, 0, 0, 1, 32, strlen($png), $offset + strlen($data));
            $data .= $png;
        }

        return $header.$entries.$data;
    }

    /** @param  int<1, max>  $size */
    private function drawPng(int $size, bool $rounded): string
    {
        [$bg, $fg] = $this->colors();

        // Background: supersampled circle (or full square), shrunk for smooth edges.
        $scale = 8;
        $big = $size * $scale;
        $canvas = $this->canvas($big);
        $bgColor = $this->allocate($canvas, $bg);
        if ($rounded) {
            imagefilledellipse($canvas, intdiv($big, 2), intdiv($big, 2), $big, $big, $bgColor);
        } else {
            imagefilledrectangle($canvas, 0, 0, $big - 1, $big - 1, $bgColor);
        }
        $out = $this->canvas($size);
        imagecopyresampled($out, $canvas, 0, 0, 0, 0, $size, $size, $big, $big);

        // Full-bleed icons get a smaller glyph so it sits in iOS's safe area.
        $glyph = max(1, (int) round($size * ($rounded ? 1.0 : 0.82)));
        $offset = intdiv($size - $glyph, 2);
        $this->stamp($out, $fg, $glyph, $offset, $offset);

        ob_start();
        imagepng($out);

        return (string) ob_get_clean();
    }

    /**
     * Shrinks the black icon mask to $size, tints it $hex and draws it onto $target.
     *
     * @param  int<1, max>  $size
     */
    private function stamp(GdImage $target, string $hex, int $size, int $x, int $y): void
    {
        $mask = imagecreatefrompng(resource_path('brand-icons/'.$this->icon().'.png'))
            ?: throw new RuntimeException('Missing brand icon mask.');
        $tinted = $this->canvas($size);
        imagecopyresampled($tinted, $mask, 0, 0, 0, 0, $size, $size, imagesx($mask), imagesy($mask));
        [$r, $g, $b] = $this->rgb($hex);
        imagefilter($tinted, IMG_FILTER_COLORIZE, $r, $g, $b);
        imagecopy($target, $tinted, $x, $y, 0, 0, $size, $size);
    }

    /** @var array<string, string>|null */
    private static ?array $markup = null;

    /** @return array<string, string> */
    private static function markup(): array
    {
        if (self::$markup === null) {
            $decoded = json_decode((string) file_get_contents(resource_path('brand-icons/icons.json')), true);
            self::$markup = is_array($decoded)
                ? array_filter($decoded, fn ($svg, $key): bool => is_string($key) && is_string($svg), ARRAY_FILTER_USE_BOTH)
                : [];
        }

        return self::$markup;
    }

    private function icon(): string
    {
        $icon = (string) $this->business->get('logo_icon', self::DEFAULT_ICON);

        return array_key_exists($icon, self::markup()) ? $icon : self::DEFAULT_ICON;
    }

    /** @return array{0: string, 1: string} background and foreground hex colours */
    private function colors(): array
    {
        $vars = $this->business->cssVariables();

        return [$vars['--brand'], $vars['--brand-foreground']];
    }

    /** @param  int<1, max>  $size */
    private function canvas(int $size): GdImage
    {
        $img = imagecreatetruecolor($size, $size) ?: throw new RuntimeException('GD could not create an image.');
        imagealphablending($img, false);
        imagesavealpha($img, true);
        imagefill($img, 0, 0, (int) imagecolorallocatealpha($img, 0, 0, 0, 127));
        imagealphablending($img, true);

        return $img;
    }

    /** @return array{0: int<0, 255>, 1: int<0, 255>, 2: int<0, 255>} */
    private function rgb(string $hex): array
    {
        $parts = array_map(
            fn (string $pair): int => max(0, min(255, (int) hexdec($pair))),
            str_split(ltrim($hex, '#'), 2),
        );

        return [$parts[0], $parts[1], $parts[2]];
    }

    private function allocate(GdImage $img, string $hex): int
    {
        [$r, $g, $b] = $this->rgb($hex);

        return (int) imagecolorallocate($img, $r, $g, $b);
    }
}

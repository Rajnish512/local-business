<?php

namespace App\Support;

use Illuminate\Support\Str;

/** Builds the per-page SEO payload rendered by app.blade.php and the React <Seo> component. */
class Seo
{
    /** @return array{title: string, description: string, canonical: string, image: ?string, type: string} */
    public static function make(?string $title, ?string $description = null, ?string $image = null, string $type = 'website'): array
    {
        $business = app(Business::class);
        $name = (string) $business->get('name');
        $hero = $business->get('hero_image');

        return [
            'title' => $title ? $title.' | '.$name : $name.' | '.$business->get('tagline'),
            'description' => Str::limit(strip_tags((string) ($description ?: $business->get('description'))), 160),
            'canonical' => url()->current(),
            // Fallback: a branded card drawn in the brand colours (see App\Support\Favicon::shareImage).
            'image' => $image ?: ($hero ? url($hero) : url('/og-image.png?v='.app(Favicon::class)->version())),
            'type' => $type,
        ];
    }
}

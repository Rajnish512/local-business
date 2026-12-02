<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * The single source of business details: config/business.php defaults,
 * overridden by anything saved in Admin -> Business settings.
 */
class Business
{
    public const CACHE_KEY = 'business.settings';

    /** Keys an admin may override from the settings screen. */
    public const EDITABLE = [
        'name', 'tagline', 'description', 'schema_type', 'founded_year', 'price_range',
        'phone', 'whatsapp', 'whatsapp_message', 'email', 'address', 'map_embed_url',
        'hours', 'hours_note', 'service_area', 'colors', 'socials', 'about', 'stats', 'why_us',
        'legal_name', 'legal_updated', 'privacy_text', 'terms_text', 'hero_image', 'logo_icon',
    ];

    /** @var array<string, mixed>|null */
    private ?array $resolved = null;

    /** @return array<string, mixed> */
    public function all(): array
    {
        if ($this->resolved !== null) {
            return $this->resolved;
        }

        /** @var array<string, mixed> $defaults */
        $defaults = config('business', []);

        return $this->resolved = array_replace($defaults, $this->overrides());
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return data_get($this->all(), $key, $default);
    }

    /** @param  array<string, mixed>  $values */
    public function update(array $values): void
    {
        DB::transaction(function () use ($values): void {
            foreach (array_intersect_key($values, array_flip(self::EDITABLE)) as $key => $value) {
                Setting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
            }
        });

        $this->flush();
    }

    public function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
        $this->resolved = null;
    }

    /**
     * Subset of details the React front end needs on every page.
     *
     * @return array<string, mixed>
     */
    public function forFrontend(): array
    {
        $b = $this->all();
        $colors = (array) ($b['colors'] ?? []);

        return [
            'name' => $b['name'],
            'tagline' => $b['tagline'],
            'description' => $b['description'],
            'phone' => $b['phone'],
            'phone_href' => $this->telHref(),
            'whatsapp_href' => $this->whatsappHref(),
            'email' => $b['email'],
            'address' => $b['address'],
            'address_line' => $this->addressLine(),
            'directions_url' => 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($this->addressLine()),
            'map_embed_url' => $b['map_embed_url'] ?: null,
            'hours' => $b['hours'],
            'hours_note' => $b['hours_note'] ?? null,
            'service_area' => array_values((array) $b['service_area']),
            'socials' => array_filter((array) $b['socials']),
            'colors' => [
                'primary' => $colors['primary'] ?? '#0f766e',
                'accent' => $colors['accent'] ?? '#f59e0b',
            ],
            'founded_year' => $b['founded_year'] ?? null,
            'legal_name' => $b['legal_name'] ?? $b['name'],
            'hero_image' => $b['hero_image'] ?? null,
            'logo_icon' => in_array($b['logo_icon'] ?? null, Favicon::icons(), true) ? $b['logo_icon'] : Favicon::DEFAULT_ICON,
        ];
    }

    public function addressLine(): string
    {
        $a = (array) $this->get('address', []);

        return collect([$a['street'] ?? null, $a['city'] ?? null, $a['region'] ?? null, $a['postcode'] ?? null])
            ->filter()
            ->implode(', ');
    }

    public function telHref(): string
    {
        $digits = preg_replace('/[^0-9+]/', '', (string) $this->get('phone'));

        return 'tel:'.$digits;
    }

    public function whatsappHref(): ?string
    {
        $number = preg_replace('/\D/', '', (string) $this->get('whatsapp'));

        if (! $number) {
            return null;
        }

        return 'https://wa.me/'.$number.'?text='.rawurlencode((string) $this->get('whatsapp_message', ''));
    }

    /**
     * CSS custom properties for the brand colours, with readable text colours.
     *
     * @return array<string, string>
     */
    public function cssVariables(): array
    {
        $primary = $this->safeHex((string) $this->get('colors.primary'), '#0f766e');
        $accent = $this->safeHex((string) $this->get('colors.accent'), '#f59e0b');

        return [
            '--brand' => $primary,
            '--brand-foreground' => $this->contrastText($primary),
            '--brand-accent' => $accent,
            '--brand-accent-foreground' => $this->contrastText($accent),
        ];
    }

    /**
     * LocalBusiness structured data for search engines.
     *
     * @return array<string, mixed>
     */
    public function jsonLd(): array
    {
        $b = $this->all();
        $a = (array) $b['address'];

        $hours = collect((array) $b['hours'])
            ->filter(fn ($h) => ! empty($h['open']) && ! empty($h['close']))
            ->map(fn ($h) => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => 'https://schema.org/'.$h['day'],
                'opens' => $h['open'],
                'closes' => $h['close'],
            ])
            ->values()
            ->all();

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => $b['schema_type'] ?: 'LocalBusiness',
            '@id' => url('/').'#business',
            'name' => $b['name'],
            'description' => $b['description'],
            'url' => url('/'),
            'telephone' => $b['phone'],
            'email' => $b['email'],
            'priceRange' => $b['price_range'] ?? null,
            'image' => $this->get('hero_image') ? url($this->get('hero_image')) : null,
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $a['street'] ?? '',
                'addressLocality' => $a['city'] ?? '',
                'addressRegion' => $a['region'] ?? '',
                'postalCode' => $a['postcode'] ?? '',
                'addressCountry' => $a['country'] ?? '',
            ],
            'areaServed' => collect((array) $b['service_area'])->map(fn ($p) => ['@type' => 'City', 'name' => $p])->all(),
            'openingHoursSpecification' => $hours,
            'sameAs' => array_values(array_filter((array) $b['socials'])),
        ]);
    }

    /** @return array<string, mixed> */
    private function overrides(): array
    {
        try {
            return Cache::rememberForever(self::CACHE_KEY, fn () => Setting::query()
                ->whereIn('key', self::EDITABLE)
                ->pluck('value', 'key')
                ->all());
        } catch (Throwable) {
            return [];
        }
    }

    private function safeHex(string $value, string $fallback): string
    {
        return preg_match('/^#[0-9a-fA-F]{6}$/', $value) ? strtolower($value) : $fallback;
    }

    /** Pick black or white text using WCAG relative luminance. */
    private function contrastText(string $hex): string
    {
        [$r, $g, $b] = array_map(function (string $c): float {
            $v = hexdec($c) / 255;

            return $v <= 0.03928 ? $v / 12.92 : (($v + 0.055) / 1.055) ** 2.4;
        }, str_split(substr($hex, 1), 2));

        $luminance = 0.2126 * $r + 0.7152 * $g + 0.0722 * $b;

        return $luminance > 0.179 ? '#0a0a0a' : '#ffffff';
    }
}

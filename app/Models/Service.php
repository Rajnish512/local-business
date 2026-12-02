<?php

namespace App\Models;

use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string $summary
 * @property string|null $body
 * @property string $icon
 * @property string|null $price_from
 * @property bool $is_featured
 * @property bool $is_published
 * @property int $sort_order
 */
#[Fillable(['title', 'slug', 'summary', 'body', 'icon', 'price_from', 'is_featured', 'is_published', 'sort_order'])]
class Service extends Model
{
    /** @use HasFactory<ServiceFactory> */
    use HasFactory;

    /** Icons the admin can choose from (lucide icon names the front end knows). */
    public const ICONS = [
        'wrench', 'droplets', 'flame', 'bath', 'shower-head', 'thermometer', 'hammer',
        'paintbrush', 'scissors', 'sparkles', 'coffee', 'utensils', 'heart-pulse',
        'stethoscope', 'book-open', 'graduation-cap', 'car', 'leaf', 'home', 'zap',
        'shield-check', 'clock', 'phone', 'star',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** @param  Builder<Service>  $query */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->orderBy('sort_order')->orderBy('title');
    }

    /** @return HasMany<Enquiry, $this> */
    public function enquiries(): HasMany
    {
        return $this->hasMany(Enquiry::class);
    }
}

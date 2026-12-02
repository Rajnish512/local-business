<?php

namespace App\Models;

use Database\Factories\GalleryItemFactory;
use Illuminate\Database\Eloquent\Attributes\Appends;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $title
 * @property string|null $caption
 * @property string|null $category
 * @property string $image_path
 * @property bool $is_published
 * @property int $sort_order
 * @property-read string $image_url
 */
#[Fillable(['title', 'caption', 'category', 'image_path', 'is_published', 'sort_order'])]
#[Appends(['image_url'])]
class GalleryItem extends Model
{
    /** @use HasFactory<GalleryItemFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /** @param  Builder<GalleryItem>  $query */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->orderBy('sort_order')->latest('id');
    }

    /** True when the image was uploaded to the public disk (not a bundled placeholder). */
    public function isUploaded(): bool
    {
        return ! Str::startsWith($this->image_path, ['/', 'http://', 'https://']);
    }

    /** @return Attribute<string, never> */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn (): string => $this->isUploaded()
            ? Storage::disk('public')->url($this->image_path)
            : (Str::startsWith($this->image_path, '/images/') && ! is_file(public_path($this->image_path))
                ? ''
                : $this->image_path));
    }
}

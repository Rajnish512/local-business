<?php

namespace Database\Factories;

use App\Models\GalleryItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<GalleryItem> */
class GalleryItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->words(3, true),
            'caption' => fake()->sentence(),
            'category' => 'Projects',
            'image_path' => '/images/gallery/gallery-1.svg',
            'is_published' => true,
            'sort_order' => 0,
        ];
    }
}

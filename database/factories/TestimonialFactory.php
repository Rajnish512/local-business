<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Testimonial> */
class TestimonialFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->firstName().' '.fake()->randomLetter().'.',
            'location' => fake()->city(),
            'quote' => fake()->sentences(2, true),
            'rating' => 5,
            'is_published' => true,
            'sort_order' => 0,
        ];
    }
}

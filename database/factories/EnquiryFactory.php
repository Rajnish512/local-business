<?php

namespace Database\Factories;

use App\Models\Enquiry;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Enquiry> */
class EnquiryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => '(555) 010-'.fake()->numberBetween(1000, 9999),
            'message' => fake()->paragraph(),
            'read_at' => null,
        ];
    }
}

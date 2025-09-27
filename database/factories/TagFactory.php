<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Tag;

class TagFactory extends Factory
{
    protected $model = Tag::class;

    public function definition(): array
    {
        // Use Faker with English locale
        $faker = \Faker\Factory::create('en_US');

        return [
            // Generate a single realistic English word
            'name' => $faker->unique()->words(1, true),
        ];
    }
}

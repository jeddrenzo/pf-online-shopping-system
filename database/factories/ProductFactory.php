<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $randomNumber = rand(3, 5);
        $productName = fake()->words($randomNumber, true);
        // $slug = Str::slug(fake()->words($randomNumber, true));
        return [
            'productName' => Str::limit($productName, 30, ''),
            'slug' => Str::limit(Str::slug($productName), 30, ''),
            'description' => fake()->sentence(),
            'price' => fake()->randomFloat(2, 0, 1000),
            'isFeatured' => fake()->boolean(),
            'image' => 'https://picsum.photos/seed/' . fake()->uuid() . '/400/400',
            'countInStock' => fake()->numberBetween(0, 100)
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Client>
 */
class ClientFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->company();

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'industry' => fake()->randomElement(['Distribution & FMCG', 'Retail & Apparel', 'Healthcare', 'Food & Bakery']),
            'logo' => null,
            'description' => fake()->sentence(12),
            'website_url' => null,
            'is_confirmed' => true,
            'sort_order' => fake()->numberBetween(1, 20),
        ];
    }
}

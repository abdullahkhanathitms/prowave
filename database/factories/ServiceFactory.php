<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->words(3, true);

        return [
            'title' => ucwords($title),
            'slug' => Str::slug($title),
            'category' => 'Software Development',
            'category_slug' => 'software-development',
            'short_description' => fake()->sentence(14),
            'full_description' => fake()->paragraphs(2, true),
            'business_challenges' => [
                'Manual spreadsheets slowing daily operations',
                'Disconnected reporting across departments',
            ],
            'our_solution' => fake()->paragraph(),
            'key_features' => [
                'Modular architecture',
                'Role-based permissions',
                'Audit-ready reporting',
            ],
            'benefits' => [
                'Centralized operational visibility',
                'Faster daily workflows',
            ],
            'icon' => 'code-2',
            'image' => 'assets/images/projects/erp-overview.svg',
            'is_primary' => false,
            'is_published' => true,
            'sort_order' => fake()->numberBetween(1, 30),
        ];
    }
}

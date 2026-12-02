<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\PortfolioProject;
use App\Models\ProjectCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PortfolioProject>
 */
class PortfolioProjectFactory extends Factory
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
            'client_id' => Client::factory(),
            'category_id' => ProjectCategory::factory(),
            'subtitle' => 'Business Management System',
            'short_description' => fake()->sentence(16),
            'full_description' => fake()->paragraphs(2, true),
            'business_challenge' => fake()->paragraph(),
            'our_solution' => fake()->paragraph(),
            'cover_image' => 'assets/images/projects/erp-overview.svg',
            'gallery_images' => [
                'assets/images/projects/erp-overview.svg',
            ],
            'features' => [
                'Role-based access control',
                'Inventory & ledger management',
                'Operational reporting',
            ],
            'technology_stack' => null,
            'project_url' => null,
            'is_featured' => false,
            'is_published' => true,
            'is_draft_entry' => false,
            'sort_order' => fake()->numberBetween(1, 30),
        ];
    }
}

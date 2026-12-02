<?php

namespace Database\Seeders;

use App\Models\ProjectCategory;
use Illuminate\Database\Seeder;

class ProjectCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'ERP & Management Systems',
                'slug' => 'erp-management-systems',
                'description' => 'Integrated enterprise resource planning, accounting, HR, and operational control software.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Healthcare',
                'slug' => 'healthcare',
                'description' => 'Clinical workflow, patient scheduling, pharmacy stock, and medical billing platforms.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Distribution',
                'slug' => 'distribution',
                'description' => 'Order booking, route recovery, distributor ledgers, and supply-chain tracking systems.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Retail & Inventory',
                'slug' => 'retail-inventory',
                'description' => 'Point-of-sale, multi-warehouse stock control, SKU variations, and vendor ledgers.',
                'sort_order' => 4,
            ],
            [
                'name' => 'Web Development',
                'slug' => 'web-development',
                'description' => 'Custom web portals, business websites, and browser-based client applications.',
                'sort_order' => 5,
            ],
            [
                'name' => 'Other Solutions',
                'slug' => 'other-solutions',
                'description' => 'Specialized digital systems tailored to unique operational workflows.',
                'sort_order' => 6,
            ],
        ];

        foreach ($categories as $category) {
            ProjectCategory::updateOrCreate(
                ['slug' => $category['slug']],
                $category,
            );
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            [
                'name' => 'Hilal Foods',
                'slug' => 'hilal-foods',
                'industry' => 'Distribution & FMCG',
                'logo' => 'assets/images/clients/hilal-foods.svg',
                'description' => 'FMCG distribution operations powered by centralized order booking, payment tracking, and recovery reporting.',
                'website_url' => null,
                'is_confirmed' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Trend Hub Store',
                'slug' => 'trend-hub-store',
                'industry' => 'Garments & Retail',
                'logo' => 'assets/images/clients/trend-hub-store.svg',
                'description' => 'Apparel and garment retail business operating multi-warehouse stock, size/color SKU tracking, and financial ledgers.',
                'website_url' => null,
                'is_confirmed' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Wijdan Exclusive Store',
                'slug' => 'wijdan-exclusive-store',
                'industry' => 'Retail & Enterprise Operations',
                'logo' => 'assets/images/clients/wijdan-exclusive-store.svg',
                'description' => 'Retail enterprise combining sales, inventory control, customer accounting, and workforce HR/payroll management.',
                'website_url' => null,
                'is_confirmed' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Memon Nimco Sweets & Bakers',
                'slug' => 'memon-nimco-sweets-bakers',
                'industry' => 'Food & Bakery',
                'logo' => 'assets/images/clients/memon-nimco.svg',
                'description' => 'Bakery and confectionery manufacturing backed by recipe-based production, batch expiry control, and invoicing.',
                'website_url' => null,
                'is_confirmed' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Dr. Noor Ul Ain',
                'slug' => 'dr-noor-ul-ain',
                'industry' => 'Healthcare',
                'logo' => 'assets/images/clients/dr-noor-ul-ain.svg',
                'description' => 'Medical clinic operating structured patient management, medicine purchasing, and clinical inventory tracking.',
                'website_url' => null,
                'is_confirmed' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Al Madina',
                'slug' => 'al-madina',
                'industry' => 'Commercial Operations',
                'logo' => 'assets/images/clients/al-madina.svg',
                'description' => 'Client entry prepared for brand assets and approved project details.',
                'website_url' => null,
                'is_confirmed' => false,
                'sort_order' => 6,
            ],
            [
                'name' => 'Sony',
                'slug' => 'sony',
                'industry' => 'Consumer Electronics & Retail',
                'logo' => 'assets/images/clients/sony.svg',
                'description' => 'Client entry prepared for brand assets and approved project details.',
                'website_url' => null,
                'is_confirmed' => false,
                'sort_order' => 7,
            ],
            [
                'name' => 'Software Bin Sultan',
                'slug' => 'software-bin-sultan',
                'industry' => 'Technology & Commerce',
                'logo' => 'assets/images/clients/software-bin-sultan.svg',
                'description' => 'Client entry prepared for brand assets and approved project details.',
                'website_url' => null,
                'is_confirmed' => false,
                'sort_order' => 8,
            ],
        ];

        foreach ($clients as $client) {
            Client::updateOrCreate(
                ['slug' => $client['slug']],
                $client,
            );
        }
    }
}

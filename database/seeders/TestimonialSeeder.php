<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        if (Testimonial::query()->exists()) {
            return;
        }

        $items = config('prowave.testimonials', []);

        foreach ($items as $index => $item) {
            Testimonial::query()->create([
                'quote' => $item['quote'],
                'author' => $item['author'],
                'organization' => $item['organization'] ?? null,
                'tag' => $item['tag'] ?? null,
                'is_published' => true,
                'sort_order' => $index + 1,
            ]);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        if (Faq::query()->exists()) {
            return;
        }

        $items = config('prowave.faqs', []);

        foreach ($items as $index => $item) {
            Faq::query()->create([
                'question' => $item['question'],
                'answer' => $item['answer'],
                'is_published' => true,
                'sort_order' => $index + 1,
            ]);
        }
    }
}

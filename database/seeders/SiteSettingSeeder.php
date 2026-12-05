<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'company_name' => config('prowave.company_name', 'ProWave Technologies'),
            'tagline' => config('prowave.tagline', 'Your Vision. Our Technology.'),
            'secondary_tagline' => config('prowave.secondary_tagline', 'Building Smarter Businesses Through Technology.'),
            'contact_email' => config('prowave.contact.email', 'info@prowavetechnologies.com'),
            'contact_phone' => config('prowave.contact.phone', '+92 300 0000000'),
            'contact_address' => config('prowave.contact.address', ''),
            'office_hours' => config('prowave.contact.hours', 'Monday – Saturday · 9:00 AM – 6:00 PM'),
            'social_linkedin' => config('prowave.social.linkedin', 'https://www.linkedin.com/'),
            'social_facebook' => config('prowave.social.facebook', 'https://www.facebook.com/'),
            'social_instagram' => config('prowave.social.instagram', 'https://www.instagram.com/'),
        ];

        foreach ($defaults as $key => $value) {
            SiteSetting::query()->firstOrCreate(
                ['key' => $key],
                ['value' => $value],
            );
        }

        SiteSetting::clearCache();
    }
}

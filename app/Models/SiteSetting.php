<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'key',
        'value',
    ];

    public const CACHE_KEY = 'prowave.site_settings';

    /**
     * @return array<string, string|null>
     */
    public static function allKeyed(): array
    {
        try {
            if (! Schema::hasTable('site_settings')) {
                return [];
            }

            return Cache::rememberForever(self::CACHE_KEY, function (): array {
                return static::query()
                    ->pluck('value', 'key')
                    ->all();
            });
        } catch (\Throwable) {
            return [];
        }
    }

    public static function getValue(string $key, ?string $default = null): ?string
    {
        $all = self::allKeyed();

        if (array_key_exists($key, $all) && $all[$key] !== null && $all[$key] !== '') {
            return $all[$key];
        }

        return $default;
    }

    public static function setValue(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value],
        );

        Cache::forget(self::CACHE_KEY);
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public static function applyToConfig(): void
    {
        $settings = self::allKeyed();

        if ($settings === []) {
            return;
        }

        $map = [
            'company_name' => 'prowave.company_name',
            'tagline' => 'prowave.tagline',
            'secondary_tagline' => 'prowave.secondary_tagline',
            'contact_email' => 'prowave.contact.email',
            'contact_phone' => 'prowave.contact.phone',
            'contact_address' => 'prowave.contact.address',
            'office_hours' => 'prowave.contact.hours',
            'social_linkedin' => 'prowave.social.linkedin',
            'social_facebook' => 'prowave.social.facebook',
            'social_instagram' => 'prowave.social.instagram',
        ];

        foreach ($map as $dbKey => $configKey) {
            if (! empty($settings[$dbKey])) {
                config([$configKey => $settings[$dbKey]]);
            }
        }
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    /**
     * @var list<string>
     */
    private const KEYS = [
        'company_name',
        'tagline',
        'secondary_tagline',
        'contact_email',
        'contact_phone',
        'contact_address',
        'office_hours',
        'social_linkedin',
        'social_facebook',
        'social_instagram',
    ];

    public function edit(): View
    {
        $settings = [];
        foreach (self::KEYS as $key) {
            $settings[$key] = SiteSetting::getValue($key, '');
        }

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:150'],
            'tagline' => ['required', 'string', 'max:200'],
            'secondary_tagline' => ['nullable', 'string', 'max:200'],
            'contact_email' => ['required', 'email', 'max:180'],
            'contact_phone' => ['required', 'string', 'max:60'],
            'contact_address' => ['required', 'string', 'max:255'],
            'office_hours' => ['required', 'string', 'max:150'],
            'social_linkedin' => ['nullable', 'url', 'max:255'],
            'social_facebook' => ['nullable', 'url', 'max:255'],
            'social_instagram' => ['nullable', 'url', 'max:255'],
        ]);

        foreach (self::KEYS as $key) {
            SiteSetting::setValue($key, $validated[$key] ?? '');
        }

        SiteSetting::applyToConfig();

        return redirect()->route('admin.settings.edit')->with('success', 'Site settings updated and live on the website.');
    }
}

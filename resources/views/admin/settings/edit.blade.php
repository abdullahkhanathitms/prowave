@extends('admin.layouts.app')

@section('title', 'Site Settings')
@section('page_title', 'Site Settings')

@section('content')
    <div class="adm-card">
        <div class="adm-card-header">
            <h2 style="font-size: 1rem;">Global Website &amp; Contact Information</h2>
        </div>
        <div class="adm-card-body">
            <form method="POST" action="{{ route('admin.settings.update') }}" class="adm-form-grid">
                @csrf
                @method('PUT')

                <div class="adm-field">
                    <label class="adm-label" for="company_name">Company Name</label>
                    <input id="company_name" type="text" name="company_name" value="{{ old('company_name', $settings['company_name']) }}" class="adm-input" required>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="tagline">Primary Tagline</label>
                    <input id="tagline" type="text" name="tagline" value="{{ old('tagline', $settings['tagline']) }}" class="adm-input" required>
                </div>

                <div class="adm-field adm-col-span-2">
                    <label class="adm-label" for="secondary_tagline">Secondary Tagline</label>
                    <input id="secondary_tagline" type="text" name="secondary_tagline" value="{{ old('secondary_tagline', $settings['secondary_tagline']) }}" class="adm-input">
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="contact_email">Contact Email</label>
                    <input id="contact_email" type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email']) }}" class="adm-input" required>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="contact_phone">Contact Phone</label>
                    <input id="contact_phone" type="text" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone']) }}" class="adm-input" required>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="office_hours">Office Hours</label>
                    <input id="office_hours" type="text" name="office_hours" value="{{ old('office_hours', $settings['office_hours']) }}" class="adm-input" required>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="contact_address">Office Address</label>
                    <input id="contact_address" type="text" name="contact_address" value="{{ old('contact_address', $settings['contact_address']) }}" class="adm-input" required>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="social_linkedin">LinkedIn URL</label>
                    <input id="social_linkedin" type="url" name="social_linkedin" value="{{ old('social_linkedin', $settings['social_linkedin']) }}" class="adm-input">
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="social_facebook">Facebook URL</label>
                    <input id="social_facebook" type="url" name="social_facebook" value="{{ old('social_facebook', $settings['social_facebook']) }}" class="adm-input">
                </div>

                <div class="adm-field adm-col-span-2">
                    <label class="adm-label" for="social_instagram">Instagram URL</label>
                    <input id="social_instagram" type="url" name="social_instagram" value="{{ old('social_instagram', $settings['social_instagram']) }}" class="adm-input">
                </div>

                <div class="adm-col-span-2">
                    <button type="submit" class="adm-btn adm-btn-primary">Save Settings</button>
                </div>
            </form>
        </div>
    </div>
@endsection

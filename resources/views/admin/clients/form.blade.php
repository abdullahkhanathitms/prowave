@extends('admin.layouts.app')

@section('title', $isEdit ? 'Edit Client' : 'Add Client')
@section('page_title', $isEdit ? 'Edit Client: ' . $client->name : 'Add New Client')

@section('content')
    <div style="margin-bottom: 1rem;">
        <a href="{{ route('admin.clients.index') }}" class="adm-btn adm-btn-secondary adm-btn-sm">← Back to Clients</a>
    </div>

    <div class="adm-card">
        <div class="adm-card-body">
            <form method="POST"
                  action="{{ $isEdit ? route('admin.clients.update', $client) : route('admin.clients.store') }}"
                  enctype="multipart/form-data"
                  class="adm-form-grid">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="adm-field">
                    <label class="adm-label" for="name">Client Name *</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $client->name) }}" class="adm-input" required>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="slug">Slug (optional)</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $client->slug) }}" class="adm-input">
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="industry">Industry</label>
                    <input id="industry" type="text" name="industry" value="{{ old('industry', $client->industry) }}" class="adm-input" placeholder="e.g. Healthcare, Retail, FMCG">
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="website_url">Website URL</label>
                    <input id="website_url" type="url" name="website_url" value="{{ old('website_url', $client->website_url) }}" class="adm-input" placeholder="https://...">
                </div>

                <div class="adm-field adm-col-span-2">
                    <label class="adm-label" for="description">Description</label>
                    <textarea id="description" name="description" class="adm-textarea">{{ old('description', $client->description) }}</textarea>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="logo_file">Upload Logo</label>
                    <input id="logo_file" type="file" name="logo_file" accept="image/*" class="adm-input">
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="logo">Or Logo Path</label>
                    <input id="logo" type="text" name="logo" value="{{ old('logo', $client->logo) }}" class="adm-input">
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="sort_order">Sort Order</label>
                    <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $client->sort_order ?? 0) }}" class="adm-input">
                </div>

                <div class="adm-field" style="justify-content: flex-end;">
                    <label class="adm-checkbox">
                        <input type="checkbox" name="is_confirmed" value="1" @checked(old('is_confirmed', $client->is_confirmed ?? true))>
                        <span>Confirmed / Active Client</span>
                    </label>
                </div>

                <div class="adm-col-span-2">
                    <button type="submit" class="adm-btn adm-btn-primary">
                        {{ $isEdit ? 'Update Client' : 'Create Client' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

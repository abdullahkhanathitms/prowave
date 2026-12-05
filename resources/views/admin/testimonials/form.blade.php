@extends('admin.layouts.app')

@section('title', $isEdit ? 'Edit Testimonial' : 'Add Testimonial')
@section('page_title', $isEdit ? 'Edit Testimonial' : 'Add Testimonial')

@section('content')
    <div style="margin-bottom: 1rem;">
        <a href="{{ route('admin.testimonials.index') }}" class="adm-btn adm-btn-secondary adm-btn-sm">← Back to Testimonials</a>
    </div>

    <div class="adm-card">
        <div class="adm-card-body">
            <form method="POST"
                  action="{{ $isEdit ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}"
                  class="adm-form-grid">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="adm-field">
                    <label class="adm-label" for="author">Author Name *</label>
                    <input id="author" type="text" name="author" value="{{ old('author', $testimonial->author) }}" class="adm-input" required>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="organization">Organization / Role</label>
                    <input id="organization" type="text" name="organization" value="{{ old('organization', $testimonial->organization) }}" class="adm-input">
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="tag">Tag (optional)</label>
                    <input id="tag" type="text" name="tag" value="{{ old('tag', $testimonial->tag) }}" class="adm-input" placeholder="e.g. ERP Implementation">
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="sort_order">Sort Order</label>
                    <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}" class="adm-input">
                </div>

                <div class="adm-field adm-col-span-2">
                    <label class="adm-label" for="quote">Testimonial Quote *</label>
                    <textarea id="quote" name="quote" class="adm-textarea" required>{{ old('quote', $testimonial->quote) }}</textarea>
                </div>

                <div class="adm-field adm-col-span-2">
                    <label class="adm-checkbox">
                        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $testimonial->is_published ?? true))>
                        <span>Published on Homepage</span>
                    </label>
                </div>

                <div class="adm-col-span-2">
                    <button type="submit" class="adm-btn adm-btn-primary">
                        {{ $isEdit ? 'Update Testimonial' : 'Create Testimonial' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

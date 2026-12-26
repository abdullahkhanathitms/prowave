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
                  enctype="multipart/form-data"
                  class="adm-form-grid">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="adm-field">
                    <label class="adm-label" for="author">Client Name *</label>
                    <input id="author" type="text" name="author" value="{{ old('author', $testimonial->author) }}" class="adm-input" required>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="avatar_file">Client Photo</label>
                    <input id="avatar_file" type="file" name="avatar_file" accept="image/*" class="adm-input">
                    @if ($testimonial->avatar)
                        <div style="margin-top: 0.75rem; display: flex; flex-direction: column; gap: 0.5rem;">
                            <img src="{{ asset($testimonial->avatar) }}" alt="{{ $testimonial->author }}" style="max-height: 90px; max-width: 120px; object-fit: cover; border: 1px solid var(--adm-border); border-radius: 6px;">
                            <label class="adm-checkbox">
                                <input type="checkbox" name="remove_avatar" value="1">
                                <span>Remove Photo</span>
                            </label>
                        </div>
                    @endif
                </div>

                <div class="adm-field adm-col-span-2">
                    <label class="adm-label" for="quote">Review *</label>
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

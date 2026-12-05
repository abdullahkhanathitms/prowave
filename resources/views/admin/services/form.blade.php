@extends('admin.layouts.app')

@section('title', $isEdit ? 'Edit Service' : 'Add Service')
@section('page_title', $isEdit ? 'Edit Service: ' . $service->title : 'Add New Service')

@section('content')
    <div style="margin-bottom: 1rem;">
        <a href="{{ route('admin.services.index') }}" class="adm-btn adm-btn-secondary adm-btn-sm">← Back to Services</a>
    </div>

    <div class="adm-card">
        <div class="adm-card-body">
            <form method="POST"
                  action="{{ $isEdit ? route('admin.services.update', $service) : route('admin.services.store') }}"
                  enctype="multipart/form-data"
                  class="adm-form-grid">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="adm-field">
                    <label class="adm-label" for="title">Service Title *</label>
                    <input id="title" type="text" name="title" value="{{ old('title', $service->title) }}" class="adm-input" required>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="slug">URL Slug (optional)</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $service->slug) }}" class="adm-input" placeholder="Auto-generated from title if empty">
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="category">Category *</label>
                    <input id="category" type="text" name="category" value="{{ old('category', $service->category) }}" class="adm-input" list="serviceCategorySuggestions" required placeholder="e.g. Software Development">
                    <datalist id="serviceCategorySuggestions">
                        <option value="Software Development">
                        <option value="Web & Application Development">
                        <option value="Design & Branding">
                        <option value="Digital Marketing">
                        <option value="Technical Support">
                    </datalist>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="icon">Icon *</label>
                    <select id="icon" name="icon" class="adm-select" required>
                        @foreach ($icons as $icon)
                            <option value="{{ $icon }}" @selected(old('icon', $service->icon) === $icon)>{{ $icon }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="adm-field adm-col-span-2">
                    <label class="adm-label" for="short_description">Short Description *</label>
                    <textarea id="short_description" name="short_description" class="adm-textarea" style="min-height: 75px;" required>{{ old('short_description', $service->short_description) }}</textarea>
                </div>

                <div class="adm-field adm-col-span-2">
                    <label class="adm-label" for="full_description">Full Description *</label>
                    <textarea id="full_description" name="full_description" class="adm-textarea" required>{{ old('full_description', $service->full_description) }}</textarea>
                </div>

                <div class="adm-field adm-col-span-2">
                    <label class="adm-label" for="our_solution">Our Solution</label>
                    <textarea id="our_solution" name="our_solution" class="adm-textarea">{{ old('our_solution', $service->our_solution) }}</textarea>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="business_challenges_text">Business Challenges (one per line)</label>
                    <textarea id="business_challenges_text" name="business_challenges_text" class="adm-textarea">{{ old('business_challenges_text', implode("\n", $service->business_challenges ?? [])) }}</textarea>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="key_features_text">Key Features (one per line)</label>
                    <textarea id="key_features_text" name="key_features_text" class="adm-textarea">{{ old('key_features_text', implode("\n", $service->key_features ?? [])) }}</textarea>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="benefits_text">Benefits (one per line)</label>
                    <textarea id="benefits_text" name="benefits_text" class="adm-textarea">{{ old('benefits_text', implode("\n", $service->benefits ?? [])) }}</textarea>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="sort_order">Sort Order</label>
                    <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $service->sort_order ?? 0) }}" class="adm-input">
                    <span class="adm-hint">Lower numbers appear first.</span>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="image_file">Upload Service Image (optional)</label>
                    <input id="image_file" type="file" name="image_file" accept="image/*" class="adm-input" onchange="previewFile(this, 'serviceImgPreview')">
                    @if ($service->image)
                        <div class="adm-preview-box">
                            <img id="serviceImgPreview" src="{{ asset($service->image) }}" alt="Service preview">
                            <span class="adm-hint">Current image</span>
                        </div>
                    @else
                        <div class="adm-preview-box" id="serviceImgPreviewWrap" style="display: none;">
                            <img id="serviceImgPreview" src="" alt="Service preview">
                            <span class="adm-hint">Selected image</span>
                        </div>
                    @endif
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="image">Or Image Path / URL</label>
                    <input id="image" type="text" name="image" value="{{ old('image', $service->image) }}" class="adm-input" placeholder="assets/images/projects/...">
                </div>

                <div class="adm-field adm-col-span-2">
                    <div class="adm-check-row">
                        <label class="adm-checkbox">
                            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $service->is_published ?? true))>
                            <span>Published (visible on website)</span>
                        </label>
                        <label class="adm-checkbox">
                            <input type="checkbox" name="is_primary" value="1" @checked(old('is_primary', $service->is_primary ?? false))>
                            <span>Primary Service (featured on Homepage)</span>
                        </label>
                    </div>
                </div>

                <div class="adm-col-span-2">
                    <button type="submit" class="adm-btn adm-btn-primary">
                        {{ $isEdit ? 'Update Service' : 'Create Service' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function previewFile(input, imgId) {
        if (!input.files || !input.files[0]) return;
        var img = document.getElementById(imgId);
        var wrap = document.getElementById(imgId + 'Wrap');
        var reader = new FileReader();
        reader.onload = function (e) {
            img.src = e.target.result;
            if (wrap) wrap.style.display = 'inline-flex';
        };
        reader.readAsDataURL(input.files[0]);
    }

    (function () {
        var titleInput = document.getElementById('title');
        var slugInput = document.getElementById('slug');
        if (!titleInput || !slugInput || slugInput.value.trim() !== '') return;
        var dirty = false;
        slugInput.addEventListener('input', function () { dirty = true; });
        titleInput.addEventListener('input', function () {
            if (dirty) return;
            slugInput.value = titleInput.value.toLowerCase().trim()
                .replace(/[^a-z0-9\s-]/g, '').replace(/\s+/g, '-').replace(/-+/g, '-');
        });
    })();
</script>
@endpush

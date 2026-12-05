@extends('admin.layouts.app')

@section('title', $isEdit ? 'Edit Project' : 'Add Project')
@section('page_title', $isEdit ? 'Edit Project: ' . $project->title : 'Add Portfolio Project')

@section('content')
    <div style="margin-bottom: 1rem;">
        <a href="{{ route('admin.projects.index') }}" class="adm-btn adm-btn-secondary adm-btn-sm">← Back to Projects</a>
    </div>

    <div class="adm-card">
        <div class="adm-card-body">
            <form method="POST"
                  action="{{ $isEdit ? route('admin.projects.update', $project) : route('admin.projects.store') }}"
                  enctype="multipart/form-data"
                  class="adm-form-grid">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="adm-field">
                    <label class="adm-label" for="title">Project Title *</label>
                    <input id="title" type="text" name="title" value="{{ old('title', $project->title) }}" class="adm-input" required>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="slug">URL Slug (optional)</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $project->slug) }}" class="adm-input">
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="category_id">Category *</label>
                    <select id="category_id" name="category_id" class="adm-select" required>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id', $project->category_id) == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="client_id">Client (optional)</label>
                    <select id="client_id" name="client_id" class="adm-select">
                        <option value="">— None —</option>
                        @foreach ($clients as $client)
                            <option value="{{ $client->id }}" @selected(old('client_id', $project->client_id) == $client->id)>{{ $client->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="subtitle">Subtitle</label>
                    <input id="subtitle" type="text" name="subtitle" value="{{ old('subtitle', $project->subtitle) }}" class="adm-input">
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="project_url">Live Project URL (Website Link)</label>
                    <input id="project_url" type="text" name="project_url" value="{{ old('project_url', $project->project_url) }}" class="adm-input" placeholder="https://your-live-project.com">
                    <span class="adm-hint">Paste your live project URL here so visitors can preview &amp; open it from Portfolio.</span>
                </div>

                <div class="adm-field adm-col-span-2">
                    <label class="adm-label" for="short_description">Short Description *</label>
                    <textarea id="short_description" name="short_description" class="adm-textarea" style="min-height: 75px;" required>{{ old('short_description', $project->short_description) }}</textarea>
                </div>

                <div class="adm-field adm-col-span-2">
                    <label class="adm-label" for="full_description">Full Description (optional — defaults to short description)</label>
                    <textarea id="full_description" name="full_description" class="adm-textarea">{{ old('full_description', $project->full_description) }}</textarea>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="business_challenge">Business Challenge</label>
                    <textarea id="business_challenge" name="business_challenge" class="adm-textarea">{{ old('business_challenge', $project->business_challenge) }}</textarea>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="our_solution">Our Solution</label>
                    <textarea id="our_solution" name="our_solution" class="adm-textarea">{{ old('our_solution', $project->our_solution) }}</textarea>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="features_text">Features (one per line)</label>
                    <textarea id="features_text" name="features_text" class="adm-textarea">{{ old('features_text', implode("\n", $project->features ?? [])) }}</textarea>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="technology_stack_text">Technology Stack (one per line)</label>
                    <textarea id="technology_stack_text" name="technology_stack_text" class="adm-textarea">{{ old('technology_stack_text', implode("\n", $project->technology_stack ?? [])) }}</textarea>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="cover_image_file">Upload Cover Image</label>
                    <input id="cover_image_file" type="file" name="cover_image_file" accept="image/*" class="adm-input" onchange="previewProjectFile(this)">
                    @if ($project->cover_image)
                        <div class="adm-preview-box">
                            <img id="projectCoverPreview" src="{{ asset($project->cover_image) }}" alt="Cover preview">
                            <span class="adm-hint">Current cover</span>
                        </div>
                    @endif
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="cover_image">Or Cover Image Path</label>
                    <input id="cover_image" type="text" name="cover_image" value="{{ old('cover_image', $project->cover_image) }}" class="adm-input">
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="sort_order">Sort Order</label>
                    <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $project->sort_order ?? 0) }}" class="adm-input">
                </div>

                <div class="adm-field" style="justify-content: flex-end;">
                    <div class="adm-check-row">
                        <label class="adm-checkbox">
                            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $project->is_published ?? true))>
                            <span>Published</span>
                        </label>
                        <label class="adm-checkbox">
                            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured ?? false))>
                            <span>Featured on Homepage</span>
                        </label>
                    </div>
                </div>

                <div class="adm-col-span-2">
                    <button type="submit" class="adm-btn adm-btn-primary">
                        {{ $isEdit ? 'Update Project' : 'Create Project' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function previewProjectFile(input) {
        if (!input.files || !input.files[0]) return;
        var img = document.getElementById('projectCoverPreview');
        if (!img) return;
        var reader = new FileReader();
        reader.onload = function (e) { img.src = e.target.result; };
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

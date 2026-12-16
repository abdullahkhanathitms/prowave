@extends('admin.layouts.app')

@section('title', $isEdit ? 'Edit Team Member' : 'Add Team Post')
@section('page_title', $isEdit ? 'Edit: ' . $member->display_name : 'Add Team Post / Member')

@section('content')
    <div style="margin-bottom: 1rem;">
        <a href="{{ route('admin.team.index') }}" class="adm-btn adm-btn-secondary adm-btn-sm">← Back to Team Members</a>
    </div>

    <div class="adm-card">
        <div class="adm-card-body">
            @php
                $showDetailsChecked = (bool) old('show_details', $member->show_details ?? false);
            @endphp

            <form method="POST"
                  action="{{ $isEdit ? route('admin.team.update', $member) : route('admin.team.store') }}"
                  enctype="multipart/form-data"
                  class="adm-form-grid">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="adm-field">
                    <label class="adm-label" for="image_file">Upload Team Post / Photo</label>
                    <input id="image_file" type="file" name="image_file" accept="image/*" class="adm-input">
                    <small style="color: var(--adm-muted); font-size: 0.78rem;">
                        Agar aapki post image mein sab kuch likha hua hai, to bas yahan image upload karein aur save karein (JPG, PNG, WebP up to 8MB).
                    </small>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="image">Or Image Path / URL</label>
                    <input id="image" type="text" name="image" value="{{ old('image', $member->image) }}" class="adm-input" placeholder="uploads/team/post.jpg">
                    <div id="teamImagePreviewWrap" style="margin-top: 0.65rem; display: {{ $member->image_url ? 'flex' : 'none' }}; align-items: center; gap: 0.75rem;">
                        <img id="teamImagePreview"
                             src="{{ $member->image_url ?? '' }}"
                             alt="Member Preview"
                             style="width: 72px; height: 72px; border-radius: 12px; object-fit: cover; border: 1px solid var(--adm-border);">
                        <span style="font-size: 0.8rem; color: var(--adm-muted);">Live image preview</span>
                    </div>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="sort_order">Sort Order</label>
                    <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $member->sort_order ?? 0) }}" class="adm-input">
                </div>

                <div class="adm-field" style="justify-content: flex-end; gap: 0.55rem;">
                    <label class="adm-checkbox">
                        <input type="checkbox" id="show_details_toggle" name="show_details" value="1" @checked($showDetailsChecked)>
                        <span><strong>Show text details on website</strong> (Name, Role, Bio, Skills)</span>
                    </label>
                    <label class="adm-checkbox">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $member->is_featured ?? true))>
                        <span>Featured on Homepage &amp; About</span>
                    </label>
                    <label class="adm-checkbox">
                        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $member->is_published ?? true))>
                        <span>Published on Live Website</span>
                    </label>
                </div>

                <div id="teamDetailsSection"
                     class="adm-col-span-2 adm-form-grid"
                     style="display: {{ $showDetailsChecked ? 'grid' : 'none' }}; padding-top: 1rem; margin-top: 0.25rem; border-top: 1px dashed var(--adm-border);">
                    <div class="adm-field">
                        <label class="adm-label" for="name">Full Name *</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $member->name) }}" class="adm-input" placeholder="e.g. Hamza Tariq" @if($showDetailsChecked) required @endif>
                    </div>

                    <div class="adm-field">
                        <label class="adm-label" for="role">Role / Post *</label>
                        <input id="role" type="text" name="role" value="{{ old('role', $member->role) }}" class="adm-input" placeholder="e.g. Senior Laravel Developer" @if($showDetailsChecked) required @endif>
                    </div>

                    <div class="adm-field">
                        <label class="adm-label" for="department">Department / Category</label>
                        <input id="department" type="text" name="department" value="{{ old('department', $member->department) }}" class="adm-input" list="department-suggestions" placeholder="e.g. Engineering, Design, Leadership">
                        <datalist id="department-suggestions">
                            <option value="Leadership">
                            <option value="Engineering">
                            <option value="Design">
                            <option value="Mobile">
                            <option value="QA & Support">
                        </datalist>
                    </div>

                    <div class="adm-field">
                        <label class="adm-label" for="slug">Slug (optional)</label>
                        <input id="slug" type="text" name="slug" value="{{ old('slug', $member->slug) }}" class="adm-input" placeholder="Auto-generated">
                    </div>

                    <div class="adm-field adm-col-span-2">
                        <label class="adm-label" for="bio">Short Bio / Description</label>
                        <textarea id="bio" name="bio" class="adm-textarea" rows="3" placeholder="Brief summary of expertise, experience, and responsibilities...">{{ old('bio', $member->bio) }}</textarea>
                    </div>

                    <div class="adm-field adm-col-span-2">
                        <label class="adm-label" for="skills_text">Skills / Tech Stack (comma or newline separated)</label>
                        <textarea id="skills_text" name="skills_text" class="adm-textarea" rows="2" placeholder="Laravel, React, MySQL, UI/UX">{{ old('skills_text', is_array($member->skills) ? implode(', ', $member->skills) : '') }}</textarea>
                    </div>

                    <div class="adm-field">
                        <label class="adm-label" for="email">Work Email (optional)</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $member->email) }}" class="adm-input" placeholder="name@prowavetechnologies.com">
                    </div>

                    <div class="adm-field">
                        <label class="adm-label" for="linkedin_url">LinkedIn URL (optional)</label>
                        <input id="linkedin_url" type="url" name="linkedin_url" value="{{ old('linkedin_url', $member->linkedin_url) }}" class="adm-input" placeholder="https://linkedin.com/in/...">
                    </div>

                    <div class="adm-field">
                        <label class="adm-label" for="github_url">GitHub URL (optional)</label>
                        <input id="github_url" type="url" name="github_url" value="{{ old('github_url', $member->github_url) }}" class="adm-input" placeholder="https://github.com/...">
                    </div>

                    <div class="adm-field">
                        <label class="adm-label" for="portfolio_url">Portfolio / Website URL (optional)</label>
                        <input id="portfolio_url" type="url" name="portfolio_url" value="{{ old('portfolio_url', $member->portfolio_url) }}" class="adm-input" placeholder="https://...">
                    </div>
                </div>

                <div class="adm-col-span-2">
                    <button type="submit" class="adm-btn adm-btn-primary">
                        {{ $isEdit ? 'Update Team Post' : 'Save Team Post' }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            var toggle = document.getElementById('show_details_toggle');
            var section = document.getElementById('teamDetailsSection');
            var nameInput = document.getElementById('name');
            var roleInput = document.getElementById('role');

            function syncDetails() {
                if (!toggle || !section) return;
                var show = toggle.checked;
                section.style.display = show ? 'grid' : 'none';
                if (nameInput) nameInput.required = show;
                if (roleInput) roleInput.required = show;
            }

            toggle?.addEventListener('change', syncDetails);

            document.getElementById('image_file')?.addEventListener('change', function (e) {
                var file = e.target.files && e.target.files[0];
                if (!file) return;
                var reader = new FileReader();
                reader.onload = function (ev) {
                    var img = document.getElementById('teamImagePreview');
                    var wrap = document.getElementById('teamImagePreviewWrap');
                    if (img && wrap) {
                        img.src = ev.target.result;
                        wrap.style.display = 'flex';
                    }
                };
                reader.readAsDataURL(file);
            });
        })();
    </script>
@endsection

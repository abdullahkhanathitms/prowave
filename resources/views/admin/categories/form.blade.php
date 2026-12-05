@extends('admin.layouts.app')

@section('title', $isEdit ? 'Edit Category' : 'Add Category')
@section('page_title', $isEdit ? 'Edit Category: ' . $category->name : 'Add Project Category')

@section('content')
    <div style="margin-bottom: 1rem;">
        <a href="{{ route('admin.categories.index') }}" class="adm-btn adm-btn-secondary adm-btn-sm">← Back to Categories</a>
    </div>

    <div class="adm-card">
        <div class="adm-card-body">
            <form method="POST"
                  action="{{ $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
                  class="adm-form-grid">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="adm-field">
                    <label class="adm-label" for="name">Category Name *</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $category->name) }}" class="adm-input" required>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="slug">Slug (optional)</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $category->slug) }}" class="adm-input">
                </div>

                <div class="adm-field adm-col-span-2">
                    <label class="adm-label" for="description">Description</label>
                    <textarea id="description" name="description" class="adm-textarea">{{ old('description', $category->description) }}</textarea>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="sort_order">Sort Order</label>
                    <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $category->sort_order ?? 0) }}" class="adm-input">
                </div>

                <div class="adm-col-span-2">
                    <button type="submit" class="adm-btn adm-btn-primary">
                        {{ $isEdit ? 'Update Category' : 'Create Category' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

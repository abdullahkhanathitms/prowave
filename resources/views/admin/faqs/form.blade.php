@extends('admin.layouts.app')

@section('title', $isEdit ? 'Edit FAQ' : 'Add FAQ')
@section('page_title', $isEdit ? 'Edit FAQ' : 'Add FAQ')

@section('content')
    <div style="margin-bottom: 1rem;">
        <a href="{{ route('admin.faqs.index') }}" class="adm-btn adm-btn-secondary adm-btn-sm">← Back to FAQs</a>
    </div>

    <div class="adm-card">
        <div class="adm-card-body">
            <form method="POST"
                  action="{{ $isEdit ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}"
                  class="adm-form-grid">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="adm-field adm-col-span-2">
                    <label class="adm-label" for="question">Question *</label>
                    <input id="question" type="text" name="question" value="{{ old('question', $faq->question) }}" class="adm-input" required>
                </div>

                <div class="adm-field adm-col-span-2">
                    <label class="adm-label" for="answer">Answer *</label>
                    <textarea id="answer" name="answer" class="adm-textarea" required>{{ old('answer', $faq->answer) }}</textarea>
                </div>

                <div class="adm-field">
                    <label class="adm-label" for="sort_order">Sort Order</label>
                    <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $faq->sort_order ?? 0) }}" class="adm-input">
                </div>

                <div class="adm-field" style="justify-content: flex-end;">
                    <label class="adm-checkbox">
                        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $faq->is_published ?? true))>
                        <span>Published on Homepage</span>
                    </label>
                </div>

                <div class="adm-col-span-2">
                    <button type="submit" class="adm-btn adm-btn-primary">
                        {{ $isEdit ? 'Update FAQ' : 'Create FAQ' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

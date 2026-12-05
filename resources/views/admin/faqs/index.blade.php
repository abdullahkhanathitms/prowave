@extends('admin.layouts.app')

@section('title', 'FAQs')
@section('page_title', 'Frequently Asked Questions')

@section('content')
    <div class="adm-card">
        <div class="adm-card-header">
            <h2 style="font-size: 1rem;">All FAQs</h2>
            <a href="{{ route('admin.faqs.create') }}" class="adm-btn adm-btn-primary adm-btn-sm">+ Add FAQ</a>
        </div>

        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Question</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($faqs as $faq)
                        <tr>
                            <td>{{ $faq->sort_order }}</td>
                            <td>
                                <strong>{{ $faq->question }}</strong>
                                <div style="font-size: 0.8rem; color: var(--adm-muted);">{{ \Illuminate\Support\Str::limit($faq->answer, 120) }}</div>
                            </td>
                            <td>
                                @if ($faq->is_published)
                                    <span class="adm-badge adm-badge-success">Published</span>
                                @else
                                    <span class="adm-badge adm-badge-warning">Hidden</span>
                                @endif
                            </td>
                            <td>
                                <div class="adm-actions">
                                    <a href="{{ route('admin.faqs.edit', $faq) }}" class="adm-btn adm-btn-secondary adm-btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--adm-muted); padding: 2rem;">No FAQs found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($faqs->hasPages())
        <div style="margin-top: 1rem;">{{ $faqs->links() }}</div>
    @endif
@endsection

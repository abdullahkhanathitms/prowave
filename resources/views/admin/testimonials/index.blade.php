@extends('admin.layouts.app')

@section('title', 'Testimonials')
@section('page_title', 'Testimonials')

@section('content')
    <div class="adm-card">
        <div class="adm-card-header">
            <h2 style="font-size: 1rem;">Client Testimonials</h2>
            <a href="{{ route('admin.testimonials.create') }}" class="adm-btn adm-btn-primary adm-btn-sm">+ Add Testimonial</a>
        </div>

        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Author &amp; Organization</th>
                        <th>Quote</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($testimonials as $testimonial)
                        <tr>
                            <td>{{ $testimonial->sort_order }}</td>
                            <td>
                                <strong>{{ $testimonial->author }}</strong>
                                <div style="font-size: 0.78rem; color: var(--adm-muted);">{{ $testimonial->organization ?: '—' }}</div>
                            </td>
                            <td style="max-width: 420px;">{{ \Illuminate\Support\Str::limit($testimonial->quote, 110) }}</td>
                            <td>
                                @if ($testimonial->is_published)
                                    <span class="adm-badge adm-badge-success">Published</span>
                                @else
                                    <span class="adm-badge adm-badge-warning">Hidden</span>
                                @endif
                            </td>
                            <td>
                                <div class="adm-actions">
                                    <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="adm-btn adm-btn-secondary adm-btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--adm-muted); padding: 2rem;">No testimonials found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($testimonials->hasPages())
        <div style="margin-top: 1rem;">{{ $testimonials->links() }}</div>
    @endif
@endsection

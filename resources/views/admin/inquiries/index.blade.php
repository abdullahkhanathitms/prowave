@extends('admin.layouts.app')

@section('title', 'Contact Inquiries')
@section('page_title', 'Contact Inquiries')

@section('content')
    <div class="adm-card">
        <div class="adm-card-header">
            <div class="adm-filter-bar">
                @foreach (['all' => 'All', 'new' => 'New', 'in_progress' => 'In Progress', 'resolved' => 'Resolved', 'archived' => 'Archived'] as $key => $label)
                    <a href="{{ route('admin.inquiries.index', ['status' => $key, 'q' => $search]) }}"
                       class="adm-btn adm-btn-sm {{ $status === $key ? 'adm-btn-primary' : 'adm-btn-secondary' }}">
                        {{ $label }} ({{ $counts[$key] ?? 0 }})
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('admin.inquiries.index') }}" class="adm-filter-bar">
                <input type="hidden" name="status" value="{{ $status }}">
                <input type="search" name="q" value="{{ $search }}" placeholder="Search name, email, service..." class="adm-input" style="width: 240px;">
                <button type="submit" class="adm-btn adm-btn-secondary adm-btn-sm">Search</button>
            </form>
        </div>

        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Phone &amp; Company</th>
                        <th>Service &amp; Budget</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($inquiries as $inquiry)
                        @php
                            $senderInitials = collect(explode(' ', $inquiry->full_name))->filter()->map(fn ($p) => strtoupper(substr($p, 0, 1)))->take(2)->implode('');
                        @endphp
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 0.65rem;">
                                    <span class="adm-avatar">{{ $senderInitials ?: 'C' }}</span>
                                    <div>
                                        <strong>{{ $inquiry->full_name }}</strong>
                                        <div style="font-size: 0.8rem; color: var(--adm-muted);">{{ $inquiry->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>{{ $inquiry->phone }}</div>
                                <div style="font-size: 0.8rem; color: var(--adm-muted);">{{ $inquiry->company_name ?: 'Individual' }}</div>
                            </td>
                            <td>
                                <div>{{ $inquiry->required_service }}</div>
                                <div style="font-size: 0.8rem; color: var(--adm-muted);">{{ $inquiry->budget ?: 'Budget not specified' }}</div>
                            </td>
                            <td>
                                @php
                                    $badgeClass = match($inquiry->status) {
                                        'new' => 'adm-badge-danger',
                                        'in_progress' => 'adm-badge-warning',
                                        'resolved' => 'adm-badge-success',
                                        default => 'adm-badge-muted',
                                    };
                                @endphp
                                <span class="adm-badge {{ $badgeClass }}">{{ ucfirst(str_replace('_', ' ', $inquiry->status)) }}</span>
                            </td>
                            <td style="font-size: 0.82rem; color: var(--adm-muted);">
                                {{ $inquiry->submitted_at?->format('M d, Y H:i') ?? $inquiry->created_at?->format('M d, Y H:i') }}
                            </td>
                            <td>
                                <div class="adm-actions">
                                    <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="adm-btn adm-btn-secondary adm-btn-sm">View</a>
                                    <form method="POST" action="{{ route('admin.inquiries.destroy', $inquiry) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--adm-muted); padding: 2.5rem;">
                                No inquiries found for this filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($inquiries->hasPages())
        <div style="margin-top: 1rem;">
            {{ $inquiries->links() }}
        </div>
    @endif
@endsection

@extends('admin.layouts.app')

@section('title', 'Inquiry from ' . $inquiry->full_name)
@section('page_title', 'Contact Inquiry Details')

@section('content')
    <div style="margin-bottom: 1rem;">
        <a href="{{ route('admin.inquiries.index') }}" class="adm-btn adm-btn-secondary adm-btn-sm">← Back to Inquiries</a>
    </div>

    <div class="adm-card">
        <div class="adm-card-header">
            <div>
                <h2 style="font-size: 1.1rem;">{{ $inquiry->full_name }}</h2>
                <div style="font-size: 0.84rem; color: var(--adm-muted);">
                    Submitted {{ $inquiry->submitted_at?->format('M d, Y \a\t h:i A') ?? $inquiry->created_at?->format('M d, Y \a\t h:i A') }}
                </div>
            </div>

            <form method="POST" action="{{ route('admin.inquiries.status', $inquiry) }}" class="adm-actions">
                @csrf
                @method('PATCH')
                <select name="status" class="adm-select" style="width: auto;">
                    @foreach (['new' => 'New', 'in_progress' => 'In Progress', 'resolved' => 'Resolved', 'archived' => 'Archived'] as $val => $label)
                        <option value="{{ $val }}" @selected($inquiry->status === $val)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="adm-btn adm-btn-primary adm-btn-sm">Update Status</button>
            </form>
        </div>

        <div class="adm-card-body">
            <div class="adm-form-grid" style="margin-bottom: 1.5rem;">
                <div>
                    <div class="adm-label" style="color: var(--adm-muted);">Email</div>
                    <div><a href="mailto:{{ $inquiry->email }}" style="color: var(--adm-primary); font-weight: 600;">{{ $inquiry->email }}</a></div>
                </div>
                <div>
                    <div class="adm-label" style="color: var(--adm-muted);">Phone</div>
                    <div><a href="tel:{{ $inquiry->phone }}" style="color: var(--adm-primary); font-weight: 600;">{{ $inquiry->phone }}</a></div>
                </div>
                <div>
                    <div class="adm-label" style="color: var(--adm-muted);">Company</div>
                    <div>{{ $inquiry->company_name ?: 'Not provided' }}</div>
                </div>
                <div>
                    <div class="adm-label" style="color: var(--adm-muted);">Required Service</div>
                    <div><strong>{{ $inquiry->required_service }}</strong></div>
                </div>
                <div>
                    <div class="adm-label" style="color: var(--adm-muted);">Estimated Budget</div>
                    <div>{{ $inquiry->budget ?: 'Not specified' }}</div>
                </div>
                <div>
                    <div class="adm-label" style="color: var(--adm-muted);">Current Status</div>
                    <div><span class="adm-badge adm-badge-info">{{ ucfirst(str_replace('_', ' ', $inquiry->status)) }}</span></div>
                </div>
            </div>

            <div class="adm-field">
                <div class="adm-label" style="color: var(--adm-muted);">Project Description</div>
                <div style="background: var(--adm-surface-2); border: 1px solid var(--adm-border); border-radius: 10px; padding: 1rem; white-space: pre-wrap;">{{ $inquiry->project_description }}</div>
            </div>
        </div>
    </div>
@endsection

@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
    <section class="adm-hero">
        <div>
            <h2 class="adm-hero-title">Welcome back, {{ auth()->user()->name ?? 'Admin' }}</h2>
            <p class="adm-hero-sub">
                @if ($stats['inquiries_new'] > 0)
                    You have <strong>{{ $stats['inquiries_new'] }} new {{ \Illuminate\Support\Str::plural('inquiry', $stats['inquiries_new']) }}</strong> awaiting review.
                @else
                    All contact inquiries are up to date. Your website content is live and synced.
                @endif
            </p>
        </div>
        <div class="adm-hero-actions">
            <a href="{{ route('admin.services.create') }}" class="adm-btn adm-btn-white">+ Add Service</a>
            <a href="{{ route('admin.projects.create') }}" class="adm-btn adm-btn-glass">+ Add Project</a>
            <a href="{{ route('admin.team.create') }}" class="adm-btn adm-btn-glass">+ Add Team Member</a>
        </div>
    </section>

    <div class="adm-stats-grid">
        <a href="{{ route('admin.inquiries.index', ['status' => 'new']) }}" class="adm-stat-card">
            <div>
                <div class="adm-stat-label">New Inquiries</div>
                <div class="adm-stat-value">{{ $stats['inquiries_new'] }}</div>
                <div class="adm-stat-sub">{{ $stats['inquiries_total'] }} total submissions</div>
            </div>
            <div class="adm-stat-icon adm-stat-icon--danger"><x-icon name="mail" size="21" /></div>
        </a>

        <a href="{{ route('admin.services.index') }}" class="adm-stat-card">
            <div>
                <div class="adm-stat-label">Services</div>
                <div class="adm-stat-value">{{ $stats['services_total'] }}</div>
                <div class="adm-stat-sub">{{ $stats['services_published'] }} published live</div>
            </div>
            <div class="adm-stat-icon adm-stat-icon--info"><x-icon name="code-2" size="21" /></div>
        </a>

        <a href="{{ route('admin.projects.index') }}" class="adm-stat-card">
            <div>
                <div class="adm-stat-label">Portfolio Projects</div>
                <div class="adm-stat-value">{{ $stats['projects_total'] }}</div>
                <div class="adm-stat-sub">{{ $stats['projects_featured'] }} featured on home</div>
            </div>
            <div class="adm-stat-icon adm-stat-icon--violet"><x-icon name="briefcase" size="21" /></div>
        </a>

        <a href="{{ route('admin.clients.index') }}" class="adm-stat-card">
            <div>
                <div class="adm-stat-label">Clients</div>
                <div class="adm-stat-value">{{ $stats['clients_total'] }}</div>
                <div class="adm-stat-sub">{{ $stats['testimonials_total'] }} testimonials · {{ $stats['faqs_total'] }} FAQs</div>
            </div>
            <div class="adm-stat-icon adm-stat-icon--success"><x-icon name="building-2" size="21" /></div>
        </a>
    </div>

    <div class="adm-dash-grid">
        <div class="adm-card">
            <div class="adm-card-header">
                <div>
                    <h2 style="font-size: 1.02rem;">Recent Contact Inquiries</h2>
                    <div style="font-size: 0.78rem; color: var(--adm-muted);">Latest project requests from the Contact page</div>
                </div>
                <a href="{{ route('admin.inquiries.index') }}" class="adm-btn adm-btn-secondary adm-btn-sm">View All</a>
            </div>
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Required Service</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentInquiries as $inquiry)
                            @php
                                $senderInitials = collect(explode(' ', $inquiry->full_name))->filter()->map(fn ($p) => strtoupper(substr($p, 0, 1)))->take(2)->implode('');
                                $badgeClass = match($inquiry->status) {
                                    'new' => 'adm-badge-danger',
                                    'in_progress' => 'adm-badge-warning',
                                    'resolved' => 'adm-badge-success',
                                    default => 'adm-badge-muted',
                                };
                            @endphp
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 0.65rem;">
                                        <span class="adm-avatar">{{ $senderInitials ?: 'C' }}</span>
                                        <div>
                                            <strong>{{ $inquiry->full_name }}</strong>
                                            <div style="font-size: 0.78rem; color: var(--adm-muted);">
                                                {{ $inquiry->company_name ?: $inquiry->email }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="adm-badge adm-badge-info">{{ $inquiry->required_service }}</span></td>
                                <td>
                                    <span class="adm-badge {{ $badgeClass }}">{{ ucfirst(str_replace('_', ' ', $inquiry->status)) }}</span>
                                </td>
                                <td style="color: var(--adm-muted); font-size: 0.8rem;">
                                    {{ $inquiry->submitted_at?->diffForHumans() ?? $inquiry->created_at?->diffForHumans() }}
                                </td>
                                <td>
                                    <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="adm-btn adm-btn-secondary adm-btn-sm">Review</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; color: var(--adm-muted); padding: 2.5rem;">
                                    No contact inquiries yet. Submissions from the Contact page will appear here.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 1.35rem;">
            <div class="adm-card">
                <div class="adm-card-header">
                    <h2 style="font-size: 1rem;">Inquiry Pipeline</h2>
                    <span class="adm-badge adm-badge-muted">{{ $stats['inquiries_total'] }} Total</span>
                </div>
                <div class="adm-card-body">
                    @php
                        $total = max(1, $stats['inquiries_total']);
                        $pipeline = [
                            ['label' => 'New', 'count' => $stats['inquiries_new'], 'color' => '#ef4444'],
                            ['label' => 'In Progress', 'count' => $stats['inquiries_in_progress'], 'color' => '#f59e0b'],
                            ['label' => 'Resolved', 'count' => $stats['inquiries_resolved'], 'color' => '#16a34a'],
                            ['label' => 'Archived', 'count' => $stats['inquiries_archived'], 'color' => '#64748b'],
                        ];
                    @endphp
                    <div class="adm-progress-list">
                        @foreach ($pipeline as $row)
                            <div class="adm-progress-row">
                                <div class="adm-progress-meta">
                                    <span>{{ $row['label'] }}</span>
                                    <span style="color: var(--adm-muted);">{{ $row['count'] }}</span>
                                </div>
                                <div class="adm-progress-track">
                                    <div class="adm-progress-bar" style="width: {{ round(($row['count'] / $total) * 100) }}%; background: {{ $row['color'] }};"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="adm-card">
                <div class="adm-card-header">
                    <h2 style="font-size: 1rem;">Quick Actions</h2>
                </div>
                <div class="adm-card-body">
                    <div class="adm-quick-grid">
                        <a href="{{ route('admin.services.create') }}" class="adm-quick-tile">
                            <x-icon name="code-2" size="16" /> New Service
                        </a>
                        <a href="{{ route('admin.projects.create') }}" class="adm-quick-tile">
                            <x-icon name="briefcase" size="16" /> New Project
                        </a>
                        <a href="{{ route('admin.clients.create') }}" class="adm-quick-tile">
                            <x-icon name="building-2" size="16" /> New Client
                        </a>
                        <a href="{{ route('admin.testimonials.create') }}" class="adm-quick-tile">
                            <x-icon name="quote" size="16" /> Testimonial
                        </a>
                        <a href="{{ route('admin.faqs.create') }}" class="adm-quick-tile">
                            <x-icon name="alert-circle" size="16" /> New FAQ
                        </a>
                        <a href="{{ route('admin.settings.edit') }}" class="adm-quick-tile">
                            <x-icon name="wrench" size="16" /> Site Settings
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

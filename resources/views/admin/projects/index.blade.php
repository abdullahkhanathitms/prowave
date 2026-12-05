@extends('admin.layouts.app')

@section('title', 'Portfolio Projects')
@section('page_title', 'Portfolio Projects')

@section('content')
    <div class="adm-card">
        <div class="adm-card-header">
            <h2 style="font-size: 1rem;">All Projects</h2>
            <a href="{{ route('admin.projects.create') }}" class="adm-btn adm-btn-primary adm-btn-sm">+ Add Project</a>
        </div>

        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Project</th>
                        <th>Category &amp; Client</th>
                        <th>Placement</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($projects as $project)
                        <tr>
                            <td>{{ $project->sort_order }}</td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 0.75rem;">
                                    @if ($project->cover_image)
                                        <img src="{{ asset($project->cover_image) }}" alt="{{ $project->title }}" style="width: 48px; height: 34px; border-radius: 6px; object-fit: cover; border: 1px solid var(--adm-border); flex-shrink: 0;">
                                    @endif
                                    <div>
                                        <strong>{{ $project->title }}</strong>
                                        <div style="font-size: 0.78rem; color: var(--adm-muted);">{{ $project->subtitle ?: '/' . $project->slug }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>{{ $project->category?->name ?? '—' }}</div>
                                <div style="font-size: 0.78rem; color: var(--adm-muted);">{{ $project->client?->name ?? 'Internal / General' }}</div>
                            </td>
                            <td>
                                @if ($project->is_featured)
                                    <span class="adm-badge adm-badge-info">Featured</span>
                                @else
                                    <span class="adm-badge adm-badge-muted">Standard</span>
                                @endif
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.projects.toggle-publish', $project) }}" style="display: inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="adm-badge {{ $project->is_published ? 'adm-badge-success' : 'adm-badge-warning' }}"
                                            style="border: none; cursor: pointer;"
                                            title="Click to {{ $project->is_published ? 'hide' : 'publish' }}">
                                        {{ $project->is_published ? 'Published' : 'Hidden' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <div class="adm-actions">
                                    <a href="{{ route('portfolio.show', $project) }}" target="_blank" class="adm-btn adm-btn-secondary adm-btn-sm">View</a>
                                    <a href="{{ route('admin.projects.edit', $project) }}" class="adm-btn adm-btn-secondary adm-btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.projects.destroy', $project) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--adm-muted); padding: 2rem;">No portfolio projects found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($projects->hasPages())
        <div style="margin-top: 1rem;">{{ $projects->links() }}</div>
    @endif
@endsection

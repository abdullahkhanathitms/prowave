@extends('admin.layouts.app')

@section('title', 'Team Members')
@section('page_title', 'Meet Our Team')

@section('content')
    <div class="adm-card">
        <div class="adm-card-header">
            <h2 style="font-size: 1rem;">All Team Members</h2>
            <a href="{{ route('admin.team.create') }}" class="adm-btn adm-btn-primary adm-btn-sm">+ Add Team Member</a>
        </div>

        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Member / Post</th>
                        <th>Role / Post</th>
                        <th>Display Mode</th>
                        <th>Featured</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($members as $member)
                        <tr>
                            <td>{{ $member->sort_order }}</td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 0.75rem;">
                                    @if ($member->image_url)
                                        <img src="{{ $member->image_url }}"
                                             alt="{{ $member->display_name }}"
                                             style="width: 44px; height: 44px; border-radius: 10px; object-fit: cover; border: 1px solid var(--adm-border); flex-shrink: 0;">
                                    @else
                                        <span class="adm-avatar" style="width: 44px; height: 44px; font-size: 0.85rem;">{{ $member->initials }}</span>
                                    @endif
                                    <div>
                                        <strong>{{ $member->display_name }}</strong>
                                        @if ($member->department)
                                            <div style="font-size: 0.78rem; color: var(--adm-muted);">{{ $member->department }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>{{ $member->role ?: '—' }}</td>
                            <td>
                                @if ($member->show_details)
                                    <span class="adm-badge adm-badge-info">Full Profile</span>
                                @else
                                    <span class="adm-badge adm-badge-success">Image Only</span>
                                @endif
                            </td>
                            <td>
                                @if ($member->is_featured)
                                    <span class="adm-badge adm-badge-success">Featured</span>
                                @else
                                    <span class="adm-badge adm-badge-muted">Standard</span>
                                @endif
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.team.toggle-publish', $member) }}" style="margin: 0;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="adm-badge {{ $member->is_published ? 'adm-badge-success' : 'adm-badge-muted' }}"
                                            style="border: none; cursor: pointer;"
                                            title="Click to toggle visibility">
                                        {{ $member->is_published ? 'Published' : 'Hidden' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <div class="adm-actions">
                                    <a href="{{ route('admin.team.edit', $member) }}" class="adm-btn adm-btn-secondary adm-btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.team.destroy', $member) }}" onsubmit="return confirm('Delete this team member?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: var(--adm-muted); padding: 2rem;">
                                No team members added yet. Click "+ Add Team Member" to create your first profile.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($members->hasPages())
        <div style="margin-top: 1rem;">{{ $members->links() }}</div>
    @endif
@endsection

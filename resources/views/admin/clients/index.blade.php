@extends('admin.layouts.app')

@section('title', 'Clients')
@section('page_title', 'Clients')

@section('content')
    <div class="adm-card">
        <div class="adm-card-header">
            <h2 style="font-size: 1rem;">All Clients</h2>
            <a href="{{ route('admin.clients.create') }}" class="adm-btn adm-btn-primary adm-btn-sm">+ Add Client</a>
        </div>

        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Client</th>
                        <th>Industry</th>
                        <th>Projects</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($clients as $client)
                        <tr>
                            <td>{{ $client->sort_order }}</td>
                            <td>
                                <strong>{{ $client->name }}</strong>
                                @if ($client->website_url)
                                    <div style="font-size: 0.78rem; color: var(--adm-muted);">{{ $client->website_url }}</div>
                                @endif
                            </td>
                            <td>{{ $client->industry ?: '—' }}</td>
                            <td><span class="adm-badge adm-badge-info">{{ $client->projects_count }}</span></td>
                            <td>
                                @if ($client->is_confirmed)
                                    <span class="adm-badge adm-badge-success">Confirmed</span>
                                @else
                                    <span class="adm-badge adm-badge-muted">Pending</span>
                                @endif
                            </td>
                            <td>
                                <div class="adm-actions">
                                    <a href="{{ route('admin.clients.edit', $client) }}" class="adm-btn adm-btn-secondary adm-btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.clients.destroy', $client) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--adm-muted); padding: 2rem;">No clients found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($clients->hasPages())
        <div style="margin-top: 1rem;">{{ $clients->links() }}</div>
    @endif
@endsection

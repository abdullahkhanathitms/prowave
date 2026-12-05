@extends('admin.layouts.app')

@section('title', 'Services')
@section('page_title', 'Services')

@section('content')
    <div class="adm-card">
        <div class="adm-card-header">
            <div class="adm-filter-bar">
                <a href="{{ route('admin.services.index') }}" class="adm-btn adm-btn-sm {{ $category === '' ? 'adm-btn-primary' : 'adm-btn-secondary' }}">All</a>
                @foreach ($categories as $cat)
                    <a href="{{ route('admin.services.index', ['category' => $cat->category_slug]) }}"
                       class="adm-btn adm-btn-sm {{ $category === $cat->category_slug ? 'adm-btn-primary' : 'adm-btn-secondary' }}">
                        {{ $cat->category }}
                    </a>
                @endforeach
            </div>

            <a href="{{ route('admin.services.create') }}" class="adm-btn adm-btn-primary adm-btn-sm">+ Add Service</a>
        </div>

        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Service</th>
                        <th>Category</th>
                        <th>Placement</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($services as $service)
                        <tr>
                            <td>{{ $service->sort_order }}</td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 0.65rem;">
                                    <span style="width: 34px; height: 34px; border-radius: 8px; background: var(--adm-primary-soft); color: var(--adm-primary); display: grid; place-items: center; flex-shrink: 0;">
                                        <x-icon :name="$service->icon" size="17" />
                                    </span>
                                    <div>
                                        <strong>{{ $service->title }}</strong>
                                        <div style="font-size: 0.78rem; color: var(--adm-muted);">/{{ $service->slug }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $service->category }}</td>
                            <td>
                                @if ($service->is_primary)
                                    <span class="adm-badge adm-badge-info">Primary (Home)</span>
                                @else
                                    <span class="adm-badge adm-badge-muted">Standard</span>
                                @endif
                            </td>
                            <td>
                                @if ($service->is_published)
                                    <span class="adm-badge adm-badge-success">Published</span>
                                @else
                                    <span class="adm-badge adm-badge-warning">Hidden</span>
                                @endif
                            </td>
                            <td>
                                <div class="adm-actions">
                                    <a href="{{ route('services.show', $service) }}" target="_blank" class="adm-btn adm-btn-secondary adm-btn-sm">View</a>
                                    <a href="{{ route('admin.services.edit', $service) }}" class="adm-btn adm-btn-secondary adm-btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.services.destroy', $service) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--adm-muted); padding: 2rem;">No services found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($services->hasPages())
        <div style="margin-top: 1rem;">{{ $services->links() }}</div>
    @endif
@endsection

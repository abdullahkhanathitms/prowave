@extends('admin.layouts.app')

@section('title', 'Project Categories')
@section('page_title', 'Project Categories')

@section('content')
    <div class="adm-card">
        <div class="adm-card-header">
            <h2 style="font-size: 1rem;">Categories</h2>
            <a href="{{ route('admin.categories.create') }}" class="adm-btn adm-btn-primary adm-btn-sm">+ Add Category</a>
        </div>

        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Projects</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $category->sort_order }}</td>
                            <td><strong>{{ $category->name }}</strong></td>
                            <td style="color: var(--adm-muted);">{{ $category->slug }}</td>
                            <td><span class="adm-badge adm-badge-info">{{ $category->projects_count }}</span></td>
                            <td>
                                <div class="adm-actions">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="adm-btn adm-btn-secondary adm-btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--adm-muted); padding: 2rem;">No categories found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

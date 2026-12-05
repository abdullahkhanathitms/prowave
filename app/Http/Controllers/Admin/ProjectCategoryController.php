<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminInputs;
use App\Http\Controllers\Controller;
use App\Models\ProjectCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectCategoryController extends Controller
{
    use HandlesAdminInputs;

    public function index(): View
    {
        $categories = ProjectCategory::query()
            ->withCount('projects')
            ->ordered()
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        $category = new ProjectCategory([
            'sort_order' => (ProjectCategory::query()->max('sort_order') ?? 0) + 1,
        ]);

        return view('admin.categories.form', ['category' => $category, 'isEdit' => false]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ]);

        ProjectCategory::query()->create([
            'name' => $validated['name'],
            'slug' => $this->uniqueSlug(ProjectCategory::class, $validated['slug'] ?: $validated['name']),
            'description' => $validated['description'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    public function edit(ProjectCategory $category): View
    {
        return view('admin.categories.form', ['category' => $category, 'isEdit' => true]);
    }

    public function update(Request $request, ProjectCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ]);

        $category->update([
            'name' => $validated['name'],
            'slug' => $this->uniqueSlug(ProjectCategory::class, $validated['slug'] ?: $validated['name'], $category->id),
            'description' => $validated['description'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(ProjectCategory $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted.');
    }
}

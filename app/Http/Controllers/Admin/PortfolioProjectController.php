<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminInputs;
use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\PortfolioProject;
use App\Models\ProjectCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioProjectController extends Controller
{
    use HandlesAdminInputs;

    public function index(): View
    {
        $projects = PortfolioProject::query()
            ->with(['category', 'client'])
            ->ordered()
            ->paginate(15);

        return view('admin.projects.index', compact('projects'));
    }

    public function create(): View
    {
        $project = new PortfolioProject([
            'cover_image' => 'assets/images/projects/wijdan-erp-dashboard.svg',
            'is_published' => true,
            'is_featured' => false,
            'sort_order' => (PortfolioProject::query()->max('sort_order') ?? 0) + 1,
        ]);

        return view('admin.projects.form', [
            'project' => $project,
            'categories' => ProjectCategory::query()->ordered()->get(),
            'clients' => Client::query()->ordered()->get(),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProject($request);
        PortfolioProject::query()->create($data);

        return redirect()->route('admin.projects.index')->with('success', 'Portfolio project created successfully.');
    }

    public function edit(PortfolioProject $project): View
    {
        return view('admin.projects.form', [
            'project' => $project,
            'categories' => ProjectCategory::query()->ordered()->get(),
            'clients' => Client::query()->ordered()->get(),
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, PortfolioProject $project): RedirectResponse
    {
        $data = $this->validateProject($request, $project->id);
        $project->update($data);

        return redirect()->route('admin.projects.index')->with('success', 'Portfolio project updated successfully.');
    }

    public function togglePublish(PortfolioProject $project): RedirectResponse
    {
        $project->update(['is_published' => ! $project->is_published]);

        $status = $project->is_published ? 'published' : 'hidden';

        return redirect()->route('admin.projects.index')->with('success', "Project \"{$project->title}\" is now {$status}.");
    }

    public function destroy(PortfolioProject $project): RedirectResponse
    {
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Portfolio project deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProject(Request $request, ?int $ignoreId = null): array
    {
        $rawUrl = trim((string) $request->input('project_url', ''));
        if ($rawUrl !== '' && ! preg_match('#^https?://#i', $rawUrl)) {
            $request->merge(['project_url' => 'https://'.$rawUrl]);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:180'],
            'category_id' => ['required', 'exists:project_categories,id'],
            'client_id' => ['nullable', 'exists:clients,id'],
            'short_description' => ['required', 'string'],
            'full_description' => ['nullable', 'string'],
            'business_challenge' => ['nullable', 'string'],
            'our_solution' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'string', 'max:255'],
            'cover_image_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,svg', 'max:8192'],
            'features_text' => ['nullable', 'string'],
            'technology_stack_text' => ['nullable', 'string'],
            'project_url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ]);

        $slugSource = trim((string) ($validated['slug'] ?? '')) !== ''
            ? $validated['slug']
            : $validated['title'];

        $existingCover = $ignoreId ? PortfolioProject::query()->find($ignoreId)?->cover_image : null;
        $coverPath = $this->resolveImagePath($request, 'cover_image_file', 'cover_image', 'projects', $existingCover);

        $fullDescription = trim((string) ($validated['full_description'] ?? '')) !== ''
            ? $validated['full_description']
            : $validated['short_description'];

        return [
            'title' => $validated['title'],
            'slug' => $this->uniqueSlug(PortfolioProject::class, $slugSource, $ignoreId),
            'subtitle' => $validated['subtitle'] ?? null,
            'category_id' => $validated['category_id'],
            'client_id' => $validated['client_id'] ?: null,
            'short_description' => $validated['short_description'],
            'full_description' => $fullDescription,
            'business_challenge' => $validated['business_challenge'] ?? null,
            'our_solution' => $validated['our_solution'] ?? null,
            'cover_image' => $coverPath ?: 'assets/images/projects/wijdan-erp-dashboard.svg',
            'features' => $this->linesToArray($validated['features_text'] ?? null),
            'technology_stack' => $this->linesToArray($validated['technology_stack_text'] ?? null),
            'project_url' => $validated['project_url'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published'),
            'is_draft_entry' => $request->boolean('is_draft_entry'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ];
    }
}

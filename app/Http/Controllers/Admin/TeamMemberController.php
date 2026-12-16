<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminInputs;
use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeamMemberController extends Controller
{
    use HandlesAdminInputs;

    public function index(): View
    {
        $members = TeamMember::query()
            ->ordered()
            ->paginate(20);

        return view('admin.team.index', compact('members'));
    }

    public function create(): View
    {
        $member = new TeamMember([
            'show_details' => false,
            'is_featured' => true,
            'is_published' => true,
            'sort_order' => (TeamMember::query()->max('sort_order') ?? 0) + 1,
        ]);

        return view('admin.team.form', [
            'member' => $member,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateMember($request);
        TeamMember::query()->create($data);

        return redirect()->route('admin.team.index')->with('success', 'Team member added successfully.');
    }

    public function edit(TeamMember $team): View
    {
        return view('admin.team.form', [
            'member' => $team,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, TeamMember $team): RedirectResponse
    {
        $data = $this->validateMember($request, $team->id);
        $team->update($data);

        return redirect()->route('admin.team.index')->with('success', 'Team member updated successfully.');
    }

    public function destroy(TeamMember $team): RedirectResponse
    {
        $team->delete();

        return redirect()->route('admin.team.index')->with('success', 'Team member deleted.');
    }

    public function togglePublish(TeamMember $team): RedirectResponse
    {
        $team->update([
            'is_published' => ! $team->is_published,
        ]);

        $status = $team->is_published ? 'published' : 'hidden';

        return redirect()->back()->with('success', "Team member \"{$team->name}\" is now {$status}.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validateMember(Request $request, ?int $ignoreId = null): array
    {
        $showDetails = $request->boolean('show_details');

        $validated = $request->validate([
            'name' => [$showDetails ? 'required' : 'nullable', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:150'],
            'role' => [$showDetails ? 'required' : 'nullable', 'string', 'max:150'],
            'department' => ['nullable', 'string', 'max:100'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:8192'],
            'skills_text' => ['nullable', 'string', 'max:1000'],
            'email' => ['nullable', 'email', 'max:150'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'portfolio_url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ]);

        $existingImage = $ignoreId ? TeamMember::query()->find($ignoreId)?->image : null;
        $resolvedImage = $this->resolveImagePath($request, 'image_file', 'image', 'team', $existingImage);

        if (! $showDetails && ! $resolvedImage) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'image_file' => 'Please upload a post image, or check "Show text details on website" to add a manual profile.',
            ]);
        }

        $name = trim((string) ($validated['name'] ?? ''));
        $role = trim((string) ($validated['role'] ?? ''));
        $slugSource = trim((string) ($validated['slug'] ?? '')) !== ''
            ? $validated['slug']
            : ($name !== '' ? $name : 'team-post');

        $skills = collect(preg_split('/[\r\n,]+/', (string) ($validated['skills_text'] ?? '')) ?: [])
            ->map(fn (string $item): string => trim($item))
            ->filter()
            ->values()
            ->all();

        return [
            'name' => $name !== '' ? $name : null,
            'slug' => $this->uniqueSlug(TeamMember::class, $slugSource, $ignoreId),
            'role' => $role !== '' ? $role : null,
            'department' => ($validated['department'] ?? null) ?: null,
            'bio' => ($validated['bio'] ?? null) ?: null,
            'image' => $resolvedImage,
            'show_details' => $showDetails,
            'skills' => $skills,
            'email' => ($validated['email'] ?? null) ?: null,
            'linkedin_url' => ($validated['linkedin_url'] ?? null) ?: null,
            'github_url' => ($validated['github_url'] ?? null) ?: null,
            'portfolio_url' => ($validated['portfolio_url'] ?? null) ?: null,
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ];
    }
}

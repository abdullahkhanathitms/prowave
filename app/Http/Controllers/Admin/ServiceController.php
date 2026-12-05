<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminInputs;
use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceController extends Controller
{
    use HandlesAdminInputs;

    /**
     * Available icon names matching components/icon.blade.php.
     *
     * @var list<string>
     */
    public const ICONS = [
        'code-2', 'layers', 'users', 'monitor-smartphone', 'briefcase',
        'boxes', 'workflow', 'globe', 'layout', 'shopping-bag',
        'smartphone', 'plug', 'figma', 'palette', 'sparkles',
        'image', 'share-2', 'search', 'megaphone', 'compass',
        'server', 'wrench', 'shield-check', 'headphones', 'cpu',
    ];

    public function index(Request $request): View
    {
        $category = trim((string) $request->query('category', ''));

        $services = Service::query()
            ->when($category !== '', fn ($q) => $q->where('category_slug', $category))
            ->ordered()
            ->paginate(20)
            ->withQueryString();

        $categories = Service::query()
            ->select('category', 'category_slug')
            ->distinct()
            ->orderBy('category')
            ->get();

        return view('admin.services.index', compact('services', 'categories', 'category'));
    }

    public function create(): View
    {
        $service = new Service([
            'icon' => 'code-2',
            'is_published' => true,
            'is_primary' => false,
            'sort_order' => (Service::query()->max('sort_order') ?? 0) + 1,
        ]);

        return view('admin.services.form', [
            'service' => $service,
            'icons' => self::ICONS,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateService($request);
        Service::query()->create($data);

        return redirect()->route('admin.services.index')->with('success', 'Service created successfully.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', [
            'service' => $service,
            'icons' => self::ICONS,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $data = $this->validateService($request, $service->id);
        $service->update($data);

        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Service deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateService(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:160'],
            'category' => ['required', 'string', 'max:120'],
            'short_description' => ['required', 'string'],
            'full_description' => ['required', 'string'],
            'our_solution' => ['nullable', 'string'],
            'business_challenges_text' => ['nullable', 'string'],
            'key_features_text' => ['nullable', 'string'],
            'benefits_text' => ['nullable', 'string'],
            'icon' => ['required', 'string', 'max:80'],
            'image' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ]);

        $slugSource = trim((string) ($validated['slug'] ?? '')) !== ''
            ? $validated['slug']
            : $validated['title'];

        $existingImage = $ignoreId ? Service::query()->find($ignoreId)?->image : null;

        return [
            'title' => $validated['title'],
            'slug' => $this->uniqueSlug(Service::class, $slugSource, $ignoreId),
            'category' => $validated['category'],
            'category_slug' => Str::slug($validated['category']),
            'short_description' => $validated['short_description'],
            'full_description' => $validated['full_description'],
            'our_solution' => $validated['our_solution'] ?? null,
            'business_challenges' => $this->linesToArray($validated['business_challenges_text'] ?? null),
            'key_features' => $this->linesToArray($validated['key_features_text'] ?? null),
            'benefits' => $this->linesToArray($validated['benefits_text'] ?? null),
            'icon' => $validated['icon'],
            'image' => $this->resolveImagePath($request, 'image_file', 'image', 'services', $existingImage),
            'is_primary' => $request->boolean('is_primary'),
            'is_published' => $request->boolean('is_published'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ];
    }
}

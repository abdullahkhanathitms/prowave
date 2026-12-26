<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminInputs;
use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientController extends Controller
{
    use HandlesAdminInputs;

    public function index(): View
    {
        $clients = Client::query()
            ->withCount('projects')
            ->ordered()
            ->paginate(20);

        return view('admin.clients.index', compact('clients'));
    }

    public function create(): View
    {
        $client = new Client([
            'is_confirmed' => true,
            'sort_order' => (Client::query()->max('sort_order') ?? 0) + 1,
        ]);

        return view('admin.clients.form', ['client' => $client, 'isEdit' => false]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateClient($request);
        Client::query()->create($data);

        return redirect()->route('admin.clients.index')->with('success', 'Client added successfully.');
    }

    public function edit(Client $client): View
    {
        return view('admin.clients.form', ['client' => $client, 'isEdit' => true]);
    }

    public function update(Request $request, Client $client): RedirectResponse
    {
        $data = $this->validateClient($request, $client->id);
        $client->update($data);

        return redirect()->route('admin.clients.index')->with('success', 'Client updated successfully.');
    }

    public function destroy(Client $client): RedirectResponse
    {
        $client->delete();

        return redirect()->route('admin.clients.index')->with('success', 'Client deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateClient(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:150'],
            'industry' => ['nullable', 'string', 'max:120'],
            'logo' => ['nullable', 'string', 'max:255'],
            'logo_file' => ['nullable', 'image', 'max:4096'],
            'image' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'description' => ['nullable', 'string'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ]);

        $slugSource = trim((string) ($validated['slug'] ?? '')) !== ''
            ? $validated['slug']
            : $validated['name'];

        $existing = $ignoreId ? Client::query()->find($ignoreId) : null;

        $logo = $request->hasFile('logo_file')
            ? $this->resolveImagePath($request, 'logo_file', 'logo', 'clients', $existing?->logo)
            : ($request->boolean('remove_logo') ? null : $existing?->logo);

        $image = $request->hasFile('image_file')
            ? $this->resolveImagePath($request, 'image_file', 'image', 'clients', $existing?->image)
            : ($request->boolean('remove_image') ? null : $existing?->image);

        return [
            'name' => $validated['name'],
            'slug' => $this->uniqueSlug(Client::class, $slugSource, $ignoreId),
            'industry' => $validated['industry'] ?? null,
            'logo' => $logo,
            'image' => $image,
            'description' => $validated['description'] ?? null,
            'website_url' => $validated['website_url'] ?? null,
            'is_confirmed' => $request->boolean('is_confirmed'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ];
    }
}

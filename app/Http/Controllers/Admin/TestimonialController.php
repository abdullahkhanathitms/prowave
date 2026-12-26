<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminInputs;
use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    use HandlesAdminInputs;
    public function index(): View
    {
        $testimonials = Testimonial::query()->ordered()->paginate(20);

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create(): View
    {
        $testimonial = new Testimonial([
            'is_published' => true,
            'sort_order' => (Testimonial::query()->max('sort_order') ?? 0) + 1,
        ]);

        return view('admin.testimonials.form', ['testimonial' => $testimonial, 'isEdit' => false]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'quote' => ['required', 'string'],
            'author' => ['required', 'string', 'max:150'],
            'avatar_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $avatar = $request->hasFile('avatar_file')
            ? $this->resolveImagePath($request, 'avatar_file', 'avatar', 'testimonials')
            : null;

        Testimonial::query()->create([
            'author' => $validated['author'],
            'quote' => $validated['quote'],
            'avatar' => $avatar,
            'is_published' => $request->boolean('is_published'),
            'sort_order' => (Testimonial::query()->max('sort_order') ?? 0) + 1,
        ]);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial added successfully.');
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.form', ['testimonial' => $testimonial, 'isEdit' => true]);
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $validated = $request->validate([
            'quote' => ['required', 'string'],
            'author' => ['required', 'string', 'max:150'],
            'avatar_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $avatar = $request->hasFile('avatar_file')
            ? $this->resolveImagePath($request, 'avatar_file', 'avatar', 'testimonials', $testimonial->avatar)
            : ($request->boolean('remove_avatar') ? null : $testimonial->avatar);

        $testimonial->update([
            'author' => $validated['author'],
            'quote' => $validated['quote'],
            'avatar' => $avatar,
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial updated successfully.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial deleted.');
    }
}

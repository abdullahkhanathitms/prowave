<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactInquiryController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'all');
        $search = trim((string) $request->query('q', ''));

        $inquiries = ContactInquiry::query()
            ->when($status !== 'all' && $status !== '', fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('full_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('company_name', 'like', "%{$search}%")
                        ->orWhere('required_service', 'like', "%{$search}%");
                });
            })
            ->latest('submitted_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'all' => ContactInquiry::query()->count(),
            'new' => ContactInquiry::query()->where('status', 'new')->count(),
            'in_progress' => ContactInquiry::query()->where('status', 'in_progress')->count(),
            'resolved' => ContactInquiry::query()->where('status', 'resolved')->count(),
            'archived' => ContactInquiry::query()->where('status', 'archived')->count(),
        ];

        return view('admin.inquiries.index', compact('inquiries', 'status', 'search', 'counts'));
    }

    public function show(ContactInquiry $inquiry): View
    {
        return view('admin.inquiries.show', compact('inquiry'));
    }

    public function updateStatus(Request $request, ContactInquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,in_progress,resolved,archived'],
        ]);

        $inquiry->update(['status' => $validated['status']]);

        return back()->with('success', 'Inquiry status updated to "'.str_replace('_', ' ', $validated['status']).'".');
    }

    public function destroy(ContactInquiry $inquiry): RedirectResponse
    {
        $inquiry->delete();

        return redirect()->route('admin.inquiries.index')->with('success', 'Contact inquiry deleted.');
    }
}

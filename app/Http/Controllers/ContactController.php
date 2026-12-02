<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactInquiryRequest;
use App\Mail\ContactInquiryReceived;
use App\Models\ContactInquiry;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class ContactController extends Controller
{
    public function index(): View
    {
        $services = Service::query()
            ->published()
            ->ordered()
            ->pluck('title');

        return view('contact.index', compact('services'));
    }

    public function store(StoreContactInquiryRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $inquiry = ContactInquiry::create([
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'company_name' => $validated['company_name'] ?? null,
            'required_service' => $validated['required_service'],
            'budget' => $validated['budget'] ?? null,
            'project_description' => $validated['project_description'],
            'status' => 'new',
            'submitted_at' => now(),
        ]);

        // Integration-ready email notification when recipient & mailer are configured
        $recipient = config('prowave.inquiry_recipient');
        if (is_string($recipient) && $recipient !== '' && config('mail.default') !== 'log') {
            try {
                Mail::to($recipient)->send(new ContactInquiryReceived($inquiry));
            } catch (Throwable $exception) {
                Log::warning('Contact inquiry saved to database, but email notification failed.', [
                    'inquiry_id' => $inquiry->id,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        return redirect()
            ->route('contact.index')
            ->with('inquiry_success', 'Thank you, '.$inquiry->full_name.'. Your project inquiry has been recorded and our team will review it shortly.');
    }
}

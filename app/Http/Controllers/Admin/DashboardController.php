<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\ContactInquiry;
use App\Models\Faq;
use App\Models\PortfolioProject;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $inquiriesTotal = ContactInquiry::query()->count();

        $stats = [
            'services_total' => Service::query()->count(),
            'services_published' => Service::query()->published()->count(),
            'projects_total' => PortfolioProject::query()->count(),
            'projects_featured' => PortfolioProject::query()->featured()->count(),
            'clients_total' => Client::query()->count(),
            'inquiries_total' => $inquiriesTotal,
            'inquiries_new' => ContactInquiry::query()->where('status', 'new')->count(),
            'inquiries_in_progress' => ContactInquiry::query()->where('status', 'in_progress')->count(),
            'inquiries_resolved' => ContactInquiry::query()->where('status', 'resolved')->count(),
            'inquiries_archived' => ContactInquiry::query()->where('status', 'archived')->count(),
            'testimonials_total' => Testimonial::query()->count(),
            'faqs_total' => Faq::query()->count(),
            'team_total' => TeamMember::query()->count(),
            'team_published' => TeamMember::query()->published()->count(),
        ];

        $recentInquiries = ContactInquiry::query()
            ->latest('submitted_at')
            ->latest('id')
            ->take(7)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentInquiries'));
    }
}

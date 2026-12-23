<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Faq;
use App\Models\PortfolioProject;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredProjects = PortfolioProject::query()
            ->with(['category', 'client'])
            ->published()
            ->featured()
            ->ordered()
            ->take(6)
            ->get();

        $primarySlugs = [
            'custom-software-development',
            'erp-development',
            'web-application-development',
            'mobile-application-development',
        ];

        $primaryServices = Service::query()
            ->published()
            ->whereIn('slug', $primarySlugs)
            ->ordered()
            ->take(4)
            ->get();

        if ($primaryServices->count() < 4) {
            $primaryServices = Service::query()
                ->published()
                ->orderByDesc('is_primary')
                ->ordered()
                ->take(4)
                ->get();
        }

        $testimonials = Testimonial::query()
            ->published()
            ->ordered()
            ->get();

        if ($testimonials->isEmpty()) {
            $testimonials = config('prowave.testimonials', []);
        }

        $faqs = Faq::query()
            ->published()
            ->ordered()
            ->get();

        if ($faqs->isEmpty()) {
            $faqs = config('prowave.faqs', []);
        }

        $teamMembers = TeamMember::query()
            ->published()
            ->featured()
            ->ordered()
            ->get();

        $clients = Client::query()
            ->where(function ($query): void {
                $query->where(function ($q): void {
                    $q->whereNotNull('logo')->where('logo', '!=', '');
                })->orWhere(function ($q): void {
                    $q->whereNotNull('image')->where('image', '!=', '');
                });
            })
            ->ordered()
            ->get();

        return view('home.index', compact(
            'featuredProjects',
            'primaryServices',
            'testimonials',
            'faqs',
            'teamMembers',
            'clients',
        ));
    }
}

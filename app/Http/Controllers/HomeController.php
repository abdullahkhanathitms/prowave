<?php

namespace App\Http\Controllers;

use App\Models\PortfolioProject;
use App\Models\Service;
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
            ->get();

        $testimonials = config('prowave.testimonials', []);
        $faqs = config('prowave.faqs', []);

        return view('home.index', compact(
            'featuredProjects',
            'primaryServices',
            'testimonials',
            'faqs',
        ));
    }
}

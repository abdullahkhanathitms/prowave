<?php

namespace App\Http\Controllers;

use App\Models\PortfolioProject;
use App\Models\Service;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $staticUrls = [
            route('home'),
            route('about'),
            route('services.index'),
            route('portfolio.index'),
            route('team.index'),
            route('clients.index'),
            route('contact.index'),
        ];

        $services = Service::query()->published()->ordered()->get(['slug', 'updated_at']);
        $projects = PortfolioProject::query()->published()->ordered()->get(['slug', 'updated_at']);

        return response()
            ->view('sitemap', compact('staticUrls', 'services', 'projects'))
            ->header('Content-Type', 'application/xml');
    }
}

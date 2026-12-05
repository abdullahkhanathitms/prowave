<?php

namespace App\Http\Controllers;

use App\Models\PortfolioProject;
use App\Models\Service;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $servicesByCategory = Service::query()
            ->published()
            ->ordered()
            ->get()
            ->groupBy('category');

        $categoryOrder = [
            'Software Development' => 'Core business software, ERP platforms, POS systems, and workflow automation built around real operations.',
            'Web & Application Development' => 'Browser-based portals, corporate websites, e-commerce platforms, mobile apps, and API integrations.',
            'Design & Branding' => 'Structured interface design, cohesive brand systems, and visual marketing communication.',
            'Digital Marketing' => 'Search engine optimization, social media presence, digital advertising, and practical content strategy.',
            'Technical Support' => 'Dependable hosting environments, ongoing maintenance, and responsive technical assistance.',
        ];

        foreach ($servicesByCategory->keys() as $dynamicCategory) {
            if (! array_key_exists($dynamicCategory, $categoryOrder)) {
                $categoryOrder[$dynamicCategory] = 'Specialized solutions and digital services tailored around '.$dynamicCategory.'.';
            }
        }

        return view('services.index', compact('servicesByCategory', 'categoryOrder'));
    }

    public function show(Service $service): View
    {
        abort_unless($service->is_published, 404);

        $categoryMap = [
            'software-development' => ['erp-management-systems', 'distribution', 'retail-inventory', 'healthcare'],
            'web-application-development' => ['web-development', 'healthcare', 'distribution'],
            'design-branding' => ['web-development', 'retail-inventory'],
            'digital-marketing' => ['web-development', 'retail-inventory'],
            'technical-support' => ['erp-management-systems', 'healthcare', 'distribution'],
        ];

        $targetSlugs = $categoryMap[$service->category_slug] ?? ['erp-management-systems'];

        $relatedProjects = PortfolioProject::query()
            ->with(['category', 'client'])
            ->published()
            ->whereHas('category', fn ($q) => $q->whereIn('slug', $targetSlugs))
            ->ordered()
            ->take(3)
            ->get();

        $siblingServices = Service::query()
            ->published()
            ->where('category_slug', $service->category_slug)
            ->where('id', '!=', $service->id)
            ->ordered()
            ->take(4)
            ->get();

        return view('services.show', compact('service', 'relatedProjects', 'siblingServices'));
    }
}

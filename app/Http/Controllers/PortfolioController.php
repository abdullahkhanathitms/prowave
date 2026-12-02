<?php

namespace App\Http\Controllers;

use App\Models\PortfolioProject;
use App\Models\ProjectCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(Request $request): View
    {
        $categories = ProjectCategory::query()
            ->orderBy('sort_order')
            ->get();

        $activeCategory = $request->string('category')->toString() ?: 'all';

        if ($activeCategory !== 'all' && ! $categories->contains('slug', $activeCategory)) {
            $activeCategory = 'all';
        }

        $projects = PortfolioProject::query()
            ->with(['category', 'client'])
            ->published()
            ->ordered()
            ->get();

        return view('portfolio.index', compact('categories', 'projects', 'activeCategory'));
    }

    public function show(PortfolioProject $project): View
    {
        abort_unless($project->is_published, 404);

        $project->load(['category', 'client']);

        $relatedProjects = PortfolioProject::query()
            ->with(['category', 'client'])
            ->published()
            ->where('id', '!=', $project->id)
            ->where(function ($query) use ($project): void {
                $query->where('category_id', $project->category_id)
                    ->orWhere('is_featured', true);
            })
            ->ordered()
            ->take(3)
            ->get();

        return view('portfolio.show', compact('project', 'relatedProjects'));
    }
}

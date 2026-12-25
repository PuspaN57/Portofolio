<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(Request $request): View
    {
        $query = Project::query()
            ->where('status', 'published')
            ->with(['category', 'images']);

        // Filter kategori
        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
        }

        // Search
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Sort: featured dulu, lalu display_order
        $projects = $query
            ->orderByDesc('is_featured')
            ->orderBy('display_order')
            ->orderByDesc('project_date')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::query()
            ->where('type', 'portfolio')
            ->where('is_active', true)
            ->orderBy('display_order')
            ->get();

        return view('pages.portfolio.index', compact('projects', 'categories'));
    }

    public function show(string $slug): View
    {
        $project = Project::query()
            ->where('slug', $slug)
            ->where('status', 'published')
            ->with(['category', 'images', 'skills', 'models'])
            ->firstOrFail();

        $related = Project::query()
            ->where('status', 'published')
            ->where('id', '!=', $project->id)
            ->where('category_id', $project->category_id)
            ->orderByDesc('is_featured')
            ->limit(3)
            ->get();

        return view('pages.portfolio.show', compact('project', 'related'));
    }
}
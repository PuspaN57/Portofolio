<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Article;
use App\Models\Skill;
use App\Models\Timeline;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredProjects = Project::query()
            ->where('status', 'published')
            ->where('is_featured', true)
            ->with(['category','images'])
            ->orderBy('display_order')
            ->limit(6)
            ->get();

        $latestArticles = Article::query()
            ->where('status', 'published')
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $skills = Skill::query()
            ->where('is_featured', true)
            ->orderBy('category')
            ->orderBy('display_order')
            ->get()
            ->groupBy('category');
            
        $skills = \Illuminate\Support\Facades\Cache::remember('home_skills', 600, function () {
            return Skill::where('is_featured', true)
                ->orderBy('category')->orderBy('display_order')
                ->get()->groupBy('category');
        });

        $timeline = Timeline::query()
            ->where('status', 'published')
            ->orderBy('display_order')
            ->limit(4)
            ->get();

        return view('pages.home', compact('featuredProjects','latestArticles','skills','timeline'));
    }
}
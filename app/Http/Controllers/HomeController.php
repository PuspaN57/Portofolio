<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Timeline;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('pages.home', [
            'latestArticles' => Article::where('status', 'published')->orderByDesc('published_at')->limit(3)->get(),
            'timeline' => Timeline::where('status', 'published')->orderBy('display_order')->limit(4)->get(),
            'profile' => Profile::where('status', 'published')->first(),
            'categories' => Category::where('type', 'portfolio')->where('is_active', true)
                ->withCount(['projects' => fn ($query) => $query->where('status', 'published')])
                ->orderBy('display_order')->get(),
            'featuredProjects' => Project::where('status', 'published')->where('is_featured', true)
                ->with('category')->orderBy('display_order')->limit(6)->get(),
            'skills' => Skill::where('is_featured', true)->orderBy('display_order')->get()->groupBy('category'),
            'educations' => Education::where('status', 'published')->orderBy('display_order')->get(),
            'experiences' => Experience::where('status', 'published')->orderByDesc('start_date')->limit(5)->get(),
        ]);
    }
}

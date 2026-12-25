<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Models\ExperienceAlbum;
use App\Models\Education;
use App\Models\Timeline;
use App\Models\Achievement;
use Illuminate\View\View;

class JourneyController extends Controller
{
    public function index(): View
    {
        $timeline = Timeline::where('status', 'published')
            ->orderBy('display_order')
            ->orderBy('event_date')
            ->get();

        $experiences = Experience::where('status', 'published')
            ->orderByDesc('start_date')
            ->get();

        $educations = Education::where('status', 'published')
            ->orderBy('display_order')
            ->get();

        $albums = ExperienceAlbum::where('status', 'published')
            ->orderBy('display_order')
            ->with('photos')
            ->get();

        $achievements = Achievement::where('status', 'published')
            ->orderByDesc('achieved_at')
            ->get();

        return view('pages.journey.index', compact(
            'timeline', 'experiences', 'educations', 'albums', 'achievements'
        ));
    }

    public function album(string $slug): View
    {
        $album = ExperienceAlbum::where('slug', $slug)
            ->where('status', 'published')
            ->with('photos')
            ->firstOrFail();

        return view('pages.journey.album', compact('album'));
    }
}
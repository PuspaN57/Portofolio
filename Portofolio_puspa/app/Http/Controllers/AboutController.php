<?php

namespace App\Http\Controllers;

use App\Models\Education;
use App\Models\Experience;
use App\Models\Timeline;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(): View
    {
        $educations = Education::where('status','published')->orderBy('display_order')->get();
        $experiences = Experience::where('status','published')->orderByDesc('start_date')->get();
        $timeline = Timeline::where('status','published')->orderBy('display_order')->get();

        return view('pages.about', compact('educations','experiences','timeline'));
    }
}
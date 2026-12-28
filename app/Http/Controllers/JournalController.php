<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\View\View;

class JournalController extends Controller
{
    public function index(): View
    {
        $articles = Article::where('status', 'published')->orderByDesc('published_at')->paginate(9);

        return view('pages.journal.index', compact('articles'));
    }

    public function show(string $slug): View
    {
        $article = Article::where('slug', $slug)->where('status', 'published')->firstOrFail();
        $article->increment('views');

        $related = Article::where('status', 'published')->whereKeyNot($article->id)
            ->orderByDesc('published_at')->limit(3)->get();

        return view('pages.journey.show', compact('article', 'related'));
    }
}

@extends('layouts.app')

@section('title', 'Journal — PUSPA')

@section('content')
<section class="container-editorial py-16">
    <h1 class="section-title mb-10">Journal</h1>
    <div class="grid md:grid-cols-3 gap-6">
        @forelse($articles as $article)
            <a href="{{ route('journal.show', $article->slug) }}" class="glass-card p-6 block">
                <h2 class="font-display font-bold text-lg text-cream">{{ $article->title }}</h2>
                <p class="text-lavender text-sm mt-2 line-clamp-3">{{ $article->excerpt }}</p>
                <p class="font-mono text-xs text-lilac mt-3">{{ $article->published_at?->format('d M Y') }}</p>
            </a>
        @empty
            <p class="text-lilac">Belum ada tulisan.</p>
        @endforelse
    </div>
    <div class="mt-10">{{ $articles->links() }}</div>
</section>
@endsection

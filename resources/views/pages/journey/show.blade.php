@extends('layouts.app')

@section('title', $article->title . ' — PUSPA')
@section('meta_description', $article->excerpt ?? 'Journal entry by Puspa Ningrum Rahayu.')

@section('content')

<section class="relative container-editorial pt-12 pb-8 overflow-hidden">
    <span class="absolute top-10 right-10 text-butter text-3xl animate-twinkle">✦</span>

    <a href="{{ route('journal') }}" class="inline-flex items-center gap-2 text-sm text-lavender hover:text-butter transition mb-6 font-mono">← Back to Journal</a>

    <div class="flex flex-wrap gap-2 mb-4">
        @if($article->published_at)
            <span class="sticker bg-butter text-space">{{ $article->published_at->format('M d, Y') }}</span>
        @endif
        @if($article->views)
            <span class="sticker bg-lavender text-space">{{ $article->views }} views</span>
        @endif
    </div>

    <h1 class="font-display font-bold text-4xl md:text-6xl tracking-tight text-cream">{{ $article->title }}</h1>
    @if($article->excerpt)
        <p class="mt-4 text-xl text-lavender font-medium">{{ $article->excerpt }}</p>
    @endif
</section>

@if($article->cover_image)
<section class="container-editorial pb-12">
    <div class="glass-card overflow-hidden">
        <img src="{{ \Illuminate\Support\Facades\Storage::url($article->cover_image) }}" alt="{{ $article->title }}"
             class="w-full h-auto max-h-[600px] object-cover">
    </div>
</section>
@endif

<section class="container-editorial pb-16">
    <div class="glass-card p-8 md:p-12">
        <div class="text-lavender leading-relaxed whitespace-pre-line text-lg">{{ $article->content }}</div>
    </div>
</section>

@if($related->isNotEmpty())
<section class="container-editorial pb-24 border-t-2 border-dashed border-lavender/30 pt-16">
    <p class="eyebrow mb-3">🛸 More Notes</p>
    <h2 class="section-title mb-8">Related <span class="text-pink">Reading.</span></h2>
    <div class="grid md:grid-cols-3 gap-6">
        @foreach($related as $rel)
            <a href="{{ route('journal.show', $rel->slug) }}" class="group glass-card p-6 hover:rotate-1 transition-transform block">
                <h3 class="font-display font-bold text-lg text-cream group-hover:text-butter transition-colors">{{ $rel->title }}</h3>
                <p class="text-lavender text-sm mt-2 line-clamp-3">{{ $rel->excerpt }}</p>
                @if($rel->published_at)
                    <p class="font-mono text-xs text-lilac mt-3">{{ $rel->published_at->format('M d, Y') }}</p>
                @endif
            </a>
        @endforeach
    </div>
</section>
@endif

@endsection
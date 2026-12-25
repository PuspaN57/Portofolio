@extends('layouts.app')

@section('title', 'Portfolio — PUSPA')
@section('meta_description', 'Selected works and creative projects by Puspa Ningrum Rahayu.')

@section('content')

<section class="relative container-editorial pt-16 pb-12 overflow-hidden">
    <span class="absolute top-10 right-10 text-butter text-3xl animate-twinkle">✦</span>
    <span class="absolute top-32 left-6 text-pink text-2xl animate-twinkle" style="animation-delay:1s">★</span>

    <p class="eyebrow mb-4">🚀 Selected Works</p>
    <h1 class="font-display font-bold text-4xl md:text-6xl tracking-tight">
        My <span class="text-pink">Portfolio.</span>
    </h1>
    <p class="mt-4 text-lavender max-w-xl font-medium">
        A collection of 3D artworks, design projects, and software experiments.
    </p>
</section>

{{-- FILTER BAR --}}
<section class="container-editorial pb-8">
    <form method="GET" action="{{ route('portfolio') }}" class="flex flex-wrap gap-3 items-center">
        {{-- Search --}}
        <div class="relative flex-1 min-w-[200px] max-w-md">
            <input type="text" name="q" value="{{ request('q') }}"
                   placeholder="Search projects..."
                   class="w-full px-4 py-2.5 rounded-full bg-nebula border-2 border-dashed border-lavender/50 text-cream placeholder-lilac focus:outline-none focus:border-pink font-medium text-sm">
        </div>

        {{-- Category filter --}}
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('portfolio', array_filter(['q' => request('q')])) }}"
               class="sticker text-xs {{ !request('category') ? 'bg-pink text-space' : 'bg-nebula text-lavender border border-dashed border-lavender/50' }}">
                ✨ All
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('portfolio', array_filter(['category' => $cat->slug, 'q' => request('q')])) }}"
                   class="sticker text-xs {{ request('category') === $cat->slug ? 'bg-butter text-space' : 'bg-nebula text-lavender border border-dashed border-lavender/50' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>

        <button type="submit" class="btn-primary text-sm">Search 🔍</button>
    </form>
</section>

{{-- PROJECT GRID --}}
<section class="container-editorial pb-24">
    @if($projects->isEmpty())
        <div class="glass-card p-12 text-center">
            <div class="text-5xl mb-3">🛸</div>
            <p class="font-mono text-sm text-lilac">No projects found. Try another filter or search.</p>
        </div>
    @else
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($projects as $project)
                <a href="{{ route('portfolio.show', $project->slug) }}"
                   class="group glass-card overflow-hidden hover:-rotate-1 hover:scale-[1.02] transition-transform block">
                    <div class="aspect-[4/3] bg-space overflow-hidden relative">
                        @if($project->cover_image)
                            <img src="{{ $project->cover_url }}" alt="{{ $project->cover_alt ?? $project->title }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                                 loading="lazy">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-lilac font-mono text-xs">NO IMAGE 🪐</div>
                        @endif
                        @if($project->is_featured)
                            <span class="absolute top-3 right-3 sticker bg-butter text-space text-xs">⭐ Featured</span>
                        @endif
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="sticker bg-lavender text-space text-xs">{{ $project->category?->name ?? 'Uncategorized' }}</span>
                            <span class="font-mono text-xs text-lilac">{{ $project->project_date?->format('Y') }}</span>
                        </div>
                        <h3 class="font-display font-bold text-xl text-cream group-hover:text-butter transition-colors">{{ $project->title }}</h3>
                        @if($project->short_description)
                            <p class="text-lavender text-sm mt-2 line-clamp-2">{{ $project->short_description }}</p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-12">
            {{ $projects->links() }}
        </div>
    @endif
</section>

@endsection
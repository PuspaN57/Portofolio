@extends('layouts.app')
@section('title', 'PUSPA — Every Experience Has a Story.')
@section('content')


{{-- HERO COSMIC --}}
<section class="relative container-editorial pt-20 pb-16 md:pt-28 md:pb-24 overflow-hidden">
    {{-- Dekorasi luar angkasa --}}
    <span class="absolute top-10 left-4 text-butter text-3xl animate-twinkle">✦</span>
    <span class="absolute top-28 right-10 text-pink text-4xl animate-twinkle" style="animation-delay:1s">★</span>
    <span class="absolute bottom-10 left-1/3 text-mint text-2xl animate-float">🪐</span>
    <span class="absolute top-40 left-1/2 text-lavender text-xl animate-twinkle" style="animation-delay:2s">✧</span>

    <div class="grid md:grid-cols-12 gap-8 items-center relative z-10">
        <div class="md:col-span-8">
            <p class="eyebrow mb-6 animate-fade-in">🛸 Portfolio / Digital Archive / 2025</p>

            <h1 class="font-display font-bold text-5xl md:text-7xl lg:text-8xl leading-[0.95] tracking-tight">
                <span class="inline-block hover:rotate-3 transition-transform">CREATIVITY</span><br>
                HAS NO<br>
                <span class="text-butter inline-block hover:-rotate-3 transition-transform">SINGLE</span><br>
                <span class="text-pink">DIMENSION.</span>
            </h1>

            <p class="mt-8 text-lg md:text-xl text-lavender max-w-xl font-medium">
                I create. I explore. I build. — 3D Artist, Visual Creator & Software Development Enthusiast.
            </p>

            <div class="mt-10 flex flex-wrap gap-3">
                <a href="{{ route('portfolio') }}" class="btn-primary">Explore My Works 🚀</a>
                <a href="{{ route('journey') }}" class="btn-outline">Discover My Journey 🌙</a>
                <a href="{{ route('contact') }}" class="btn-outline">Contact Me 💫</a>
            </div>
        </div>

        <div class="md:col-span-4">
            <div class="glass-card p-6 aspect-[4/5] flex flex-col justify-between rotate-2 hover:rotate-0 transition-transform">
                <div class="flex justify-between text-xs font-mono text-lilac">
                    <span class="sticker bg-butter text-space">01 / FEATURED</span>
                    <span>2025</span>
                </div>
                <div class="text-center">
                    <div class="text-6xl mb-3 animate-float">👩‍🚀</div>
                    <p class="font-display font-bold text-2xl leading-tight text-cream">Puspa Ningrum<br>Rahayu</p>
                    <p class="text-xs font-mono text-pink mt-2">3D Artist · Visual Creator · Dev Enthusiast</p>
                </div>
                <div class="flex justify-between text-xs font-mono text-lilac">
                    <span>POLITEKNIK NEGERI INDRAMAYU</span>
                    <span>D4 RPL</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- MARQUEE / STAT STRIP --}}
<section class="border-y-2 border-dashed border-lavender/40 py-5 overflow-hidden bg-nebula/60">
    <div class="flex gap-10 whitespace-nowrap animate-marquee">
        <span class="font-display text-sm text-butter font-semibold uppercase">🪐 3D Modeling</span>
        <span class="text-pink">✦</span>
        <span class="font-display text-sm text-mint font-semibold uppercase">🚀 Character Design</span>
        <span class="text-pink">✦</span>
        <span class="font-display text-sm text-butter font-semibold uppercase">👾 Mascot Design</span>
        <span class="text-pink">✦</span>
        <span class="font-display text-sm text-lavender font-semibold uppercase">✨ Animation</span>
        <span class="text-pink">✦</span>
        <span class="font-display text-sm text-mint font-semibold uppercase">💻 Software Dev</span>
        <span class="text-pink">✦</span>
    </div>
</section>

{{-- FEATURED PROJECTS --}}
<section id="portfolio" class="container-editorial py-24">
    <div class="flex items-end justify-between mb-12 flex-wrap gap-4">
        <div>
            <p class="eyebrow mb-3">🌌 Selected Works</p>
            <h2 class="section-title">Featured <span class="text-pink">Projects.</span></h2>
        </div>
        <a href="{{ route('portfolio') }}" class="btn-outline text-sm">View All →</a>
    </div>

    @if($featuredProjects->isEmpty())
        <div class="glass-card p-12 text-center">
            <div class="text-5xl mb-3">🛸</div>
            <p class="font-mono text-sm text-lilac">No featured projects yet. Add them from the admin dashboard.</p>
        </div>
    @else
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredProjects as $project)
                <a href="{{ route('portfolio.show', $project->slug) }}" class="group glass-card overflow-hidden hover:-rotate-1 hover:scale-[1.02] transition-transform block">
                    <div class="aspect-[4/3] bg-space overflow-hidden">
                        @if($project->cover_image)
                            <img src="{{ $project->cover_url }}" alt="{{ $project->cover_alt ?? $project->title }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                                loading="lazy">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-lilac font-mono text-xs">NO IMAGE 🪐</div>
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
    @endif
</section>

{{-- SKILLS --}}
<section class="container-editorial py-24 border-t-2 border-dashed border-lavender/30">
    <p class="eyebrow mb-3">✨ Capabilities</p>
    <h2 class="section-title mb-12">Skill <span class="text-mint">Overview.</span></h2>

    <div class="grid md:grid-cols-3 gap-8">
        @forelse($skills as $category => $items)
            <div class="glass-card p-8 {{ $loop->even ? 'rotate-1' : '-rotate-1' }} hover:rotate-0 transition-transform">
                <h3 class="font-display font-bold text-lg uppercase tracking-wide mb-6 text-butter flex items-center gap-2">
                    <span>{{ $loop->first ? '🪐' : ($loop->even ? '🚀' : '👾') }}</span>
                    {{ str_replace('_',' ', $category) }}
                </h3>
                <ul class="space-y-3">
                    @foreach($items as $skill)
                        <li class="flex items-center justify-between text-sm">
                            <span class="font-medium">{{ $skill->name }}</span>
                            <span class="font-mono text-xs text-pink">{{ $skill->proficiency ? $skill->proficiency.'%' : '—' }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @empty
            <div class="glass-card p-8 md:col-span-3 text-center">
                <p class="font-mono text-sm text-lilac">No featured skills yet.</p>
            </div>
        @endforelse
    </div>
</section>

{{-- LATEST JOURNAL --}}
<section class="container-editorial py-24 border-t-2 border-dashed border-lavender/30">
    <p class="eyebrow mb-3">📓 Journal</p>
    <h2 class="section-title mb-12">Latest <span class="text-lavender">Notes.</span></h2>

    @if($latestArticles->isEmpty())
        <div class="glass-card p-12 text-center">
            <div class="text-5xl mb-3">🌙</div>
            <p class="font-mono text-sm text-lilac">No articles published yet.</p>
        </div>
    @else
        <div class="grid md:grid-cols-3 gap-6">
            @foreach($latestArticles as $article)
                <a href="{{ route('journal.show', $article->slug) }}" class="group glass-card p-6 hover:rotate-1 transition-transform block">
                    <p class="sticker bg-pink text-space text-xs mb-3">📓 Journal</p>
                    <h3 class="font-display font-bold text-lg text-cream group-hover:text-butter transition-colors">{{ $article->title }}</h3>
                    @if($article->excerpt)
                        <p class="text-lavender text-sm mt-3 line-clamp-3">{{ $article->excerpt }}</p>
                    @endif
                    <p class="font-mono text-xs text-lilac mt-4">{{ $article->published_at?->format('M d, Y') }}</p>
                </a>
            @endforeach
        </div>
    @endif
</section>

{{-- JOURNEY PREVIEW --}}
<section id="journey" class="container-editorial py-24 border-t-2 border-dashed border-lavender/30">
    <p class="eyebrow mb-3">🌙 My Journey</p>
    <h2 class="section-title mb-12">Every Experience <br>Has a <span class="text-butter">Story.</span></h2>

    @if($timeline->isEmpty())
        <div class="glass-card p-12 text-center">
            <div class="text-5xl mb-3">🪐</div>
            <p class="font-mono text-sm text-lilac">Timeline entries coming soon.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach($timeline as $item)
                <div class="glass-card p-6 flex items-start gap-6 hover:translate-x-2 transition-transform">
                    <span class="sticker bg-butter text-space shrink-0">{{ $item->year_label ?? $item->event_date?->format('Y') }}</span>
                    <div>
                        <h3 class="font-display font-bold text-lg text-cream">{{ $item->title }}</h3>
                        @if($item->subtitle) <p class="text-lavender text-sm">{{ $item->subtitle }}</p> @endif
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-8 text-center">
            <a href="{{ route('journey') }}" class="btn-outline">See Full Journey →</a>
        </div>
    @endif
</section>

{{-- CTA --}}
<section id="contact" class="relative container-editorial py-32 text-center border-t-2 border-dashed border-lavender/30 overflow-hidden">
    <span class="absolute top-10 left-10 text-4xl animate-float">🚀</span>
    <span class="absolute bottom-10 right-10 text-3xl animate-twinkle">✨</span>
    <span class="absolute top-20 right-1/4 text-pink text-2xl animate-twinkle">★</span>

    <p class="eyebrow mb-4">💫 Let's Build Something</p>
    <h2 class="font-display font-bold text-5xl md:text-7xl tracking-tight leading-none">
        Ready to create<br><span class="text-pink">something real?</span>
    </h2>
    <div class="mt-10 flex justify-center gap-3 flex-wrap">
        <a href="{{ route('contact') }}" class="btn-primary">Contact Me 💌</a>
        <a href="{{ route('portfolio') }}" class="btn-outline">View Portfolio 🪐</a>
    </div>
</section>

@endsection
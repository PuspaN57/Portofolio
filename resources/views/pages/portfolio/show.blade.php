    @extends('layouts.app')

    @section('title', $project->title . ' — PUSPA')
    @section('meta_description', $project->short_description ?? 'Project detail by Puspa Ningrum Rahayu.')

    @section('content')

    <section class="relative container-editorial pt-12 pb-8 overflow-hidden">

        {{-- Back link --}}
        <a href="{{ route('portfolio') }}" class="inline-flex items-center gap-2 text-sm text-lavender hover:text-butter transition mb-6 font-mono">
            ← Back to Portfolio
        </a>

        {{-- Meta badges --}}
        <div class="flex flex-wrap gap-2 mb-4">
            <span class="sticker bg-lavender text-space">{{ $project->category?->name ?? 'Uncategorized' }}</span>
            @if($project->project_date)
                <span class="sticker bg-butter text-space">{{ $project->project_date->format('M Y') }}</span>
            @endif
            @if($project->is_featured)
                <span class="sticker bg-pink text-space">⭐ Featured</span>
            @endif
        </div>

        <h1 class="font-display font-bold text-4xl md:text-6xl tracking-tight text-cream">{{ $project->title }}</h1>
        @if($project->subtitle)
            <p class="mt-4 text-xl text-lavender font-medium">{{ $project->subtitle }}</p>
        @endif
    </section>

    {{-- COVER --}}
    @if($project->cover_image)
    <section class="container-editorial pb-12">
        <div class="glass-card overflow-hidden">
            <img src="{{ $project->cover_url }}" alt="{{ $project->cover_alt ?? $project->title }}"
                class="w-full h-auto max-h-[600px] object-cover">
        </div>
    </section>
    @endif

    {{-- VIDEO, LINK, MODEL 3D --}}
    @if($project->video_url || $project->demo_url || $project->repo_url)
    <section class="container-editorial pb-12">
        @if($project->video_embed_url)
            <iframe src="{{ $project->video_embed_url }}" title="{{ $project->title }}" class="w-full aspect-video rounded-2xl mb-6" allow="fullscreen; picture-in-picture" allowfullscreen loading="lazy"></iframe>
        @endif
        <div class="flex flex-wrap gap-3">
            @if($project->video_url && ! $project->video_embed_url)
                <a href="{{ $project->video_url }}" target="_blank" rel="noopener" class="btn-outline">Tonton video</a>
            @endif
            @if($project->demo_url)
                <a href="{{ $project->demo_url }}" target="_blank" rel="noopener" class="btn-primary">Lihat demo</a>
            @endif
            @if($project->repo_url)
                <a href="{{ $project->repo_url }}" target="_blank" rel="noopener" class="btn-outline">Kode di GitHub</a>
            @endif
        </div>
    </section>
    @endif

    @foreach($project->models->where('status', 'published') as $model)
    <section class="container-editorial pb-12">
        <x-three-viewer
            :model-url="route('models.stream', $model->slug)"
            :thumbnail-url="$model->thumbnail_url"
            :title="$model->title"
            :environment="$model->environment_settings['lighting'] ?? 'studio'" />
    </section>
    @endforeach

    {{-- MAIN CONTENT --}}
    <section class="container-editorial pb-16">
        <div class="grid md:grid-cols-3 gap-8">
            {{-- Left: description --}}
            <div class="md:col-span-2 space-y-8">
                @if($project->description)
                    <div class="glass-card p-8">
                        <p class="eyebrow mb-3">About</p>
                        <div class="text-lavender leading-relaxed whitespace-pre-line">{{ $project->description }}</div>
                    </div>
                @endif

                @if($project->background)
                    <div class="glass-card p-8">
                        <p class="eyebrow mb-3">Background</p>
                        <div class="text-lavender leading-relaxed whitespace-pre-line">{{ $project->background }}</div>
                    </div>
                @endif

                @if($project->objective)
                    <div class="glass-card p-8">
                        <p class="eyebrow mb-3">Objective</p>
                        <div class="text-lavender leading-relaxed whitespace-pre-line">{{ $project->objective }}</div>
                    </div>
                @endif

                @if($project->creative_process)
                    <div class="glass-card p-8">
                        <p class="eyebrow mb-3">Creative Process</p>
                        <div class="text-lavender leading-relaxed whitespace-pre-line">{{ $project->creative_process }}</div>
                    </div>
                @endif

                @if($project->challenges)
                    <div class="glass-card p-8">
                        <p class="eyebrow mb-3">Challenges</p>
                        <div class="text-lavender leading-relaxed whitespace-pre-line">{{ $project->challenges }}</div>
                    </div>
                @endif

                @if($project->final_result)
                    <div class="glass-card p-8">
                        <p class="eyebrow mb-3">Final Result</p>
                        <div class="text-lavender leading-relaxed whitespace-pre-line">{{ $project->final_result }}</div>
                    </div>
                @endif
            </div>

            {{-- Right: metadata --}}
            <div class="space-y-6">
                <div class="glass-card p-6">
                    <p class="eyebrow mb-4">Info</p>
                    <ul class="space-y-3 text-sm">
                        @if($project->role)
                            <li><span class="text-lilac font-mono">Role:</span><br><span class="text-cream font-medium">{{ $project->role }}</span></li>
                        @endif
                        @if($project->client)
                            <li><span class="text-lilac font-mono">Client:</span><br><span class="text-cream font-medium">{{ $project->client }}</span></li>
                        @endif
                        @if($project->tools_technology)
                            <li><span class="text-lilac font-mono">Tools:</span><br><span class="text-cream font-medium">{{ $project->tools_technology }}</span></li>
                        @endif
                    </ul>
                </div>

                @if($project->skills->isNotEmpty())
                    <div class="glass-card p-6">
                        <p class="eyebrow mb-4">Skills</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($project->skills as $skill)
                                <span class="sticker bg-mint text-space text-xs">{{ $skill->name }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- GALLERY --}}
    @if($project->images->isNotEmpty())
    <section class="container-editorial pb-16">
        <p class="eyebrow mb-3">Gallery</p>
        <h2 class="section-title mb-8">Project <span class="text-pink">Gallery.</span></h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($project->images as $image)
                <a href="{{ $image->url }}" data-lightbox="gallery"
                class="glass-card overflow-hidden hover:scale-[1.03] transition-transform block">
                    <img src="{{ $image->url }}" alt="{{ $image->alt_text ?? $project->title }}"
                        class="w-full h-64 object-cover" loading="lazy">
                </a>
            @endforeach
        </div>
    </section>
    @endif

    {{-- RELATED --}}
    @if($related->isNotEmpty())
    <section class="container-editorial pb-24 border-t-2 border-dashed border-lavender/30 pt-16">
        <p class="eyebrow mb-3">More Works</p>
        <h2 class="section-title mb-8">Related <span class="text-butter">Projects.</span></h2>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach($related as $rel)
                <a href="{{ route('portfolio.show', $rel->slug) }}"
                class="group glass-card overflow-hidden hover:-rotate-1 transition-transform block">
                    <div class="aspect-[4/3] bg-space overflow-hidden">
                        @if($rel->cover_image)
                            <img src="{{ $rel->cover_url }}" alt="{{ $rel->title }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" loading="lazy">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-lilac font-mono text-xs">NO IMAGE</div>
                        @endif
                    </div>
                    <div class="p-5">
                        <h3 class="font-display font-bold text-lg text-cream group-hover:text-butter transition-colors">{{ $rel->title }}</h3>
                        <p class="text-lilac text-xs mt-2">{{ $rel->category?->name }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
    @endif

    @endsection
@extends('layouts.app')

@section('title', 'My Journey — PUSPA')
@section('meta_description', 'Life journey, education, experiences, and achievements of Puspa Ningrum Rahayu.')

@section('content')

<section class="relative container-editorial pt-16 pb-12 overflow-hidden">
    <span class="absolute top-10 right-10 text-butter text-3xl animate-twinkle">✦</span>
    <span class="absolute top-32 left-6 text-pink text-2xl animate-float">🪐</span>

    <p class="eyebrow mb-4">🌙 My Journey</p>
    <h1 class="font-display font-bold text-4xl md:text-6xl tracking-tight">
        Every Experience <br>Has a <span class="text-pink">Story.</span>
    </h1>
    <p class="mt-4 text-lavender max-w-xl font-medium">
        From animation to software development — a timeline of growth, exploration, and milestones.
    </p>
</section>

{{-- TIMELINE --}}
<section class="container-editorial pb-16 border-t-2 border-dashed border-lavender/30 pt-12">
    <p class="eyebrow mb-3">🛸 Timeline</p>
    <h2 class="section-title mb-8">The <span class="text-butter">Journey.</span></h2>

    @if($timeline->isEmpty())
        <div class="glass-card p-12 text-center">
            <p class="font-mono text-sm text-lilac">Timeline entries coming soon.</p>
        </div>
    @else
        <div class="relative">
            <div class="absolute left-4 md:left-1/2 top-0 bottom-0 w-0.5 bg-lavender/30 -translate-x-1/2"></div>
            <div class="space-y-8">
                @foreach($timeline as $item)
                    <div class="relative grid md:grid-cols-2 gap-8 items-center">
                        <div class="{{ $loop->even ? 'md:text-right md:pr-12' : 'md:col-start-2 md:pl-12' }}">
                            <div class="glass-card p-6 inline-block text-left {{ $loop->even ? 'md:text-right' : '' }}">
                                <span class="sticker bg-butter text-space text-xs">{{ $item->year_label ?? $item->event_date?->format('Y') }}</span>
                                <h3 class="font-display font-bold text-lg text-cream mt-3">{{ $item->title }}</h3>
                                @if($item->subtitle) <p class="text-lavender text-sm mt-1">{{ $item->subtitle }}</p> @endif
                                @if($item->description) <p class="text-lilac text-sm mt-2">{{ $item->description }}</p> @endif
                            </div>
                        </div>
                        <div class="absolute left-4 md:left-1/2 top-1/2 w-4 h-4 rounded-full bg-pink border-2 border-space -translate-x-1/2 -translate-y-1/2 shadow-lg"></div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</section>

{{-- EXPERIENCES --}}
<section class="container-editorial pb-16 border-t-2 border-dashed border-lavender/30 pt-12">
    <p class="eyebrow mb-3">🚀 Experience</p>
    <h2 class="section-title mb-8">Professional <span class="text-mint">Path.</span></h2>

    @if($experiences->isEmpty())
        <div class="glass-card p-12 text-center"><p class="font-mono text-sm text-lilac">No experiences yet.</p></div>
    @else
        <div class="grid md:grid-cols-2 gap-6">
            @foreach($experiences as $exp)
                <div class="glass-card p-6 hover:-rotate-1 transition-transform">
                    <div class="flex items-center justify-between mb-3">
                        <span class="sticker bg-lavender text-space text-xs">{{ str_replace('_',' ', $exp->category) }}</span>
                        <span class="font-mono text-xs text-lilac">
                            {{ $exp->start_date?->format('M Y') }} — {{ $exp->is_current ? 'Now' : $exp->end_date?->format('M Y') }}
                        </span>
                    </div>
                    <h3 class="font-display font-bold text-xl text-cream">{{ $exp->position }}</h3>
                    <p class="text-pink font-medium">{{ $exp->organization }}</p>
                    @if($exp->description)
                        <p class="text-lavender text-sm mt-3">{{ $exp->description }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</section>

{{-- EDUCATION --}}
<section class="container-editorial pb-16 border-t-2 border-dashed border-lavender/30 pt-12">
    <p class="eyebrow mb-3">🎓 Education</p>
    <h2 class="section-title mb-8">Academic <span class="text-lavender">Journey.</span></h2>

    @if($educations->isEmpty())
        <div class="glass-card p-12 text-center"><p class="font-mono text-sm text-lilac">No education entries yet.</p></div>
    @else
        <div class="space-y-4">
            @foreach($educations as $edu)
                <div class="glass-card p-6 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <p class="font-mono text-xs text-butter">{{ $edu->start_date?->format('Y') }} — {{ $edu->is_current ? 'Now' : $edu->end_date?->format('Y') }}</p>
                        <h3 class="font-display font-bold text-xl text-cream">{{ $edu->institution }}</h3>
                        <p class="text-lavender text-sm">{{ $edu->major }}</p>
                    </div>
                    @if($edu->degree)
                        <span class="sticker bg-mint text-space">{{ $edu->degree }}</span>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</section>

{{-- ACHIEVEMENTS --}}
<section class="container-editorial pb-16 border-t-2 border-dashed border-lavender/30 pt-12">
    <p class="eyebrow mb-3">🏆 Achievements</p>
    <h2 class="section-title mb-8">Milestones <span class="text-pink">& Awards.</span></h2>

    @if($achievements->isEmpty())
        <div class="glass-card p-12 text-center"><p class="font-mono text-sm text-lilac">No achievements yet.</p></div>
    @else
        <div class="grid md:grid-cols-3 gap-6">
            @foreach($achievements as $ach)
                <div class="glass-card p-6 hover:rotate-1 transition-transform">
                    <span class="sticker bg-butter text-space text-xs">{{ str_replace('_',' ', $ach->category) }}</span>
                    <h3 class="font-display font-bold text-lg text-cream mt-3">{{ $ach->title }}</h3>
                    <p class="text-lavender text-sm">{{ $ach->issuer }} · {{ $ach->achieved_at?->format('Y') }}</p>
                </div>
            @endforeach
        </div>
    @endif
</section>

{{-- ALBUMS --}}
<section class="container-editorial pb-24 border-t-2 border-dashed border-lavender/30 pt-12">
    <p class="eyebrow mb-3">📸 Memory Gallery</p>
    <h2 class="section-title mb-8">Documentation <span class="text-butter">Albums.</span></h2>

    @if($albums->isEmpty())
        <div class="glass-card p-12 text-center"><p class="font-mono text-sm text-lilac">No albums yet.</p></div>
    @else
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($albums as $album)
                <a href="{{ route('journey.album', $album->slug) }}" class="group glass-card overflow-hidden hover:-rotate-1 transition-transform block">
                    <div class="aspect-[4/3] bg-space overflow-hidden">
                        @if($album->cover_photo_path)
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($album->cover_photo_path) }}" alt="{{ $album->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-lilac font-mono text-xs">NO PHOTO 🪐</div>
                        @endif
                    </div>
                    <div class="p-6">
                        <span class="sticker bg-lavender text-space text-xs">{{ str_replace('_',' ', $album->category) }}</span>
                        <h3 class="font-display font-bold text-lg text-cream mt-3 group-hover:text-butter transition-colors">{{ $album->title }}</h3>
                        <p class="font-mono text-xs text-lilac mt-2">{{ $album->event_date?->format('M d, Y') }} · {{ $album->photos->count() }} photos</p>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</section>

@endsection
@extends('layouts.app')

@section('title', '3D Gallery — PUSPA')

@section('content')
<section class="relative container-editorial py-16 overflow-hidden">
    {{-- Dekorasi bintang --}}
    <span class="absolute top-10 right-10 text-butter text-3xl animate-twinkle">✦</span>
    <span class="absolute top-40 left-6 text-pink text-2xl animate-twinkle" style="animation-delay:1s">★</span>
    <span class="absolute bottom-10 right-1/4 text-mint text-2xl animate-float">🪐</span>

    <p class="eyebrow mb-4">🛸 Interactive 3D Gallery</p>
    <h1 class="font-display font-bold text-4xl md:text-6xl tracking-tight mb-8">
        Explore in <span class="text-pink">3D.</span>
    </h1>

    @if($model)
        <div class="glass-card p-4 md:p-6">
            <x-three-viewer
                :model-url="route('models.stream', $model->slug)"
                :thumbnail-url="$model->thumbnail_url"
                :title="$model->title"
                environment="studio"
                height="h-[600px]" />
        </div>

        <div class="mt-6 flex flex-wrap gap-3">
            <span class="sticker bg-lavender text-space">{{ $model->category?->name ?? 'Uncategorized' }}</span>
            <span class="sticker bg-butter text-space">{{ $model->polygon_count ?? '—' }} poly</span>
            <span class="sticker bg-mint text-space">Private Stream</span>
        </div>
    @else
        <div class="glass-card p-12 text-center">
            <div class="text-5xl mb-3">🛸</div>
            <p class="font-mono text-sm text-lilac">Belum ada model published. Upload dari /admin → Three D Models.</p>
        </div>
    @endif
</section>
@endsection
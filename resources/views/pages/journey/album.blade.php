@extends('layouts.app')

@section('title', $album->title . ' — PUSPA')

@section('content')

<section class="relative container-editorial pt-12 pb-8">
    <a href="{{ route('journey') }}" class="inline-flex items-center gap-2 text-sm text-lavender hover:text-butter transition mb-6 font-mono">← Back to Journey</a>
    <span class="sticker bg-lavender text-space">{{ str_replace('_',' ', $album->category) }}</span>
    <h1 class="font-display font-bold text-4xl md:text-6xl text-cream mt-4">{{ $album->title }}</h1>
    <p class="text-lilac font-mono text-sm mt-2">{{ $album->event_date?->format('M d, Y') }} · {{ $album->location }}</p>
    @if($album->description)
        <p class="text-lavender mt-4 max-w-2xl">{{ $album->description }}</p>
    @endif
</section>

<section class="container-editorial pb-24">
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($album->photos as $photo)
            <a href="{{ $photo->url }}" data-lightbox="album"
               class="glass-card overflow-hidden hover:scale-[1.03] transition-transform block">
                <img src="{{ $photo->url }}" alt="{{ $photo->alt_text ?? $album->title }}" class="w-full h-64 object-cover" loading="lazy">
                @if($photo->caption)
                    <p class="p-3 font-mono text-xs text-lilac">{{ $photo->caption }}</p>
                @endif
            </a>
        @endforeach
    </div>
</section>

@endsection
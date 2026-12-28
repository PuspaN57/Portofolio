@extends('layouts.app')
@section('title', 'Portofolio — Puspa Ningrum Rahayu')

@php
    $name = $profile?->full_name ?? 'Puspa Ningrum Rahayu';
    $nickname = $profile?->display_name ?? 'Puspa';
    $colors = ['bg-peach', 'bg-butter', 'bg-mint', 'bg-pink', 'bg-lavender'];
@endphp

@section('content')

<section class="container-editorial pt-14 pb-16 text-center">
    <p class="eyebrow">{{ $name }}</p>
    <h1 class="hero-word mt-6" aria-label="Portofolio">
        @foreach(str_split('Portofolio') as $letter)<span aria-hidden="true">{{ $letter }}</span>@endforeach
    </h1>
    <p class="mt-8 text-lg md:text-xl font-semibold text-lavender max-w-2xl mx-auto">
        {{ $profile?->tagline ?? '3D artist, animator, ilustrator, dan IT developer.' }}
    </p>
    <div class="mt-8 flex flex-wrap justify-center gap-3">
        <a href="{{ route('portfolio') }}" class="btn-primary">Lihat karya</a>
        <a href="{{ route('contact') }}" class="btn-outline">Hubungi aku</a>
    </div>

    @if($categories->isNotEmpty())
        <nav aria-label="Bidang" class="mt-12 flex flex-wrap justify-center gap-3">
            @foreach($categories as $category)
                <a href="{{ route('portfolio', ['category' => $category->slug]) }}"
                   class="sticker text-base text-white {{ $colors[$loop->index % count($colors)] }} {{ $loop->odd ? '-rotate-2' : 'rotate-2' }} hover:rotate-0 transition-transform">
                    {{ $category->name }}@if($category->projects_count) · {{ $category->projects_count }}@endif
                </a>
            @endforeach
        </nav>
    @endif
</section>

<section class="container-editorial py-16">
    <div class="glass-card p-7 md:p-12 grid md:grid-cols-5 gap-10 items-center">
        <div class="md:col-span-3">
            <p class="eyebrow">Tentang aku</p>
            <h2 class="section-title mt-4">Halo, aku <span class="select-box inline-block px-2 text-butter">{{ $nickname }}</span></h2>
            <p class="mt-5 text-lavender leading-relaxed whitespace-pre-line">{{ $profile?->bio ?? 'Aku 3D artist dan visual creator dengan latar belakang Animasi dan Rekayasa Perangkat Lunak.' }}</p>
            <a href="{{ route('about') }}" class="btn-outline mt-6">Selengkapnya</a>
        </div>
        <div class="md:col-span-2 justify-self-center">
            <figure class="bg-white p-3 pb-4 border-2 border-cream shadow-xl rotate-3 w-64">
                @if($profile?->avatar_path)
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($profile->avatar_path) }}" alt="Foto {{ $name }}" class="w-full aspect-[4/5] object-cover">
                @else
                    <div class="w-full aspect-[4/5] bg-sun flex items-center justify-center font-display font-bold text-8xl">{{ mb_substr($nickname, 0, 1) }}</div>
                @endif
                <figcaption class="mt-3 text-center font-display font-semibold">{{ $profile?->location ?? 'Indramayu, Jawa Barat' }}</figcaption>
            </figure>
        </div>
    </div>
</section>

<section class="container-editorial py-16">
    <div class="flex flex-wrap items-end justify-between gap-4 mb-10">
        <h2 class="section-title">Karya pilihan</h2>
        <a href="{{ route('portfolio') }}" class="btn-outline">Semua karya</a>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-7">
        @forelse($featuredProjects as $project)
            <a href="{{ route('portfolio.show', $project->slug) }}" class="glass-card overflow-hidden group block">
                <div class="aspect-[4/3] bg-space overflow-hidden">
                    @if($project->cover_image)
                        <img src="{{ $project->cover_url }}" alt="{{ $project->cover_alt ?? $project->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                    @endif
                </div>
                <div class="p-5">
                    <p class="text-sm font-bold text-lilac">{{ $project->category?->name }}</p>
                    <h3 class="font-display font-semibold text-xl">{{ $project->title }}</h3>
                </div>
            </a>
        @empty
            <p class="glass-card p-8 sm:col-span-2 lg:col-span-3 text-center text-lilac">Karya akan segera tampil di sini.</p>
        @endforelse
    </div>
</section>

@if($skills->isNotEmpty())
<section class="container-editorial py-16">
    <h2 class="section-title mb-10">Kemampuan</h2>
    <div class="grid md:grid-cols-3 gap-7">
        @foreach($skills as $group => $items)
            <div class="glass-card p-7">
                <h3 class="font-display font-semibold text-xl mb-4">{{ str($group)->replace('_', ' ')->title() }}</h3>
                <ul class="flex flex-wrap gap-2">
                    @foreach($items as $skill)
                        <li class="rounded-full border-2 border-cream px-3 py-1 text-sm font-bold">{{ $skill->name }}</li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>
</section>
@endif

@if($experiences->isNotEmpty() || $educations->isNotEmpty())
<section class="container-editorial py-16 grid md:grid-cols-2 gap-7">
    @foreach(['Pengalaman' => $experiences, 'Pendidikan' => $educations] as $heading => $items)
        @if($items->isNotEmpty())
            <div class="glass-card p-7">
                <p class="eyebrow mb-6">{{ $heading }}</p>
                <ul class="space-y-5">
                    @foreach($items as $item)
                        <li class="grid grid-cols-[6.5rem_1fr] gap-4">
                            <span class="text-sm font-bold text-peach">{{ $item->start_date?->format('Y') }}{{ $item->is_current ? ' – kini' : ($item->end_date ? ' – '.$item->end_date->format('Y') : '') }}</span>
                            <span>
                                <span class="block font-display font-semibold">{{ $item->position ?? $item->institution }}</span>
                                <span class="block text-sm text-lilac">{{ $item->organization ?? $item->major }}</span>
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    @endforeach
</section>
@endif

@if($latestArticles->isNotEmpty())
<section class="container-editorial py-16">
    <h2 class="section-title mb-10">Jurnal terbaru</h2>
    <div class="grid md:grid-cols-3 gap-7">
        @foreach($latestArticles as $article)
            <a href="{{ route('journal.show', $article->slug) }}" class="glass-card p-6 block">
                <h3 class="font-display font-semibold text-lg">{{ $article->title }}</h3>
                <p class="mt-2 text-sm text-lilac line-clamp-3">{{ $article->excerpt }}</p>
            </a>
        @endforeach
    </div>
</section>
@endif

@if($timeline->isNotEmpty())
<section class="container-editorial py-16">
    <div class="flex flex-wrap items-end justify-between gap-4 mb-10">
        <h2 class="section-title">Perjalanan</h2>
        <a href="{{ route('journey') }}" class="btn-outline">Selengkapnya</a>
    </div>
    <div class="space-y-4">
        @foreach($timeline as $item)
            <div class="glass-card p-5 flex gap-5">
                <span class="font-bold text-peach">{{ $item->year_label ?? $item->event_date?->format('Y') }}</span>
                <div>
                    <h3 class="font-display font-semibold">{{ $item->title }}</h3>
                    <p class="text-sm text-lilac">{{ $item->subtitle }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

<section class="container-editorial py-20 text-center">
    <h2 class="section-title">Ada proyek atau lowongan?</h2>
    <a href="{{ route('contact') }}" class="btn-primary mt-8">Kirim pesan</a>
</section>

@endsection

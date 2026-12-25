@extends('layouts.app')

@section('title', 'About — PUSPA')

@section('content')
<section class="container-editorial pt-24 pb-16">
    <p class="eyebrow mb-6">About Me</p>
    <h1 class="font-display font-bold text-5xl md:text-7xl tracking-tight leading-none">
        From Animation<br>to <span class="text-accent">Software.</span>
    </h1>
    <p class="mt-8 text-lg text-muted max-w-2xl">
        Saya merupakan individu kreatif dengan latar belakang pendidikan animasi dan rekayasa perangkat lunak.
        Ketertarikan saya pada 3D modeling, character development, visual design, animasi, dan pengembangan teknologi digital.
    </p>
</section>

<section class="container-editorial py-16 border-t border-warm/10">
    <div class="grid md:grid-cols-2 gap-12">
        <div>
            <p class="eyebrow mb-4">Education</p>
            <h2 class="font-display font-bold text-3xl mb-8">Academic Journey.</h2>
            @forelse($educations as $edu)
                <div class="glass-card p-6 mb-4">
                    <p class="font-mono text-xs text-accent uppercase">{{ $edu->start_date?->format('Y') }} — {{ $edu->is_current ? 'Now' : $edu->end_date?->format('Y') }}</p>
                    <h3 class="font-display font-bold text-xl mt-2">{{ $edu->institution }}</h3>
                    <p class="text-muted text-sm">{{ $edu->major }}</p>
                </div>
            @empty
                <p class="text-muted font-mono text-sm">No education entries yet.</p>
            @endforelse
        </div>

        <div>
            <p class="eyebrow mb-4">Experience</p>
            <h2 class="font-display font-bold text-3xl mb-8">Professional Path.</h2>
            @forelse($experiences as $exp)
                <div class="glass-card p-6 mb-4">
                    <p class="font-mono text-xs text-accent uppercase">{{ $exp->category }}</p>
                    <h3 class="font-display font-bold text-xl mt-2">{{ $exp->position }}</h3>
                    <p class="text-muted text-sm">{{ $exp->organization }} · {{ $exp->start_date?->format('M Y') }} — {{ $exp->is_current ? 'Present' : $exp->end_date?->format('M Y') }}</p>
                    @if($exp->description)
                        <p class="text-muted text-sm mt-3">{{ $exp->description }}</p>
                    @endif
                </div>
            @empty
                <p class="text-muted font-mono text-sm">No experiences yet.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
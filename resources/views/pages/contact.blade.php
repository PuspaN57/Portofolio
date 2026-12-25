@extends('layouts.app')

@section('title', 'Contact — PUSPA')

@section('content')

<section class="relative container-editorial pt-16 pb-12 overflow-hidden">
    <span class="absolute top-10 right-10 text-butter text-3xl animate-twinkle">✦</span>
    <span class="absolute bottom-10 left-6 text-pink text-2xl animate-float">🚀</span>

    <p class="eyebrow mb-4">💫 Let's Connect</p>
    <h1 class="font-display font-bold text-4xl md:text-6xl tracking-tight">
        Say <span class="text-pink">Hello.</span>
    </h1>
    <p class="mt-4 text-lavender max-w-xl font-medium">
        Freelance inquiry, collaboration, or just want to chat? Drop a message.
    </p>
</section>

<section class="container-editorial pb-24">
    <div class="grid md:grid-cols-5 gap-8">

        {{-- FORM --}}
        <div class="md:col-span-3">
            @if(session('success'))
                <div class="glass-card p-4 mb-6 border-pink! text-butter font-medium text-sm">
                    ✨ {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="glass-card p-4 mb-6 border-pink! text-pink font-medium text-sm">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST" class="glass-card p-8 space-y-5">
                @csrf

                {{-- Honeypot anti-spam (tersembunyi) --}}
                <div style="position:absolute;left:-9999px;" aria-hidden="true">
                    <label for="website">Website</label>
                    <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="eyebrow block mb-2">Your Name *</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                               class="w-full px-4 py-2.5 rounded-xl bg-space border-2 border-dashed border-lavender/50 text-cream placeholder-lilac focus:outline-none focus:border-pink font-medium text-sm">
                    </div>
                    <div>
                        <label for="email" class="eyebrow block mb-2">Email *</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                               class="w-full px-4 py-2.5 rounded-xl bg-space border-2 border-dashed border-lavender/50 text-cream placeholder-lilac focus:outline-none focus:border-pink font-medium text-sm">
                    </div>
                </div>

                <div>
                    <label for="subject" class="eyebrow block mb-2">Subject</label>
                    <input type="text" id="subject" name="subject" value="{{ old('subject') }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-space border-2 border-dashed border-lavender/50 text-cream placeholder-lilac focus:outline-none focus:border-pink font-medium text-sm">
                </div>

                <div>
                    <label for="message" class="eyebrow block mb-2">Message *</label>
                    <textarea id="message" name="message" rows="6" required
                            class="w-full px-4 py-2.5 rounded-xl bg-space border-2 border-dashed border-lavender/50 text-cream placeholder-lilac focus:outline-none focus:border-pink font-medium text-sm">{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="btn-primary">Send Message 💌</button>
            </form>
        </div>

        {{-- INFO --}}
        <div class="md:col-span-2 space-y-6">
            <div class="glass-card p-6">
                <p class="eyebrow mb-4">📮 Direct</p>
                <ul class="space-y-3 text-sm">
                    <li><span class="text-lilac font-mono">Email:</span><br>
                        <a href="mailto:puspaningrumrahayu09@gmail.com" class="text-butter hover:text-pink transition">puspaningrumrahayu09@gmail.com</a></li>
                    <li><span class="text-lilac font-mono">Location:</span><br>
                        <span class="text-cream font-medium">Indramayu, Indonesia</span></li>
                </ul>
            </div>

            <div class="glass-card p-6">
                <p class="eyebrow mb-4">🌐 Socials</p>
                <ul class="space-y-3 text-sm">
                    <li><a href="#" class="text-butter hover:text-pink transition">Instagram →</a></li>
                    <li><a href="#" class="text-butter hover:text-pink transition">Behance →</a></li>
                    <li><a href="#" class="text-butter hover:text-pink transition">GitHub →</a></li>
                    <li><a href="#" class="text-butter hover:text-pink transition">LinkedIn →</a></li>
                </ul>
            </div>
        </div>
    </div>
</section>

@endsection
<footer class="border-t-2 border-cream bg-cream text-space mt-16 py-12">
    <div class="container-editorial flex flex-col md:flex-row justify-between gap-6">
        <div>
            <p class="font-display font-bold text-2xl">Puspa Ningrum Rahayu</p>
            <p class="text-sm opacity-80">3D · Animasi · Ilustrasi · UI/UX · Web · Mobile</p>
        </div>
        <ul class="flex flex-wrap gap-4 font-semibold">
            @forelse(\App\Models\SocialLink::where('is_active', true)->orderBy('display_order')->get() as $link)
                <li><a href="{{ $link->url }}" target="_blank" rel="noopener" class="underline underline-offset-4">{{ $link->label ?: ucfirst($link->platform) }}</a></li>
            @empty
                <li><a href="{{ route('contact') }}" class="underline underline-offset-4">Kirim pesan</a></li>
            @endforelse
        </ul>
    </div>
    <p class="container-editorial mt-8 text-xs opacity-70">© {{ date('Y') }} Puspa Ningrum Rahayu</p>
</footer>

<footer class="relative border-t-2 border-dashed border-lavender/40 mt-32 py-16 overflow-hidden">
    {{-- Dekorasi bintang --}}
    <span class="absolute top-6 left-10 text-butter text-2xl animate-twinkle">✦</span>
    <span class="absolute top-16 right-16 text-pink text-xl animate-twinkle" style="animation-delay:1s">★</span>
    <span class="absolute bottom-10 left-1/3 text-mint text-lg animate-twinkle" style="animation-delay:2s">✧</span>

    <div class="container-editorial grid md:grid-cols-3 gap-12 relative z-10">
        <div>
            <h3 class="font-display font-bold text-3xl flex items-center gap-2">
                <span>🪐</span>
                <span>PUSPA<span class="text-pink">.</span></span>
            </h3>
            <p class="text-lilac mt-4 max-w-xs text-sm leading-relaxed">
                Personal Digital Archive & Interactive Creative Portfolio. Every Experience Has a Story.
            </p>
            <div class="mt-5 flex gap-2">
                <span class="sticker bg-lavender text-space">3D Artist</span>
                <span class="sticker bg-pink text-space">Visual</span>
                <span class="sticker bg-mint text-space">Dev</span>
            </div>
        </div>

        <div>
            <p class="eyebrow mb-4">Explore</p>
            <ul class="space-y-2 text-sm text-lilac font-medium">
                <li><a href="#" class="hover:text-butter transition">🌙 About</a></li>
                <li><a href="/gallery-demo" class="hover:text-butter transition">🛸 3D Gallery</a></li>
                <li><a href="#" class="hover:text-butter transition">🚀 Portfolio</a></li>
                <li><a href="#" class="hover:text-butter transition">📓 Journal</a></li>
            </ul>
        </div>

        <div>
            <p class="eyebrow mb-4">Connect</p>
            <ul class="space-y-2 text-sm text-lilac font-medium">
                <li><a href="#" class="hover:text-pink transition">Instagram</a></li>
                <li><a href="#" class="hover:text-pink transition">Behance</a></li>
                <li><a href="#" class="hover:text-pink transition">GitHub</a></li>
                <li><a href="#" class="hover:text-pink transition">LinkedIn</a></li>
            </ul>
        </div>
    </div>

    <div class="container-editorial mt-16 pt-8 border-t border-dashed border-lavender/30 flex flex-col md:flex-row justify-between gap-4 text-xs font-mono text-lilac">
        <p>© {{ date('Y') }} Puspa Ningrum Rahayu. Made with ✨ among the stars.</p>
        <p>Every Experience Has a Story.</p>
    </div>
</footer>
<header class="sticky top-0 z-50 border-b-2 border-dashed border-lavender/40 bg-space/85 backdrop-blur-lg">
    <nav class="container-editorial flex items-center justify-between h-20">
        <a href="{{ route('home') }}" class="font-display font-bold text-2xl tracking-tight flex items-center gap-1.5 group">
            <span class="text-butter group-hover:rotate-12 transition-transform inline-block">🪐</span>
            <span class="text-cream">PUSPA</span>
            <span class="text-pink">.</span>
        </a>

        <ul class="hidden md:flex items-center gap-7 text-sm font-semibold font-display">
            <li><a href="{{ route('home') }}" class="hover:text-butter transition-colors">Home</a></li>
            <li><a href="{{ route('about') }}" class="hover:text-butter transition-colors">About</a></li>
            <li><a href="/gallery-demo" class="hover:text-butter transition-colors">3D Gallery</a></li>
            <li><a href="{{ route('portfolio') }}" class="hover:text-butter transition-colors">Portfolio</a></li>
            <li><a href="{{ route('journey') }}" class="hover:text-butter transition-colors">Journey</a></li>
            <li><a href="{{ route('contact') }}" class="hover:text-butter transition-colors">Contact</a></li>
        </ul>

        <a href="#contact" class="btn-primary text-sm">Get in Touch ✨</a>
    </nav>
</header>
<header class="sticky top-0 z-50 border-b-2 border-cream bg-space/95 backdrop-blur">
    <nav class="container-editorial flex flex-wrap items-center justify-between gap-x-6 gap-y-2 py-4">
        <a href="{{ route('home') }}" class="font-display font-bold text-2xl">Puspa<span class="text-peach">.</span></a>
        <ul class="flex flex-wrap gap-x-5 gap-y-1 text-sm font-semibold font-display">
            @foreach([['home','Beranda'],['about','Tentang'],['portfolio','Karya'],['gallery.demo','3D Gallery'],['journey','Perjalanan'],['journal','Jurnal'],['contact','Kontak']] as [$route, $label])
                <li><a href="{{ route($route) }}" @class(['py-1 border-b-2', 'border-peach' => request()->routeIs($route.'*'), 'border-transparent hover:border-cream' => ! request()->routeIs($route.'*')])>{{ $label }}</a></li>
            @endforeach
        </ul>
    </nav>
</header>

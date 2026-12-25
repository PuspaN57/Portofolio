<x-filament-widgets::widget>
    <div class="rounded-2xl bg-nebula border-2 border-dashed border-lavender/35 p-6 shadow-[5px_5px_0_0_rgba(255,230,153,0.12)]">
        <h3 class="font-display font-bold text-lg text-cream flex items-center gap-2 mb-4">
            <span>⚡</span>
            Aksi Cepat
        </h3>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-3">
            @foreach($this->getActions() as $action)
                <a href="{{ $action['url'] }}"
                   class="group flex flex-col items-center gap-2 p-3 rounded-xl border-2 border-dashed border-lavender/30 hover:border-peach hover:-translate-y-1 hover:rotate-1 transition-all duration-200">
                    <div class="w-12 h-12 rounded-2xl {{ $action['color'] }} flex items-center justify-center text-2xl shadow-[3px_3px_0_0_rgba(0,0,0,0.3)] group-hover:scale-110 transition-transform">
                        {{ $action['emoji'] }}
                    </div>
                    <span class="text-xs font-display font-semibold text-cream text-center leading-tight">{{ $action['label'] }}</span>
                </a>
            @endforeach
        </div>
    </div>
</x-filament-widgets::widget>
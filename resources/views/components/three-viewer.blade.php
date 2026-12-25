    `@props([
        'modelUrl',
        'thumbnailUrl' => null,
        'environment' => 'studio',
        'title' => '3D Model',
        'height' => 'h-[600px]',
    ])

    <div {{ $attributes->merge(['class' => "relative w-full $height bg-charcoal rounded-2xl overflow-hidden border border-warm/10"]) }}
        data-three-viewer
        data-model-url="{{ $modelUrl }}"
        data-thumbnail-url="{{ $thumbnailUrl }}"
        data-environment="{{ $environment }}"
        style="touch-action: none;">

        <div class="absolute inset-0 z-10 flex flex-col items-center justify-center pointer-events-none transition-opacity duration-300"
            data-loading-overlay>
            <div class="w-64 h-1 bg-warm/10 rounded-full overflow-hidden mb-3">
                <div class="h-full bg-accent transition-all duration-300" style="width: 0%" data-progress></div>
            </div>
            <p class="font-mono text-xs text-muted" data-status>Loading model...</p>
        </div>

        <div class="absolute top-4 left-4 right-4 z-20 flex items-center justify-between gap-2 pointer-events-none">
            <span class="font-mono text-xs text-muted bg-charcoal/80 backdrop-blur px-3 py-1 rounded-full pointer-events-auto">
                {{ $title }}
            </span>
            <div class="flex gap-2 pointer-events-auto">
                <button data-action="wireframe" class="px-3 py-1 rounded-full text-xs font-mono bg-charcoal/80 backdrop-blur border border-warm/20 hover:border-accent hover:text-accent transition">WIRE</button>
                <button data-action="reset" class="px-3 py-1 rounded-full text-xs font-mono bg-charcoal/80 backdrop-blur border border-warm/20 hover:border-accent hover:text-accent transition">RESET</button>
                <button data-action="fullscreen" class="px-3 py-1 rounded-full text-xs font-mono bg-charcoal/80 backdrop-blur border border-warm/20 hover:border-accent hover:text-accent transition">FULL</button>
            </div>
        </div>

        <div class="absolute bottom-4 left-4 right-4 z-20 flex items-center justify-between gap-2 flex-wrap pointer-events-none">
            <div class="flex gap-2 pointer-events-auto">
                <button data-action="lighting-studio" class="px-3 py-1 rounded-full text-xs font-mono bg-charcoal/80 backdrop-blur border border-warm/20 hover:border-accent hover:text-accent transition">STUDIO</button>
                <button data-action="lighting-dramatic" class="px-3 py-1 rounded-full text-xs font-mono bg-charcoal/80 backdrop-blur border border-warm/20 hover:border-accent hover:text-accent transition">DRAMATIC</button>
                <button data-action="lighting-neutral" class="px-3 py-1 rounded-full text-xs font-mono bg-charcoal/80 backdrop-blur border border-warm/20 hover:border-accent hover:text-accent transition">NEUTRAL</button>
            </div>
            <div class="flex gap-2 pointer-events-auto">
                <button data-action="clay" class="px-3 py-1 rounded-full text-xs font-mono bg-charcoal/80 backdrop-blur border border-warm/20 hover:border-accent hover:text-accent transition">CLAY</button>
                <button data-action="original" class="px-3 py-1 rounded-full text-xs font-mono bg-charcoal/80 backdrop-blur border border-warm/20 hover:border-accent hover:text-accent transition">MATERIAL</button>
            </div>
        </div>
    </div>`
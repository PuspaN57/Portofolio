<x-filament-widgets::widget>
    <div class="rounded-2xl bg-nebula border-2 border-dashed border-lavender/35 p-6 shadow-[5px_5px_0_0_rgba(255,230,153,0.12)]">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-display font-bold text-lg text-cream flex items-center gap-2">
                <span>🔁</span>
                Habit Hari Ini
            </h3>
            <span class="font-mono text-xs text-lilac">{{ now()->format('D, d M') }}</span>
        </div>

        <div class="space-y-2">
            @forelse($this->habits as $habit)
                <button wire:click="toggleHabit({{ $habit->id }})"
                    class="w-full flex items-center justify-between p-3 rounded-xl border-2 border-dashed transition-all duration-200 hover:-translate-x-1
                        {{ $habit->done_today
                            ? 'bg-mint/20 border-mint/60 hover:bg-mint/30'
                            : 'bg-space/40 border-lavender/30 hover:border-peach hover:bg-peach/10' }}">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-lg
                            {{ $habit->done_today ? 'bg-mint text-space' : 'bg-lavender/30 text-lilac' }}">
                            {{ $habit->done_today ? '✓' : '○' }}
                        </div>
                        <span class="font-display font-semibold text-cream {{ $habit->done_today ? 'line-through opacity-70' : '' }}">
                            {{ $habit->name }}
                        </span>
                    </div>
                    <div class="flex items-center gap-2 text-xs">
                        @if($habit->streak > 0)
                            <span class="px-2 py-0.5 rounded-full bg-butter/20 text-butter font-mono">
                                🔥 {{ $habit->streak }}
                            </span>
                        @endif
                    </div>
                </button>
            @empty
                <div class="text-center py-6">
                    <div class="text-4xl mb-2">🌱</div>
                    <p class="text-sm text-lavender">Belum ada habit aktif</p>
                    <a href="/admin/personal-habits/create"
                       class="inline-block mt-3 text-xs px-4 py-2 rounded-full bg-peach text-space font-display font-semibold hover:bg-butter transition">
                        + Tambah Habit
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</x-filament-widgets::widget>
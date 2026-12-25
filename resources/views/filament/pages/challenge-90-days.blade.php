<x-filament-panels::page>
    @php
        $stats = $this->stats;
        $goals = $this->goals;
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="p-6 rounded-2xl bg-nebula border-2 border-dashed border-peach/50 shadow-[5px_5px_0_0_rgba(255,154,118,0.2)]">
            <div class="flex items-center gap-2 text-sm text-lilac font-mono uppercase mb-2">⏳ Sisa Hari</div>
            <p class="text-5xl font-display font-bold text-peach">{{ $stats['days_remaining'] }}</p>
            <p class="text-xs text-lilac mt-2">{{ $stats['start']->format('d M') }} — {{ $stats['end']->format('d M Y') }}</p>
        </div>

        <div class="p-6 rounded-2xl bg-nebula border-2 border-dashed border-lavender/50 shadow-[5px_5px_0_0_rgba(184,169,232,0.2)]">
            <div class="flex items-center gap-2 text-sm text-lilac font-mono uppercase mb-2">📊 Progress</div>
            <p class="text-5xl font-display font-bold text-lavender">{{ $stats['overall_progress'] }}%</p>
            <div class="w-full bg-space rounded-full h-2 mt-3">
                <div class="bg-lavender h-2 rounded-full transition-all duration-500" style="width: {{ $stats['overall_progress'] }}%"></div>
            </div>
        </div>

        <div class="p-6 rounded-2xl bg-nebula border-2 border-dashed border-mint/50 shadow-[5px_5px_0_0_rgba(168,230,207,0.2)]">
            <div class="flex items-center gap-2 text-sm text-lilac font-mono uppercase mb-2">🏆 Tercapai</div>
            <p class="text-5xl font-display font-bold text-mint">{{ $stats['achieved'] }}</p>
            <p class="text-xs text-lilac mt-2">dari {{ $stats['total'] }} goal</p>
        </div>

        <div class="p-6 rounded-2xl bg-nebula border-2 border-dashed border-butter/50 shadow-[5px_5px_0_0_rgba(255,230,153,0.2)]">
            <div class="flex items-center gap-2 text-sm text-lilac font-mono uppercase mb-2">✨ Terlewati</div>
            <p class="text-5xl font-display font-bold text-butter">{{ $stats['days_elapsed'] }}</p>
            <p class="text-xs text-lilac mt-2">dari {{ $stats['days_total'] }} hari</p>
        </div>
    </div>

    <div class="mt-8">
        <h2 class="font-display font-bold text-2xl text-cream mb-4 flex items-center gap-2">
            <span>🎯</span> Daftar Goal
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse($goals as $goal)
                <div class="p-5 rounded-2xl bg-nebula border-2 border-dashed border-lavender/35 hover:-translate-y-1 hover:rotate-1 transition-all duration-300 shadow-[4px_4px_0_0_rgba(255,230,153,0.1)]">
                    <div class="flex items-start justify-between mb-3">
                        <div>
                            <span class="text-xs uppercase tracking-wider text-peach font-mono">{{ str_replace('_', ' ', $goal->category) }}</span>
                            <h3 class="font-display font-bold text-lg mt-1 text-cream">{{ $goal->title }}</h3>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-display font-semibold
                            @if($goal->status === 'achieved') bg-mint/30 text-mint
                            @elseif($goal->status === 'in_progress') bg-lavender/30 text-lavender
                            @elseif($goal->status === 'delayed') bg-butter/30 text-butter
                            @else bg-lilac/20 text-lilac @endif">
                            {{ str_replace('_', ' ', $goal->status) }}
                        </span>
                    </div>

                    @if($goal->description)
                        <p class="text-sm text-lavender mb-3">{{ $goal->description }}</p>
                    @endif

                    <div class="mb-2 flex items-center justify-between text-xs text-lilac font-mono">
                        <span>{{ $goal->progress_percent }}% selesai</span>
                        <span>⏳ {{ $goal->days_remaining }} hari</span>
                    </div>
                    <div class="w-full bg-space rounded-full h-2 mb-3">
                        <div class="bg-peach h-2 rounded-full transition-all duration-500" style="width: {{ $goal->progress_percent }}%"></div>
                    </div>

                    @if($goal->checklists->isNotEmpty())
                        <ul class="space-y-1 text-sm">
                            @foreach($goal->checklists->take(3) as $item)
                                <li class="flex items-center gap-2 {{ $item->is_done ? 'text-lilac line-through' : 'text-cream' }}">
                                    <span>{{ $item->is_done ? '✅' : '⬜' }}</span>
                                    {{ $item->title }}
                                </li>
                            @endforeach
                            @if($goal->checklists->count() > 3)
                                <li class="text-xs text-lilac">+{{ $goal->checklists->count() - 3 }} lainnya</li>
                            @endif
                        </ul>
                    @endif
                </div>
            @empty
                <div class="col-span-2 p-12 rounded-2xl bg-nebula border-2 border-dashed border-lavender/35 text-center">
                    <div class="text-6xl mb-3">🪐</div>
                    <p class="text-lavender mb-3">Belum ada goal. Mulai petualangan 90 harimu!</p>
                    <a href="/admin/personal-goals/create"
                       class="inline-block px-5 py-2.5 rounded-full bg-peach text-space font-display font-semibold shadow-[3px_3px_0_0_#FFE699] hover:-translate-y-0.5 transition">
                        + Buat Goal Pertama
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</x-filament-panels::page>
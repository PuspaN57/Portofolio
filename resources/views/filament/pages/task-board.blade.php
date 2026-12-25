<x-filament-panels::page>
    {{-- TODAY --}}
    <div class="mb-6">
        <h2 class="text-lg font-bold mb-3">📅 Hari Ini ({{ now()->format('D, d M Y') }})</h2>
        @if($this->tasksToday->isEmpty())
            <p class="text-sm text-gray-400">Tidak ada task untuk hari ini.</p>
        @else
            <div class="space-y-2">
                @foreach($this->tasksToday as $task)
                    <div class="p-3 rounded-lg bg-gray-800/50 border border-gray-700 flex justify-between">
                        <span>{{ $task->title }}</span>
                        <span class="text-xs text-gray-400">Priority: {{ $task->priority }} · {{ $task->status }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- THIS WEEK --}}
    <div class="mb-6">
        <h2 class="text-lg font-bold mb-3">📆 Minggu Ini</h2>
        @if($this->tasksThisWeek->isEmpty())
            <p class="text-sm text-gray-400">Tidak ada task minggu ini.</p>
        @else
            <div class="space-y-2">
                @foreach($this->tasksThisWeek as $task)
                    <div class="p-3 rounded-lg bg-gray-800/50 border border-gray-700 flex justify-between">
                        <span>{{ $task->title }}</span>
                        <span class="text-xs text-gray-400">{{ $task->deadline->format('D, d M') }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- KANBAN --}}
    <div>
        <h2 class="text-lg font-bold mb-3">🗂️ Kanban Board</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            @foreach(['not_started' => 'Belum Dimulai', 'in_progress' => 'Dikerjakan', 'pending' => 'Tertunda', 'done' => 'Selesai'] as $status => $label)
                <div class="p-4 rounded-xl bg-gray-800/30 border border-gray-700">
                    <h3 class="font-semibold mb-3 text-sm uppercase tracking-wider">{{ $label }}</h3>
                    @foreach($this->tasksByStatus[$status] ?? [] as $task)
                        <div class="p-3 mb-2 rounded-lg bg-gray-900/70 border border-gray-700">
                            <p class="font-medium text-sm">{{ $task->title }}</p>
                            @if($task->deadline)
                                <p class="text-xs text-gray-400 mt-1">{{ $task->deadline->format('d M') }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</x-filament-panels::page>
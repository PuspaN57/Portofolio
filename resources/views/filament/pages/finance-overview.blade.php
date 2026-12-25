<x-filament-panels::page>
    {{-- MONTHLY SUMMARY --}}
    <div class="mb-6">
        <h2 class="text-xl font-bold mb-4">📊 6 Bulan Terakhir</h2>
        <div class="space-y-3">
            @foreach($this->monthlySummary as $m)
                <div class="p-4 rounded-xl bg-gray-800/50 border border-gray-700">
                    <div class="flex justify-between items-center mb-2">
                        <span class="font-semibold">{{ $m['month'] }}</span>
                        <span class="text-sm text-gray-400">
                            Saldo: <strong class="{{ $m['balance'] >= 0 ? 'text-green-400' : 'text-red-400' }}">Rp {{ number_format($m['balance'], 0, ',', '.') }}</strong>
                        </span>
                    </div>
                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div class="text-green-400">Pemasukan: Rp {{ number_format($m['income'], 0, ',', '.') }}</div>
                        <div class="text-red-400">Pengeluaran: Rp {{ number_format($m['expense'], 0, ',', '.') }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- SAVINGS --}}
    <div>
        <h2 class="text-xl font-bold mb-4">🏦 Progress Tabungan</h2>
        @if($this->savingsProgress->isEmpty())
            <p class="text-gray-400">Belum ada target tabungan.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($this->savingsProgress as $goal)
                    <div class="p-5 rounded-xl bg-gray-800/50 border border-gray-700">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="font-bold">{{ $goal->name }}</h3>
                            <span class="text-xs px-2 py-1 rounded bg-gray-700">{{ str_replace('_', ' ', $goal->category) }}</span>
                        </div>
                        <p class="text-sm text-gray-400 mb-2">Target: Rp {{ number_format($goal->target_amount, 0, ',', '.') }}</p>
                        <p class="text-sm text-gray-400 mb-3">Terkumpul: Rp {{ number_format($goal->current_amount, 0, ',', '.') }}</p>

                        <div class="w-full bg-gray-700 rounded-full h-2 mb-2">
                            <div class="bg-orange-400 h-2 rounded-full" style="width: {{ $goal->progress_percent }}%"></div>
                        </div>
                        <div class="flex justify-between text-xs text-gray-400">
                            <span>{{ $goal->progress_percent }}%</span>
                            <span>Estimasi: {{ $goal->estimated_months_remaining ? $goal->estimated_months_remaining.' bulan' : 'N/A' }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-filament-panels::page>
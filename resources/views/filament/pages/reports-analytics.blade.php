<x-filament-panels::page>
    {{-- PERIOD SWITCHER --}}
    <div class="flex gap-2 mb-6">
        <button wire:click="$set('period', 'week')"
            class="px-4 py-2 rounded-lg text-sm font-medium {{ $period === 'week' ? 'bg-orange-500 text-white' : 'bg-gray-700 text-gray-300' }}">
            Mingguan
        </button>
        <button wire:click="$set('period', 'month')"
            class="px-4 py-2 rounded-lg text-sm font-medium {{ $period === 'month' ? 'bg-orange-500 text-white' : 'bg-gray-700 text-gray-300' }}">
            Bulanan
        </button>
    </div>
    <div class="flex gap-2 mb-6">
        <a href="{{ route('admin.export.transactions') }}" class="px-4 py-2 rounded-lg bg-green-600 hover:bg-green-700 text-white text-sm">📥 Export Transaksi (CSV)</a>
        <a href="{{ route('admin.export.tasks') }}" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm">📥 Export Tasks (CSV)</a>
        <a href="{{ route('admin.export.goals') }}" class="px-4 py-2 rounded-lg bg-purple-600 hover:bg-purple-700 text-white text-sm">📥 Export Goals (CSV)</a>
    </div>

    {{-- PRODUCTIVITY --}}
    <div class="mb-8">
        <h2 class="text-xl font-bold mb-4">📊 Produktivitas</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="p-5 rounded-xl bg-gray-800/50 border border-gray-700">
                <p class="text-sm text-gray-400">Task Selesai</p>
                <p class="text-3xl font-bold text-green-400">{{ $this->productivity['tasks_completed'] }}</p>
                <p class="text-xs text-gray-500">{{ $this->productivity['tasks_completion_rate'] }}% completion rate</p>
            </div>
            <div class="p-5 rounded-xl bg-gray-800/50 border border-gray-700">
                <p class="text-sm text-gray-400">Habit Logged</p>
                <p class="text-3xl font-bold text-purple-400">{{ $this->productivity['habits_logged'] }}</p>
                <p class="text-xs text-gray-500">kali dicentang</p>
            </div>
            <div class="p-5 rounded-xl bg-gray-800/50 border border-gray-700">
                <p class="text-sm text-gray-400">Goal Aktif</p>
                <p class="text-3xl font-bold text-orange-400">{{ $this->productivity['active_goals'] }}</p>
                <p class="text-xs text-gray-500">dari 90 Days</p>
            </div>
            <div class="p-5 rounded-xl bg-gray-800/50 border border-gray-700">
                <p class="text-sm text-gray-400">Avg Goal Progress</p>
                <p class="text-3xl font-bold text-blue-400">{{ $this->productivity['avg_goal_progress'] }}%</p>
                <p class="text-xs text-gray-500">rata-rata goal aktif</p>
            </div>
        </div>
    </div>

    {{-- FINANCE --}}
    <div class="mb-8">
        <h2 class="text-xl font-bold mb-4">💰 Keuangan</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="p-5 rounded-xl bg-gray-800/50 border border-gray-700">
                <p class="text-sm text-gray-400">Pemasukan</p>
                <p class="text-2xl font-bold text-green-400">Rp {{ number_format($this->finance['income'], 0, ',', '.') }}</p>
            </div>
            <div class="p-5 rounded-xl bg-gray-800/50 border border-gray-700">
                <p class="text-sm text-gray-400">Pengeluaran</p>
                <p class="text-2xl font-bold text-red-400">Rp {{ number_format($this->finance['expense'], 0, ',', '.') }}</p>
            </div>
            <div class="p-5 rounded-xl bg-gray-800/50 border border-gray-700">
                <p class="text-sm text-gray-400">Saldo</p>
                <p class="text-2xl font-bold {{ $this->finance['balance'] >= 0 ? 'text-blue-400' : 'text-red-400' }}">
                    Rp {{ number_format($this->finance['balance'], 0, ',', '.') }}
                </p>
            </div>
            <div class="p-5 rounded-xl bg-gray-800/50 border border-gray-700">
                <p class="text-sm text-gray-400">Total Tabungan</p>
                <p class="text-2xl font-bold text-yellow-400">Rp {{ number_format($this->finance['total_savings'], 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    {{-- FREELANCE --}}
    <div class="mb-8">
        <h2 class="text-xl font-bold mb-4">💼 Freelance</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="p-5 rounded-xl bg-gray-800/50 border border-gray-700">
                <p class="text-sm text-gray-400">Proyek Aktif</p>
                <p class="text-3xl font-bold text-orange-400">{{ $this->freelance['active_projects'] }}</p>
            </div>
            <div class="p-5 rounded-xl bg-gray-800/50 border border-gray-700">
                <p class="text-sm text-gray-400">Proyek Selesai</p>
                <p class="text-3xl font-bold text-green-400">{{ $this->freelance['completed_projects'] }}</p>
            </div>
            <div class="p-5 rounded-xl bg-gray-800/50 border border-gray-700">
                <p class="text-sm text-gray-400">Total Revenue</p>
                <p class="text-2xl font-bold text-green-400">Rp {{ number_format($this->freelance['total_revenue'], 0, ',', '.') }}</p>
            </div>
            <div class="p-5 rounded-xl bg-gray-800/50 border border-gray-700">
                <p class="text-sm text-gray-400">Pending Payments</p>
                <p class="text-2xl font-bold text-yellow-400">Rp {{ number_format($this->freelance['pending_payments'], 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    {{-- SKILL & JOURNAL --}}
    <div class="mb-8">
        <h2 class="text-xl font-bold mb-4">🚀 Pengembangan Diri</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="p-5 rounded-xl bg-gray-800/50 border border-gray-700">
                <p class="text-sm text-gray-400">Total Jam Belajar</p>
                <p class="text-3xl font-bold text-blue-400">{{ $this->skill['total_hours_this_month'] }} jam</p>
                <p class="text-xs text-gray-500">bulan ini</p>
            </div>
            <div class="p-5 rounded-xl bg-gray-800/50 border border-gray-700">
                <p class="text-sm text-gray-400">Skill Teraktif</p>
                <p class="text-lg font-bold text-purple-400">{{ $this->skill['top_skill'] ?? '—' }}</p>
                <p class="text-xs text-gray-500">{{ $this->skill['top_skill_hours'] }} jam</p>
            </div>
            <div class="p-5 rounded-xl bg-gray-800/50 border border-gray-700">
                <p class="text-sm text-gray-400">Jurnal Ditulis</p>
                <p class="text-3xl font-bold text-pink-400">{{ $this->journal['days_written_this_month'] }}</p>
                <p class="text-xs text-gray-500">hari bulan ini</p>
            </div>
            <div class="p-5 rounded-xl bg-gray-800/50 border border-gray-700">
                <p class="text-sm text-gray-400">Avg Energy</p>
                <p class="text-3xl font-bold text-yellow-400">{{ $this->journal['avg_energy'] }}/10</p>
            </div>
        </div>
    </div>
</x-filament-panels::page>
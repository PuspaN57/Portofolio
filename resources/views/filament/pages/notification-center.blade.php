<x-filament-panels::page>
    <div class="mb-4 flex justify-between items-center">
        <div>
            <p class="text-sm text-gray-400">
                Total: <strong>{{ $this->notifications->count() }}</strong> ·
                Belum Dibaca: <strong class="text-orange-400">{{ $this->unreadCount }}</strong>
            </p>
        </div>
        @if($this->unreadCount > 0)
            <button wire:click="markAllAsRead"
                class="px-4 py-2 rounded-lg bg-orange-500 text-white hover:bg-orange-600 text-sm font-medium">
                Tandai Semua Dibaca
            </button>
        @endif
    </div>

    <div class="mb-4 flex justify-between items-center gap-2 flex-wrap">
    <div>
        <p class="text-sm text-gray-400">
            Total: <strong>{{ $this->notifications->count() }}</strong> ·
            Belum Dibaca: <strong class="text-orange-400">{{ $this->unreadCount }}</strong>
        </p>
    </div>
    <div class="flex gap-2">
            <button wire:click="generateReminders"
                class="px-4 py-2 rounded-lg bg-blue-500 text-white hover:bg-blue-600 text-sm font-medium">
                🔄 Refresh Reminders
            </button>
            @if($this->unreadCount > 0)
                <button wire:click="markAllAsRead"
                    class="px-4 py-2 rounded-lg bg-orange-500 text-white hover:bg-orange-600 text-sm font-medium">
                    Tandai Semua Dibaca
                </button>
            @endif
        </div>
    </div>

    <div class="space-y-3">
        @forelse($this->notifications as $notif)
            <div class="p-4 rounded-xl border
                {{ $notif->read_at ? 'bg-gray-800/30 border-gray-700' : 'bg-orange-500/10 border-orange-500/40' }}">
                <div class="flex justify-between items-start gap-4">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-xs px-2 py-0.5 rounded bg-gray-700 text-gray-300 uppercase">{{ $notif->category }}</span>
                            @if($notif->priority === 'high' || $notif->priority === 'urgent')
                                <span class="text-xs px-2 py-0.5 rounded bg-red-500/30 text-red-300">{{ $notif->priority }}</span>
                            @endif
                            @if(!$notif->read_at)
                                <span class="w-2 h-2 rounded-full bg-orange-400"></span>
                            @endif
                        </div>
                        <h3 class="font-semibold">{{ $notif->title }}</h3>
                        <p class="text-sm text-gray-400 mt-1">{{ $notif->message }}</p>
                        <p class="text-xs text-gray-500 mt-2">{{ $notif->created_at->diffForHumans() }}</p>
                    </div>
                    @if(!$notif->read_at)
                        <button wire:click="markAsRead({{ $notif->id }})"
                            class="text-xs px-3 py-1 rounded-lg bg-gray-700 hover:bg-gray-600">
                            ✓ Tandai
                        </button>
                    @endif
                </div>
            </div>
        @empty
            <div class="p-12 rounded-xl bg-gray-800/30 border border-gray-700 text-center">
                <p class="text-gray-400">Tidak ada notifikasi.</p>
            </div>
        @endforelse
    </div>
</x-filament-panels::page>
@extends('layouts.app')

@section('title', 'Verifikasi admin')

@section('content')
<section class="container-editorial py-20">
    <div class="glass-card p-8 max-w-md mx-auto">
        <h1 class="font-display font-bold text-2xl">Cek emailmu</h1>
        <p class="mt-2 text-sm">Masukkan kode 6 angka yang dikirim ke email admin.</p>

        @if($sendError)
            <p class="mt-4 text-sm font-bold text-pink">{{ $sendError }}</p>
        @endif
        @error('code')
            <p class="mt-4 text-sm font-bold text-pink">{{ $message }}</p>
        @enderror

        <form method="POST" action="{{ route('admin.code.verify') }}" class="mt-6 space-y-4">
            @csrf
            <label for="code" class="block font-display font-semibold">Kode</label>
            <input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="6" required autofocus
                   class="w-full px-4 py-3 rounded-xl border-2 border-cream text-center text-2xl tracking-[0.5em]">
            <button type="submit" class="btn-primary">Masuk</button>
        </form>

        <div class="mt-6 flex justify-between gap-4 text-sm">
            <form method="POST" action="{{ route('admin.code.resend') }}">@csrf<button class="underline cursor-pointer">Kirim ulang</button></form>
            <form method="POST" action="{{ route('filament.admin.auth.logout') }}">@csrf<button class="underline cursor-pointer">Keluar</button></form>
        </div>
    </div>
</section>
@endsection

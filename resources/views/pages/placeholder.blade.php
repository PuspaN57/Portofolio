@extends('layouts.app')

@section('title', $title.' — PUSPA')

@section('content')
<section class="container-editorial py-40 text-center">
    <p class="eyebrow mb-6">Coming in Next Phase</p>
    <h1 class="font-display font-bold text-6xl md:text-8xl tracking-tight">{{ $title }}</h1>
    <p class="text-muted mt-6">Halaman ini akan dibangun pada phase berikutnya.</p>
</section>
@endsection
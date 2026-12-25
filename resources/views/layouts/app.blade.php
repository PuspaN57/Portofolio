<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'PUSPA — Every Experience Has a Story.')</title>
    <meta name="description" content="@yield('meta_description', 'PUSPA Digital Archive — Personal Digital Archive & Interactive Creative Portfolio of Puspa Ningrum Rahayu.')">

    {{-- Open Graph --}}
    <meta property="og:title" content="@yield('title', 'PUSPA — Every Experience Has a Story.')">
    <meta property="og:description" content="@yield('meta_description', '3D Artist, Visual Creator & Software Development Enthusiast.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', asset('images/og-default.jpg'))">
    <link rel="canonical" href="{{ url()->current() }}">

    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" />
    <link rel="stylesheet" href=".../build/assets/app-CNH0cpmU.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-charcoal text-warm font-body selection:bg-accent selection:text-charcoal">

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    @stack('scripts')
</body>
</html>
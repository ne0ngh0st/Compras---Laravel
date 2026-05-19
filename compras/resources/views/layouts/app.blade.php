<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title . ' — ' : '' }}{{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-compras-text">
    <div class="min-h-screen bg-compras-bg-page">

        @include('layouts.navigation')

        {{-- Cabeçalho de página --}}
        @isset($header)
            <header class="bg-compras-heading-bg shadow-sm">
                <div class="w-full px-3 py-4 sm:px-4 lg:px-6">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main class="w-full min-w-0 px-3 pt-4 pb-8 sm:px-4 lg:px-6">
            {{ $slot }}
        </main>
    </div>
</body>
</html>

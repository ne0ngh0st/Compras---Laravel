<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="flex min-h-screen">
        {{-- Painel esquerdo — identidade visual --}}
        <div class="hidden lg:flex lg:w-1/2 flex-col items-center justify-center bg-compras-heading-bg px-12">
            <div class="max-w-sm text-center">
                <div class="mb-6 flex justify-center">
                    <div class="rounded-2xl bg-compras-primary/20 p-5">
                        <svg class="h-12 w-12 text-compras-on-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
                <h1 class="text-3xl font-semibold text-compras-on-primary tracking-tight">
                    Compras Autopel
                </h1>
                <p class="mt-3 text-compras-primary-muted text-sm leading-relaxed">
                    Sistema de gestão de compras, pedidos e controlo de estoque.
                </p>
            </div>
        </div>

        {{-- Painel direito — formulário --}}
        <div class="flex w-full items-center justify-center bg-compras-bg-page px-6 lg:w-1/2">
            <div class="w-full max-w-sm">
                {{-- Logo mobile --}}
                <div class="mb-8 flex flex-col items-center lg:hidden">
                    <div class="rounded-xl bg-compras-primary p-3 mb-3">
                        <svg class="h-7 w-7 text-compras-on-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <span class="text-xl font-semibold text-compras-text">Compras Autopel</span>
                </div>

                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>

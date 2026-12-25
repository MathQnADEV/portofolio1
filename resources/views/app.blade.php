<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="light">
        <meta name="theme-color" content="#fafaeb">

        {{-- Warna latar dipasang lebih dulu supaya layar tidak berkedip putih sebelum app.css dimuat. --}}
        <style>
            html {
                background-color: #fafaeb;
            }
        </style>

        <link rel="icon" href="/favicon.ico" sizes="48x48">
        <link rel="icon" href="/favicon.svg" sizes="any" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        {{-- Font Jepang terdiri dari ratusan potongan, jadi hanya didaftarkan di halaman berbahasa Jepang. --}}
        @fonts(app()->isLocale('ja') ? ['jetbrains-mono', 'm-plus-1-code'] : ['jetbrains-mono'])

        @viteReactRefresh
        @vite(['resources/css/app.css', 'resources/js/app.tsx', "resources/js/pages/{$page['component']}.tsx"])
        <x-inertia::head>
            <title>{{ config('app.name') }}</title>
        </x-inertia::head>
    </head>
    <body class="font-sans antialiased">
        <x-inertia::app />
    </body>
</html>

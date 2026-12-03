<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'waris.in') }} &mdash; Masuk &amp; Daftar</title>

        <!-- Google Fonts: Plus Jakarta Sans -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts & Tailwind CSS -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-waris-text bg-waris-bg min-h-screen overflow-x-clip flex items-center justify-center py-5 px-3 sm:p-4 lg:p-6">
        <div class="w-full max-w-5xl my-auto flex items-center justify-center">
            {{ $slot }}
        </div>

        <!-- Global Pop-up Confirmation Modal Card -->
        <x-confirm-dialog />
    </body>
</html>

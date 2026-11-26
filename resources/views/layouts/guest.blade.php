<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SDN 2 Karangsari') }} - Masuk</title>

        <!-- Fonts & Icons -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
            h1,h2,h3,h4,h5,h6 { font-family: 'Outfit', sans-serif; }
            .btn-shine {
                position: relative;
                overflow: hidden;
            }
            .btn-shine::after {
                content: '';
                position: absolute;
                top: -50%;
                left: -60%;
                width: 50%;
                height: 200%;
                background: linear-gradient(to right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.3) 50%, rgba(255,255,255,0) 100%);
                transform: rotate(30deg);
                transition: all 0.6s ease;
            }
            .btn-shine:hover::after {
                left: 130%;
            }
        </style>
    </head>
    <body class="min-h-full bg-[#f8fafd] text-slate-800 antialiased selection:bg-blue-600 selection:text-white">
        @include('partials.page-loader')
        <!-- Floating Toast Notifications -->
        @include('admin.partials.toasts')

        {{ $slot }}
    </body>
</html>


<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Project Lab UTB') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('images/utb_kotak.png') }}">
        <link rel="shortcut icon" href="{{ asset('images/utb_kotak.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Theme check to prevent screen flash -->
        <script>
            if (localStorage.getItem('color-theme') === 'light' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: light)').matches)) {
                document.documentElement.classList.add('light');
                document.documentElement.classList.remove('dark');
            } else {
                document.documentElement.classList.add('dark');
                document.documentElement.classList.remove('light');
            }
        </script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased theme-adaptive">
        <div x-data="{ sidebarOpen: false }" class="min-h-screen bg-slate-950 flex flex-col lg:flex-row">
            @include('layouts.navigation')

            <!-- Main Content Area -->
            <div class="flex-1 min-w-0 flex flex-col min-h-screen">
                <!-- Page Heading -->
                @isset($header)
                    <header class="bg-slate-900 border-b border-slate-800 shadow">
                        <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main class="flex-1">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>

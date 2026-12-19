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
    <body class="font-sans text-slate-100 antialiased theme-adaptive">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-slate-950 px-4">
            <div>
                <a href="/" class="flex flex-col items-center gap-2 group text-center">
                    <x-application-logo class="w-16 h-16 p-1.5 bg-white border border-slate-700 rounded-xl shadow-lg group-hover:scale-105 transition-transform" />
                    <div class="mt-1">
                        <span class="font-extrabold text-sm tracking-widest text-slate-100 uppercase font-mono block">PROJECT LAB</span>
                        <span class="text-[10px] text-blue-400 font-bold tracking-wider uppercase font-mono block">UNIVERSITAS TEKNOLOGI BANDUNG</span>
                    </div>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-slate-900 border border-slate-800 shadow-2xl overflow-hidden sm:rounded-xl text-slate-100">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>

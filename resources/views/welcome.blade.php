<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Project Lab - Portal Pemantauan Jaringan & PC Lab</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:300,400,500,600,750,800&display=swap" rel="stylesheet" />

    <!-- Style Vite compilation -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Tech grid background styling -->
    <style>
        .tech-grid {
            background-size: 40px 40px;
            background-image: 
                linear-gradient(to right, rgba(148, 163, 184, 0.03) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(148, 163, 184, 0.03) 1px, transparent 1px);
        }
    </style>
</head>
<body class="font-sans antialiased bg-slate-950 text-slate-100 min-h-screen flex flex-col justify-between tech-grid">
    
    <!-- Navbar -->
    <nav class="border-b border-slate-900 bg-slate-950/80 backdrop-blur sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <!-- Brand Logo -->
            <div class="flex items-center gap-3">
                <x-application-logo class="w-9 h-9" />
                <span class="font-extrabold text-base tracking-wider bg-gradient-to-r from-blue-400 to-indigo-500 bg-clip-text text-transparent uppercase">
                    Project Lab
                </span>
            </div>

            <!-- Login Action Button -->
            <div>
                @if (Route::has('login'))
                    <div class="flex items-center gap-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center px-4 py-2 border border-slate-800 rounded-lg text-xs font-bold text-slate-300 bg-slate-900 hover:bg-slate-800 hover:text-white transition duration-150 uppercase tracking-wider">
                                <svg class="w-4 h-4 mr-1.5 text-blue-500" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z"></path>
                                </svg>
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-lg text-xs font-bold uppercase tracking-wider shadow-lg shadow-blue-900/30 transition duration-150">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                                </svg>
                                Masuk / Log In
                            </a>
                        @endauth
                    </div>
                @endif
            </div>
        </div>
    </nav>

    <!-- Main Hero Container -->
    <main class="flex-grow">
        <!-- Hero Content -->
        <div class="relative overflow-hidden pt-20 pb-24 sm:pt-28 sm:pb-32">
            <!-- Background glows -->
            <div class="absolute -top-40 left-1/2 -translate-x-1/2 w-[700px] h-[350px] bg-blue-600/10 rounded-full blur-[140px] pointer-events-none"></div>
            <div class="absolute top-20 left-1/3 w-[400px] h-[200px] bg-indigo-600/5 rounded-full blur-[100px] pointer-events-none"></div>

            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
                <span class="px-3.5 py-1.5 rounded-full bg-blue-950/40 border border-blue-900/30 text-blue-400 text-[10px] font-bold uppercase tracking-wider inline-block mb-6 backdrop-blur-sm">
                    System Monitoring Lab Terintegrasi
                </span>
                <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight text-white leading-none">
                    Kelola Kualitas Jaringan & <br>
                    <span class="bg-gradient-to-r from-blue-400 via-indigo-400 to-sky-400 bg-clip-text text-transparent">
                        Kondisi PC Lab Secara Real-Time
                    </span>
                </h1>
                <p class="mt-6 max-w-2xl mx-auto text-sm sm:text-base text-slate-400 leading-relaxed">
                    Satu portal pusat terintegrasi untuk pemantauan performa konektivitas jaringan serta checklist harian inventaris PC Laboratorium Komputer. Membantu tim IT Support menjaga kelancaran operasional lab.
                </p>
                
                <!-- Live Infrastructure Status Widget -->
                <div class="mt-10 flex justify-center">
                    <div class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-full bg-emerald-500/5 border border-emerald-500/20 text-emerald-400 text-xs font-semibold shadow-inner backdrop-blur-sm">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-450 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        Semua Infrastruktur Jaringan & PC Lab Terpantau Normal
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Grid Section -->
        <div class="py-20 bg-slate-950/40 border-t border-slate-900/60 backdrop-blur-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-white uppercase tracking-wider">Modul & Fitur Utama</h2>
                    <div class="w-16 h-1 bg-gradient-to-r from-blue-500 to-indigo-500 mx-auto mt-4 rounded-full"></div>
                    <p class="mt-4 text-xs sm:text-sm text-slate-400">
                        Dua pilar utama sistem yang didesain khusus untuk efisiensi pemantauan dan tindakan preventif inventaris laboratorium.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    
                    <!-- Card 1: Network Monitor -->
                    <div class="bg-slate-900/40 border border-slate-800/80 rounded-2xl p-6 sm:p-8 hover:border-blue-500/40 hover:bg-slate-900/60 hover:shadow-2xl hover:shadow-blue-950/10 transition-all duration-300 flex flex-col justify-between backdrop-blur-sm">
                        <div>
                            <!-- Header Icon with inline SVG -->
                            <div class="w-12 h-12 rounded-xl bg-blue-950/40 border border-blue-900/30 flex items-center justify-center text-blue-400 mb-6 shadow-md shadow-blue-950/50">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            
                            <h3 class="text-xl font-bold text-white mb-2">Pemantauan Jaringan</h3>
                            <p class="text-slate-400 text-xs sm:text-sm leading-relaxed mb-5">
                                Pantau kecepatan unduh, unggah, dan respon ping di setiap lantai gedung dan ruang kelas secara periodik. 
                            </p>
                            
                            <!-- Telemetry KPI Stats Widget -->
                            <div class="bg-slate-950/80 border border-slate-800/70 rounded-xl p-4 mb-4 grid grid-cols-3 gap-2 text-center shadow-inner relative overflow-hidden">
                                <div>
                                    <span class="text-[9px] text-slate-500 block uppercase font-bold tracking-wider">Avg Ping</span>
                                    <span class="text-xs sm:text-sm font-extrabold text-blue-400 block mt-0.5">
                                        {{ number_format($avgPing, 1) }} <span class="text-[9px] font-normal text-slate-500">ms</span>
                                    </span>
                                </div>
                                <div>
                                    <span class="text-[9px] text-slate-500 block uppercase font-bold tracking-wider">Download</span>
                                    <span class="text-xs sm:text-sm font-extrabold text-slate-200 block mt-0.5">
                                        {{ number_format($avgDownload, 1) }} <span class="text-[9px] font-normal text-slate-500">Mbps</span>
                                    </span>
                                </div>
                                <div>
                                    <span class="text-[9px] text-slate-500 block uppercase font-bold tracking-wider">Upload</span>
                                    <span class="text-xs sm:text-sm font-extrabold text-slate-200 block mt-0.5">
                                        {{ number_format($avgUpload, 1) }} <span class="text-[9px] font-normal text-slate-500">Mbps</span>
                                    </span>
                                </div>

                                <!-- Dynamic SVG Line Wave Sparkline Graph -->
                                <div class="col-span-3 mt-4 h-10 w-full relative">
                                    <svg class="w-full h-full text-blue-500/20" viewBox="0 0 100 20" preserveAspectRatio="none">
                                        <defs>
                                            <linearGradient id="netGrad" x1="0" y1="0" x2="0" y2="1">
                                                <stop offset="0%" stop-color="rgb(59, 130, 246)" stop-opacity="0.25"/>
                                                <stop offset="100%" stop-color="rgb(59, 130, 246)" stop-opacity="0"/>
                                            </linearGradient>
                                        </defs>
                                        <path d="M0,20 L0,12 Q15,3 30,14 T60,6 T90,16 T100,10 L100,20 Z" fill="url(#netGrad)" />
                                        <path d="M0,12 Q15,3 30,14 T60,6 T90,16 T100,10" fill="none" stroke="rgb(59, 130, 246)" stroke-width="1.2" stroke-linecap="round" />
                                    </svg>
                                    <div class="absolute top-[30%] left-[60%] w-2 h-2 bg-blue-500 rounded-full animate-ping pointer-events-none"></div>
                                    <div class="absolute top-[30%] left-[60%] w-2 h-2 bg-blue-500 rounded-full pointer-events-none"></div>
                                </div>
                            </div>
                            
                            <!-- Features checklist list -->
                            <ul class="space-y-3 text-xs text-slate-300 mt-5">
                                <li class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span>Klasifikasi Status Otomatis (Excellent, Good, Bad)</span>
                                </li>
                                <li class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span>Grafik Tren Sinyal SVG Dinamis dan Interaktif</span>
                                </li>
                                <li class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span>Ekspor Laporan Instan Format PDF & CSV</span>
                                </li>
                            </ul>
                        </div>
                        
                        <div class="mt-8 border-t border-slate-800/80 pt-5">
                            <a href="{{ url('/dashboard') }}" class="text-xs font-bold uppercase tracking-wider text-blue-400 hover:text-blue-300 transition inline-flex items-center gap-1.5 group/btn">
                                Buka Dashboard Jaringan 
                                <svg class="w-3.5 h-3.5 transform group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Card 2: PC Lab Checklist -->
                    <div class="bg-slate-900/40 border border-slate-800/80 rounded-2xl p-6 sm:p-8 hover:border-indigo-500/40 hover:bg-slate-900/60 hover:shadow-2xl hover:shadow-indigo-950/10 transition-all duration-300 flex flex-col justify-between backdrop-blur-sm">
                        <div>
                            <!-- Header Icon with inline SVG -->
                            <div class="w-12 h-12 rounded-xl bg-indigo-950/40 border border-indigo-900/30 flex items-center justify-center text-indigo-400 mb-6 shadow-md shadow-indigo-950/50">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                                </svg>
                            </div>
                            
                            <h3 class="text-xl font-bold text-white mb-2">Checklist Kondisi PC Lab</h3>
                            <p class="text-slate-400 text-xs sm:text-sm leading-relaxed mb-5">
                                Evaluasi fisik dan software unit komputer lab menggunakan visualisasi denah grid interaktif 5x6.
                            </p>
                            
                            <!-- Lab Status KPI Ring Gauges Widget -->
                            <div class="bg-slate-950/80 border border-slate-800/70 rounded-xl p-4 mb-4 space-y-2 shadow-inner">
                                <span class="text-[9px] text-slate-500 block uppercase font-extrabold tracking-wider text-center mb-1">Status Kesehatan Laboratorium</span>
                                <div class="grid grid-cols-3 gap-2 text-center">
                                    @foreach($labHealthStats as $lab => $stats)
                                        <div class="bg-slate-900/50 border border-slate-800/60 rounded-lg p-2 flex flex-col justify-between items-center">
                                            <span class="text-[9px] text-slate-400 font-bold block mb-1.5">{{ $lab }}</span>
                                            
                                            <!-- Radial SVG Ring -->
                                            <div class="relative w-10 h-10 mb-1">
                                                <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                                                    <path class="text-slate-800/80" stroke-width="3" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                                    <path class="{{ $stats['percentage'] >= 90 ? 'text-emerald-500' : ($stats['percentage'] >= 70 ? 'text-sky-500' : 'text-rose-500') }} transition-all duration-500" 
                                                          stroke-dasharray="{{ $stats['percentage'] }}, 100" 
                                                          stroke-width="3.2" 
                                                          stroke-linecap="round" 
                                                          stroke="currentColor" 
                                                          fill="none" 
                                                          d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                                </svg>
                                                <div class="absolute inset-0 flex items-center justify-center">
                                                    <span class="text-[9px] font-extrabold text-slate-200">{{ $stats['percentage'] }}%</span>
                                                </div>
                                            </div>
                                            
                                            <span class="text-[8px] text-slate-550 block">Normal: {{ $stats['normal'] }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            
                            <!-- Features checklist list -->
                            <ul class="space-y-3 text-xs text-slate-300 mt-5">
                                <li class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-indigo-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span>Visualisasi Denah PC 5x6 Layout Grid Lab</span>
                                </li>
                                <li class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-indigo-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span>Multi-Component Check (Storage, Periferal, OS, Kebersihan)</span>
                                </li>
                                <li class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-indigo-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span>Diagram Donat Radial Persentase Kesehatan Lab</span>
                                </li>
                            </ul>
                        </div>
                        
                        <div class="mt-8 border-t border-slate-800/80 pt-5">
                            <a href="{{ url('/lab-checklist') }}" class="text-xs font-bold uppercase tracking-wider text-indigo-400 hover:text-indigo-300 transition inline-flex items-center gap-1.5 group/btn">
                                Buka Checklist PC Lab 
                                <svg class="w-3.5 h-3.5 transform group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-900/80 bg-slate-950/40 backdrop-blur-sm py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-slate-500">
            <p>&copy; {{ date('Y') }} Project Lab. Hak Cipta Dilindungi.</p>
            <div class="flex gap-4">
                <span class="hover:text-slate-450 transition cursor-pointer">Privacy Policy</span>
                <span class="hover:text-slate-450 transition cursor-pointer">Terms of Service</span>
            </div>
        </div>
    </footer>
</body>
</html>
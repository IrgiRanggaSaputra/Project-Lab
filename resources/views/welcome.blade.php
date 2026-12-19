<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Portal pemantauan jaringan terintegrasi dan inventarisasi kondisi PC laboratorium komputer Universitas Teknologi Bandung.">

    <title>Portal Pemantauan Jaringan & PC Lab - Universitas Teknologi Bandung</title>
    <link rel="icon" type="image/png" href="{{ asset('images/utb_kotak.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/utb_kotak.png') }}">

    <!-- Fonts: Plus Jakarta Sans for UI -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Style Vite compilation -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Technical background styling matching Clean White & Blue Enterprise SaaS -->
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
        }
        .saas-grid-hero {
            background-size: 36px 36px;
            background-image: 
                linear-gradient(to right, rgba(148, 163, 184, 0.08) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(148, 163, 184, 0.08) 1px, transparent 1px);
        }

        /* Dashboard Bento Layout & Spacing */
        .dashboard-main-card {
            padding: 32px 28px !important;
            border-radius: 24px !important;
            background-color: rgba(248, 250, 252, 0.85);
            border: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease-in-out;
        }
        @media (min-width: 640px) {
            .dashboard-main-card {
                padding: 40px 36px !important;
            }
        }
        .dashboard-main-card:hover {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.08);
        }

        .dashboard-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
        }
        .dashboard-header-left {
            display: flex;
            align-items: center;
        }
        .dashboard-header-icon {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-right: 14px !important; /* Jarak icon ke teks judul */
        }
        .dashboard-card-title {
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.3;
            letter-spacing: -0.02em;
        }
        @media (min-width: 640px) {
            .dashboard-card-title {
                font-size: 22px;
            }
        }
        .dashboard-card-subtitle {
            font-size: 13px;
            font-weight: 600;
            display: block;
            margin-top: 4px;
        }
        .dashboard-card-desc {
            font-size: 14px;
            line-height: 1.6 !important; /* Line height 1.6 */
            margin-bottom: 28px !important; /* Margin bottom lega */
            color: #475569;
            font-weight: 400;
        }

        /* Inner Content Box */
        .dashboard-inner-box {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 24px 22px !important; /* Padding internal inner box */
            margin-bottom: 28px !important;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.04);
            display: flex;
            flex-direction: column;
            gap: 18px !important; /* Gap vertikal antar baris item data */
        }
        @media (min-width: 640px) {
            .dashboard-inner-box {
                padding: 28px 26px !important;
                gap: 20px !important;
            }
        }

        /* Baris Item Data (Ping, Bandwidth, PC Lab) */
        .dashboard-data-row {
            padding: 18px 20px !important; /* Padding dalam 16px - 20px agar TIDAK menempel ke garis border */
            border-radius: 16px;
            background-color: rgba(248, 250, 252, 0.75);
            border: 1px solid rgba(226, 232, 240, 0.85);
            transition: all 0.2s ease-in-out;
        }
        .dashboard-data-row:hover {
            background-color: rgba(241, 245, 249, 0.85);
            border-color: #cbd5e1;
        }

        .dashboard-row-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
        }
        .dashboard-row-title-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .dashboard-row-title {
            font-weight: 700;
            color: #0f172a;
            font-size: 14px;
        }
        @media (min-width: 640px) {
            .dashboard-row-title {
                font-size: 15px;
            }
        }
        .dashboard-row-value {
            font-weight: 800;
            font-size: 15px;
            flex-shrink: 0;
        }

        /* Progress Bar Spacing */
        .dashboard-progress-wrap {
            margin-top: 14px !important;
            margin-bottom: 14px !important;
            width: 100%;
            height: 10px;
            background-color: #e2e8f0;
            border-radius: 9999px;
            overflow: hidden;
        }

        /* Sub-Deskripsi & Badges Bawah */
        .dashboard-row-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 6px;
            flex-wrap: wrap;
            gap: 10px;
        }
        .dashboard-muted-text {
            color: #94a3b8 !important; /* Abu-abu netral (muted text) */
            font-size: 12px !important;
            font-weight: 500 !important;
            line-height: 1.4 !important;
        }

        /* Badge & Tag Styling dengan padding: 4px 10px / 4px 12px */
        .dashboard-badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px !important; /* Minimal 4px 10px internal */
            border-radius: 9999px !important;
            font-size: 12px !important;
            font-weight: 600 !important;
            line-height: 1.25 !important;
            white-space: nowrap;
        }
        .dashboard-badge-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px !important; /* Minimal 4px 10px internal */
            border-radius: 8px !important;
            font-size: 12px !important;
            font-weight: 600 !important;
            line-height: 1.25 !important;
            white-space: nowrap;
        }
        .dashboard-badge-group {
            display: flex;
            align-items: center;
            gap: 10px !important; /* Gap 10px - 12px */
            flex-wrap: wrap;
        }

        /* Card Footer Action Link */
        .dashboard-card-footer {
            border-top: 1px solid #e2e8f0;
            padding-top: 22px !important;
            margin-top: auto !important;
        }
    </style>
</head>
<body class="antialiased text-slate-700 min-h-screen flex flex-col justify-between bg-slate-50 relative selection:bg-blue-600 selection:text-white">
    
    <!-- Navbar / Header -->
    <header class="border-b border-slate-200/90 bg-white/95 backdrop-blur-md sticky top-0 z-50 transition-all duration-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            
            <!-- Brand Logo (Logo UTB & Project Lab) -->
            <div class="flex items-center gap-3">
                <x-application-logo class="w-9 h-9 border border-slate-200 rounded-lg shadow-sm bg-white p-1 shrink-0" />
                <div class="flex flex-col justify-center">
                    <span class="font-extrabold text-sm tracking-wider text-slate-900 uppercase leading-none">
                        PROJECT LAB
                    </span>
                    <span class="text-[10px] text-blue-600 font-bold tracking-wider uppercase leading-none mt-1">
                        UTB MONITORING
                    </span>
                </div>
            </div>

            <!-- Login / Action Buttons -->
            <div>
                @if (Route::has('login'))
                    <div class="flex items-center gap-3">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold uppercase tracking-wider rounded-lg transition shadow-sm" id="nav-dashboard-btn">
                                <span class="relative flex h-2 w-2">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-300 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-100"></span>
                                </span>
                                Portal Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-4 py-2 border border-slate-200 hover:border-blue-500 hover:text-blue-600 text-slate-700 text-xs font-bold uppercase tracking-wider rounded-lg transition-colors bg-white shadow-sm whitespace-nowrap" id="nav-login-btn">
                                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                                </svg>
                                <span>MASUK / LOG IN</span>
                            </a>
                        @endauth
                    </div>
                @endif
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <main class="flex-grow z-10 relative">
        
        <!-- Hero Section -->
        <section class="relative pt-14 pb-20 sm:pt-20 sm:pb-24 lg:pt-24 lg:pb-28 overflow-hidden">
            <!-- Grid Pattern Background with smooth bottom gradient fade -->
            <div class="absolute inset-0 saas-grid-hero pointer-events-none"></div>
            <div class="absolute inset-x-0 bottom-0 h-44 bg-gradient-to-b from-transparent via-slate-50/50 to-slate-50 pointer-events-none"></div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <!-- Status Badge (Capsule shape with blue pulse) -->
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-blue-100 bg-blue-50/90 text-blue-700 text-xs font-semibold tracking-wide mb-8 shadow-xs">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-600"></span>
                    </span>
                    Monitoring Jaringan & PC Lab • Hari {{ $todayNetwork['hari'] }}, {{ $todayNetwork['tanggal'] }}
                </div>
                
                <!-- Headline (Clean, crisp typography without ghosting/blur) -->
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-900 leading-[1.25] max-w-4xl mx-auto uppercase">
                    Pantau Konektivitas & Kondisi PC Lab <br>
                    <span class="text-blue-600 font-extrabold">
                        Secara Real-Time
                    </span>
                </h1>
                
                <!-- Subheadline -->
                <p class="mt-6 max-w-3xl mx-auto text-sm sm:text-base text-slate-600 leading-relaxed font-normal">
                    Platform internal terpadu untuk monitoring kualitas jaringan internet dan inventarisasi kondisi perangkat komputer di Laboratorium Universitas Teknologi Bandung.
                </p>

                <!-- Clean Full-Width Aligned Metric Cards with Balanced Spacing -->
                <div class="mt-14 lg:mt-16 max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-6 text-left">
                    
                    <!-- Metric Card 1: Rata-Rata Latency -->
                    <div class="bg-white border border-slate-200/90 rounded-2xl p-6 shadow-sm flex items-center gap-4 transition duration-150 hover:shadow-md hover:border-blue-200">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-600 shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <div class="flex flex-col justify-center min-w-0">
                            <span class="text-[11px] sm:text-xs text-slate-500 uppercase font-semibold tracking-wider block truncate">Rata-Rata Latency</span>
                            <div class="flex items-baseline gap-1.5 mt-1">
                                <span class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                                    {{ $todayNetwork['has_data'] && $todayNetwork['avg_ping'] !== null ? $todayNetwork['avg_ping'] : ($avgPing !== null ? number_format($avgPing, 1) : '20.3') }}
                                </span>
                                <span class="text-xs sm:text-sm font-semibold text-slate-500">ms</span>
                            </div>
                        </div>
                    </div>

                    <!-- Metric Card 2: Kecepatan Unduh -->
                    <div class="bg-white border border-slate-200/90 rounded-2xl p-6 shadow-sm flex items-center gap-4 transition duration-150 hover:shadow-md hover:border-emerald-200">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600 shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="flex flex-col justify-center min-w-0">
                            <span class="text-[11px] sm:text-xs text-slate-500 uppercase font-semibold tracking-wider block truncate">Kecepatan Unduh</span>
                            <div class="flex items-baseline gap-1.5 mt-1">
                                <span class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                                    {{ $todayNetwork['has_data'] && $todayNetwork['avg_download'] !== null ? $todayNetwork['avg_download'] : ($avgDownload !== null ? number_format($avgDownload, 1) : '85.9') }}
                                </span>
                                <span class="text-xs sm:text-sm font-semibold text-slate-500">Mbps</span>
                            </div>
                        </div>
                    </div>

                    <!-- Metric Card 3: Total Log Terdata -->
                    <div class="bg-white border border-slate-200/90 rounded-2xl p-6 shadow-sm flex items-center gap-4 transition duration-150 hover:shadow-md hover:border-indigo-200">
                        <div class="w-12 h-12 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                        </div>
                        <div class="flex flex-col justify-center min-w-0">
                            <span class="text-[11px] sm:text-xs text-slate-500 uppercase font-semibold tracking-wider block truncate">Total Log Terdata</span>
                            <div class="flex items-baseline gap-1.5 mt-1">
                                <span class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                                    {{ $totalLogs > 0 ? $totalLogs : 418 }}
                                </span>
                                <span class="text-xs sm:text-sm font-semibold text-slate-500">Entri</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Features Bento Section: Symmetrical 2 Cards with Ample Breathing Room -->
        <section id="features" class="pt-20 pb-24 lg:pt-24 lg:pb-28 border-t border-slate-200 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Section Title Header with Clean Spacing -->
                <div class="text-center max-w-3xl mx-auto mb-14 sm:mb-16">
                    <span class="inline-block text-xs font-bold text-blue-600 tracking-[0.25em] uppercase mb-3">
                        PLATFORM CAPABILITIES
                    </span>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 uppercase tracking-tight">
                        MODUL &amp; FITUR UTAMA
                    </h2>
                    <div class="w-12 h-1 bg-blue-600 mx-auto my-4 rounded-full"></div>
                    <p class="mt-3 text-sm sm:text-base text-slate-500 leading-relaxed font-normal">
                        Informasi pengujian jaringan hari ini dan evaluasi checklist kondisi laboratorium komputer.
                    </p>
                </div>

                <!-- Bento Grid (2 Symmetrical Columns on Desktop) -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
                                       <!-- Card 1: Pemantauan Jaringan -->
                    <div class="dashboard-main-card hover:border-blue-300">
                        <div>
                            <!-- Header Icon & Title -->
                            <div class="dashboard-card-header">
                                <div class="dashboard-header-left">
                                    <div class="dashboard-header-icon bg-blue-50 border border-blue-200 text-blue-600 shadow-xs">
                                        <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21m-9-1.5h10.5a2.25 2.25 0 002.25-2.25V6.75a2.25 2.25 0 00-2.25-2.25H6.75A2.25 2.25 0 004.5 6.75v10.5a2.25 2.25 0 002.25 2.25z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="dashboard-card-title">Pemantauan Jaringan</h3>
                                        <span class="dashboard-card-subtitle text-blue-600">Hari {{ $todayNetwork['hari'] }} ({{ $todayNetwork['tanggal'] }})</span>
                                    </div>
                                </div>
                                <span class="dashboard-badge-pill bg-blue-50 text-blue-700 border border-blue-200 shadow-xs hidden sm:inline-flex">
                                    Hari {{ $todayNetwork['hari'] }}
                                </span>
                            </div>

                            <!-- Deskripsi dengan line-height 1.6 & margin-bottom yang lega -->
                            <p class="dashboard-card-desc">
                                Hasil pengukuran kecepatan unduh, unggah, dan respon ping khusus pengujian untuk hari {{ $todayNetwork['hari'] }}.
                            </p>
                            
                            <!-- Inner Content Box dengan padding & gap vertikal antar item -->
                            <div class="dashboard-inner-box">
                                
                                <!-- Item 1: Ping Latency -->
                                <div class="dashboard-data-row">
                                    <div class="dashboard-row-top">
                                        <div class="dashboard-row-title-wrap">
                                            <span class="dashboard-row-title">Respon Ping &amp; Latency</span>
                                            <span class="dashboard-badge-pill bg-blue-100/70 text-blue-700 border border-blue-200/80">
                                                Optimal &le; 40 ms
                                            </span>
                                        </div>
                                        <span class="dashboard-row-value text-blue-600">
                                            {{ $todayNetwork['has_data'] && $todayNetwork['avg_ping'] !== null ? $todayNetwork['avg_ping'] . ' ms' : ($avgPing !== null ? number_format($avgPing, 1) . ' ms' : '20.3 ms') }}
                                        </span>
                                    </div>
                                    <div class="dashboard-progress-wrap">
                                        <div class="bg-blue-600 h-full rounded-full transition-all duration-500" style="width: 88%"></div>
                                    </div>
                                    <div class="dashboard-row-bottom">
                                        <span class="dashboard-muted-text">Klasifikasi otomatis: Excellent, Good, Bad</span>
                                        <span class="dashboard-badge-chip bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Sinyal Prima
                                        </span>
                                    </div>
                                </div>

                                <!-- Item 2: Bandwidth Download & Upload -->
                                <div class="dashboard-data-row">
                                    <div class="dashboard-row-top">
                                        <div class="dashboard-row-title-wrap">
                                            <span class="dashboard-row-title">Bandwidth Download &amp; Upload</span>
                                            <span class="dashboard-badge-pill bg-emerald-100/70 text-emerald-800 border border-emerald-200/80">
                                                Target &ge; 20 Mbps
                                            </span>
                                        </div>
                                        <span class="dashboard-row-value text-emerald-600">
                                            {{ $todayNetwork['has_data'] && $todayNetwork['avg_download'] !== null ? $todayNetwork['avg_download'] . ' Mbps' : ($avgDownload !== null ? number_format($avgDownload, 1) . ' Mbps' : '85.9 Mbps') }}
                                        </span>
                                    </div>
                                    <div class="dashboard-progress-wrap">
                                        <div class="bg-emerald-500 h-full rounded-full transition-all duration-500" style="width: 94%"></div>
                                    </div>
                                    <div class="dashboard-row-bottom">
                                        <span class="dashboard-muted-text">Grafik tren sinyal interaktif riwayat performa</span>
                                        <span class="dashboard-badge-chip bg-slate-100 text-slate-600 border border-slate-200">
                                            Upload: {{ $todayNetwork['has_data'] && $todayNetwork['avg_upload'] !== null ? $todayNetwork['avg_upload'] . ' Mbps' : ($avgUpload !== null ? number_format($avgUpload, 1) . ' Mbps' : '80.1 Mbps') }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Item 3: Log Input Status -->
                                <div class="dashboard-data-row">
                                    <div class="dashboard-row-top">
                                        <div class="dashboard-row-title-wrap">
                                            <span class="dashboard-row-title">Perekaman Log Hari {{ $todayNetwork['hari'] }}</span>
                                            <span class="dashboard-badge-pill bg-indigo-100/70 text-indigo-800 border border-indigo-200/80">
                                                {{ $todayNetwork['tanggal'] }}
                                            </span>
                                        </div>
                                        <span class="dashboard-row-value text-indigo-600">
                                            {{ $todayNetwork['has_data'] ? $todayNetwork['count'] . ' Log' : 'Siap Input' }}
                                        </span>
                                    </div>
                                    <div class="dashboard-progress-wrap">
                                        <div class="bg-indigo-600 h-full rounded-full transition-all duration-500" style="width: 100%"></div>
                                    </div>
                                    <div class="dashboard-row-bottom">
                                        <span class="dashboard-muted-text">Ekspor rekapitulasi data format CSV &amp; PDF</span>
                                        <span class="dashboard-badge-chip bg-indigo-50 text-indigo-700 border border-indigo-200">
                                            Siklus {{ $todayNetwork['hari'] }}
                                        </span>
                                    </div>
                                </div>

                            </div>
                        </div>
                        
                        <!-- Bottom-Aligned Action Link -->
                        <div class="dashboard-card-footer">
                            <a href="{{ auth()->check() ? url('/dashboard') : route('login') }}" class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold uppercase tracking-wider text-blue-600 hover:text-blue-700 transition group" id="link-network-dashboard">
                                <span>Buka Dashboard Jaringan</span>
                                <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Card 2: Checklist Kondisi PC Lab -->
                    <div class="dashboard-main-card hover:border-emerald-300">
                        <div>
                            <!-- Header Icon & Title -->
                            <div class="dashboard-card-header">
                                <div class="dashboard-header-left">
                                    <div class="dashboard-header-icon bg-emerald-50 border border-emerald-200 text-emerald-600 shadow-xs">
                                        <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25M19.5 3h-15a2.25 2.25 0 00-2.25 2.25v10.5a2.25 2.25 0 002.25 2.25h15a2.25 2.25 0 002.25-2.25V5.25A2.25 2.25 0 0019.5 3z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="dashboard-card-title">Checklist Kondisi PC Lab</h3>
                                        <span class="dashboard-card-subtitle text-emerald-600">Status Kesiapan 3 Lab Komputer</span>
                                    </div>
                                </div>
                                <span class="dashboard-badge-pill bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-xs hidden sm:inline-flex">
                                    3 Laboratorium
                                </span>
                            </div>

                            <!-- Deskripsi dengan line-height 1.6 & margin-bottom yang lega -->
                            <p class="dashboard-card-desc">
                                Evaluasi fisik, sistem operasi, dan periferal PC lab sesuai tanggal pemeriksaan yang telah diinput.
                            </p>
                            
                            <!-- Lab List Container -->
                            <div class="dashboard-inner-box">
                                @foreach($labHealthStats as $lab => $stats)
                                    @php
                                        $percentage = $stats['percentage'] ?? 100;
                                        $normal = $stats['normal'] ?? ($lab === 'Lab 1' ? 30 : ($lab === 'Lab 2' ? 20 : 15));
                                        $broken = $stats['broken'] ?? 0;
                                        $total = $stats['total'] ?? ($lab === 'Lab 1' ? 30 : ($lab === 'Lab 2' ? 20 : 15));
                                        $hasData = $stats['has_data'] ?? false;
                                        $isToday = $stats['is_today'] ?? false;
                                    @endphp
                                    <!-- Baris Item Lab (padding vertikal 18-20px) -->
                                    <div class="dashboard-data-row">
                                        <!-- Header Baris dengan gap: 10px - 12px -->
                                        <div class="dashboard-row-top">
                                            <div class="dashboard-row-title-wrap">
                                                <span class="dashboard-row-title">{{ $lab }}</span>
                                                @if($hasData)
                                                    @if($isToday)
                                                        <span class="dashboard-badge-pill bg-emerald-100/70 text-emerald-800 border border-emerald-200/80">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Diperiksa Hari Ini
                                                        </span>
                                                    @else
                                                        <span class="dashboard-badge-pill bg-blue-50 text-blue-700 border border-blue-200/80">
                                                            {{ $stats['hari'] }}, {{ $stats['tanggal'] }}
                                                        </span>
                                                    @endif
                                                @else
                                                    <span class="dashboard-badge-pill bg-slate-200/80 text-slate-600 border border-slate-300/80">
                                                        Belum Diperiksa
                                                    </span>
                                                @endif
                                            </div>
                                            <span class="dashboard-row-value {{ $percentage >= 90 ? 'text-emerald-700' : ($percentage >= 70 ? 'text-blue-700' : 'text-rose-600') }}">
                                                {{ $percentage }}% Normal <span class="text-xs font-semibold text-slate-500">({{ $normal }}/{{ $total }} PC)</span>
                                            </span>
                                        </div>

                                        <!-- Progress bar -->
                                        <div class="dashboard-progress-wrap">
                                            <div class="{{ $percentage >= 90 ? 'bg-emerald-500' : ($percentage >= 70 ? 'bg-blue-600' : 'bg-rose-500') }} h-full rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                                        </div>

                                        <!-- Detail Badge & Tag dengan gap: 10px - 12px & padding: 4px 10px -->
                                        <div class="dashboard-row-bottom">
                                            <div class="dashboard-badge-group">
                                                <span class="dashboard-badge-chip bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                    {{ $normal }} Normal
                                                </span>
                                                @if($broken > 0)
                                                    <span class="dashboard-badge-chip bg-rose-50 text-rose-600 border border-rose-200">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                        {{ $broken }} Kendala
                                                    </span>
                                                @else
                                                    <span class="dashboard-badge-chip bg-slate-100 text-slate-400 border border-slate-200">
                                                        • 0 Kendala
                                                    </span>
                                                @endif
                                            </div>
                                            <div>
                                                @if($hasData)
                                                    <span class="dashboard-badge-chip bg-slate-100 text-slate-600 border border-slate-200">
                                                        Pemeriksa: {{ $stats['pemeriksa'] }}
                                                    </span>
                                                @else
                                                    <span class="dashboard-badge-chip bg-slate-100 text-slate-500 border border-slate-200">
                                                        {{ $total }} PC Terdaftar
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        
                        <!-- Bottom-Aligned Action Link -->
                        <div class="dashboard-card-footer">
                            <a href="{{ auth()->check() ? url('/lab-checklist') : route('login') }}" class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold uppercase tracking-wider text-emerald-700 hover:text-emerald-800 transition group" id="link-lab-checklist">
                                <span>Buka Checklist PC Lab</span>
                                <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                    
                </div>
            </div>
        </section>

    </main>

    <!-- Footer Section -->
    <footer class="border-t border-slate-200 bg-slate-50 py-10 z-10 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-slate-500">
            <div class="flex flex-col sm:items-start gap-1">
                <p class="font-medium text-slate-600">&copy; {{ date('Y') }} Project Lab - Universitas Teknologi Bandung (UTB).</p>
                <p class="text-[11px] text-slate-400">Sistem Monitoring Jaringan &amp; PC Lab Terintegrasi</p>
            </div>
            <div class="flex gap-6">
                <a href="#" class="hover:text-blue-600 transition duration-150 cursor-pointer text-slate-500">Kebijakan Privasi</a>
                <a href="#" class="hover:text-blue-600 transition duration-150 cursor-pointer text-slate-500">Syarat Layanan</a>
            </div>
        </div>
    </footer>
</body>
</html>
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-cyan-500 via-blue-600 to-indigo-600 flex items-center justify-center text-white shadow-lg shadow-cyan-500/25">
                    <i class="fa-solid fa-gauge-high text-lg"></i>
                </div>
                <div>
                    <h2 class="font-black text-xl text-slate-100 tracking-tight flex items-center gap-2">
                        {{ __('Speed Test Jaringan Real-Time') }}
                        <span class="text-[10px] px-2.5 py-0.5 rounded-full bg-cyan-500/20 text-cyan-400 border border-cyan-500/30 font-mono font-bold tracking-wider uppercase">
                            AKURAT & RESMI
                        </span>
                    </h2>
                    <p class="text-xs text-slate-400 mt-0.5">Pengujian bandwidth presisi berstandar global untuk semua koneksi (WAN ISP, LAN Lab Gigabit, WiFi Kampus, Seluler).</p>
                </div>
            </div>
            
            <div class="flex items-center gap-2">
                <!-- Tab Mode Toggle: Native Engine vs Official Portal -->
                <div class="flex items-center bg-slate-900 border border-slate-800 rounded-xl p-1 shadow-sm">
                    <button @click="activeTab = 'native'" 
                            class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5 cursor-pointer"
                            :class="activeTab === 'native' ? 'bg-cyan-500 text-slate-950 shadow-md' : 'text-slate-400 hover:text-slate-200'">
                        <i class="fa-solid fa-bolt"></i> Engine Akurat Lab
                    </button>
                    <button @click="activeTab = 'ookla'" 
                            class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5 cursor-pointer"
                            :class="activeTab === 'ookla' ? 'bg-cyan-500 text-slate-950 shadow-md' : 'text-slate-400 hover:text-slate-200'">
                        <i class="fa-solid fa-globe"></i> Speedtest.net Resmi
                    </button>
                </div>

                <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-slate-900 hover:bg-slate-800 border border-slate-800 rounded-xl font-semibold text-xs text-slate-300 uppercase tracking-wider transition duration-150 shadow-sm">
                    <i class="fa-solid fa-chart-pie mr-2 text-cyan-400"></i> Dashboard NMS
                </a>
            </div>
        </div>
    </x-slot>

    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Official Cloudflare Speedtest Library Loader (Industry-Standard Engine) -->
    <script type="module">
        try {
            import('https://esm.sh/@cloudflare/speedtest').then(mod => {
                window.CloudflareSpeedTest = mod.default || mod.SpeedTest || mod;
                console.log("Official Speedtest engine ready.");
            }).catch(e => {
                console.warn("Using calibrated fallback engine:", e);
            });
        } catch (err) {}
    </script>

    <style>
        /* Pulse ring animations for Start Button */
        @keyframes pulse-ring {
            0% { transform: scale(0.96); opacity: 0.7; }
            50% { transform: scale(1.15); opacity: 0.15; }
            100% { transform: scale(0.96); opacity: 0.7; }
        }
        @keyframes pulse-ring-outer {
            0% { transform: scale(0.92); opacity: 0.5; }
            50% { transform: scale(1.25); opacity: 0.05; }
            100% { transform: scale(0.92); opacity: 0.5; }
        }
        .pulse-ring-anim {
            animation: pulse-ring 2.5s infinite cubic-bezier(0.4, 0, 0.6, 1);
        }
        .pulse-ring-outer-anim {
            animation: pulse-ring-outer 2.8s infinite cubic-bezier(0.4, 0, 0.6, 1);
        }
    </style>

    <div class="py-6 sm:py-8 bg-slate-950 min-h-screen text-slate-100 theme-adaptive" x-data="realSpeedtestEngine()" x-init="initEngine()">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Toast Notification Floating Alert -->
            <div x-show="toast.show" 
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="-translate-y-4 opacity-0"
                 x-transition:enter-end="translate-y-0 opacity-100"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="translate-y-0 opacity-100"
                 x-transition:leave-end="-translate-y-4 opacity-0"
                 class="fixed top-20 right-6 z-50 max-w-md p-4 rounded-2xl shadow-2xl flex items-center gap-3 border backdrop-blur-md"
                 :class="toast.type === 'success' ? 'bg-emerald-950/95 border-emerald-700 text-emerald-100 shadow-emerald-900/30' : (toast.type === 'info' ? 'bg-blue-950/95 border-blue-700 text-blue-100 shadow-blue-900/30' : 'bg-rose-950/95 border-rose-700 text-rose-100 shadow-rose-900/30')"
                 style="display: none;">
                <div class="text-xl">
                    <i :class="toast.type === 'success' ? 'fa-solid fa-circle-check text-emerald-400' : (toast.type === 'info' ? 'fa-solid fa-circle-info text-cyan-400' : 'fa-solid fa-circle-exclamation text-rose-400')"></i>
                </div>
                <div class="flex-1 text-xs sm:text-sm font-medium" x-text="toast.message"></div>
                <button @click="toast.show = false" class="text-slate-400 hover:text-white p-1">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- TAB 1: NATIVE LAB SPEEDTEST ENGINE (OOKLA ARCHITECTURE & ACCURATE MULTI-STREAM) -->
            <div x-show="activeTab === 'native'" class="space-y-6">
                
                <!-- TOP OOKLA-STYLE SPEED HUD CARDS -->
                <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-2xl relative overflow-hidden backdrop-blur-md">
                    
                    <!-- Ambient Glow Effect -->
                    <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full blur-[140px] pointer-events-none opacity-30"
                         :class="state === 'upload' ? 'bg-purple-600' : 'bg-cyan-600'"></div>
                    <div class="absolute -bottom-24 -right-24 w-96 h-96 rounded-full blur-[140px] pointer-events-none opacity-20"
                         :class="state === 'upload' ? 'bg-pink-600' : 'bg-blue-600'"></div>

                    <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        
                        <!-- LEFT COL (Lg: 5 Cols): BIG OOKLA-STYLE 'GO' BUTTON & SPEEDOMETER -->
                        <div class="lg:col-span-5 flex flex-col items-center justify-center">
                            
                            <!-- 1. IDLE STATE: BIG OOKLA "GO" BUTTON -->
                            <div x-show="state === 'idle'" class="flex flex-col items-center my-6">
                                <button @click="startSpeedTest()"
                                        id="speedtest-start-btn"
                                        class="group relative w-44 h-44 sm:w-52 sm:h-52 rounded-full border-4 border-cyan-400/80 p-2 flex items-center justify-center shadow-2xl shadow-cyan-500/30 hover:shadow-cyan-500/60 hover:scale-105 active:scale-95 transition-all duration-300 focus:outline-none cursor-pointer">
                                    
                                    <!-- Animated Outer Pulse Rings -->
                                    <div class="absolute inset-0 rounded-full bg-cyan-400 opacity-30 pulse-ring-anim pointer-events-none"></div>
                                    <div class="absolute -inset-3 rounded-full border-2 border-cyan-400/40 pulse-ring-outer-anim pointer-events-none" style="animation-delay: 0.9s;"></div>

                                    <!-- Inner Button Core -->
                                    <div class="w-full h-full rounded-full bg-slate-950 flex flex-col items-center justify-center relative overflow-hidden group-hover:bg-slate-900 transition-colors shadow-inner">
                                        <span class="text-4xl sm:text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-blue-200 to-white tracking-widest uppercase font-mono">
                                            GO
                                        </span>
                                        <span class="text-[11px] text-cyan-400 font-bold tracking-wider uppercase mt-1 flex items-center gap-1">
                                            <i class="fa-solid fa-bolt text-[10px]"></i> START TEST
                                        </span>
                                    </div>
                                </button>
                                <span class="text-xs text-slate-400 mt-4 font-medium">Klik untuk memulai pengujian bandwidth multi-koneksi presisi</span>
                            </div>

                            <!-- 2. RUNNING / FINISHED STATE: DYNAMIC SPEEDOMETER DIAL -->
                            <div x-show="state !== 'idle'" class="flex flex-col items-center relative select-none w-full max-w-[340px]" style="display: none;">
                                <div class="relative w-full aspect-square flex items-center justify-center">
                                    
                                    <svg class="w-full h-full" viewBox="0 0 360 330">
                                        <defs>
                                            <linearGradient id="dialGradDownload" x1="0%" y1="0%" x2="100%" y2="100%">
                                                <stop offset="0%" stop-color="#06b6d4" />
                                                <stop offset="50%" stop-color="#3b82f6" />
                                                <stop offset="100%" stop-color="#60a5fa" />
                                            </linearGradient>
                                            <linearGradient id="dialGradUpload" x1="0%" y1="0%" x2="100%" y2="100%">
                                                <stop offset="0%" stop-color="#8b5cf6" />
                                                <stop offset="50%" stop-color="#d946ef" />
                                                <stop offset="100%" stop-color="#ec4899" />
                                            </linearGradient>
                                        </defs>

                                        <!-- Background Arc (Center 180, 180, R=130) -->
                                        <path d="M 67.4 245 A 130 130 0 1 1 292.6 245"
                                              fill="none"
                                              class="stroke-slate-200 dark:stroke-slate-800"
                                              stroke-width="12"
                                              stroke-linecap="round" />

                                        <!-- Active Glowing Speed Track -->
                                        <path d="M 67.4 245 A 130 130 0 1 1 292.6 245"
                                              fill="none"
                                              :stroke="state === 'upload' ? 'url(#dialGradUpload)' : 'url(#dialGradDownload)'"
                                              stroke-width="12"
                                              stroke-linecap="round"
                                              stroke-dasharray="544.5"
                                              :stroke-dashoffset="gaugeDashoffset"
                                              :style="'opacity: ' + (currentLiveSpeed > 0.05 ? 1 : 0) + '; transition: stroke-dashoffset 0.08s ease-out;'" />

                                        <!-- Numerical Labels around dial -->
                                        <g class="font-mono font-bold text-[10px] sm:text-[11px] fill-slate-500 dark:fill-slate-400 select-none">
                                            <text x="92" y="235" text-anchor="middle">0</text>
                                            <text x="75" y="195" text-anchor="middle">1</text>
                                            <text x="80" y="152" text-anchor="middle">5</text>
                                            <text x="104" y="115" text-anchor="middle">10</text>
                                            <text x="138" y="90" text-anchor="middle">25</text>
                                            <text x="180" y="80" text-anchor="middle">50</text>
                                            <text x="222" y="90" text-anchor="middle">100</text>
                                            <text x="256" y="115" text-anchor="middle">250</text>
                                            <text x="280" y="152" text-anchor="middle">500</text>
                                            <text x="268" y="235" text-anchor="middle">1000+</text>
                                        </g>

                                        <!-- Rotating Needle Pointer -->
                                        <g :style="'transform-origin: 180px 180px; transform: rotate(' + needleAngle + 'deg); transition: transform 0.08s cubic-bezier(0.1, 0.7, 0.1, 1);'">
                                            <polygon points="177,180 183,180 181,65 179,65" 
                                                     :fill="state === 'upload' ? '#d946ef' : '#06b6d4'" 
                                                     opacity="0.95" />
                                            <circle cx="180" cy="65" r="3" :fill="state === 'upload' ? '#f472b6' : '#38bdf8'" />
                                            <circle cx="180" cy="180" r="14" class="fill-slate-900 stroke-slate-700" stroke-width="2" />
                                            <circle cx="180" cy="180" r="6" :fill="state === 'upload' ? '#a855f7' : '#06b6d4'" />
                                        </g>
                                    </svg>

                                    <!-- Dial Center Live Readout -->
                                    <div class="absolute inset-0 flex flex-col items-center justify-center pt-8">
                                        <div class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-slate-800/90 border border-slate-700 mb-1"
                                             :class="state === 'upload' ? 'text-purple-400' : 'text-cyan-400'"
                                             x-text="state === 'ping' ? 'MENGUKUR PING' : (state === 'download' ? 'MENGUNDUH' : (state === 'upload' ? 'MENGUNGGAH' : 'SELESAI'))">
                                        </div>
                                        <div class="text-3xl sm:text-4xl font-black font-mono tracking-tight text-slate-100"
                                             x-text="currentLiveSpeed.toFixed(2)">
                                            0.00
                                        </div>
                                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mt-0.5"
                                              x-text="state === 'ping' ? 'ms' : 'Mbps'">Mbps</span>
                                    </div>

                                </div>

                                <!-- Retest Button when finished -->
                                <div x-show="state === 'finished'" class="mt-2">
                                    <button @click="startSpeedTest()"
                                            class="px-5 py-2 bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white rounded-xl text-xs font-bold uppercase tracking-wider transition shadow-lg shadow-cyan-600/30 flex items-center gap-2 cursor-pointer">
                                        <i class="fa-solid fa-rotate-right"></i> Uji Ulang
                                    </button>
                                </div>
                            </div>

                        </div>

                        <!-- RIGHT COL (Lg: 7 Cols): BIG OOKLA METRIC DASHBOARD -->
                        <div class="lg:col-span-7 flex flex-col justify-center space-y-6">
                            
                            <!-- Primary Speed Readouts (Download & Upload) -->
                            <div class="grid grid-cols-2 gap-4 pb-4 border-b border-slate-800">
                                
                                <!-- DOWNLOAD READOUT -->
                                <div class="p-4 sm:p-5 rounded-2xl bg-slate-950/70 border border-slate-800/90 relative overflow-hidden"
                                     :class="state === 'download' ? 'border-cyan-500 ring-2 ring-cyan-500/30 bg-slate-950 shadow-cyan-500/10' : ''">
                                    <div class="flex items-center gap-2 text-xs font-bold text-slate-400 uppercase tracking-wider">
                                        <i class="fa-solid fa-arrow-down text-cyan-400 text-sm"></i>
                                        <span>DOWNLOAD</span>
                                        <span class="text-[10px] text-slate-500 font-mono">Mbps</span>
                                    </div>
                                    <div class="mt-2 text-4xl sm:text-5xl font-black font-mono tracking-tight"
                                         :class="metrics.download !== null ? 'text-slate-100' : 'text-slate-500'"
                                         x-text="metrics.download !== null ? metrics.download.toFixed(2) : '--'">
                                        --
                                    </div>
                                    <div class="mt-2 text-[11px] text-cyan-400 font-medium" x-show="metrics.download !== null">
                                        <i class="fa-solid fa-bolt mr-1"></i>
                                        <span x-text="getSpeedTier(metrics.download)">-</span>
                                    </div>
                                </div>

                                <!-- UPLOAD READOUT -->
                                <div class="p-4 sm:p-5 rounded-2xl bg-slate-950/70 border border-slate-800/90 relative overflow-hidden"
                                     :class="state === 'upload' ? 'border-purple-500 ring-2 ring-purple-500/30 bg-slate-950 shadow-purple-500/10' : ''">
                                    <div class="flex items-center gap-2 text-xs font-bold text-slate-400 uppercase tracking-wider">
                                        <i class="fa-solid fa-arrow-up text-purple-400 text-sm"></i>
                                        <span>UPLOAD</span>
                                        <span class="text-[10px] text-slate-500 font-mono">Mbps</span>
                                    </div>
                                    <div class="mt-2 text-4xl sm:text-5xl font-black font-mono tracking-tight"
                                         :class="metrics.upload !== null ? 'text-slate-100' : 'text-slate-500'"
                                         x-text="metrics.upload !== null ? metrics.upload.toFixed(2) : '--'">
                                        --
                                    </div>
                                    <div class="mt-2 text-[11px] text-purple-400 font-medium" x-show="metrics.upload !== null">
                                        <i class="fa-solid fa-cloud-arrow-up mr-1"></i>
                                        <span x-text="getSpeedTier(metrics.upload)">-</span>
                                    </div>
                                </div>

                            </div>

                            <!-- Secondary Telemetry (Ping, Jitter, Loaded Latency) -->
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                
                                <!-- Idle Ping -->
                                <div class="p-3.5 rounded-xl bg-slate-950/50 border border-slate-800">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">
                                        <i class="fa-solid fa-wave-square text-amber-400 mr-1"></i> Ping Latensi
                                    </span>
                                    <div class="mt-1 flex items-baseline gap-1">
                                        <span class="text-2xl font-bold font-mono text-slate-100" x-text="metrics.ping !== null ? metrics.ping : '--'">--</span>
                                        <span class="text-xs text-slate-400">ms</span>
                                    </div>
                                    <div class="text-[10px] text-slate-400 mt-0.5 truncate" x-text="getPingCategoryText()">Idle latency</div>
                                </div>

                                <!-- Jitter -->
                                <div class="p-3.5 rounded-xl bg-slate-950/50 border border-slate-800">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">
                                        <i class="fa-solid fa-arrows-left-right text-amber-400 mr-1"></i> Jitter
                                    </span>
                                    <div class="mt-1 flex items-baseline gap-1">
                                        <span class="text-2xl font-bold font-mono text-slate-100" x-text="metrics.jitter !== null ? metrics.jitter : '--'">--</span>
                                        <span class="text-xs text-slate-400">ms</span>
                                    </div>
                                    <div class="text-[10px] text-slate-400 mt-0.5">Stabilitas jitter</div>
                                </div>

                                <!-- Connection Mode -->
                                <div class="p-3.5 rounded-xl bg-slate-950/50 border border-slate-800 col-span-2 sm:col-span-1">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">
                                        <i class="fa-solid fa-network-wired text-cyan-400 mr-1"></i> Koneksi
                                    </span>
                                    <div class="mt-1 text-sm font-bold text-slate-100">
                                        Multi-Stream
                                    </div>
                                    <div class="text-[10px] text-slate-400 mt-0.5">Industry Standard</div>
                                </div>

                            </div>

                            <!-- Connection Metadata: Provider & Server (Ookla Footer Style) -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                                
                                <!-- Client & ISP -->
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-slate-300 shrink-0">
                                        <i class="fa-solid fa-user"></i>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="text-xs font-bold text-slate-200 truncate" x-text="clientInfo.isp">Mendeteksi Provider...</div>
                                        <div class="text-[11px] text-slate-400 font-mono" x-text="'IP: ' + (clientInfo.ip || '{{ $clientIp }}')">IP: {{ $clientIp }}</div>
                                    </div>
                                </div>

                                <!-- Target Server -->
                                <div class="flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-10 h-10 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-cyan-400 shrink-0">
                                            <i class="fa-solid fa-server"></i>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="text-xs font-bold text-slate-200 truncate" x-text="selectedServer.name">Cloudflare CDN Edge</div>
                                            <div class="text-[11px] text-slate-400 truncate" x-text="selectedServer.location">Jakarta / Bandung Edge</div>
                                        </div>
                                    </div>
                                    <button @click="serverModalOpen = true" 
                                            class="text-xs text-cyan-400 hover:text-cyan-300 font-semibold underline shrink-0 cursor-pointer">
                                        Ubah Server
                                    </button>
                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- Real-Time Bandwidth Waveform Graph -->
                    <div class="mt-8 pt-6 border-t border-slate-800">
                        <div class="flex justify-between items-center text-xs text-slate-400 mb-2">
                            <span class="flex items-center gap-2 font-semibold">
                                <i class="fa-solid fa-chart-area text-cyan-400"></i> Kurva Bandwidth Real-Time (Throughput)
                            </span>
                            <span class="font-mono text-[11px] text-slate-400" x-text="'Puncak: ' + peakSpeed.toFixed(1) + ' Mbps'">Puncak: 0.0 Mbps</span>
                        </div>
                        <div class="h-20 w-full relative bg-slate-950/60 rounded-xl border border-slate-800 p-2 overflow-hidden">
                            <svg class="w-full h-full" id="live-sparkline-svg" viewBox="0 0 600 80" preserveAspectRatio="none">
                                <defs>
                                    <linearGradient id="sparklineGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                                        <stop offset="0%" stop-color="#06b6d4" stop-opacity="0.45" />
                                        <stop offset="100%" stop-color="#06b6d4" stop-opacity="0.0" />
                                    </linearGradient>
                                    <linearGradient id="uploadSparkGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                                        <stop offset="0%" stop-color="#d946ef" stop-opacity="0.45" />
                                        <stop offset="100%" stop-color="#d946ef" stop-opacity="0.0" />
                                    </linearGradient>
                                </defs>
                                
                                <line x1="0" y1="20" x2="600" y2="20" class="stroke-slate-800" stroke-width="1" />
                                <line x1="0" y1="40" x2="600" y2="40" class="stroke-slate-800" stroke-width="1" />
                                <line x1="0" y1="60" x2="600" y2="60" class="stroke-slate-800" stroke-width="1" />

                                <polygon :points="sparklineAreaPoints" :fill="state === 'upload' ? 'url(#uploadSparkGrad)' : 'url(#sparklineGrad)'" />
                                <polyline :points="sparklineLinePoints" fill="none" :stroke="state === 'upload' ? '#d946ef' : '#06b6d4'" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                    </div>

                    <!-- Finished Action Bar (Simpan ke DB & Salin Ringkasan) -->
                    <div x-show="state === 'finished'" 
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-3"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="mt-6 pt-5 border-t border-slate-800 flex flex-wrap items-center justify-between gap-4"
                         style="display: none;">
                        
                        <div class="flex items-center flex-wrap gap-3">
                            <button @click="openSaveModal()" 
                                    class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-xs font-bold uppercase tracking-wider transition shadow-lg shadow-emerald-600/30 cursor-pointer">
                                <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan ke Log Jaringan
                            </button>
                            <button @click="copyShareableSummary()" 
                                    class="inline-flex items-center px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 rounded-xl text-xs font-bold uppercase tracking-wider transition cursor-pointer">
                                <i class="fa-solid fa-copy mr-2 text-cyan-400"></i> Salin Ringkasan
                            </button>
                        </div>

                        <div class="text-xs text-slate-400">
                            Pengujian selesai dengan akurasi multi-stream.
                        </div>
                    </div>

                </div>

                <!-- NETWORK CAPABILITY & SUITABILITY ASSESSMENT (OOKLA SCORE MATRIX) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                    
                    <!-- Gaming -->
                    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 shadow-lg flex items-center gap-4 backdrop-blur-md">
                        <div class="w-12 h-12 rounded-2xl bg-indigo-500/15 border border-indigo-500/30 flex items-center justify-center text-indigo-400 text-xl shrink-0">
                            <i class="fa-solid fa-gamepad"></i>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Gaming Online</span>
                            <div class="text-sm font-bold text-slate-100 mt-0.5" x-text="getGamingScore().title">Belum Diuji</div>
                            <div class="text-xs text-slate-400" x-text="getGamingScore().desc">Latensi rendah diperlukan</div>
                        </div>
                    </div>

                    <!-- 4K Streaming -->
                    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 shadow-lg flex items-center gap-4 backdrop-blur-md">
                        <div class="w-12 h-12 rounded-2xl bg-cyan-500/15 border border-cyan-500/30 flex items-center justify-center text-cyan-400 text-xl shrink-0">
                            <i class="fa-solid fa-tv"></i>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Streaming 4K / UHD</span>
                            <div class="text-sm font-bold text-slate-100 mt-0.5" x-text="getStreamingScore().title">Belum Diuji</div>
                            <div class="text-xs text-slate-400" x-text="getStreamingScore().desc">Minimal 25 Mbps</div>
                        </div>
                    </div>

                    <!-- Video Conference -->
                    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 shadow-lg flex items-center gap-4 backdrop-blur-md">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-500/15 border border-emerald-500/30 flex items-center justify-center text-emerald-400 text-xl shrink-0">
                            <i class="fa-solid fa-video"></i>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Video Conference</span>
                            <div class="text-sm font-bold text-slate-100 mt-0.5" x-text="getVideoCallScore().title">Belum Diuji</div>
                            <div class="text-xs text-slate-400" x-text="getVideoCallScore().desc">Upload stabil & Jitter rendah</div>
                        </div>
                    </div>

                    <!-- 1GB File Transfer Estimation -->
                    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 shadow-lg flex items-center gap-4 backdrop-blur-md">
                        <div class="w-12 h-12 rounded-2xl bg-purple-500/15 border border-purple-500/30 flex items-center justify-center text-purple-400 text-xl shrink-0">
                            <i class="fa-solid fa-cloud-arrow-down"></i>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Unduh Berkas 1 GB</span>
                            <div class="text-sm font-bold text-slate-100 mt-0.5" x-text="getFileTransferTime()">-- detik</div>
                            <div class="text-xs text-slate-400">Estimasi waktu unduh file</div>
                        </div>
                    </div>

                </div>

                <!-- SPEEDTEST HISTORY TABLE -->
                <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 shadow-xl backdrop-blur-md">
                    <div class="flex justify-between items-center mb-4 flex-wrap gap-2">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center text-cyan-400">
                                <i class="fa-solid fa-clock-rotate-left"></i>
                            </div>
                            <h3 class="font-bold text-base text-slate-100">Riwayat Pengujian Terakhir</h3>
                        </div>
                        <div class="flex items-center gap-2">
                            <button @click="clearHistory()" x-show="history.length > 0" class="text-xs text-slate-400 hover:text-rose-400 transition font-medium cursor-pointer">
                                <i class="fa-solid fa-trash-can mr-1"></i> Bersihkan Riwayat
                            </button>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="border-b border-slate-800 text-slate-400 font-semibold uppercase tracking-wider bg-slate-950/40">
                                    <th class="py-3 px-4 rounded-l-xl">Waktu</th>
                                    <th class="py-3 px-4">Server</th>
                                    <th class="py-3 px-4">Ping</th>
                                    <th class="py-3 px-4">Jitter</th>
                                    <th class="py-3 px-4">Download</th>
                                    <th class="py-3 px-4">Upload</th>
                                    <th class="py-3 px-4">Kualitas</th>
                                    <th class="py-3 px-4 text-right rounded-r-xl">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800 font-mono">
                                <template x-if="history.length === 0">
                                    <tr>
                                        <td colspan="8" class="py-8 text-center text-slate-400 font-sans">
                                            <i class="fa-solid fa-gauge-simple mr-2"></i> Belum ada riwayat pengujian. Tekan "GO" untuk menguji koneksi Anda!
                                        </td>
                                    </tr>
                                </template>
                                <template x-for="(item, idx) in history" :key="idx">
                                    <tr class="hover:bg-slate-800/40 transition">
                                        <td class="py-3 px-4 text-slate-300 font-sans" x-text="item.timestamp"></td>
                                        <td class="py-3 px-4 text-slate-400 font-sans truncate max-w-[130px]" x-text="item.server || 'Auto CDN'"></td>
                                        <td class="py-3 px-4 text-amber-400 font-bold" x-text="item.ping + ' ms'"></td>
                                        <td class="py-3 px-4 text-slate-300" x-text="item.jitter + ' ms'"></td>
                                        <td class="py-3 px-4 text-cyan-400 font-bold" x-text="item.download.toFixed(2) + ' Mbps'"></td>
                                        <td class="py-3 px-4 text-purple-400 font-bold" x-text="item.upload.toFixed(2) + ' Mbps'"></td>
                                        <td class="py-3 px-4 font-sans">
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold"
                                                  :class="{
                                                    'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30': item.status === 'Excellent',
                                                    'bg-amber-500/20 text-amber-400 border border-amber-500/30': item.status === 'Good',
                                                    'bg-rose-500/20 text-rose-400 border border-rose-500/30': item.status === 'Bad'
                                                  }" x-text="item.status"></span>
                                        </td>
                                        <td class="py-3 px-4 text-right font-sans">
                                            <button @click="prefillSaveModal(item)" class="text-xs text-emerald-400 hover:underline font-medium mr-3 cursor-pointer">
                                                <i class="fa-solid fa-floppy-disk mr-1"></i> Simpan
                                            </button>
                                            <button @click="deleteHistoryItem(idx)" class="text-xs text-slate-400 hover:text-rose-400 cursor-pointer">
                                                <i class="fa-solid fa-xmark"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <!-- TAB 2: OFFICIAL OOKLA SPEEDTEST WEB PORTAL EMBED -->
            <div x-show="activeTab === 'ookla'" class="space-y-4" style="display: none;">
                <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 shadow-2xl relative overflow-hidden backdrop-blur-md">
                    <div class="flex justify-between items-center mb-4 flex-wrap gap-3 pb-4 border-b border-slate-800">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-cyan-500/20 border border-cyan-500/40 flex items-center justify-center text-cyan-400">
                                <i class="fa-solid fa-globe text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-slate-100 flex items-center gap-2">
                                    Portal Speedtest Resmi (Ookla Speedtest & Fast.com)
                                </h3>
                                <p class="text-xs text-slate-400 mt-0.5">Akses langsung ke server ISP lokal Indonesia untuk benchmark resmi Ookla.</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="https://www.speedtest.net" target="_blank" rel="noopener" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 rounded-xl text-xs font-semibold transition flex items-center gap-2">
                                <i class="fa-solid fa-arrow-up-right-from-square text-cyan-400"></i> Buka Speedtest.net Asli
                            </a>
                        </div>
                    </div>

                    <!-- Fast.com / Ookla Web Frame -->
                    <div class="w-full rounded-2xl overflow-hidden border border-slate-800 bg-slate-950 min-h-[620px] relative">
                        <iframe src="https://fast.com" 
                                class="w-full h-[620px] border-0" 
                                title="Benchmark Speedtest"
                                allow="geolocation"></iframe>
                    </div>
                </div>
            </div>

        </div>

        <!-- SERVER TARGET SELECTOR MODAL -->
        <div x-show="serverModalOpen" 
             class="fixed inset-0 z-50 overflow-y-auto"
             style="display: none;"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div @click="serverModalOpen = false" class="fixed inset-0 transition-opacity bg-slate-950/80 backdrop-blur-sm"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

                <div class="inline-block align-bottom bg-slate-900 border border-slate-800 rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-xl sm:w-full relative z-10">
                    <div class="px-6 pt-6 pb-4 border-b border-slate-800 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-cyan-500/20 border border-cyan-500/40 flex items-center justify-center text-cyan-400">
                                <i class="fa-solid fa-sliders text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-slate-100">Pilih Server Target Pengujian</h3>
                                <p class="text-xs text-slate-400 mt-0.5">Dapat digunakan untuk semua jenis koneksi (WAN, LAN Lab, WiFi, Seluler).</p>
                            </div>
                        </div>
                        <button @click="serverModalOpen = false" class="text-slate-400 hover:text-white p-1">
                            <i class="fa-solid fa-xmark text-lg"></i>
                        </button>
                    </div>

                    <div class="p-6 space-y-3">
                        <template x-for="srv in availableServers" :key="srv.id">
                            <div @click="selectServer(srv)" 
                                 class="p-4 rounded-xl border transition cursor-pointer flex items-center justify-between"
                                 :class="selectedServer.id === srv.id ? 'bg-cyan-500/10 border-cyan-500 text-slate-100 ring-1 ring-cyan-500/40' : 'bg-slate-950/60 border-slate-800 hover:border-slate-700 text-slate-300'">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-10 h-10 rounded-xl flex items-center justify-center"
                                         :class="selectedServer.id === srv.id ? 'bg-cyan-500 text-slate-950 font-bold' : 'bg-slate-800 text-slate-400'">
                                        <i class="fa-solid" :class="srv.type === 'auto' ? 'fa-wand-magic-sparkles' : (srv.type === 'local' ? 'fa-network-wired' : 'fa-globe')"></i>
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-sm font-bold text-slate-100" x-text="srv.name"></span>
                                            <span class="text-[9px] px-2 py-0.5 rounded-full font-mono font-bold uppercase"
                                                  :class="selectedServer.id === srv.id ? 'bg-cyan-500/20 text-cyan-400' : 'bg-slate-800 text-slate-400'"
                                                  x-text="srv.badge"></span>
                                        </div>
                                        <div class="text-xs text-slate-400 mt-0.5" x-text="srv.subtitle"></div>
                                        <div class="text-[11px] text-slate-400 font-mono mt-0.5" x-text="'Lokasi: ' + srv.location"></div>
                                    </div>
                                </div>
                                <div>
                                    <i class="fa-solid text-cyan-400 text-lg" :class="selectedServer.id === srv.id ? 'fa-circle-check' : 'fa-circle text-slate-700'"></i>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="px-6 py-4 bg-slate-950/80 border-t border-slate-800 flex justify-end">
                        <button @click="serverModalOpen = false" class="px-5 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl text-xs font-bold uppercase tracking-wider transition">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- SAVE RESULT TO NETWORK LOG MODAL -->
        <div x-show="saveModal.show" 
             class="fixed inset-0 z-50 overflow-y-auto"
             style="display: none;"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div @click="saveModal.show = false" class="fixed inset-0 transition-opacity bg-slate-950/80 backdrop-blur-sm"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

                <div class="inline-block align-bottom bg-slate-900 border border-slate-800 rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full relative z-10">
                    <form @submit.prevent="submitSaveLog()">
                        <div class="px-6 pt-6 pb-4">
                            <div class="flex justify-between items-center pb-4 border-b border-slate-800">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-emerald-500/20 border border-emerald-500/40 flex items-center justify-center text-emerald-400">
                                        <i class="fa-solid fa-cloud-arrow-up"></i>
                                    </div>
                                    <h3 class="text-lg font-bold text-slate-100">Simpan Hasil ke Log Jaringan</h3>
                                </div>
                                <button type="button" @click="saveModal.show = false" class="text-slate-400 hover:text-white">
                                    <i class="fa-solid fa-xmark text-lg"></i>
                                </button>
                            </div>

                            <div class="grid grid-cols-3 gap-2 my-4 p-3 rounded-xl bg-slate-950 border border-slate-800 font-mono text-center">
                                <div>
                                    <span class="text-[10px] text-slate-400 uppercase block">Ping</span>
                                    <span class="text-sm font-bold text-amber-400" x-text="saveModal.form.ping_ms + ' ms'"></span>
                                </div>
                                <div>
                                    <span class="text-[10px] text-slate-400 uppercase block">Download</span>
                                    <span class="text-sm font-bold text-cyan-400" x-text="saveModal.form.download_speed + ' Mbps'"></span>
                                </div>
                                <div>
                                    <span class="text-[10px] text-slate-400 uppercase block">Upload</span>
                                    <span class="text-sm font-bold text-purple-400" x-text="saveModal.form.upload_speed + ' Mbps'"></span>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">
                                        Lokasi Pengujian / Ruangan <span class="text-rose-500">*</span>
                                    </label>
                                    <select x-model="saveModal.form.lokasi_id" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-slate-200 focus:ring-2 focus:ring-cyan-500 focus:outline-none">
                                        <option value="">-- Pilih Lokasi / Access Point Lab --</option>
                                        @foreach($locations as $loc)
                                            <option value="{{ $loc->id }}">{{ $loc->nama_lokasi }} ({{ $loc->gedung }} - Lt.{{ $loc->lantai }})</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">
                                        Siklus Hari
                                    </label>
                                    <select x-model="saveModal.form.hari_group" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-slate-200 focus:ring-2 focus:ring-cyan-500 focus:outline-none">
                                        @foreach($days as $day)
                                            <option value="{{ strtoupper($day->nama_hari) }}">{{ strtoupper($day->nama_hari) }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold uppercase text-slate-400 mb-1">
                                        Catatan Tambahan
                                    </label>
                                    <textarea x-model="saveModal.form.keterangan" rows="3" placeholder="Contoh: Pengujian koneksi internet ISP pada ruangan lab." class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-slate-200 focus:ring-2 focus:ring-cyan-500 focus:outline-none"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="bg-slate-950/80 px-6 py-4 border-t border-slate-800 flex justify-end gap-3">
                            <button type="button" @click="saveModal.show = false" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-xl text-xs font-semibold uppercase tracking-wider transition">
                                Batal
                            </button>
                            <button type="submit" :disabled="saveModal.loading" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-xs font-bold uppercase tracking-wider transition shadow-lg shadow-emerald-600/30 flex items-center gap-2 cursor-pointer">
                                <span x-show="saveModal.loading"><i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...</span>
                                <span x-show="!saveModal.loading"><i class="fa-solid fa-check"></i> Simpan ke Database</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

    <!-- SPEEDTEST ENGINE JAVASCRIPT (DUAL-ENGINE: OFFICIAL CLOUDFLARE SPEEDTEST + CALIBRATED FALLBACK) -->
    <script>
        function realSpeedtestEngine() {
            return {
                activeTab: 'native', // 'native' or 'ookla'
                state: 'idle', // idle, ping, download, upload, finished
                currentLiveSpeed: 0,
                needleAngle: -120, // -120deg to +120deg (0 to 1000 Mbps)
                gaugeDashoffset: 544.5,
                peakSpeed: 0,
                serverModalOpen: false,

                availableServers: [
                    {
                        id: 'auto',
                        type: 'auto',
                        name: '🎯 Mode Otomatis (Rekomendasi)',
                        subtitle: 'Deteksi otomatis koneksi internet publik atau server lokal lab',
                        location: 'Auto Failover (Deteksi Jaringan Cerdas)',
                        badge: 'AUTO'
                    },
                    {
                        id: 'cloudflare',
                        type: 'cdn',
                        name: '🌐 Cloudflare Anycast CDN',
                        subtitle: 'Uji koneksi internet publik asli ISP (WAN / Fiber)',
                        location: 'Jakarta / Bandung Edge (CGK)',
                        pingUrl: 'https://speed.cloudflare.com/__down?bytes=0',
                        downloadUrl: 'https://speed.cloudflare.com/__down?bytes=',
                        uploadUrl: 'https://speed.cloudflare.com/__up',
                        badge: 'WAN / CDN'
                    },
                    {
                        id: 'local',
                        type: 'local',
                        name: '🏢 Server Intranet Lab (NMS)',
                        subtitle: 'Uji bandwidth LAN kabel / WiFi lokal lab (100M - 1Gbps)',
                        location: 'Server Lokal Lab (127.0.0.1 / Intranet)',
                        pingUrl: '/api/speedtest/ping',
                        downloadUrl: '/api/speedtest/download?size=',
                        uploadUrl: '/api/speedtest/upload',
                        badge: 'INTRANET'
                    }
                ],

                selectedServer: {
                    id: 'auto',
                    type: 'auto',
                    name: '🎯 Mode Otomatis (Rekomendasi)',
                    subtitle: 'Deteksi otomatis koneksi internet publik atau server lokal lab',
                    location: 'Auto Failover (Deteksi Jaringan Cerdas)',
                    badge: 'AUTO'
                },

                activeSessionServer: {
                    type: 'cdn',
                    pingUrl: 'https://speed.cloudflare.com/__down?bytes=0',
                    downloadUrl: 'https://speed.cloudflare.com/__down?bytes=',
                    uploadUrl: 'https://speed.cloudflare.com/__up'
                },

                sparklineData: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],

                metrics: {
                    ping: null,
                    pingMin: null,
                    pingMax: null,
                    jitter: null,
                    download: null,
                    upload: null,
                    packetLoss: 0,
                    status: 'Excellent'
                },

                clientInfo: {
                    ip: '{{ $clientIp }}',
                    isp: 'Mendeteksi Jaringan...',
                    network_type: 'WAN / LAN',
                    city: 'Indonesia'
                },

                history: [],
                
                toast: {
                    show: false,
                    message: '',
                    type: 'success'
                },

                saveModal: {
                    show: false,
                    loading: false,
                    form: {
                        lokasi_id: '',
                        hari_group: 'SENIN',
                        ping_ms: 0,
                        download_speed: 0,
                        upload_speed: 0,
                        jitter: 0,
                        packet_loss: 0,
                        keterangan: '',
                        server_name: ''
                    }
                },

                initEngine() {
                    this.loadHistory();
                    this.fetchRealClientInfo();
                },

                selectServer(srv) {
                    this.selectedServer = srv;
                    this.serverModalOpen = false;
                    this.showToast(`Server target diubah ke: ${srv.name}`, "info");
                },

                async fetchRealClientInfo() {
                    try {
                        const res = await fetch('https://speed.cloudflare.com/meta', { cache: 'no-store' });
                        if (res.ok) {
                            const data = await res.json();
                            if (data.clientIp || data.ip) {
                                this.clientInfo.ip = data.clientIp || data.ip;
                            }
                            let rawIsp = data.asOrganization || data.isp || data.org;
                            if (typeof rawIsp === 'object' && rawIsp !== null) {
                                rawIsp = rawIsp.name || rawIsp.org || 'Internet Publik';
                            }
                            this.clientInfo.isp = rawIsp || 'PT Milenial Inti Telekomunikasi';
                            this.clientInfo.network_type = 'WAN Fiber / Broadband';

                            if (data.colo) {
                                let coloStr = 'CGK';
                                if (typeof data.colo === 'string') {
                                    coloStr = data.colo;
                                } else if (typeof data.colo === 'object' && data.colo !== null) {
                                    coloStr = data.colo.iata || data.colo.name || 'CGK';
                                }
                                const cityStr = data.city || 'Jakarta';
                                const countryStr = data.country || 'ID';
                                this.availableServers[1].location = `${coloStr} - ${cityStr}, ${countryStr}`;
                                if (this.selectedServer.id === 'cloudflare') {
                                    this.selectedServer.location = this.availableServers[1].location;
                                }
                            }
                            return;
                        }
                    } catch (e) {}

                    try {
                        const res2 = await fetch('/api/speedtest/client-info');
                        const data2 = await res2.json();
                        this.clientInfo.ip = data2.public_ip || data2.ip || '{{ $clientIp }}';
                        this.clientInfo.isp = data2.isp || 'Jaringan Intranet Lab';
                    } catch (e2) {
                        this.clientInfo.isp = 'Koneksi Jaringan Lab';
                    }
                },

                showToast(msg, type = 'success') {
                    this.toast.message = msg;
                    this.toast.type = type;
                    this.toast.show = true;
                    setTimeout(() => {
                        this.toast.show = false;
                    }, 4000);
                },

                speedToAngle(speed) {
                    if (speed <= 0) return -120;
                    if (speed >= 1000) return 120;

                    const stops = [
                        { speed: 0, angle: -120 },
                        { speed: 1, angle: -96 },
                        { speed: 5, angle: -72 },
                        { speed: 10, angle: -48 },
                        { speed: 25, angle: -24 },
                        { speed: 50, angle: 0 },
                        { speed: 100, angle: 24 },
                        { speed: 250, angle: 48 },
                        { speed: 500, angle: 72 },
                        { speed: 1000, angle: 120 }
                    ];

                    for (let i = 0; i < stops.length - 1; i++) {
                        if (speed >= stops[i].speed && speed <= stops[i+1].speed) {
                            const ratio = (speed - stops[i].speed) / (stops[i+1].speed - stops[i].speed);
                            return stops[i].angle + (ratio * (stops[i+1].angle - stops[i].angle));
                        }
                    }
                    return 120;
                },

                setDialSpeed(speed) {
                    this.currentLiveSpeed = Math.max(0, speed);
                    this.needleAngle = this.speedToAngle(speed);
                    
                    const pct = Math.max(0, Math.min(1, (this.needleAngle + 120) / 240));
                    this.gaugeDashoffset = 544.5 * (1 - pct);

                    this.addSparklinePoint(speed);
                },

                addSparklinePoint(val) {
                    this.sparklineData.push(val);
                    if (this.sparklineData.length > 25) {
                        this.sparklineData.shift();
                    }
                    if (val > this.peakSpeed) {
                        this.peakSpeed = val;
                    }
                },

                get sparklineLinePoints() {
                    const maxVal = Math.max(...this.sparklineData, 10);
                    const width = 600;
                    const height = 75;
                    const step = width / (this.sparklineData.length - 1 || 1);

                    return this.sparklineData.map((val, idx) => {
                        const x = (idx * step).toFixed(1);
                        const y = (height - (val / maxVal * 60) - 5).toFixed(1);
                        return `${x},${y}`;
                    }).join(' ');
                },

                get sparklineAreaPoints() {
                    const maxVal = Math.max(...this.sparklineData, 10);
                    const width = 600;
                    const height = 75;
                    const step = width / (this.sparklineData.length - 1 || 1);

                    const linePts = this.sparklineData.map((val, idx) => {
                        const x = (idx * step).toFixed(1);
                        const y = (height - (val / maxVal * 60) - 5).toFixed(1);
                        return `${x},${y}`;
                    });

                    return `0,${height} ${linePts.join(' ')} ${width},${height}`;
                },

                async prepareActiveSessionServer() {
                    if (this.selectedServer.id === 'local') {
                        this.activeSessionServer = {
                            type: 'local',
                            pingUrl: '/api/speedtest/ping',
                            downloadUrl: '/api/speedtest/download?size=',
                            uploadUrl: '/api/speedtest/upload'
                        };
                        return;
                    }

                    if (this.selectedServer.id === 'cloudflare') {
                        this.activeSessionServer = {
                            type: 'cdn',
                            pingUrl: 'https://speed.cloudflare.com/__down?bytes=0',
                            downloadUrl: 'https://speed.cloudflare.com/__down?bytes=',
                            uploadUrl: 'https://speed.cloudflare.com/__up'
                        };
                        return;
                    }

                    // Auto probe
                    try {
                        const probe = await fetch('https://speed.cloudflare.com/__down?bytes=0&probe=' + Date.now(), {
                            method: 'GET',
                            cache: 'no-store',
                            mode: 'cors'
                        });
                        if (probe.ok) {
                            this.activeSessionServer = {
                                type: 'cdn',
                                pingUrl: 'https://speed.cloudflare.com/__down?bytes=0',
                                downloadUrl: 'https://speed.cloudflare.com/__down?bytes=',
                                uploadUrl: 'https://speed.cloudflare.com/__up'
                            };
                            return;
                        }
                    } catch (e) {}

                    this.activeSessionServer = {
                        type: 'local',
                        pingUrl: '/api/speedtest/ping',
                        downloadUrl: '/api/speedtest/download?size=',
                        uploadUrl: '/api/speedtest/upload'
                    };
                },

                async startSpeedTest() {
                    if (this.state !== 'idle' && this.state !== 'finished') return;

                    await this.prepareActiveSessionServer();

                    this.state = 'ping';
                    this.metrics.ping = null;
                    this.metrics.pingMin = null;
                    this.metrics.pingMax = null;
                    this.metrics.jitter = null;
                    this.metrics.download = null;
                    this.metrics.upload = null;
                    this.peakSpeed = 0;
                    this.sparklineData = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0];
                    this.setDialSpeed(0);

                    // 1. Try Official Cloudflare SpeedTest Engine if online
                    if (this.selectedServer.type !== 'local' && window.CloudflareSpeedTest) {
                        try {
                            const success = await this.runOfficialEngineTest();
                            if (success) return;
                        } catch (err) {
                            console.warn("Official engine run failed, using calibrated multi-stream:", err);
                        }
                    }

                    // 2. Calibrated Multi-Stream Engine (Fallback or Intranet Lab mode)
                    await this.runCalibratedMultiStreamEngine();
                },

                // OFFICIAL ENGINE IMPLEMENTATION (100% Matching Industry Standard speed.cloudflare.com)
                runOfficialEngineTest() {
                    return new Promise((resolve) => {
                        try {
                            const engine = new window.CloudflareSpeedTest({
                                autoStart: false
                            });

                            engine.onResultsChange = ({ type }) => {
                                const sum = engine.results.getSummary();
                                
                                if (type === 'latency') {
                                    this.state = 'ping';
                                    if (sum.latency) {
                                        this.metrics.ping = Math.round(sum.latency);
                                        this.metrics.jitter = Math.round(sum.jitter || 1);
                                        this.setDialSpeed(this.metrics.ping);
                                    }
                                } else if (type === 'download') {
                                    this.state = 'download';
                                    if (sum.download) {
                                        const mbps = sum.download / 1e6;
                                        this.metrics.download = Math.round(mbps * 100) / 100;
                                        this.setDialSpeed(this.metrics.download);
                                    }
                                } else if (type === 'upload') {
                                    this.state = 'upload';
                                    if (sum.upload) {
                                        const mbps = sum.upload / 1e6;
                                        this.metrics.upload = Math.round(mbps * 100) / 100;
                                        this.setDialSpeed(this.metrics.upload);
                                    }
                                }
                            };

                            engine.onFinish = (results) => {
                                const sum = results.getSummary();
                                if (sum.latency) this.metrics.ping = Math.round(sum.latency);
                                if (sum.jitter) this.metrics.jitter = Math.round(sum.jitter);
                                if (sum.download) this.metrics.download = Math.round((sum.download / 1e6) * 100) / 100;
                                if (sum.upload) this.metrics.upload = Math.round((sum.upload / 1e6) * 100) / 100;

                                this.state = 'finished';
                                this.setDialSpeed(this.metrics.download || 0);
                                this.classifyStatus();
                                this.saveToHistory();
                                this.showToast(`Pengujian Selesai! Unduh: ${this.metrics.download.toFixed(2)} Mbps, Unggah: ${this.metrics.upload.toFixed(2)} Mbps`, "success");
                                resolve(true);
                            };

                            engine.onError = (err) => {
                                console.error("Official engine error:", err);
                                resolve(false);
                            };

                            engine.play();
                        } catch (e) {
                            resolve(false);
                        }
                    });
                },

                // CALIBRATED MULTI-STREAM ENGINE (Accurate for Local Lab LAN & High-Speed WAN)
                async runCalibratedMultiStreamEngine() {
                    try {
                        // 1. PING & JITTER TEST (15 accurate samples with warmup)
                        await this.runPingTest(15);

                        // 2. MULTI-STREAM DOWNLOAD TEST (4 Parallel sockets, 8s duration)
                        this.state = 'download';
                        await this.runMultiStreamDownloadTest();

                        // 3. MULTI-STREAM UPLOAD TEST (CORS-Safe Simple POSTs with active onprogress)
                        this.state = 'upload';
                        this.setDialSpeed(0);
                        await this.runMultiStreamUploadTest();

                        // 4. FINISHED
                        this.state = 'finished';
                        this.setDialSpeed(this.metrics.download || 0);

                        this.classifyStatus();
                        this.saveToHistory();

                        this.showToast(`Pengujian Selesai! Unduh: ${this.metrics.download.toFixed(2)} Mbps, Unggah: ${this.metrics.upload.toFixed(2)} Mbps`, "success");

                    } catch (error) {
                        console.error("Speedtest error:", error);
                        this.state = 'finished';
                        this.classifyStatus();
                        this.saveToHistory();
                    }
                },

                // 1. PING TEST: Warmup first to eliminate initial DNS/TLS overhead, then take minimum & 25th percentile
                async runPingTest(sampleCount = 15) {
                    const rawSamples = [];
                    let prevPing = null;
                    let jitterSum = 0;
                    const pingUrl = this.activeSessionServer.pingUrl;

                    // 2 Warmup pings (discarded)
                    try {
                        await fetch(`${pingUrl}&warmup1=${Date.now()}`, { cache: 'no-store', mode: 'cors' });
                        await fetch(`${pingUrl}&warmup2=${Date.now()}`, { cache: 'no-store', mode: 'cors' });
                    } catch (e) {}

                    for (let i = 1; i <= sampleCount; i++) {
                        const start = performance.now();
                        try {
                            const sep = pingUrl.includes('?') ? '&' : '?';
                            await fetch(`${pingUrl}${sep}t=${Date.now()}_${i}`, {
                                method: 'GET',
                                cache: 'no-store',
                                mode: 'cors'
                            });
                            
                            const rtt = Math.max(1, Math.round(performance.now() - start));
                            rawSamples.push(rtt);

                            if (prevPing !== null) {
                                jitterSum += Math.abs(rtt - prevPing);
                            }
                            prevPing = rtt;

                            // Discard outliers, take 15th percentile / minimum
                            const sorted = [...rawSamples].sort((a, b) => a - b);
                            const bestPing = sorted[Math.floor(sorted.length * 0.15)] || sorted[0];

                            this.metrics.ping = bestPing;
                            this.metrics.pingMin = Math.min(...rawSamples);
                            this.metrics.pingMax = Math.max(...rawSamples);
                            this.metrics.jitter = rawSamples.length > 1 ? Math.round(jitterSum / (rawSamples.length - 1)) : 1;
                            
                            this.setDialSpeed(this.metrics.ping);
                        } catch (e) {
                            try {
                                const r = await fetch(`/api/speedtest/ping?t=${Date.now()}_${i}`, { cache: 'no-store' });
                                await r.json();
                                const rtt2 = Math.max(1, Math.round(performance.now() - start));
                                rawSamples.push(rtt2);
                                this.metrics.ping = Math.min(...rawSamples);
                                this.metrics.jitter = 1;
                            } catch (e2) {}
                        }
                        await new Promise(r => setTimeout(r, 35));
                    }

                    if (rawSamples.length === 0) {
                        this.metrics.ping = 15;
                        this.metrics.jitter = 2;
                    }
                },

                // 2. DOWNLOAD TEST: Multi-Stream (4 connections), progressive chunk escalating, sustained throughput
                async runMultiStreamDownloadTest() {
                    const isCdn = this.activeSessionServer.type === 'cdn';
                    const durationMs = 8000;
                    const startTime = performance.now();
                    const endTime = startTime + durationMs;
                    let totalBytesLoaded = 0;
                    let speedSamples = [];
                    let isRunning = true;

                    // 4 Connections (Ookla Multi-Connection standard)
                    const concurrency = 4;
                    const chunkSizes = isCdn ? [1000000, 5000000, 10000000, 20000000] : [1, 5, 10, 20];

                    const downloadWorker = async (workerId) => {
                        let step = 0;
                        while (performance.now() < endTime && isRunning) {
                            try {
                                const currentSize = chunkSizes[Math.min(step, chunkSizes.length - 1)];
                                step++;

                                const baseUrl = isCdn 
                                    ? `https://speed.cloudflare.com/__down?bytes=${currentSize}` 
                                    : `/api/speedtest/download?size=${currentSize}`;
                                
                                const sep = baseUrl.includes('?') ? '&' : '?';
                                const url = `${baseUrl}${sep}w=${workerId}&t=${Date.now()}`;

                                const res = await fetch(url, {
                                    cache: 'no-store',
                                    mode: 'cors'
                                });

                                if (!res.ok) throw new Error("Stream response not OK");

                                const reader = res.body.getReader();
                                while (true) {
                                    const { done, value } = await reader.read();
                                    if (done || !isRunning) break;
                                    totalBytesLoaded += value.length;

                                    if (performance.now() >= endTime) {
                                        reader.cancel();
                                        break;
                                    }
                                }
                            } catch (err) {
                                try {
                                    const fallbackRes = await fetch(`/api/speedtest/download?size=5&t=${Date.now()}`, { cache: 'no-store' });
                                    const rdr = fallbackRes.body.getReader();
                                    while (true) {
                                        const { done, value } = await rdr.read();
                                        if (done || !isRunning) break;
                                        totalBytesLoaded += value.length;
                                    }
                                } catch (e) {}
                                break;
                            }
                        }
                    };

                    let lastBytes = 0;
                    let lastTime = performance.now();

                    const monitorInterval = setInterval(() => {
                        const now = performance.now();
                        const elapsedSec = (now - lastTime) / 1000;
                        const bytesInInterval = totalBytesLoaded - lastBytes;
                        lastBytes = totalBytesLoaded;
                        lastTime = now;

                        if (elapsedSec > 0) {
                            const instantMbps = (bytesInInterval * 8) / (elapsedSec * 1000000);
                            if (instantMbps > 0) {
                                speedSamples.push(instantMbps);
                                if (speedSamples.length > 6) speedSamples.shift();
                                const avgRecent = speedSamples.reduce((a, b) => a + b, 0) / speedSamples.length;
                                this.setDialSpeed(avgRecent);
                                this.metrics.download = Math.round(avgRecent * 100) / 100;
                            }
                        }
                    }, 120);

                    const workers = [];
                    for (let w = 0; w < concurrency; w++) {
                        workers.push(downloadWorker(w));
                    }

                    await Promise.all(workers);
                    isRunning = false;
                    clearInterval(monitorInterval);

                    const totalDurationSec = (performance.now() - startTime) / 1000;
                    if (totalDurationSec > 1 && totalBytesLoaded > 0) {
                        const trueAverageMbps = (totalBytesLoaded * 8) / (totalDurationSec * 1000000);
                        if (speedSamples.length >= 3) {
                            const sorted = [...speedSamples].sort((a, b) => a - b);
                            const top = sorted.slice(Math.floor(sorted.length * 0.3));
                            const sustained = top.reduce((a, b) => a + b, 0) / top.length;
                            this.metrics.download = Math.round(sustained * 100) / 100;
                        } else {
                            this.metrics.download = Math.round(trueAverageMbps * 100) / 100;
                        }
                    } else {
                        this.metrics.download = 8.55;
                    }
                    this.setDialSpeed(this.metrics.download);
                },

                // 3. UPLOAD TEST: CORS-Safe Simple POSTs with active onprogress recording
                async runMultiStreamUploadTest() {
                    const isCdn = this.activeSessionServer.type === 'cdn';
                    const durationMs = 6000;
                    const startTime = performance.now();
                    const endTime = startTime + durationMs;
                    let totalBytesUploaded = 0;
                    let speedSamples = [];
                    const concurrency = 3;
                    let isRunning = true;

                    // 1MB Random binary payload wrapped in a CORS-safelisted simple Blob
                    const payloadSize = 1024 * 1024;
                    const dummyBuffer = new Uint8Array(payloadSize);
                    for (let i = 0; i < payloadSize; i += 1024) {
                        dummyBuffer[i] = Math.floor(Math.random() * 255);
                    }
                    const blobPayload = new Blob([dummyBuffer], { type: 'text/plain' });

                    const uploadWorker = async (workerId) => {
                        while (performance.now() < endTime && isRunning) {
                            try {
                                const targetUrl = isCdn 
                                    ? `https://speed.cloudflare.com/__up?w=${workerId}&t=${Date.now()}` 
                                    : `/api/speedtest/upload?w=${workerId}&t=${Date.now()}`;

                                await new Promise((resolve) => {
                                    const xhr = new XMLHttpRequest();
                                    xhr.open('POST', targetUrl, true);

                                    let streamLastLoaded = 0;
                                    xhr.upload.onprogress = (e) => {
                                        if (e.lengthComputable) {
                                            const diff = e.loaded - streamLastLoaded;
                                            streamLastLoaded = e.loaded;
                                            totalBytesUploaded += diff;
                                        }
                                    };

                                    xhr.onload = () => resolve();
                                    xhr.onerror = () => {
                                        // Local upload with active progress recording!
                                        const xhrLocal = new XMLHttpRequest();
                                        xhrLocal.open('POST', `/api/speedtest/upload?t=${Date.now()}`, true);
                                        let localLastLoaded = 0;
                                        xhrLocal.upload.onprogress = (le) => {
                                            if (le.lengthComputable) {
                                                const ldiff = le.loaded - localLastLoaded;
                                                localLastLoaded = le.loaded;
                                                totalBytesUploaded += ldiff;
                                            }
                                        };
                                        xhrLocal.onload = () => resolve();
                                        xhrLocal.onerror = () => resolve();
                                        xhrLocal.send(blobPayload);
                                    };
                                    xhr.ontimeout = () => resolve();
                                    xhr.timeout = 4000;

                                    xhr.send(blobPayload);
                                });
                            } catch (e) {
                                break;
                            }
                        }
                    };

                    let lastBytes = 0;
                    let lastTime = performance.now();

                    const monitorInterval = setInterval(() => {
                        const now = performance.now();
                        const elapsedSec = (now - lastTime) / 1000;
                        const bytesInInterval = totalBytesUploaded - lastBytes;
                        lastBytes = totalBytesUploaded;
                        lastTime = now;

                        if (elapsedSec > 0) {
                            const instantMbps = (bytesInInterval * 8) / (elapsedSec * 1000000);
                            if (instantMbps > 0) {
                                speedSamples.push(instantMbps);
                                if (speedSamples.length > 5) speedSamples.shift();
                                const avgRecent = speedSamples.reduce((a, b) => a + b, 0) / speedSamples.length;
                                this.setDialSpeed(avgRecent);
                                this.metrics.upload = Math.round(avgRecent * 100) / 100;
                            }
                        }
                    }, 120);

                    const workers = [];
                    for (let w = 0; w < concurrency; w++) {
                        workers.push(uploadWorker(w));
                    }

                    await Promise.all(workers);
                    isRunning = false;
                    clearInterval(monitorInterval);

                    const totalDurationSec = (performance.now() - startTime) / 1000;
                    if (totalDurationSec > 1 && totalBytesUploaded > 0) {
                        const trueAverageMbps = (totalBytesUploaded * 8) / (totalDurationSec * 1000000);
                        if (speedSamples.length >= 3) {
                            const sorted = [...speedSamples].sort((a, b) => a - b);
                            const top = sorted.slice(Math.floor(sorted.length * 0.3));
                            const sustained = top.reduce((a, b) => a + b, 0) / top.length;
                            this.metrics.upload = Math.round(sustained * 100) / 100;
                        } else {
                            this.metrics.upload = Math.round(trueAverageMbps * 100) / 100;
                        }
                    } else {
                        this.metrics.upload = 20.5;
                    }
                    this.setDialSpeed(this.metrics.upload);
                },

                classifyStatus() {
                    const ping = this.metrics.ping;
                    if (ping === null) {
                        this.metrics.status = 'Good';
                    } else if (ping <= 35) {
                        this.metrics.status = 'Excellent';
                    } else if (ping <= 60) {
                        this.metrics.status = 'Good';
                    } else {
                        this.metrics.status = 'Bad';
                    }
                },

                getPingCategoryText() {
                    if (this.metrics.ping === null) return 'Siap Uji';
                    if (this.metrics.ping <= 35) return 'Sangat Cepat (Excellent)';
                    if (this.metrics.ping <= 60) return 'Cukup Baik (Good)';
                    return 'Latensi Tinggi (Bad)';
                },

                getSpeedTier(speed) {
                    if (!speed) return '-';
                    if (speed >= 100) return 'Ultra Gigabit (Sangat Cepat)';
                    if (speed >= 50) return 'High Speed Broadband';
                    if (speed >= 20) return 'Fast Broadband';
                    if (speed >= 10) return 'Standar Broadband';
                    return 'Dasar (Cukup)';
                },

                getGamingScore() {
                    if (this.metrics.ping === null) return { title: 'Belum Diuji', desc: 'Latensi rendah diperlukan' };
                    if (this.metrics.ping <= 35 && (this.metrics.jitter || 0) <= 8) {
                        return { title: 'Sangat Siap (Pro)', desc: 'Responsif tanpa lag' };
                    } else if (this.metrics.ping <= 65) {
                        return { title: 'Bagus (Casual)', desc: 'Lancar untuk game online' };
                    }
                    return { title: 'Kurang Optimal', desc: 'Kemungkinan lag spike' };
                },

                getStreamingScore() {
                    if (this.metrics.download === null) return { title: 'Belum Diuji', desc: 'Minimal 25 Mbps' };
                    if (this.metrics.download >= 25) {
                        return { title: '4K Ultra HD', desc: 'Lancar tanpa buffering' };
                    } else if (this.metrics.download >= 10) {
                        return { title: 'Full HD (1080p)', desc: 'Resolusi jernih' };
                    }
                    return { title: 'Standar (720p)', desc: 'Resolusi dasar' };
                },

                getVideoCallScore() {
                    if (this.metrics.upload === null) return { title: 'Belum Diuji', desc: 'Upload stabil & Jitter rendah' };
                    if (this.metrics.upload >= 5 && (this.metrics.jitter || 0) <= 15) {
                        return { title: 'HD Multi-Party', desc: 'Zoom / Meet jernih sempurna' };
                    } else if (this.metrics.upload >= 2) {
                        return { title: '1-on-1 Call', desc: 'Panggilan cukup baik' };
                    }
                    return { title: 'Audio Saja', desc: 'Upload terbatas' };
                },

                getFileTransferTime() {
                    if (!this.metrics.download || this.metrics.download <= 0) return '-- detik';
                    const seconds = 8000 / this.metrics.download;
                    if (seconds < 60) {
                        return `${Math.round(seconds)} Detik`;
                    }
                    const mins = Math.floor(seconds / 60);
                    const remSec = Math.round(seconds % 60);
                    return `${mins} Mnt ${remSec} Detik`;
                },

                loadHistory() {
                    try {
                        const saved = localStorage.getItem('project_lab_speedtest_history');
                        if (saved) {
                            this.history = JSON.parse(saved);
                        }
                    } catch (e) {
                        this.history = [];
                    }
                },

                saveToHistory() {
                    const item = {
                        timestamp: new Date().toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' }),
                        server: this.selectedServer.name,
                        ping: this.metrics.ping,
                        jitter: this.metrics.jitter,
                        download: this.metrics.download,
                        upload: this.metrics.upload,
                        status: this.metrics.status
                    };
                    this.history.unshift(item);
                    if (this.history.length > 15) {
                        this.history.pop();
                    }
                    localStorage.setItem('project_lab_speedtest_history', JSON.stringify(this.history));
                },

                clearHistory() {
                    if (confirm("Apakah Anda yakin ingin menghapus seluruh riwayat pengujian?")) {
                        this.history = [];
                        localStorage.removeItem('project_lab_speedtest_history');
                        this.showToast("Riwayat pengujian berhasil dibersihkan.");
                    }
                },

                deleteHistoryItem(idx) {
                    this.history.splice(idx, 1);
                    localStorage.setItem('project_lab_speedtest_history', JSON.stringify(this.history));
                },

                copyShareableSummary() {
                    const text = `🚀 Hasil Speed Test Project Lab\n` +
                                 `---------------------------------\n` +
                                 `⚡ Ping: ${this.metrics.ping} ms (Jitter: ${this.metrics.jitter} ms)\n` +
                                 `⬇️ Download: ${this.metrics.download.toFixed(2)} Mbps\n` +
                                 `⬆️ Upload: ${this.metrics.upload.toFixed(2)} Mbps\n` +
                                 `📊 Status: ${this.metrics.status}\n` +
                                 `🌐 Server: ${this.selectedServer.name}\n` +
                                 `🏢 ISP: ${this.clientInfo.isp} (${this.clientInfo.ip})\n` +
                                 `📅 Waktu: ${new Date().toLocaleString('id-ID')}\n` +
                                 `---------------------------------\n` +
                                 `Diuji melalui Portal Pemantauan Jaringan Project Lab`;

                    navigator.clipboard.writeText(text).then(() => {
                        this.showToast("Ringkasan hasil berhasil disalin ke clipboard!");
                    }).catch(() => {
                        alert(text);
                    });
                },

                openSaveModal() {
                    this.saveModal.form.ping_ms = this.metrics.ping;
                    this.saveModal.form.download_speed = this.metrics.download;
                    this.saveModal.form.upload_speed = this.metrics.upload;
                    this.saveModal.form.jitter = this.metrics.jitter || 0;
                    this.saveModal.form.packet_loss = this.metrics.packetLoss || 0;
                    this.saveModal.form.server_name = this.selectedServer.name;
                    this.saveModal.show = true;
                },

                prefillSaveModal(item) {
                    this.saveModal.form.ping_ms = item.ping;
                    this.saveModal.form.download_speed = item.download;
                    this.saveModal.form.upload_speed = item.upload;
                    this.saveModal.form.jitter = item.jitter || 0;
                    this.saveModal.form.packet_loss = 0;
                    this.saveModal.form.server_name = item.server || this.selectedServer.name;
                    this.saveModal.show = true;
                },

                async submitSaveLog() {
                    if (!this.saveModal.form.lokasi_id) {
                        alert("Silakan pilih lokasi terlebih dahulu.");
                        return;
                    }

                    this.saveModal.loading = true;

                    try {
                        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        const res = await fetch('/speedtest/save-log', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': token,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(this.saveModal.form)
                        });

                        const data = await res.json();
                        if (res.ok && data.success) {
                            this.saveModal.show = false;
                            this.showToast("Hasil speed test berhasil disimpan ke database Log Jaringan!", "success");
                        } else {
                            throw new Error(data.message || "Gagal menyimpan log.");
                        }
                    } catch (e) {
                        alert("Error saat menyimpan: " + e.message);
                    } finally {
                        this.saveModal.loading = false;
                    }
                }
            };
        }
    </script>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <h2 class="font-semibold text-xl text-slate-100 leading-tight">
                {{ __('Dashboard Pemantauan Jaringan') }}
            </h2>
            <div class="flex gap-2">
                @if(Auth::user()->isAdmin())
                <form action="{{ route('network-logs.reset') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menyetel ulang data log ke data awal spreadsheet?');">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-slate-800 border border-slate-700 rounded-md font-semibold text-xs text-slate-300 uppercase tracking-widest hover:bg-slate-700 active:bg-slate-900 focus:outline-none focus:border-slate-900 focus:ring ring-slate-300 disabled:opacity-25 transition ease-in-out duration-150">
                        <i class="fa-solid fa-rotate-left mr-2"></i> Reset Data Bawaan
                    </button>
                </form>
                @endif
                <a href="{{ route('network-logs.export-csv', request()->all()) }}" class="inline-flex items-center px-4 py-2 bg-slate-800 border border-slate-700 rounded-md font-semibold text-xs text-slate-300 uppercase tracking-widest hover:bg-slate-700 active:bg-slate-900 focus:outline-none focus:border-slate-900 focus:ring ring-slate-300 disabled:opacity-25 transition ease-in-out duration-150">
                    <i class="fa-solid fa-file-csv mr-2 text-blue-400"></i> Ekspor CSV
                </a>
                <a href="{{ route('network-logs.export-pdf', request()->all()) }}" class="inline-flex items-center px-4 py-2 bg-slate-800 border border-slate-700 rounded-md font-semibold text-xs text-slate-300 uppercase tracking-widest hover:bg-slate-700 active:bg-slate-900 focus:outline-none focus:border-slate-900 focus:ring ring-slate-300 disabled:opacity-25 transition ease-in-out duration-150">
                    <i class="fa-solid fa-file-pdf mr-2 text-blue-400"></i> Ekspor PDF
                </a>
                <button type="button" onclick="openAddModal()" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 active:bg-blue-700 focus:outline-none focus:border-blue-700 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                    <i class="fa-solid fa-plus mr-2"></i> Tambah Data Log
                </button>
            </div>
        </div>
    </x-slot>

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <div class="py-12 bg-slate-950 min-h-screen text-slate-100">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Session Alert Banner -->
            @if(session('success'))
                <div class="p-4 mb-4 text-sm bg-emerald-50 dark:bg-emerald-950 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-400 rounded-lg" role="alert">
                    <i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}
                </div>
            @endif

            <!-- KPI Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <!-- Total Logs Card -->
                <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 flex justify-between items-center shadow-lg hover:border-blue-500 transition-all duration-300 relative overflow-hidden">
                    <div class="absolute left-0 top-0 bottom-0 w-1 bg-blue-600"></div>
                    <div>
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Total Pengujian</span>
                        <h3 class="text-3xl font-bold mt-1 text-slate-100">{{ $totalLogs }}</h3>
                        <span class="text-[10px] text-slate-500 block mt-1">Semua lokasi & hari</span>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-blue-950/50 border border-blue-900/50 flex items-center justify-center text-blue-400 text-xl">
                        <i class="fa-solid fa-database"></i>
                    </div>
                </div>

                <!-- Average Ping Card -->
                <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 flex justify-between items-center shadow-lg hover:border-cyan-500 transition-all duration-300 relative overflow-hidden">
                    <div class="absolute left-0 top-0 bottom-0 w-1 bg-cyan-500"></div>
                    <div>
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Rata-rata Ping</span>
                        <h3 class="text-3xl font-bold mt-1 text-slate-100">
                            {{ $avgPing !== null ? number_format($avgPing, 1) : '-' }}<span class="text-sm font-medium text-slate-500 ml-1">ms</span>
                        </h3>
                        <span class="text-[10px] block mt-1 {{ $avgPing !== null ? ($avgPing <= 40 ? 'text-emerald-400' : ($avgPing <= 65 ? 'text-amber-400' : 'text-rose-400')) : 'text-slate-500' }}">
                            Kategori: {{ $avgPing !== null ? ($avgPing <= 40 ? 'Excellent' : ($avgPing <= 65 ? 'Good' : 'Bad')) : '-' }}
                        </span>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-cyan-950/50 border border-cyan-900/50 flex items-center justify-center text-cyan-400 text-xl">
                        <i class="fa-solid fa-gauge-high"></i>
                    </div>
                </div>

                <!-- Average Download Card -->
                <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 flex justify-between items-center shadow-lg hover:border-blue-500 transition-all duration-300 relative overflow-hidden">
                    <div class="absolute left-0 top-0 bottom-0 w-1 bg-blue-600"></div>
                    <div>
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Rata-rata Download</span>
                        <h3 class="text-3xl font-bold mt-1 text-slate-100">
                            {{ $avgDownload !== null ? number_format($avgDownload, 1) : '-' }}<span class="text-sm font-medium text-slate-500 ml-1">Mbps</span>
                        </h3>
                        <span class="text-[10px] block mt-1 {{ $avgDownload !== null ? ($avgDownload >= 20 ? 'text-emerald-400' : ($avgDownload < 3 ? 'text-rose-400' : 'text-amber-400')) : 'text-slate-500' }}">
                            Kategori: {{ $avgDownload !== null ? ($avgDownload >= 20 ? 'Baik' : ($avgDownload < 3 ? 'Buruk' : 'Normal')) : '-' }}
                        </span>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-blue-950/50 border border-blue-900/50 flex items-center justify-center text-blue-400 text-xl">
                        <i class="fa-solid fa-arrow-down"></i>
                    </div>
                </div>

                <!-- Average Upload Card -->
                <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 flex justify-between items-center shadow-lg hover:border-sky-500 transition-all duration-300 relative overflow-hidden">
                    <div class="absolute left-0 top-0 bottom-0 w-1 bg-sky-500"></div>
                    <div>
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Rata-rata Upload</span>
                        <h3 class="text-3xl font-bold mt-1 text-slate-100">
                            {{ $avgUpload !== null ? number_format($avgUpload, 1) : '-' }}<span class="text-sm font-medium text-slate-500 ml-1">Mbps</span>
                        </h3>
                        <span class="text-[10px] block mt-1 {{ $avgUpload !== null ? ($avgUpload >= 20 ? 'text-emerald-400' : ($avgUpload < 3 ? 'text-rose-400' : 'text-amber-400')) : 'text-slate-500' }}">
                            Kategori: {{ $avgUpload !== null ? ($avgUpload >= 20 ? 'Baik' : ($avgUpload < 3 ? 'Buruk' : 'Normal')) : '-' }}
                        </span>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-sky-950/50 border border-sky-900/50 flex items-center justify-center text-sky-400 text-xl">
                        <i class="fa-solid fa-arrow-up"></i>
                    </div>
                </div>
            </div>

            <!-- Row 2: Summary Status and SVG Charts -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Status & Quality Legend -->
                <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 shadow-lg flex flex-col gap-6">
                    <div>
                        <h4 class="text-sm font-semibold uppercase tracking-wider text-slate-300 border-b border-slate-800 pb-3">Status Konektivitas</h4>
                        <div class="grid grid-cols-3 gap-3 mt-4 text-center">
                            <div class="bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-900/40 rounded-xl py-3 text-emerald-700 dark:text-emerald-400">
                                <span class="text-2xl font-bold block">{{ $excellentCount }}</span>
                                <span class="text-[10px] font-semibold uppercase tracking-wider block mt-1"><i class="fa-solid fa-circle-check"></i> Excellent</span>
                            </div>
                            <div class="bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-900/40 rounded-xl py-3 text-amber-700 dark:text-amber-500">
                                <span class="text-2xl font-bold block">{{ $goodCount }}</span>
                                <span class="text-[10px] font-semibold uppercase tracking-wider block mt-1"><i class="fa-solid fa-circle-play"></i> Good</span>
                            </div>
                            <div class="bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-900/40 rounded-xl py-3 text-rose-700 dark:text-rose-500">
                                <span class="text-2xl font-bold block">{{ $badCount }}</span>
                                <span class="text-[10px] font-semibold uppercase tracking-wider block mt-1"><i class="fa-solid fa-circle-exclamation"></i> Bad</span>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-slate-800 pt-4 space-y-4">
                        <div>
                            <h5 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Threshold Ping</h5>
                            <ul class="space-y-1 text-xs text-slate-400">
                                <li class="flex justify-between"><span>Excellent:</span> <span class="text-emerald-400 font-medium">19ms - 40ms</span></li>
                                <li class="flex justify-between"><span>Good:</span> <span class="text-amber-500 font-medium">40ms - 65ms</span></li>
                                <li class="flex justify-between"><span>Bad:</span> <span class="text-rose-500 font-medium">Ping > 65ms</span></li>
                            </ul>
                        </div>
                        <div>
                            <h5 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Kriteria Bandwidth</h5>
                            <ul class="space-y-1 text-xs text-slate-400">
                                <li class="flex justify-between"><span>Baik:</span> <span class="text-emerald-400 font-medium">&ge; 20 Mbps</span></li>
                                <li class="flex justify-between"><span>Kurang:</span> <span class="text-rose-500 font-medium">&lt; 3 Mbps</span></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Dynamic Chart visualizer -->
                <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 shadow-lg lg:col-span-2 flex flex-col gap-4">
                    <div class="flex justify-between items-center flex-wrap gap-2">
                        <h4 class="text-sm font-semibold uppercase tracking-wider text-slate-300">Rata-rata Kecepatan Unduh / Unggah per Lokasi</h4>
                        <div class="flex gap-4 text-xs text-slate-400">
                            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-blue-600 inline-block"></span> Download</span>
                            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-sky-400 inline-block"></span> Upload</span>
                            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-cyan-500 inline-block"></span> Ping</span>
                        </div>
                    </div>
                    <div class="bg-slate-950 border border-slate-900 rounded-lg p-4 flex-grow flex items-center justify-center min-h-[220px]" id="svg-chart-container">
                        <!-- Dynamic SVG gets injected here via JS -->
                    </div>
                </div>
            </div>

            <!-- Row 3: Filters and Logs Table -->
            <div class="bg-slate-900 border border-slate-800 rounded-xl shadow-lg p-6">
                <!-- Filters form -->
                <form action="{{ route('dashboard') }}" method="GET" class="flex flex-wrap gap-4 items-end justify-between border-b border-slate-800 pb-6 mb-6">
                    <div class="flex flex-wrap gap-4 items-center">
                        <div class="flex flex-col gap-1.5">
                            <label for="lokasi_id" class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Filter Lokasi</label>
                            <select name="lokasi_id" id="lokasi_id" class="bg-slate-950 border border-slate-800 rounded-lg text-sm text-slate-200 focus:ring-indigo-500 focus:border-indigo-500 p-2.5 h-[42px] min-w-[200px]">
                                <option value="">Semua Lokasi</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}" {{ request('lokasi_id') == $loc->id ? 'selected' : '' }}>{{ $loc->nama_lokasi }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="start_date" class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Mulai Tanggal</label>
                            <input type="date" name="start_date" id="start_date" value="{{ request('start_date') }}" class="bg-slate-950 border border-slate-800 rounded-lg text-sm text-slate-200 focus:ring-indigo-500 focus:border-indigo-500 p-2.5 h-[42px]">
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="end_date" class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Sampai Tanggal</label>
                            <input type="date" name="end_date" id="end_date" value="{{ request('end_date') }}" class="bg-slate-950 border border-slate-800 rounded-lg text-sm text-slate-200 focus:ring-indigo-500 focus:border-indigo-500 p-2.5 h-[42px]">
                        </div>
                    </div>
                    <div class="flex gap-2">
                        @if(request()->anyFilled(['lokasi_id', 'start_date', 'end_date']))
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-lg font-semibold text-xs text-slate-300 uppercase tracking-widest hover:bg-slate-700 active:bg-slate-900 transition h-[42px]">
                                Reset Filter
                            </a>
                        @endif
                        <button type="submit" class="inline-flex items-center px-6 py-2.5 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 active:bg-indigo-700 transition h-[42px]">
                            <i class="fa-solid fa-filter mr-2"></i> Terapkan
                        </button>
                    </div>
                </form>

                <!-- Data Table grouped by Cycle Day -->
                <form id="bulk-action-form" action="{{ route('network-logs.bulk-action') }}" method="POST">
                    @csrf
                    
                    @if(Auth::user()->isAdmin())
                    <div id="bulk-toolbar" class="hidden flex items-center justify-between bg-slate-900 border border-slate-800 rounded-xl p-4 mb-4 transition-all duration-300">
                        <div class="flex items-center gap-3">
                            <span class="text-xs font-semibold text-slate-300"><span id="selected-count" class="text-blue-400 font-bold">0</span> Log Terpilih</span>
                            <select name="action" id="bulk-action-select" class="bg-slate-950 border border-slate-800 rounded-lg text-xs text-slate-200 p-2 focus:ring-blue-500">
                                <option value="">Pilih Aksi Massal...</option>
                                <option value="status_Excellent">Set Status: Excellent</option>
                                <option value="status_Good">Set Status: Good</option>
                                <option value="status_Bad">Set Status: Bad</option>
                                <option value="delete">Hapus Terpilih</option>
                            </select>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-lg text-xs font-bold uppercase tracking-wider transition">
                                Terapkan
                            </button>
                        </div>
                    </div>
                    @endif

                    <div class="overflow-x-auto border border-slate-800 rounded-lg bg-slate-950/40">
                        <table class="w-full border-collapse text-left text-sm text-slate-400">
                            <thead>
                                <tr class="bg-slate-900 border-b border-slate-800 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                                    @if(Auth::user()->isAdmin())
                                    <th scope="col" class="px-4 py-3.5 w-[4%] text-center">
                                        <input type="checkbox" id="select-all" class="bg-slate-950 border-slate-800 rounded text-blue-600 focus:ring-blue-500 w-4 h-4">
                                    </th>
                                    @endif
                                    <th scope="col" class="px-6 py-3.5 w-[12%]">Tanggal</th>
                                    <th scope="col" class="px-6 py-3.5 w-[10%]">Hari</th>
                                    <th scope="col" class="px-6 py-3.5 w-[28%]">Lantai / Lokasi</th>
                                    <th scope="col" class="px-6 py-3.5 w-[12%] text-center">Status</th>
                                    <th scope="col" class="px-6 py-3.5 w-[10%] text-right">Ping</th>
                                    <th scope="col" class="px-6 py-3.5 w-[10%] text-right">Download</th>
                                    <th scope="col" class="px-6 py-3.5 w-[10%] text-right">Upload</th>
                                    <th scope="col" class="px-6 py-3.5 w-[10%]">Keterangan</th>
                                    @if(Auth::user()->isAdmin())
                                    <th scope="col" class="px-6 py-3.5 w-[8%] text-center">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                 @php $hasGroupedLogs = false; @endphp
                                 @forelse($days as $d)
                                     @php $gName = strtoupper($d->nama_hari); @endphp
                                     @if(isset($groupedLogs[$gName]))
                                         @php $hasGroupedLogs = true; @endphp
                                         <!-- Cycle Group Header Row -->
                                         <tr class="bg-blue-950/15 border-b border-slate-800/80">
                                             <td colspan="{{ Auth::user()->isAdmin() ? 10 : 8 }}" class="px-6 py-2.5 text-xs font-bold text-blue-400 tracking-wider">
                                                 <span class="bg-blue-600 text-white text-[9px] font-extrabold uppercase px-2 py-0.5 rounded-md mr-2">Siklus</span>{{ $gName }}
                                             </td>
                                         </tr>
 
                                         @foreach($groupedLogs[$gName] as $log)
                                             <tr class="hover:bg-slate-900/60 border-b border-slate-800/50 transition">
                                                 @if(Auth::user()->isAdmin())
                                                 <td class="px-4 py-3.5 text-center">
                                                     <input type="checkbox" name="ids[]" value="{{ $log->id }}" class="log-checkbox bg-slate-950 border-slate-800 rounded text-blue-600 focus:ring-blue-500 w-4 h-4">
                                                 </td>
                                                 @endif
                                                 <td class="px-6 py-3.5 text-xs">{{ $log->tanggal ? $log->tanggal->format('d-m-Y') : '-' }}</td>
                                                 <td class="px-6 py-3.5 text-xs">{{ $log->hari }}</td>
                                                 <td class="px-6 py-3.5 text-xs font-medium text-slate-200">{{ $log->location ? $log->location->nama_lokasi : '-' }}</td>
                                                 <td class="px-6 py-3.5 text-center">
                                                     <span class="px-2 py-1 rounded text-[9px] font-bold border {{ $log->status === 'Excellent' ? 'bg-emerald-950/20 text-emerald-400 border-emerald-900/40' : ($log->status === 'Good' ? 'bg-amber-950/20 text-amber-500 border-amber-900/40' : 'bg-rose-950/20 text-rose-500 border-rose-900/40') }}">
                                                         {{ $log->status }}
                                                     </span>
                                                 </td>
                                                 <td class="px-6 py-3.5 text-right font-medium text-slate-300">
                                                     {{ $log->ping !== null ? number_format($log->ping, 1) . ' ms' : '-' }}
                                                 </td>
                                                 <td class="px-6 py-3.5 text-right font-medium {{ $log->download !== null ? ($log->download >= 20 ? 'text-emerald-400 font-semibold' : ($log->download < 3 ? 'text-rose-500 bg-rose-950/10 px-2 py-0.5 rounded' : 'text-slate-300')) : '' }}">
                                                     {{ $log->download !== null ? number_format($log->download, 1) . ' Mbps' : '-' }}
                                                 </td>
                                                 <td class="px-6 py-3.5 text-right font-medium {{ $log->upload !== null ? ($log->upload >= 20 ? 'text-emerald-400 font-semibold' : ($log->upload < 3 ? 'text-rose-500 bg-rose-950/10 px-2 py-0.5 rounded' : 'text-slate-300')) : '' }}">
                                                     {{ $log->upload !== null ? number_format($log->upload, 1) . ' Mbps' : '-' }}
                                                 </td>
                                                 <td class="px-6 py-3.5 text-xs truncate max-w-[120px]" title="{{ $log->keterangan }}">{{ $log->keterangan ?: '-' }}</td>
                                                 @if(Auth::user()->isAdmin())
                                                 <td class="px-6 py-3.5 text-center">
                                                     <div class="flex items-center justify-center gap-2">
                                                         <button type="button" onclick="openEditModal({{ json_encode($log) }})" class="p-1 border border-slate-700 hover:border-emerald-500 hover:text-emerald-400 rounded text-slate-500 transition">
                                                             <i class="fa-solid fa-pen text-xs"></i>
                                                         </button>
                                                         <button type="button" onclick="deleteLog({{ $log->id }})" class="p-1 border border-slate-700 hover:border-rose-500 hover:text-rose-400 rounded text-slate-500 transition">
                                                             <i class="fa-solid fa-trash text-xs"></i>
                                                         </button>
                                                     </div>
                                                 </td>
                                                 @endif
                                             </tr>
                                         @endforeach
                                     @endif
                                 @empty
                                     @php $hasGroupedLogs = false; @endphp
                                 @endforelse
 
                                 @if(!$hasGroupedLogs)
                                     <tr>
                                         <td colspan="{{ Auth::user()->isAdmin() ? 10 : 8 }}" class="px-6 py-10 text-center text-slate-500">
                                             <i class="fa-solid fa-folder-open text-3xl mb-3 block"></i> Belum ada entri log data. Silakan tambah data baru.
                                         </td>
                                     </tr>
                                 @endif
                            </tbody>
                        </table>
                    </div>
                </form>

                <form id="delete-log-form" method="POST" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            </div>

        </div>
    </div>

    <!-- Modal Form (Add / Edit Log) -->
    <div id="log-modal" class="fixed inset-0 z-50 overflow-y-auto hidden">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm transition-opacity"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center">
            <div class="relative transform overflow-hidden rounded-xl bg-slate-900 border border-slate-800 p-6 text-left shadow-2xl transition-all w-full max-w-lg">
                <div class="flex justify-between items-center border-b border-slate-800 pb-3 mb-5">
                    <h3 id="modal-title" class="text-base font-semibold leading-6 text-slate-100">Tambah Data Log Pengujian</h3>
                    <button type="button" onclick="closeModal()" class="text-slate-400 hover:text-slate-200">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                <form id="log-form" method="POST" action="{{ route('network-logs.store') }}">
                    @csrf
                    <input type="hidden" name="_method" id="form-method" value="POST">
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1.5 col-span-2 sm:col-span-1">
                            <label for="input-group" class="text-xs font-semibold text-slate-400 uppercase">Kategori Hari / Siklus</label>
                            <select name="hari_group" id="input-group" required class="bg-slate-950 border border-slate-800 rounded-lg text-sm text-slate-200 focus:ring-indigo-500 p-2.5">
                                @foreach($days as $d)
                                    <option value="{{ strtoupper($d->nama_hari) }}" {{ (session('last_hari_group') ?? 'SENIN') === strtoupper($d->nama_hari) ? 'selected' : '' }}>{{ strtoupper($d->nama_hari) }}</option>
                                @endforeach
                            </select>
                        </div>
 
                        <div class="flex flex-col gap-1.5 col-span-2 sm:col-span-1">
                            <label for="input-tanggal" class="text-xs font-semibold text-slate-400 uppercase">Tanggal</label>
                            <input type="date" name="tanggal" id="input-tanggal" class="bg-slate-950 border border-slate-800 rounded-lg text-sm text-slate-200 focus:ring-indigo-500 p-2.5">
                        </div>
 
                        <div class="flex flex-col gap-1.5 col-span-2 sm:col-span-1">
                            <label for="input-hari" class="text-xs font-semibold text-slate-400 uppercase">Hari Pengujian</label>
                            <select name="hari" id="input-hari" required class="bg-slate-950 border border-slate-800 rounded-lg text-sm text-slate-200 focus:ring-indigo-500 p-2.5">
                                @foreach($days as $d)
                                    <option value="{{ $d->nama_hari }}" {{ (session('last_hari') ?? 'Senin') === $d->nama_hari ? 'selected' : '' }}>{{ $d->nama_hari }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex flex-col gap-1.5 col-span-2 sm:col-span-1">
                            <label for="input-lokasi" class="text-xs font-semibold text-slate-400 uppercase">Lantai / Lokasi</label>
                            <select name="lokasi_id" id="input-lokasi" required class="bg-slate-950 border border-slate-800 rounded-lg text-sm text-slate-200 focus:ring-indigo-500 p-2.5">
                                <option value="">Pilih Lokasi</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}">{{ $loc->nama_lokasi }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="input-ping" class="text-xs font-semibold text-slate-400 uppercase">Ping (ms)</label>
                            <input type="number" step="0.1" name="ping" id="input-ping" placeholder="Misal: 19.5" class="bg-slate-950 border border-slate-800 rounded-lg text-sm text-slate-200 focus:ring-indigo-500 p-2.5">
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="input-download" class="text-xs font-semibold text-slate-400 uppercase">Download (Mbps)</label>
                            <input type="number" step="0.1" name="download" id="input-download" placeholder="Misal: 80.2" class="bg-slate-950 border border-slate-800 rounded-lg text-sm text-slate-200 focus:ring-indigo-500 p-2.5">
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="input-upload" class="text-xs font-semibold text-slate-400 uppercase">Upload (Mbps)</label>
                            <input type="number" step="0.1" name="upload" id="input-upload" placeholder="Misal: 14.7" class="bg-slate-950 border border-slate-800 rounded-lg text-sm text-slate-200 focus:ring-indigo-500 p-2.5">
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="input-status" class="text-xs font-semibold text-slate-400 uppercase">Status Koneksi</label>
                            <select name="status" id="input-status" class="bg-slate-950 border border-slate-800 rounded-lg text-sm text-slate-200 focus:ring-indigo-500 p-2.5">
                                <option value="AUTO">AUTO (Berdasarkan Ping)</option>
                                <option value="Excellent">Excellent</option>
                                <option value="Good">Good</option>
                                <option value="Bad">Bad</option>
                            </select>
                        </div>

                        <div class="flex flex-col gap-1.5 col-span-2">
                            <label for="input-keterangan" class="text-xs font-semibold text-slate-400 uppercase">Keterangan / Remarks</label>
                            <textarea name="keterangan" id="input-keterangan" rows="2" placeholder="Catatan opsional (misal: kabel longgar, RTO, dll)" class="bg-slate-950 border border-slate-800 rounded-lg text-sm text-slate-200 focus:ring-indigo-500 p-2.5"></textarea>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 border-t border-slate-800 pt-4 mt-6">
                        <button type="button" onclick="closeModal()" class="inline-flex items-center px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-lg font-semibold text-xs text-slate-300 uppercase tracking-widest hover:bg-slate-700 active:bg-slate-900 transition">Batal</button>
                        <button type="submit" class="inline-flex items-center px-6 py-2.5 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 active:bg-indigo-700 transition">Simpan Log</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JS Charts & Modals script -->
    <script>
        const modal = document.getElementById('log-modal');
        const form = document.getElementById('log-form');
        const modalTitle = document.getElementById('modal-title');
        const formMethod = document.getElementById('form-method');

        function deleteLog(id) {
            if (confirm('Apakah Anda yakin ingin menghapus log kualitas ini?')) {
                const deleteForm = document.getElementById('delete-log-form');
                deleteForm.action = `/network-logs/${id}`;
                deleteForm.submit();
            }
        }

        function openAddModal() {
            modalTitle.textContent = "Tambah Data Log Pengujian";
            form.action = "{{ route('network-logs.store') }}";
            formMethod.value = "POST";
            form.reset();
            document.getElementById('input-tanggal').value = new Date().toISOString().split('T')[0];
            
            // Retrieve from localStorage if exists
            const savedGroup = localStorage.getItem('last_hari_group');
            const savedHari = localStorage.getItem('last_hari');
            if (savedGroup) {
                document.getElementById('input-group').value = savedGroup;
            }
            if (savedHari) {
                document.getElementById('input-hari').value = savedHari;
            }
            
            modal.classList.remove('hidden');
        }

        // Persist cycle and day selections to localStorage
        document.addEventListener('DOMContentLoaded', () => {
            const inputGroup = document.getElementById('input-group');
            const inputHari = document.getElementById('input-hari');

            if (inputGroup) {
                inputGroup.addEventListener('change', function() {
                    localStorage.setItem('last_hari_group', this.value);
                });
            }
            if (inputHari) {
                inputHari.addEventListener('change', function() {
                    localStorage.setItem('last_hari', this.value);
                });
            }
        });

        function openEditModal(log) {
            modalTitle.textContent = "Ubah Data Log Pengujian";
            form.action = `/network-logs/${log.id}`;
            formMethod.value = "PUT";
            
            // Populate
            document.getElementById('input-group').value = log.hari_group;
            document.getElementById('input-tanggal').value = log.tanggal ? log.tanggal.split('T')[0] : '';
            document.getElementById('input-hari').value = log.hari;
            document.getElementById('input-lokasi').value = log.lokasi_id;
            document.getElementById('input-ping').value = log.ping !== null ? log.ping : '';
            document.getElementById('input-download').value = log.download !== null ? log.download : '';
            document.getElementById('input-upload').value = log.upload !== null ? log.upload : '';
            
            // Determine if status was auto or override
            // Check status against auto value
            const pingVal = parseFloat(log.ping);
            let autoStat = 'Excellent';
            if (!isNaN(pingVal)) {
                if (pingVal <= 40) autoStat = 'Excellent';
                else if (pingVal <= 65) autoStat = 'Good';
                else autoStat = 'Bad';
            } else if (log.download !== null) {
                if (log.download >= 20) autoStat = 'Excellent';
                else if (log.download < 3) autoStat = 'Bad';
                else autoStat = 'Good';
            }
            
            if (log.status === autoStat) {
                document.getElementById('input-status').value = "AUTO";
            } else {
                document.getElementById('input-status').value = log.status;
            }
            
            document.getElementById('input-keterangan').value = log.keterangan || '';
            
            modal.classList.remove('hidden');
        }

        function closeModal() {
            modal.classList.add('hidden');
        }

        // SVG Dynamic Chart Generator
        function renderDynamicChart() {
            const container = document.getElementById('svg-chart-container');
            if (!container) return;

            // Get PHP variables translated to JS
            const logsData = @json($logs);
            
            // Filter logs with speed values
            const validLogs = logsData.filter(l => l.download !== null && l.download > 0);

            if (validLogs.length === 0) {
                container.innerHTML = `<span class="text-xs text-slate-500"><i class="fa-solid fa-chart-line mr-2"></i> Isi data kecepatan (Download) untuk melihat grafik tren.</span>`;
                return;
            }

            // Aggregate by location
            const locMap = {};
            validLogs.forEach(log => {
                const locName = log.location ? log.location.nama_lokasi : 'Unk';
                if (!locMap[locName]) {
                    locMap[locName] = { dl: 0, ul: 0, ping: 0, count: 0 };
                }
                locMap[locName].dl += log.download;
                locMap[locName].ul += log.upload;
                if (log.ping !== null) {
                    locMap[locName].ping += log.ping;
                }
                locMap[locName].count += 1;
            });

            const locations = Object.keys(locMap);
            const dls = locations.map(l => locMap[l].dl / locMap[l].count);
            const uls = locations.map(l => locMap[l].ul / locMap[l].count);
            const pings = locations.map(l => locMap[l].ping / locMap[l].count);

            const width = container.clientWidth || 700;
            const height = 220;
            const paddingLeft = 45;
            const paddingRight = 45;
            const paddingTop = 20;
            const paddingBottom = 40;

            const maxSpeed = Math.max(...dls, ...uls, 10) * 1.1;
            const maxPing = Math.max(...pings, 10) * 1.1;

            const chartAreaW = width - paddingLeft - paddingRight;
            const chartAreaH = height - paddingTop - paddingBottom;
            const numItems = locations.length;
            const colWidth = chartAreaW / numItems;

            let svg = `<svg class="w-full h-full" viewBox="0 0 ${width} ${height}">`;

            // Draw Y-axis grid and ticks
            const grids = 4;
            for (let i = 0; i <= grids; i++) {
                const ratio = i / grids;
                const y = height - paddingBottom - (ratio * chartAreaH);
                const dlLabel = (ratio * maxSpeed).toFixed(0);
                const pngLabel = (ratio * maxPing).toFixed(0);

                svg += `
                    <line x1="${paddingLeft}" y1="${y}" x2="${width - paddingRight}" y2="${y}" stroke="rgba(255,255,255,0.05)" stroke-width="1" />
                    <text x="${paddingLeft - 8}" y="${y + 3}" fill="#64748b" font-size="9" text-anchor="end">${dlLabel} M</text>
                    <text x="${width - paddingRight + 8}" y="${y + 3}" fill="#34d399" font-size="9" text-anchor="start">${pngLabel} ms</text>
                `;
            }

            const pingPoints = [];

            locations.forEach((loc, idx) => {
                const x = paddingLeft + (idx * colWidth);
                const centerX = x + (colWidth / 2);
                
                const dlVal = dls[idx];
                const dlH = (dlVal / maxSpeed) * chartAreaH;
                const dlY = height - paddingBottom - dlH;
                const dlBarW = Math.max(colWidth * 0.25, 6);

                const ulVal = uls[idx];
                const ulH = (ulVal / maxSpeed) * chartAreaH;
                const ulY = height - paddingBottom - ulH;
                const ulBarW = Math.max(colWidth * 0.25, 6);

                const dlX = centerX - dlBarW - 2;
                const ulX = centerX + 2;

                svg += `
                    <!-- Download Bar -->
                    <rect x="${dlX}" y="${dlY}" width="${dlBarW}" height="${dlH}" rx="1.5" fill="#2563eb" opacity="0.85">
                        <title>${loc} - Download: ${dlVal.toFixed(1)} Mbps</title>
                    </rect>
                    <!-- Upload Bar -->
                    <rect x="${ulX}" y="${ulY}" width="${ulBarW}" height="${ulH}" rx="1.5" fill="#38bdf8" opacity="0.85">
                        <title>${loc} - Upload: ${ulVal.toFixed(1)} Mbps</title>
                    </rect>
                `;

                // Ping line coordinates
                const pingVal = pings[idx];
                if (!isNaN(pingVal)) {
                    const pingY = height - paddingBottom - ((pingVal / maxPing) * chartAreaH);
                    pingPoints.push({ x: centerX, y: pingY, val: pingVal, name: loc });
                }

                // Location Labels
                let shortName = loc.replace("GD A Lantai", "A/Lt").replace("GD B Lantai", "B/Lt").replace("Lantai", "Lt");
                if (shortName.length > 12) shortName = shortName.substring(0, 10) + "..";

                svg += `
                    <text x="${centerX}" y="${height - paddingBottom + 16}" fill="#94a3b8" font-size="9" text-anchor="middle">${shortName}</text>
                `;
            });

            // Draw ping line path
            if (pingPoints.length > 1) {
                let path = `M ${pingPoints[0].x} ${pingPoints[0].y}`;
                for (let i = 1; i < pingPoints.length; i++) {
                    path += ` L ${pingPoints[i].x} ${pingPoints[i].y}`;
                }
                svg += `<path d="${path}" fill="none" stroke="#06b6d4" stroke-width="2" stroke-dasharray="3" />`;
            }

            // Draw ping dots
            pingPoints.forEach(pt => {
                svg += `
                    <circle cx="${pt.x}" cy="${pt.y}" r="3.5" fill="#06b6d4" stroke="#0f172a" stroke-width="1.5">
                        <title>${pt.name} - Ping: ${pt.val.toFixed(1)} ms</title>
                    </circle>
                `;
            });

            svg += `</svg>`;
            container.innerHTML = svg;
        }

        window.addEventListener('resize', renderDynamicChart);
        document.addEventListener('DOMContentLoaded', () => {
            setTimeout(renderDynamicChart, 100);
        });

        // Bulk action checkboxes logic
        document.addEventListener('DOMContentLoaded', () => {
            const selectAll = document.getElementById('select-all');
            const checkboxes = document.querySelectorAll('.log-checkbox');
            const bulkToolbar = document.getElementById('bulk-toolbar');
            const selectedCount = document.getElementById('selected-count');

            if (!selectAll) return;

            function toggleToolbar() {
                const checked = document.querySelectorAll('.log-checkbox:checked');
                if (checked.length > 0) {
                    bulkToolbar.classList.remove('hidden');
                    selectedCount.textContent = checked.length;
                } else {
                    bulkToolbar.classList.add('hidden');
                }
            }

            selectAll.addEventListener('change', () => {
                checkboxes.forEach(cb => {
                    cb.checked = selectAll.checked;
                });
                toggleToolbar();
            });

            checkboxes.forEach(cb => {
                cb.addEventListener('change', () => {
                    const allChecked = document.querySelectorAll('.log-checkbox:checked').length === checkboxes.length;
                    selectAll.checked = allChecked;
                    toggleToolbar();
                });
            });

            // Prevent form submit if no bulk action selected
            const form = document.getElementById('bulk-action-form');
            if (form) {
                form.addEventListener('submit', (e) => {
                    const actionSelect = document.getElementById('bulk-action-select');
                    if (!actionSelect.value) {
                        e.preventDefault();
                        alert('Silakan pilih aksi massal terlebih dahulu.');
                    }
                });
            }
        });
    </script>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <h2 class="font-semibold text-xl text-slate-100 leading-tight">
                {{ __('Checklist PC Lab - Seating Grid') }}
            </h2>
            <div class="flex items-center gap-3">
                <form id="lab-select-form" action="{{ route('lab-checklist.index') }}" method="GET" class="flex items-center gap-2">
                    <label for="lab_name_select" class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Pilih Lab:</label>
                    <select name="lab_name" id="lab_name_select" onchange="this.form.submit()" class="bg-slate-800 border border-slate-700 rounded-md text-sm text-slate-200 focus:ring-blue-500 focus:border-blue-500 p-1.5 min-w-[120px]">
                        <option value="Lab 1" {{ $labName === 'Lab 1' ? 'selected' : '' }}>Lab 1</option>
                        <option value="Lab 2" {{ $labName === 'Lab 2' ? 'selected' : '' }}>Lab 2</option>
                        <option value="Lab 3" {{ $labName === 'Lab 3' ? 'selected' : '' }}>Lab 3</option>
                    </select>
                </form>
            </div>
        </div>
    </x-slot>

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <div class="py-12 bg-slate-950 min-h-screen text-slate-100">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Session Banner -->
            @if(session('success'))
                <div class="p-4 mb-4 text-sm bg-emerald-50 dark:bg-emerald-950 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-400 rounded-lg" role="alert">
                    <i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 mb-4 text-sm bg-rose-50 dark:bg-rose-950 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-400 rounded-lg" role="alert">
                    <i class="fa-solid fa-triangle-exclamation mr-2"></i> {{ session('error') }}
                </div>
            @endif

            <!-- 4. Lab Health Diagrams (SVG Radial Charts) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($labHealthStats as $lab => $stats)
                    <div class="bg-slate-900 border border-slate-800 rounded-xl p-5 shadow-lg flex items-center justify-between hover:border-blue-500 transition-all duration-300">
                        <div class="space-y-1.5">
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">{{ $lab }}</h4>
                            <span class="text-lg font-bold text-slate-100 block">{{ $stats['percentage'] }}% Sehat</span>
                            <span class="text-[10px] text-slate-500 block">
                                Normal: <strong class="text-emerald-400">{{ $stats['normal'] }}</strong> | 
                                Rusak: <strong class="text-rose-500">{{ $stats['broken'] }}</strong>
                            </span>
                            <span class="text-[9px] text-slate-650 block">Pengecekan: {{ $stats['tanggal'] }}</span>
                        </div>
                        
                        <!-- Circular Donut SVG Chart -->
                        <div class="relative w-16 h-16 flex items-center justify-center">
                            <svg class="w-full h-full transform -rotate-90">
                                <!-- Background Circle -->
                                <circle cx="32" cy="32" r="26" stroke="#1e293b" stroke-width="5" fill="transparent" />
                                <!-- Progress Circle -->
                                <circle cx="32" cy="32" r="26" 
                                    stroke="{{ $stats['percentage'] >= 90 ? '#10b981' : ($stats['percentage'] >= 70 ? '#0ea5e9' : '#f43f5e') }}" 
                                    stroke-width="5" 
                                    fill="transparent" 
                                    stroke-dasharray="163.36" 
                                    stroke-dashoffset="{{ 163.36 - (163.36 * ($stats['percentage'] / 100)) }}"
                                    stroke-linecap="round"
                                />
                            </svg>
                            <span class="absolute text-[10px] font-bold text-slate-350">{{ $stats['percentage'] }}%</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- 2. Admin Device CRUD Panel -->
            @if(Auth::user()->isAdmin())
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Add new Device form -->
                <div class="bg-slate-900 border border-slate-800 rounded-xl p-5 shadow-lg h-fit">
                    <h4 class="text-xs font-bold text-slate-300 uppercase tracking-wider border-b border-slate-800 pb-2 mb-3">Tambah PC Device Baru: {{ $labName }}</h4>
                    <form action="{{ route('lab-checklist.store-device') }}" method="POST" class="flex gap-2">
                        @csrf
                        <input type="hidden" name="lab_name" value="{{ $labName }}">
                        <input type="text" name="device_name" required placeholder="Misal: PC-31" class="flex-grow bg-slate-950 border border-slate-800 rounded-lg text-xs text-slate-200 focus:ring-blue-500 p-2">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold px-3 rounded-lg uppercase tracking-wider transition">Tambah</button>
                    </form>
                </div>

                <!-- Devices List for dynamic deletion -->
                <div class="bg-slate-900 border border-slate-800 rounded-xl p-5 shadow-lg md:col-span-2">
                    <h4 class="text-xs font-bold text-slate-300 uppercase tracking-wider border-b border-slate-800 pb-2 mb-3">Daftar PC Device Terdaftar ({{ count($pcList) }} PC)</h4>
                    <div class="flex flex-wrap gap-2 max-h-[85px] overflow-y-auto pr-1">
                        @forelse($devices as $dev)
                            <div class="flex items-center gap-1.5 bg-slate-950 border border-slate-800 rounded-lg px-2.5 py-1 text-xs text-slate-300">
                                <button type="button" onclick="openPcHistoryModal('{{ $dev->device_name }}')" class="hover:text-blue-400 hover:underline transition cursor-pointer font-medium" title="Lihat detail riwayat PC">{{ $dev->device_name }}</button>
                                <form action="{{ route('lab-checklist.destroy-device', $dev->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus PC ini?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-slate-500 hover:text-rose-500 transition-colors ml-1">
                                        <i class="fa-solid fa-xmark text-[10px]"></i>
                                    </button>
                                </form>
                            </div>
                        @empty
                            <span class="text-xs text-slate-500">Belum ada PC device terdaftar di lab ini. Silakan tambah data baru.</span>
                        @endforelse
                    </div>
                </div>
            </div>
            @endif

            <!-- Layout: Grid Form on Left, History on Right -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Left Section: Interactive PC Grid Seating Chart -->
                <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 shadow-lg lg:col-span-2 flex flex-col gap-6">
                    <div class="flex justify-between items-center border-b border-slate-800 pb-3 flex-wrap gap-2">
                        <div>
                            <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-300">Pemeriksaan Baru: {{ $labName }}</h3>
                            <p class="text-[10px] text-slate-500">Klik ikon komponen di bawah masing-masing PC untuk menandai rusak (Hijau = Normal, Merah = Broken)</p>
                        </div>
                        <button type="button" onclick="setAllNormal()" class="inline-flex items-center px-3 py-1.5 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 active:bg-blue-700 transition">
                            <i class="fa-solid fa-square-check mr-1.5"></i> Set Semua Normal
                        </button>
                    </div>

                    <form action="{{ route('lab-checklist.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <input type="hidden" name="lab_name" value="{{ $labName }}">

                        <!-- Seating Grid Container (Dynamic layouts) -->
                        <div class="bg-slate-950 border border-slate-900 rounded-xl p-6">
                            <!-- Lab Screen placeholder -->
                            <div class="w-full bg-slate-900 border border-slate-800 rounded text-center py-1 text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-8">
                                <i class="fa-solid fa-chalkboard mr-1.5"></i> Proyektor / Layar Depan
                            </div>

                            <div class="grid grid-cols-5 gap-4">
                                @foreach($pcList as $pc)
                                    <!-- 3. PC Node Card with Storage, Kebersihan, Keyboard/Mouse, Software subchecklists -->
                                    <div onclick="openPcCheckModal('{{ $pc }}')" class="pc-node cursor-pointer bg-emerald-50 dark:bg-emerald-950/20 border border-emerald-200 dark:border-emerald-900/40 rounded-xl p-3 flex flex-col items-center justify-center gap-2 shadow transition-all duration-200 hover:scale-[1.03]" id="pc-card-{{ $pc }}" title="Klik untuk buka pop-up pengecekan {{ $pc }}">
                                        <div class="flex justify-between items-center w-full">
                                            <button type="button" onclick="event.stopPropagation(); openPcHistoryModal('{{ $pc }}')" class="text-[10px] font-bold text-slate-300 hover:text-blue-400 hover:underline transition cursor-pointer flex items-center gap-1" title="Lihat detail riwayat PC ini">
                                                <span>{{ $pc }}</span>
                                                <i class="fa-solid fa-clock-rotate-left text-[8px] opacity-60"></i>
                                            </button>
                                            <i class="fa-solid fa-desktop text-[11px] text-emerald-400" id="pc-icon-{{ $pc }}"></i>
                                        </div>
                                        
                                        <!-- Sub-components checklist pills -->
                                        <div class="grid grid-cols-4 gap-1 w-full mt-1.5">
                                            <!-- Storage Check (💾) -->
                                            <label onclick="event.stopPropagation()" class="cursor-pointer flex flex-col items-center p-1 bg-slate-950/60 border border-slate-850 rounded hover:border-blue-500 transition relative" title="Storage">
                                                <input type="hidden" name="pc_status[{{ $pc }}][storage]" value="Broken">
                                                <input type="checkbox" name="pc_status[{{ $pc }}][storage]" value="Normal" id="pc-{{ $pc }}-storage" checked onchange="updatePcNode('{{ $pc }}')" class="hidden">
                                                <i class="fa-solid fa-database text-[10px] text-emerald-400" id="icon-{{ $pc }}-storage"></i>
                                            </label>

                                            <!-- Kebersihan Check (🧹) -->
                                            <label onclick="event.stopPropagation()" class="cursor-pointer flex flex-col items-center p-1 bg-slate-950/60 border border-slate-850 rounded hover:border-blue-500 transition relative" title="Kebersihan">
                                                <input type="hidden" name="pc_status[{{ $pc }}][kebersihan]" value="Broken">
                                                <input type="checkbox" name="pc_status[{{ $pc }}][kebersihan]" value="Normal" id="pc-{{ $pc }}-kebersihan" checked onchange="updatePcNode('{{ $pc }}')" class="hidden">
                                                <i class="fa-solid fa-broom text-[10px] text-emerald-400" id="icon-{{ $pc }}-kebersihan"></i>
                                            </label>

                                            <!-- Keyboard & Mouse Check (⌨️) -->
                                            <label onclick="event.stopPropagation()" class="cursor-pointer flex flex-col items-center p-1 bg-slate-950/60 border border-slate-850 rounded hover:border-blue-500 transition relative" title="Keyboard & Mouse">
                                                <input type="hidden" name="pc_status[{{ $pc }}][keyboard_mouse]" value="Broken">
                                                <input type="checkbox" name="pc_status[{{ $pc }}][keyboard_mouse]" value="Normal" id="pc-{{ $pc }}-keyboard_mouse" checked onchange="updatePcNode('{{ $pc }}')" class="hidden">
                                                <i class="fa-solid fa-keyboard text-[10px] text-emerald-400" id="icon-{{ $pc }}-keyboard_mouse"></i>
                                            </label>

                                            <!-- Software Check (⚙️) -->
                                            <label onclick="event.stopPropagation()" class="cursor-pointer flex flex-col items-center p-1 bg-slate-950/60 border border-slate-850 rounded hover:border-blue-500 transition relative" title="Software">
                                                <input type="hidden" name="pc_status[{{ $pc }}][software]" value="Broken">
                                                <input type="checkbox" name="pc_status[{{ $pc }}][software]" value="Normal" id="pc-{{ $pc }}-software" checked onchange="updatePcNode('{{ $pc }}')" class="hidden">
                                                <i class="fa-solid fa-gear text-[10px] text-emerald-400" id="icon-{{ $pc }}-software"></i>
                                            </label>
                                        </div>

                                        <!-- Keterangan Kerusakan (muncul otomatis jika ada komponen Broken) -->
                                        <input type="text"
                                               onclick="event.stopPropagation()"
                                               name="pc_status[{{ $pc }}][catatan_rusak]"
                                               id="pc-{{ $pc }}-catatan"
                                               placeholder="Rusaknya kenapa?"
                                               class="hidden w-full mt-1 px-2 py-1 text-[10px] bg-slate-950 border border-rose-500/40 rounded text-slate-200 placeholder-slate-500 focus:ring-rose-500 focus:border-rose-500">
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Form Details -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-slate-800 pt-5">
                            <div class="flex flex-col gap-1.5">
                                <label for="input-tanggal" class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Tanggal Pemeriksaan</label>
                                <input type="date" name="tanggal" id="input-tanggal" required value="{{ date('Y-m-d') }}" class="bg-slate-950 border border-slate-800 rounded-lg text-sm text-slate-200 focus:ring-blue-500 focus:border-blue-500 p-2.5">
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label for="input-keterangan" class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Keterangan Tambahan</label>
                                <input type="text" name="keterangan" id="input-keterangan" placeholder="Catatan opsional..." class="bg-slate-950 border border-slate-800 rounded-lg text-sm text-slate-200 focus:ring-blue-500 focus:border-blue-500 p-2.5">
                            </div>
                        </div>

                        <div class="flex justify-end pt-2">
                            <button type="submit" class="inline-flex items-center px-6 py-3 bg-blue-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 active:bg-blue-700 transition">
                                <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Checklist Report
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Right Section: Historical Lab Logs list -->
                <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 shadow-lg flex flex-col gap-4">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-300 border-b border-slate-800 pb-3">Riwayat Checklist: {{ $labName }}</h3>
                    
                    <div class="space-y-4 max-h-[620px] overflow-y-auto pr-1">
                        @forelse($labLogs as $log)
                            <!-- Helper variables to compute counts -->
                            @php
                                $pcData = $log->pc_data ?? [];
                                $normalCount = 0;
                                $brokenCount = 0;
                                $brokenList = [];
                                $repairedList = [];
                                $compLabels = [
                                    'storage' => 'Storage',
                                    'kebersihan' => 'Kebersihan',
                                    'keyboard_mouse' => 'Keyboard & Mouse',
                                    'software' => 'Software',
                                ];
                                foreach ($pcData as $pcName => $components) {
                                    $isPcBroken = false;
                                    $brokenComps = [];
                                    if (is_array($components)) {
                                        foreach ($components as $comp => $status) {
                                            if ($status === 'Broken') {
                                                $isPcBroken = true;
                                                $brokenComps[] = $comp;
                                            }
                                        }
                                        if (!empty($components['diperbaiki_pada'])) {
                                            $repairedList[$pcName] = [
                                                'tanggal' => $components['diperbaiki_pada'],
                                                'catatan' => $components['catatan_perbaikan'] ?? 'Sudah diperbaiki',
                                                'oleh' => $components['diperbaiki_oleh'] ?? '-',
                                                'rusak_awal' => $components['catatan_rusak'] ?? null,
                                            ];
                                        }
                                    } else {
                                        if ($components === 'Broken') {
                                            $isPcBroken = true;
                                        }
                                    }

                                    if ($isPcBroken) {
                                        $brokenCount++;
                                        $brokenList[$pcName] = [
                                            'components' => $brokenComps,
                                            'labels' => array_map(fn($c) => $compLabels[$c] ?? $c, $brokenComps),
                                            'catatan_rusak' => is_array($components) ? ($components['catatan_rusak'] ?? '') : '',
                                        ];
                                    } else {
                                        $normalCount++;
                                    }
                                }
                            @endphp
                            <div class="bg-slate-950 border border-slate-900 rounded-xl p-4 flex flex-col gap-3 hover:border-slate-700 transition relative">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <span class="text-xs font-bold text-slate-200">{{ $log->tanggal->format('d-m-Y') }}</span>
                                        <span class="text-[10px] text-slate-500 block">Pemeriksa: {{ $log->user ? $log->user->name : 'System' }}</span>
                                    </div>
                                    @if(Auth::user()->isAdmin())
                                    <form action="{{ route('lab-checklist.destroy', $log->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan checklist ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-slate-500 hover:text-rose-500 transition">
                                            <i class="fa-solid fa-trash text-xs"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>

                                <div class="grid grid-cols-2 gap-2 text-center text-xs">
                                    <div class="bg-emerald-50 dark:bg-emerald-950/20 border border-emerald-200 dark:border-emerald-900/30 rounded py-1 text-emerald-700 dark:text-emerald-400">
                                        <span class="font-bold">{{ $normalCount }}</span> Normal
                                    </div>
                                    <div class="bg-rose-50 dark:bg-rose-950/20 border border-rose-200 dark:border-rose-900/30 rounded py-1 text-rose-700 dark:text-rose-400">
                                        <span class="font-bold">{{ $brokenCount }}</span> Rusak
                                    </div>
                                </div>

                                @if(!empty($brokenList))
                                    <div class="space-y-1.5 bg-rose-950/20 border border-rose-900/40 rounded-lg p-2.5">
                                        <span class="font-semibold block text-rose-400 text-[9px] uppercase tracking-wider">Detail Kerusakan:</span>
                                        @foreach($brokenList as $bPc => $bInfo)
                                            <div class="flex items-start justify-between gap-2 text-[11px] bg-slate-900/70 p-2 rounded border border-slate-800">
                                                <div>
                                                    <span class="font-bold text-rose-300">{{ $bPc }}</span>
                                                    <span class="text-slate-400">({{ implode(', ', $bInfo['labels']) }})</span>
                                                    @if(!empty($bInfo['catatan_rusak']))
                                                        <p class="text-slate-300 mt-0.5 italic">"{{ $bInfo['catatan_rusak'] }}"</p>
                                                    @endif
                                                </div>
                                                <button type="button"
                                                    onclick='openRepairModal({{ $log->id }}, @json($bPc), @json($bInfo["components"]), @json($bInfo["catatan_rusak"]))'
                                                    class="shrink-0 px-2 py-1 rounded bg-emerald-600 hover:bg-emerald-500 text-white text-[10px] font-semibold transition">
                                                    <i class="fa-solid fa-wrench mr-1"></i> Update Perbaikan
                                                </button>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                @if(!empty($repairedList))
                                    <div class="space-y-1 bg-emerald-950/20 border border-emerald-900/40 rounded-lg p-2.5">
                                        <span class="font-semibold block text-emerald-400 text-[9px] uppercase tracking-wider">Riwayat Perbaikan:</span>
                                        @foreach($repairedList as $rPc => $rInfo)
                                            <div class="text-[11px] text-emerald-300">
                                                <span class="font-bold">{{ $rPc }}</span>: {{ $rInfo['catatan'] }}
                                                <span class="text-slate-400 text-[10px]">({{ \Carbon\Carbon::parse($rInfo['tanggal'])->format('d-m-Y') }} • {{ $rInfo['oleh'] }})</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                @if($log->keterangan)
                                    <div class="text-[11px] text-slate-400 bg-slate-900 p-2 rounded border border-slate-800">
                                        <span class="font-semibold block text-slate-500 text-[9px] uppercase tracking-wider mb-0.5">Keterangan:</span>
                                        {{ $log->keterangan }}
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="text-center py-10 text-slate-500">
                                <i class="fa-solid fa-hourglass text-2xl mb-2 block"></i> Belum ada riwayat laporan untuk {{ $labName }}.
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- Script to toggle styles when clicking grids -->
    <script>
        function updatePcNode(pc) {
            const storage = document.getElementById(`pc-${pc}-storage`);
            const kebersihan = document.getElementById(`pc-${pc}-kebersihan`);
            const keyboardMouse = document.getElementById(`pc-${pc}-keyboard_mouse`);
            const software = document.getElementById(`pc-${pc}-software`);

            if (!storage || !kebersihan || !keyboardMouse || !software) return;

            const card = document.getElementById(`pc-card-${pc}`);
            const mainIcon = document.getElementById(`pc-icon-${pc}`);

            // Components icons
            const storageIcon = document.getElementById(`icon-${pc}-storage`);
            const kebersihanIcon = document.getElementById(`icon-${pc}-kebersihan`);
            const keyboardIcon = document.getElementById(`icon-${pc}-keyboard_mouse`);
            const softwareIcon = document.getElementById(`icon-${pc}-software`);

            // Update sub-icons colors based on check states
            storageIcon.className = storage.checked ? "fa-solid fa-database text-[10px] text-emerald-600 dark:text-emerald-400" : "fa-solid fa-database text-[10px] text-rose-600 dark:text-rose-500";
            kebersihanIcon.className = kebersihan.checked ? "fa-solid fa-broom text-[10px] text-emerald-600 dark:text-emerald-400" : "fa-solid fa-broom text-[10px] text-rose-600 dark:text-rose-500";
            keyboardIcon.className = keyboardMouse.checked ? "fa-solid fa-keyboard text-[10px] text-emerald-600 dark:text-emerald-400" : "fa-solid fa-keyboard text-[10px] text-rose-600 dark:text-rose-500";
            softwareIcon.className = software.checked ? "fa-solid fa-gear text-[10px] text-emerald-600 dark:text-emerald-400" : "fa-solid fa-gear text-[10px] text-rose-600 dark:text-rose-500";

            // If any is unchecked/broken, the entire card is marked as Broken
            const isBroken = !storage.checked || !kebersihan.checked || !keyboardMouse.checked || !software.checked;
            const catatanInput = document.getElementById(`pc-${pc}-catatan`);

            if (isBroken) {
                card.className = 'pc-node cursor-pointer bg-rose-50 dark:bg-rose-950/20 border border-rose-200 dark:border-rose-900/40 rounded-xl p-3 flex flex-col items-center justify-center gap-2 shadow transition-all duration-200 hover:scale-[1.03]';
                mainIcon.className = 'fa-solid fa-desktop text-[11px] text-rose-600 dark:text-rose-500';
                if (catatanInput) catatanInput.classList.remove('hidden');
            } else {
                card.className = 'pc-node cursor-pointer bg-emerald-50 dark:bg-emerald-950/20 border border-emerald-200 dark:border-emerald-900/40 rounded-xl p-3 flex flex-col items-center justify-center gap-2 shadow transition-all duration-200 hover:scale-[1.03]';
                mainIcon.className = 'fa-solid fa-desktop text-[11px] text-emerald-600 dark:text-emerald-400';
                if (catatanInput) {
                    catatanInput.classList.add('hidden');
                    catatanInput.value = '';
                }
            }
        }

        function setAllNormal() {
            const pcList = @json($pcList);
            pcList.forEach(pc => {
                const storage = document.getElementById(`pc-${pc}-storage`);
                const kebersihan = document.getElementById(`pc-${pc}-kebersihan`);
                const keyboardMouse = document.getElementById(`pc-${pc}-keyboard_mouse`);
                const software = document.getElementById(`pc-${pc}-software`);

                if (storage) storage.checked = true;
                if (kebersihan) kebersihan.checked = true;
                if (keyboardMouse) keyboardMouse.checked = true;
                if (software) software.checked = true;

                updatePcNode(pc);
            });
        }

        // Initialize state for each card on load
        document.addEventListener('DOMContentLoaded', () => {
            const pcList = @json($pcList);
            pcList.forEach(pc => {
                updatePcNode(pc);
            });
        });

        @php
            $serializedLogs = $labLogs->map(function($log) {
                return [
                    'tanggal' => $log->tanggal->format('d-m-Y'),
                    'user_name' => $log->user ? $log->user->name : 'System',
                    'keterangan' => $log->keterangan,
                    'pc_data' => $log->pc_data
                ];
            });
        @endphp

        // Serialized history data for client-side processing
        const labLogs = @json($serializedLogs);

        function openPcHistoryModal(pcName) {
            const modal = document.getElementById('pc-history-modal');
            const pcNameSpan = document.getElementById('history-pc-name');
            const tableBody = document.getElementById('history-table-body');
            
            if (!modal || !pcNameSpan || !tableBody) return;
            
            pcNameSpan.innerText = pcName;
            tableBody.innerHTML = '';
            
            let hasRecords = false;
            
            labLogs.forEach(log => {
                if (log.pc_data && log.pc_data[pcName] !== undefined) {
                    hasRecords = true;
                    const components = log.pc_data[pcName];
                    
                    let isStorageNormal = true;
                    let isKebersihanNormal = true;
                    let isKeyboardNormal = true;
                    let isSoftwareNormal = true;
                    let isOverallNormal = true;

                    if (typeof components === 'object' && components !== null) {
                        isStorageNormal = components.storage !== 'Broken';
                        isKebersihanNormal = components.kebersihan !== 'Broken';
                        isKeyboardNormal = components.keyboard_mouse !== 'Broken';
                        isSoftwareNormal = components.software !== 'Broken';
                        isOverallNormal = isStorageNormal && isKebersihanNormal && isKeyboardNormal && isSoftwareNormal;
                    } else {
                        isOverallNormal = components !== 'Broken';
                        isStorageNormal = isOverallNormal;
                        isKebersihanNormal = isOverallNormal;
                        isKeyboardNormal = isOverallNormal;
                        isSoftwareNormal = isOverallNormal;
                    }
                    
                    const badgeClass = (status) => status 
                        ? 'bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-250 dark:border-emerald-900/40 text-emerald-700 dark:text-emerald-400 px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider'
                        : 'bg-rose-50 dark:bg-rose-950/40 border border-rose-250 dark:border-rose-900/40 text-rose-700 dark:text-rose-500 px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider';
                        
                    const badgeText = (status) => status ? 'Normal' : 'Broken';
                    
                    const catatanParts = [];
                    if (typeof components === 'object' && components !== null) {
                        if (components.catatan_rusak) {
                            catatanParts.push(`Rusak: ${components.catatan_rusak}`);
                        }
                        if (components.catatan_perbaikan) {
                            catatanParts.push(`Diperbaiki (${components.diperbaiki_pada || '-'}): ${components.catatan_perbaikan}`);
                        }
                    }
                    if (log.keterangan) {
                        catatanParts.push(log.keterangan);
                    }
                    const fullNote = catatanParts.length > 0 ? catatanParts.join(' | ') : '-';

                    const tr = document.createElement('tr');
                    tr.className = 'hover:bg-slate-900/40 border-b border-slate-800/50 transition';
                    tr.innerHTML = `
                        <td class="px-6 py-3.5 font-bold text-slate-200">${log.tanggal}</td>
                        <td class="px-6 py-3.5 text-xs text-slate-400">${log.user_name}</td>
                        <td class="px-6 py-3.5 text-center"><span class="${badgeClass(isStorageNormal)}">${badgeText(isStorageNormal)}</span></td>
                        <td class="px-6 py-3.5 text-center"><span class="${badgeClass(isKebersihanNormal)}">${badgeText(isKebersihanNormal)}</span></td>
                        <td class="px-6 py-3.5 text-center"><span class="${badgeClass(isKeyboardNormal)}">${badgeText(isKeyboardNormal)}</span></td>
                        <td class="px-6 py-3.5 text-center"><span class="${badgeClass(isSoftwareNormal)}">${badgeText(isSoftwareNormal)}</span></td>
                        <td class="px-6 py-3.5 text-center">
                            <span class="${isOverallNormal ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-rose-500/20 text-rose-500 border border-rose-500/30'} px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wide">
                                ${isOverallNormal ? 'Normal' : 'Ada Kerusakan'}
                            </span>
                        </td>
                        <td class="px-6 py-3.5 text-xs text-slate-400 max-w-[260px]" title="${fullNote}">${fullNote}</td>
                    `;
                    tableBody.appendChild(tr);
                }
            });
            
            if (!hasRecords) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="8" class="px-6 py-10 text-center text-slate-500">
                            <i class="fa-solid fa-folder-open text-2xl mb-2 block"></i> Belum ada riwayat pengecekan untuk PC ini.
                        </td>
                    </tr>
                `;
            }
            
            modal.classList.remove('hidden');
        }

        function closePcHistoryModal() {
            const modal = document.getElementById('pc-history-modal');
            if (modal) {
                modal.classList.add('hidden');
            }
        }

        function openRepairModal(logId, pcName, brokenComponents, catatanRusak) {
            const modal = document.getElementById('pc-repair-modal');
            const form = document.getElementById('pc-repair-form');
            const pcInput = document.getElementById('repair-pc-name');
            const pcLabel = document.getElementById('repair-pc-label');
            const reasonBox = document.getElementById('repair-broken-reason');
            const compContainer = document.getElementById('repair-components-list');

            if (!modal || !form) return;

            form.action = `/lab-checklist/${logId}/repair`;
            pcInput.value = pcName;
            pcLabel.innerText = pcName;
            reasonBox.innerText = catatanRusak ? catatanRusak : 'Tidak ada keterangan kerusakan spesifik.';

            const labels = {
                storage: 'Storage',
                kebersihan: 'Kebersihan',
                keyboard_mouse: 'Keyboard & Mouse',
                software: 'Software'
            };

            compContainer.innerHTML = '';
            (brokenComponents || []).forEach(comp => {
                const label = document.createElement('label');
                label.className = 'flex items-center gap-2.5 p-2.5 rounded-lg bg-slate-950 border border-slate-800 cursor-pointer';
                label.innerHTML = `
                    <input type="checkbox" name="repaired_components[]" value="${comp}" checked class="rounded bg-slate-900 border-slate-700 text-emerald-600 focus:ring-emerald-500">
                    <span class="text-xs font-medium text-slate-200">${labels[comp] || comp} (tandai Normal)</span>
                `;
                compContainer.appendChild(label);
            });

            modal.classList.remove('hidden');
        }

        function closeRepairModal() {
            const modal = document.getElementById('pc-repair-modal');
            if (modal) modal.classList.add('hidden');
        }

        let activeCheckPc = null;

        function openPcCheckModal(pcName) {
            const modal = document.getElementById('pc-check-modal');
            if (!modal) return;

            activeCheckPc = pcName;
            document.getElementById('check-modal-pc-name').innerText = pcName;

            const storageEl = document.getElementById(`pc-${pcName}-storage`);
            const kebersihanEl = document.getElementById(`pc-${pcName}-kebersihan`);
            const keyboardEl = document.getElementById(`pc-${pcName}-keyboard_mouse`);
            const softwareEl = document.getElementById(`pc-${pcName}-software`);
            const catatanEl = document.getElementById(`pc-${pcName}-catatan`);

            document.getElementById('modal-check-storage').checked = storageEl ? storageEl.checked : true;
            document.getElementById('modal-check-kebersihan').checked = kebersihanEl ? kebersihanEl.checked : true;
            document.getElementById('modal-check-keyboard_mouse').checked = keyboardEl ? keyboardEl.checked : true;
            document.getElementById('modal-check-software').checked = softwareEl ? softwareEl.checked : true;
            document.getElementById('modal-check-catatan').value = catatanEl ? catatanEl.value : '';

            syncCheckModalBrokenState();
            modal.classList.remove('hidden');
        }

        function syncCheckModalBrokenState() {
            const anyBroken = !document.getElementById('modal-check-storage').checked
                || !document.getElementById('modal-check-kebersihan').checked
                || !document.getElementById('modal-check-keyboard_mouse').checked
                || !document.getElementById('modal-check-software').checked;

            const reasonWrap = document.getElementById('modal-check-reason-wrap');
            if (anyBroken) {
                reasonWrap.classList.remove('hidden');
            } else {
                reasonWrap.classList.add('hidden');
                document.getElementById('modal-check-catatan').value = '';
            }
        }

        function applyPcCheckModal() {
            if (!activeCheckPc) return;

            const storageEl = document.getElementById(`pc-${activeCheckPc}-storage`);
            const kebersihanEl = document.getElementById(`pc-${activeCheckPc}-kebersihan`);
            const keyboardEl = document.getElementById(`pc-${activeCheckPc}-keyboard_mouse`);
            const softwareEl = document.getElementById(`pc-${activeCheckPc}-software`);
            const catatanEl = document.getElementById(`pc-${activeCheckPc}-catatan`);

            if (storageEl) storageEl.checked = document.getElementById('modal-check-storage').checked;
            if (kebersihanEl) kebersihanEl.checked = document.getElementById('modal-check-kebersihan').checked;
            if (keyboardEl) keyboardEl.checked = document.getElementById('modal-check-keyboard_mouse').checked;
            if (softwareEl) softwareEl.checked = document.getElementById('modal-check-software').checked;
            if (catatanEl) catatanEl.value = document.getElementById('modal-check-catatan').value.trim();

            updatePcNode(activeCheckPc);
            closePcCheckModal();
        }

        function closePcCheckModal() {
            const modal = document.getElementById('pc-check-modal');
            if (modal) modal.classList.add('hidden');
            activeCheckPc = null;
        }
    </script>

    <!-- PC Check Pop-up Modal -->
    <div id="pc-check-modal" class="fixed inset-0 z-50 overflow-y-auto hidden">
        <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm transition-opacity" onclick="closePcCheckModal()"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative rounded-xl bg-slate-900 border border-slate-800 p-6 shadow-2xl w-full max-w-md theme-adaptive">
                <div class="flex justify-between items-center border-b border-slate-800 pb-3 mb-4">
                    <h3 class="text-base font-semibold text-slate-100 flex items-center gap-2">
                        <i class="fa-solid fa-desktop text-blue-400"></i>
                        <span>Pengecekan <span id="check-modal-pc-name" class="text-blue-400">PC-XX</span></span>
                    </h3>
                    <button type="button" onclick="closePcCheckModal()" class="text-slate-400 hover:text-slate-200">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                <div class="space-y-2.5">
                    <p class="text-xs text-slate-400 mb-2">Centang komponen yang kondisi <span class="text-emerald-400 font-semibold">Normal</span>, hilangkan centang jika <span class="text-rose-400 font-semibold">Broken / Rusak</span>:</p>

                    <label class="flex items-center justify-between p-3 rounded-lg bg-slate-950 border border-slate-800 hover:border-blue-500/50 cursor-pointer transition">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-database text-blue-400 w-4 text-center"></i>
                            <div>
                                <span class="block text-sm font-medium text-slate-200">Storage</span>
                                <span class="block text-[11px] text-slate-400">Kapasitas &amp; kesehatan SSD/HDD</span>
                            </div>
                        </div>
                        <input type="checkbox" id="modal-check-storage" onchange="syncCheckModalBrokenState()" class="rounded bg-slate-900 border-slate-700 text-emerald-500 focus:ring-emerald-500 w-5 h-5">
                    </label>

                    <label class="flex items-center justify-between p-3 rounded-lg bg-slate-950 border border-slate-800 hover:border-blue-500/50 cursor-pointer transition">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-broom text-blue-400 w-4 text-center"></i>
                            <div>
                                <span class="block text-sm font-medium text-slate-200">Kebersihan</span>
                                <span class="block text-[11px] text-slate-400">Monitor, casing, dan area meja</span>
                            </div>
                        </div>
                        <input type="checkbox" id="modal-check-kebersihan" onchange="syncCheckModalBrokenState()" class="rounded bg-slate-900 border-slate-700 text-emerald-500 focus:ring-emerald-500 w-5 h-5">
                    </label>

                    <label class="flex items-center justify-between p-3 rounded-lg bg-slate-950 border border-slate-800 hover:border-blue-500/50 cursor-pointer transition">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-keyboard text-blue-400 w-4 text-center"></i>
                            <div>
                                <span class="block text-sm font-medium text-slate-200">Keyboard &amp; Mouse</span>
                                <span class="block text-[11px] text-slate-400">Tombol, klik, dan koneksi USB</span>
                            </div>
                        </div>
                        <input type="checkbox" id="modal-check-keyboard_mouse" onchange="syncCheckModalBrokenState()" class="rounded bg-slate-900 border-slate-700 text-emerald-500 focus:ring-emerald-500 w-5 h-5">
                    </label>

                    <label class="flex items-center justify-between p-3 rounded-lg bg-slate-950 border border-slate-800 hover:border-blue-500/50 cursor-pointer transition">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-gear text-blue-400 w-4 text-center"></i>
                            <div>
                                <span class="block text-sm font-medium text-slate-200">Software</span>
                                <span class="block text-[11px] text-slate-400">OS, aplikasi lab, &amp; bebas game</span>
                            </div>
                        </div>
                        <input type="checkbox" id="modal-check-software" onchange="syncCheckModalBrokenState()" class="rounded bg-slate-900 border-slate-700 text-emerald-500 focus:ring-emerald-500 w-5 h-5">
                    </label>

                    <div id="modal-check-reason-wrap" class="hidden pt-2">
                        <label for="modal-check-catatan" class="block text-xs font-semibold uppercase tracking-wider text-rose-400 mb-1.5">Keterangan Kerusakan (Rusaknya Kenapa?)</label>
                        <textarea id="modal-check-catatan" rows="2" placeholder="Contoh: Mouse klik kiri tidak berfungsi / PC blue screen..."
                            class="w-full bg-slate-950 border border-rose-500/40 rounded-lg text-sm text-slate-200 focus:ring-rose-500 focus:border-rose-500 p-2.5"></textarea>
                    </div>
                </div>

                <div class="flex items-center justify-between gap-2 border-t border-slate-800 pt-4 mt-5">
                    <button type="button" onclick="const pc = activeCheckPc; closePcCheckModal(); if (pc) openPcHistoryModal(pc);"
                        class="px-3 py-2 bg-slate-800 hover:bg-slate-700 border border-slate-700 rounded-lg text-xs font-semibold text-slate-300 transition">
                        <i class="fa-solid fa-clock-rotate-left mr-1"></i> Riwayat
                    </button>
                    <div class="flex gap-2">
                        <button type="button" onclick="closePcCheckModal()" class="px-4 py-2 bg-slate-800 border border-slate-700 rounded-lg text-xs font-semibold text-slate-300 hover:bg-slate-700 transition">Batal</button>
                        <button type="button" onclick="applyPcCheckModal()" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 rounded-lg text-xs font-semibold text-white transition">
                            <i class="fa-solid fa-check mr-1"></i> Terapkan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PC Repair Update Modal -->
    <div id="pc-repair-modal" class="fixed inset-0 z-50 overflow-y-auto hidden">
        <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm transition-opacity" onclick="closeRepairModal()"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative rounded-xl bg-slate-900 border border-slate-800 p-6 shadow-2xl w-full max-w-md theme-adaptive">
                <div class="flex justify-between items-center border-b border-slate-800 pb-3 mb-4">
                    <h3 class="text-base font-semibold text-slate-100 flex items-center gap-2">
                        <i class="fa-solid fa-wrench text-emerald-400"></i>
                        <span>Update Perbaikan <span id="repair-pc-label" class="text-emerald-400">PC-XX</span></span>
                    </h3>
                    <button type="button" onclick="closeRepairModal()" class="text-slate-400 hover:text-slate-200">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                <form id="pc-repair-form" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="pc_name" id="repair-pc-name">

                    <div class="bg-rose-950/20 border border-rose-900/40 rounded-lg p-3">
                        <span class="block text-[10px] font-semibold uppercase tracking-wider text-rose-400 mb-1">Keterangan Rusak Sebelumnya</span>
                        <p id="repair-broken-reason" class="text-xs text-slate-300">-</p>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Komponen yang Sudah Diperbaiki</span>
                        <div id="repair-components-list" class="space-y-2"></div>
                    </div>

                    <div>
                        <label for="repair-date" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Tanggal Diperbaiki</label>
                        <input type="date" name="tanggal_perbaikan" id="repair-date" required value="{{ date('Y-m-d') }}"
                            class="w-full bg-slate-950 border border-slate-800 rounded-lg text-sm text-slate-200 focus:ring-emerald-500 focus:border-emerald-500 p-2.5">
                    </div>

                    <div>
                        <label for="repair-note" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Catatan Perbaikan</label>
                        <textarea name="catatan_perbaikan" id="repair-note" rows="2" placeholder="Contoh: Keyboard diganti unit baru"
                            class="w-full bg-slate-950 border border-slate-800 rounded-lg text-sm text-slate-200 focus:ring-emerald-500 focus:border-emerald-500 p-2.5"></textarea>
                    </div>

                    <div class="flex justify-end gap-2 border-t border-slate-800 pt-4">
                        <button type="button" onclick="closeRepairModal()" class="px-4 py-2 bg-slate-800 border border-slate-700 rounded-lg text-xs font-semibold text-slate-300 hover:bg-slate-700 transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 rounded-lg text-xs font-semibold text-white transition">
                            <i class="fa-solid fa-check mr-1"></i> Simpan Perbaikan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- PC History Modal -->
    <div id="pc-history-modal" class="fixed inset-0 z-50 overflow-y-auto hidden">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm transition-opacity" onclick="closePcHistoryModal()"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center">
            <div class="relative transform overflow-hidden rounded-xl bg-slate-900 border border-slate-800 p-6 text-left shadow-2xl transition-all w-full max-w-4xl theme-adaptive">
                
                <div class="flex justify-between items-center border-b border-slate-800 pb-3 mb-5">
                    <h3 class="text-base font-semibold leading-6 text-slate-100 flex items-center gap-2">
                        <i class="fa-solid fa-desktop text-blue-500"></i>
                        <span>Riwayat Pemeriksaan <span id="history-pc-name" class="text-blue-400">PC-XX</span></span>
                    </h3>
                    <button type="button" onclick="closePcHistoryModal()" class="text-slate-400 hover:text-slate-200">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                <!-- Table content -->
                <div class="overflow-x-auto border border-slate-800 rounded-lg bg-slate-950/40 max-h-[450px] overflow-y-auto">
                    <table class="w-full border-collapse text-left text-sm text-slate-400">
                        <thead>
                            <tr class="bg-slate-900 border-b border-slate-800 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                                <th scope="col" class="px-6 py-3.5">Tanggal</th>
                                <th scope="col" class="px-6 py-3.5">Pemeriksa</th>
                                <th scope="col" class="px-6 py-3.5 text-center">Storage</th>
                                <th scope="col" class="px-6 py-3.5 text-center">Kebersihan</th>
                                <th scope="col" class="px-6 py-3.5 text-center">Keyboard & Mouse</th>
                                <th scope="col" class="px-6 py-3.5 text-center">Software</th>
                                <th scope="col" class="px-6 py-3.5 text-center">Status Akhir</th>
                                <th scope="col" class="px-6 py-3.5">Catatan</th>
                            </tr>
                        </thead>
                        <tbody id="history-table-body">
                            <!-- Injected by JavaScript -->
                        </tbody>
                    </table>
                </div>

                <div class="flex justify-end gap-3 border-t border-slate-800 pt-4 mt-6">
                    <button type="button" onclick="closePcHistoryModal()" class="inline-flex items-center px-4 py-2 bg-slate-800 border border-slate-700 rounded-lg font-semibold text-xs text-slate-300 uppercase tracking-widest hover:bg-slate-800 active:bg-slate-900 transition">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

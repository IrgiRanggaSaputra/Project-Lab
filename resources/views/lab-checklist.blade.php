<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight">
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
                <div class="p-4 mb-4 text-sm bg-emerald-950 border border-emerald-800 text-emerald-400 rounded-lg" role="alert">
                    <i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 mb-4 text-sm bg-rose-950 border border-rose-800 text-rose-400 rounded-lg" role="alert">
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
                                <span>{{ $dev->device_name }}</span>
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
                                    <div class="pc-node bg-emerald-950/20 border border-emerald-900/40 rounded-xl p-3 flex flex-col items-center justify-center gap-2 shadow transition-all duration-200 hover:scale-[1.03]" id="pc-card-{{ $pc }}">
                                        <div class="flex justify-between items-center w-full">
                                            <span class="text-[10px] font-bold text-slate-300">{{ $pc }}</span>
                                            <i class="fa-solid fa-desktop text-[11px] text-emerald-400" id="pc-icon-{{ $pc }}"></i>
                                        </div>
                                        
                                        <!-- Sub-components checklist pills -->
                                        <div class="grid grid-cols-4 gap-1 w-full mt-1.5">
                                            <!-- Storage Check (💾) -->
                                            <label class="cursor-pointer flex flex-col items-center p-1 bg-slate-950/60 border border-slate-850 rounded hover:border-blue-500 transition relative" title="Storage">
                                                <input type="hidden" name="pc_status[{{ $pc }}][storage]" value="Broken">
                                                <input type="checkbox" name="pc_status[{{ $pc }}][storage]" value="Normal" id="pc-{{ $pc }}-storage" checked onchange="updatePcNode('{{ $pc }}')" class="hidden">
                                                <i class="fa-solid fa-database text-[10px] text-emerald-400" id="icon-{{ $pc }}-storage"></i>
                                            </label>

                                            <!-- Kebersihan Check (🧹) -->
                                            <label class="cursor-pointer flex flex-col items-center p-1 bg-slate-950/60 border border-slate-850 rounded hover:border-blue-500 transition relative" title="Kebersihan">
                                                <input type="hidden" name="pc_status[{{ $pc }}][kebersihan]" value="Broken">
                                                <input type="checkbox" name="pc_status[{{ $pc }}][kebersihan]" value="Normal" id="pc-{{ $pc }}-kebersihan" checked onchange="updatePcNode('{{ $pc }}')" class="hidden">
                                                <i class="fa-solid fa-broom text-[10px] text-emerald-400" id="icon-{{ $pc }}-kebersihan"></i>
                                            </label>

                                            <!-- Keyboard & Mouse Check (⌨️) -->
                                            <label class="cursor-pointer flex flex-col items-center p-1 bg-slate-950/60 border border-slate-850 rounded hover:border-blue-500 transition relative" title="Keyboard & Mouse">
                                                <input type="hidden" name="pc_status[{{ $pc }}][keyboard_mouse]" value="Broken">
                                                <input type="checkbox" name="pc_status[{{ $pc }}][keyboard_mouse]" value="Normal" id="pc-{{ $pc }}-keyboard_mouse" checked onchange="updatePcNode('{{ $pc }}')" class="hidden">
                                                <i class="fa-solid fa-keyboard text-[10px] text-emerald-400" id="icon-{{ $pc }}-keyboard_mouse"></i>
                                            </label>

                                            <!-- Software Check (⚙️) -->
                                            <label class="cursor-pointer flex flex-col items-center p-1 bg-slate-950/60 border border-slate-850 rounded hover:border-blue-500 transition relative" title="Software">
                                                <input type="hidden" name="pc_status[{{ $pc }}][software]" value="Broken">
                                                <input type="checkbox" name="pc_status[{{ $pc }}][software]" value="Normal" id="pc-{{ $pc }}-software" checked onchange="updatePcNode('{{ $pc }}')" class="hidden">
                                                <i class="fa-solid fa-gear text-[10px] text-emerald-400" id="icon-{{ $pc }}-software"></i>
                                            </label>
                                        </div>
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
                                foreach ($pcData as $pcName => $components) {
                                    $isPcBroken = false;
                                    if (is_array($components)) {
                                        foreach ($components as $comp => $status) {
                                            if ($status === 'Broken') {
                                                $isPcBroken = true;
                                            }
                                        }
                                    } else {
                                        // Fallback for old simple data
                                        if ($components === 'Broken') {
                                            $isPcBroken = true;
                                        }
                                    }

                                    if ($isPcBroken) {
                                        $brokenCount++;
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
                                    <div class="bg-emerald-950/20 border border-emerald-900/30 rounded py-1 text-emerald-400">
                                        <span class="font-bold">{{ $normalCount }}</span> Normal
                                    </div>
                                    <div class="bg-rose-950/20 border border-rose-900/30 rounded py-1 text-rose-400">
                                        <span class="font-bold">{{ $brokenCount }}</span> Rusak
                                    </div>
                                </div>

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
            storageIcon.className = storage.checked ? "fa-solid fa-database text-[10px] text-emerald-400" : "fa-solid fa-database text-[10px] text-rose-500";
            kebersihanIcon.className = kebersihan.checked ? "fa-solid fa-broom text-[10px] text-emerald-400" : "fa-solid fa-broom text-[10px] text-rose-500";
            keyboardIcon.className = keyboardMouse.checked ? "fa-solid fa-keyboard text-[10px] text-emerald-400" : "fa-solid fa-keyboard text-[10px] text-rose-500";
            softwareIcon.className = software.checked ? "fa-solid fa-gear text-[10px] text-emerald-400" : "fa-solid fa-gear text-[10px] text-rose-500";

            // If any is unchecked/broken, the entire card is marked as Broken
            const isBroken = !storage.checked || !kebersihan.checked || !keyboardMouse.checked || !software.checked;

            if (isBroken) {
                card.className = 'pc-node bg-rose-950/20 border border-rose-900/40 rounded-xl p-3 flex flex-col items-center justify-center gap-2 shadow transition-all duration-200 hover:scale-[1.03]';
                mainIcon.className = 'fa-solid fa-desktop text-[11px] text-rose-500';
            } else {
                card.className = 'pc-node bg-emerald-950/20 border border-emerald-900/40 rounded-xl p-3 flex flex-col items-center justify-center gap-2 shadow transition-all duration-200 hover:scale-[1.03]';
                mainIcon.className = 'fa-solid fa-desktop text-[11px] text-emerald-400';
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
    </script>
</x-app-layout>

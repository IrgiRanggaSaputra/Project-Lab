<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <div>
                <h2 class="font-semibold text-xl text-slate-100 leading-tight">
                    {{ __('Piket Pengecekan Lab (Mingguan & Bulanan)') }}
                </h2>
                <p class="text-xs text-slate-400 mt-1">
                    Piket mingguan (kebersihan perangkat &amp; perekabelan) dan piket bulanan (cek storage device &amp; hapus game).
                </p>
            </div>
        </div>
    </x-slot>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <div class="py-8 bg-slate-950 min-h-screen text-slate-100" x-data="{ jenisPiket: 'mingguan' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="p-4 text-sm bg-emerald-950/60 border border-emerald-800 text-emerald-300 rounded-xl flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-400"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 text-sm bg-rose-950/60 border border-rose-800 text-rose-300 rounded-xl">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- KPI Summary Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-slate-900 border border-slate-800 rounded-xl p-4">
                    <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Piket Mingguan</div>
                    <div class="mt-2 flex items-baseline justify-between">
                        <span class="text-2xl font-bold text-blue-400">{{ $stats['total_mingguan'] }}</span>
                        <span class="text-xs text-slate-500">Laporan</span>
                    </div>
                </div>
                <div class="bg-slate-900 border border-slate-800 rounded-xl p-4">
                    <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Piket Bulanan</div>
                    <div class="mt-2 flex items-baseline justify-between">
                        <span class="text-2xl font-bold text-indigo-400">{{ $stats['total_bulanan'] }}</span>
                        <span class="text-xs text-slate-500">Laporan</span>
                    </div>
                </div>
                <div class="bg-slate-900 border border-slate-800 rounded-xl p-4">
                    <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Status Selesai</div>
                    <div class="mt-2 flex items-baseline justify-between">
                        <span class="text-2xl font-bold text-emerald-400">{{ $stats['selesai'] }}</span>
                        <span class="text-xs text-slate-500">Tuntas</span>
                    </div>
                </div>
                <div class="bg-slate-900 border border-slate-800 rounded-xl p-4">
                    <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Perlu Tindak Lanjut</div>
                    <div class="mt-2 flex items-baseline justify-between">
                        <span class="text-2xl font-bold text-amber-400">{{ $stats['tindak_lanjut'] }}</span>
                        <span class="text-xs text-slate-500">Pending</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Form Input Piket -->
                <div class="lg:col-span-5 bg-slate-900 border border-slate-800 rounded-xl p-6 shadow-lg h-fit">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-200 border-b border-slate-800 pb-3 mb-4">
                        <i class="fa-solid fa-clipboard-check mr-2 text-blue-400"></i> Input Laporan Piket
                    </h3>

                    <form action="{{ route('piket.store') }}" method="POST" class="space-y-4">
                        @csrf

                        <!-- Pilih Jenis Piket -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Jenis Piket</label>
                            <div class="grid grid-cols-2 gap-2">
                                <button type="button"
                                    @click="jenisPiket = 'mingguan'"
                                    :class="jenisPiket === 'mingguan' ? 'bg-blue-600 text-white border-blue-500' : 'bg-slate-950 text-slate-300 border-slate-800 hover:bg-slate-800'"
                                    class="py-2.5 px-3 rounded-lg border text-xs font-semibold transition flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-calendar-week"></i> Mingguan
                                </button>
                                <button type="button"
                                    @click="jenisPiket = 'bulanan'"
                                    :class="jenisPiket === 'bulanan' ? 'bg-indigo-600 text-white border-indigo-500' : 'bg-slate-950 text-slate-300 border-slate-800 hover:bg-slate-800'"
                                    class="py-2.5 px-3 rounded-lg border text-xs font-semibold transition flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-calendar-days"></i> Bulanan
                                </button>
                            </div>
                            <input type="hidden" name="jenis_piket" :value="jenisPiket">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="piket-tanggal" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Tanggal</label>
                                <input type="date" name="tanggal" id="piket-tanggal" required value="{{ date('Y-m-d') }}"
                                    class="w-full bg-slate-950 border border-slate-800 rounded-lg text-sm text-slate-200 focus:ring-blue-500 focus:border-blue-500 p-2.5">
                            </div>

                            <div>
                                <label for="piket-lab" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Laboratorium</label>
                                <select name="lab_name" id="piket-lab" required
                                    class="w-full bg-slate-950 border border-slate-800 rounded-lg text-sm text-slate-200 focus:ring-blue-500 focus:border-blue-500 p-2.5">
                                    @foreach($labs as $lab)
                                        <option value="{{ $lab }}">{{ $lab }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Checklist Mingguan -->
                        <div x-show="jenisPiket === 'mingguan'" class="space-y-2.5 pt-2 border-t border-slate-800">
                            <p class="text-xs font-semibold text-blue-400 uppercase tracking-wider">Checklist Piket Mingguan</p>

                            <label class="flex items-start gap-3 p-3 rounded-lg bg-slate-950 border border-slate-800 hover:border-blue-500/50 cursor-pointer transition">
                                <input type="checkbox" name="kebersihan_perangkat" value="1" checked
                                    class="mt-0.5 rounded bg-slate-900 border-slate-700 text-blue-600 focus:ring-blue-500">
                                <div>
                                    <span class="block text-sm font-medium text-slate-200">Kebersihan Perangkat (Device)</span>
                                    <span class="block text-xs text-slate-400">Monitor, casing PC/AIO, keyboard, mouse, dan meja lab bersih dari debu.</span>
                                </div>
                            </label>

                            <label class="flex items-start gap-3 p-3 rounded-lg bg-slate-950 border border-slate-800 hover:border-blue-500/50 cursor-pointer transition">
                                <input type="checkbox" name="perekabelan" value="1" checked
                                    class="mt-0.5 rounded bg-slate-900 border-slate-700 text-blue-600 focus:ring-blue-500">
                                <div>
                                    <span class="block text-sm font-medium text-slate-200">Perekabelan</span>
                                    <span class="block text-xs text-slate-400">Kabel power, LAN, HDMI/VGA, dan USB tertata rapi dan terpasang aman.</span>
                                </div>
                            </label>
                        </div>

                        <!-- Checklist Bulanan -->
                        <div x-show="jenisPiket === 'bulanan'" style="display: none;" class="space-y-2.5 pt-2 border-t border-slate-800">
                            <p class="text-xs font-semibold text-indigo-400 uppercase tracking-wider">Checklist Piket Bulanan</p>

                            <label class="flex items-start gap-3 p-3 rounded-lg bg-slate-950 border border-slate-800 hover:border-indigo-500/50 cursor-pointer transition">
                                <input type="checkbox" name="cek_storage" value="1" checked
                                    class="mt-0.5 rounded bg-slate-900 border-slate-700 text-indigo-600 focus:ring-indigo-500">
                                <div>
                                    <span class="block text-sm font-medium text-slate-200">Cek Storage Device</span>
                                    <span class="block text-xs text-slate-400">Kapasitas disk/SSD mencukupi, tidak penuh, dan kondisi kesehatan storage normal.</span>
                                </div>
                            </label>

                            <label class="flex items-start gap-3 p-3 rounded-lg bg-slate-950 border border-slate-800 hover:border-indigo-500/50 cursor-pointer transition">
                                <input type="checkbox" name="hapus_game" value="1" checked
                                    class="mt-0.5 rounded bg-slate-900 border-slate-700 text-indigo-600 focus:ring-indigo-500">
                                <div>
                                    <span class="block text-sm font-medium text-slate-200">Hapus Game</span>
                                    <span class="block text-xs text-slate-400">Sudah memeriksa dan menghapus game atau aplikasi tidak resmi di seluruh PC.</span>
                                </div>
                            </label>
                        </div>

                        <div>
                            <label for="piket-keterangan" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Keterangan / Catatan</label>
                            <textarea name="keterangan" id="piket-keterangan" rows="3" placeholder="Contoh: Kabel PC-04 dirapikan, atau 2 game dihapus di MSI-12..."
                                class="w-full bg-slate-950 border border-slate-800 rounded-lg text-sm text-slate-200 focus:ring-blue-500 focus:border-blue-500 p-2.5"></textarea>
                        </div>

                        <button type="submit" class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-500 text-white font-semibold text-sm rounded-lg transition shadow">
                            <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Laporan Piket
                        </button>
                    </form>
                </div>

                <!-- Riwayat Piket -->
                <div class="lg:col-span-7 bg-slate-900 border border-slate-800 rounded-xl p-6 shadow-lg flex flex-col gap-4">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-800 pb-3">
                        <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-200">
                            <i class="fa-solid fa-clock-rotate-left mr-2 text-blue-400"></i> Riwayat Piket Pengecekan
                        </h3>

                        <form method="GET" action="{{ route('piket.index') }}" class="flex flex-wrap items-center gap-2">
                            <select name="jenis" onchange="this.form.submit()" class="bg-slate-950 border border-slate-800 rounded-lg text-xs text-slate-200 py-1.5 px-2.5">
                                <option value="all" {{ $jenisFilter === 'all' ? 'selected' : '' }}>Semua Jenis</option>
                                <option value="mingguan" {{ $jenisFilter === 'mingguan' ? 'selected' : '' }}>Mingguan</option>
                                <option value="bulanan" {{ $jenisFilter === 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                            </select>

                            <select name="lab_name" onchange="this.form.submit()" class="bg-slate-950 border border-slate-800 rounded-lg text-xs text-slate-200 py-1.5 px-2.5">
                                <option value="all" {{ $labFilter === 'all' ? 'selected' : '' }}>Semua Lab</option>
                                @foreach($labs as $lab)
                                    <option value="{{ $lab }}" {{ $labFilter === $lab ? 'selected' : '' }}>{{ $lab }}</option>
                                @endforeach
                            </select>
                        </form>
                    </div>

                    <div class="space-y-3 max-h-[640px] overflow-y-auto pr-1">
                        @forelse($piketLogs as $log)
                            @php
                                $items = $log->checklist_data ?? [];
                            @endphp
                            <div class="bg-slate-950 border border-slate-800 rounded-xl p-4 space-y-3 hover:border-slate-700 transition">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="text-sm font-bold text-slate-100">{{ $log->hari }}, {{ $log->tanggal->format('d-m-Y') }}</span>
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $log->jenis_piket === 'mingguan' ? 'bg-blue-950 text-blue-400 border border-blue-900/50' : 'bg-indigo-950 text-indigo-400 border border-indigo-900/50' }}">
                                                {{ $log->jenis_piket }}
                                            </span>
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-800 text-slate-300">
                                                {{ $log->lab_name }}
                                            </span>
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $log->status === 'Selesai' ? 'bg-emerald-950 text-emerald-400 border border-emerald-900/50' : 'bg-amber-950 text-amber-400 border border-amber-900/50' }}">
                                                {{ $log->status }}
                                            </span>
                                        </div>
                                        <p class="text-[11px] text-slate-400 mt-1">Petugas: {{ $log->user ? $log->user->name : 'System' }}</p>
                                    </div>

                                    @if(Auth::user()->isAdmin())
                                        <form action="{{ route('piket.destroy', $log->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus laporan piket ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-slate-500 hover:text-rose-500 transition p-1" title="Hapus">
                                                <i class="fa-solid fa-trash text-xs"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                                    @if($log->jenis_piket === 'mingguan')
                                        <div class="flex items-center justify-between px-3 py-2 rounded-lg border {{ ($items['kebersihan_perangkat'] ?? false) ? 'bg-emerald-950/30 border-emerald-900/40 text-emerald-300' : 'bg-rose-950/30 border-rose-900/40 text-rose-300' }}">
                                            <span>Kebersihan Perangkat</span>
                                            <span class="font-bold">{{ ($items['kebersihan_perangkat'] ?? false) ? 'Sudah' : 'Belum' }}</span>
                                        </div>
                                        <div class="flex items-center justify-between px-3 py-2 rounded-lg border {{ ($items['perekabelan'] ?? false) ? 'bg-emerald-950/30 border-emerald-900/40 text-emerald-300' : 'bg-rose-950/30 border-rose-900/40 text-rose-300' }}">
                                            <span>Perekabelan</span>
                                            <span class="font-bold">{{ ($items['perekabelan'] ?? false) ? 'Rapi' : 'Perlu Perbaikan' }}</span>
                                        </div>
                                    @else
                                        <div class="flex items-center justify-between px-3 py-2 rounded-lg border {{ ($items['cek_storage'] ?? false) ? 'bg-emerald-950/30 border-emerald-900/40 text-emerald-300' : 'bg-rose-950/30 border-rose-900/40 text-rose-300' }}">
                                            <span>Cek Storage Device</span>
                                            <span class="font-bold">{{ ($items['cek_storage'] ?? false) ? 'Aman' : 'Bermasalah' }}</span>
                                        </div>
                                        <div class="flex items-center justify-between px-3 py-2 rounded-lg border {{ ($items['hapus_game'] ?? false) ? 'bg-emerald-950/30 border-emerald-900/40 text-emerald-300' : 'bg-rose-950/30 border-rose-900/40 text-rose-300' }}">
                                            <span>Hapus Game</span>
                                            <span class="font-bold">{{ ($items['hapus_game'] ?? false) ? 'Bersih' : 'Belum' }}</span>
                                        </div>
                                    @endif
                                </div>

                                @if($log->keterangan)
                                    <div class="text-xs text-slate-400 bg-slate-900 p-2.5 rounded-lg border border-slate-800">
                                        <span class="font-semibold block text-slate-500 text-[10px] uppercase tracking-wider mb-0.5">Keterangan:</span>
                                        {{ $log->keterangan }}
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="text-center py-12 text-slate-500">
                                <i class="fa-solid fa-clipboard-list text-3xl mb-2 block opacity-60"></i>
                                Belum ada laporan piket pengecekan.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

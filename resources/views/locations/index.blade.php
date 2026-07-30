<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-100 leading-tight">
            {{ __('Master Data Lokasi') }}
        </h2>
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

            <!-- Layout: Add form on Left, Table list on Right -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Add location Form -->
                <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 shadow-lg h-fit">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-300 border-b border-slate-800 pb-3 mb-4">Tambah Lokasi Baru</h3>
                    
                    <form action="{{ route('locations.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="flex flex-col gap-1.5">
                            <label for="nama_lokasi" class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Nama Lokasi / Ruangan</label>
                            <input type="text" name="nama_lokasi" id="nama_lokasi" required placeholder="Misal: GD A Lantai 5" class="bg-slate-950 border border-slate-800 rounded-lg text-sm text-slate-200 focus:ring-blue-500 focus:border-blue-500 p-2.5 @error('nama_lokasi') border-rose-500 @enderror">
                            @error('nama_lokasi')
                                <span class="text-xs text-rose-500 font-medium">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-blue-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 active:bg-blue-700 transition">
                            <i class="fa-solid fa-plus mr-2"></i> Tambah Lokasi
                        </button>
                    </form>
                </div>

                <!-- Locations Table List -->
                <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 shadow-lg md:col-span-2 flex flex-col gap-4">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-300 border-b border-slate-800 pb-3">Daftar Lokasi Jaringan</h3>

                    <div class="overflow-x-auto border border-slate-800 rounded-lg bg-slate-950/40">
                        <table class="w-full border-collapse text-left text-sm text-slate-400">
                            <thead>
                                <tr class="bg-slate-900 border-b border-slate-800 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                                    <th scope="col" class="px-6 py-3.5 w-[15%]">ID</th>
                                    <th scope="col" class="px-6 py-3.5 w-[55%]">Nama Lokasi</th>
                                    <th scope="col" class="px-6 py-3.5 w-[18%] text-center">Jumlah Log</th>
                                    <th scope="col" class="px-6 py-3.5 w-[12%] text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($locations as $loc)
                                    <tr class="hover:bg-slate-900/60 border-b border-slate-800/50 transition">
                                        <td class="px-6 py-3.5 font-semibold text-slate-400">#{{ $loc->id }}</td>
                                        <td class="px-6 py-3.5 font-medium text-slate-200">{{ $loc->nama_lokasi }}</td>
                                        <td class="px-6 py-3.5 text-center font-bold text-blue-400">{{ $loc->network_logs_count }}</td>
                                        <td class="px-6 py-3.5 text-center">
                                            <form action="{{ route('locations.destroy', $loc->id) }}" method="POST" onsubmit="return confirm('Menghapus lokasi juga akan menghapus SEMUA network log di lokasi ini. Apakah Anda yakin?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1.5 border border-slate-700 hover:border-rose-500 hover:text-rose-400 rounded text-slate-500 transition">
                                                    <i class="fa-solid fa-trash text-xs"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-10 text-center text-slate-500">
                                            <i class="fa-solid fa-folder-open text-3xl mb-3 block"></i> Belum ada lokasi terdaftar.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

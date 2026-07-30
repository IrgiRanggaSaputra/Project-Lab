<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-100 leading-tight">
            {{ __('Master Data Hari / Siklus') }}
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

            @if ($errors->any())
                <div class="p-4 mb-4 text-sm bg-rose-50 dark:bg-rose-950 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-400 rounded-lg" role="alert">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Layout: Add form on Left, Table list on Right -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Add Day Form -->
                <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 shadow-lg h-fit">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-300 border-b border-slate-800 pb-3 mb-4">Tambah Hari Baru</h3>
                    
                    <form action="{{ route('days.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="flex flex-col gap-1.5">
                            <label for="nama_hari" class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Nama Hari</label>
                            <input type="text" name="nama_hari" id="nama_hari" required placeholder="Misal: Sabtu" class="bg-slate-950 border border-slate-800 rounded-lg text-sm text-slate-200 focus:ring-blue-500 focus:border-blue-500 p-2.5 @error('nama_hari') border-rose-500 @enderror">
                            @error('nama_hari')
                                <span class="text-xs text-rose-500 font-medium">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-blue-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 active:bg-blue-700 transition">
                            <i class="fa-solid fa-plus mr-2"></i> Tambah Hari
                        </button>
                    </form>
                </div>

                <!-- Days Table List -->
                <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 shadow-lg md:col-span-2 flex flex-col gap-4">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-300 border-b border-slate-800 pb-3">Daftar Hari Pengujian / Siklus</h3>

                    <div class="overflow-x-auto border border-slate-800 rounded-lg bg-slate-950/40">
                        <table class="w-full border-collapse text-left text-sm text-slate-400">
                            <thead>
                                <tr class="bg-slate-900 border-b border-slate-800 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                                    <th scope="col" class="px-6 py-3.5 w-[15%]">ID</th>
                                    <th scope="col" class="px-6 py-3.5 w-[55%]">Nama Hari</th>
                                    <th scope="col" class="px-6 py-3.5 w-[18%] uppercase tracking-wider text-center">Format Siklus</th>
                                    <th scope="col" class="px-6 py-3.5 w-[12%] text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($days as $day)
                                    <tr class="hover:bg-slate-900/60 border-b border-slate-800/50 transition">
                                        <td class="px-6 py-3.5 font-semibold text-slate-400">#{{ $day->id }}</td>
                                        <td class="px-6 py-3.5 font-medium text-slate-200">{{ $day->nama_hari }}</td>
                                        <td class="px-6 py-3.5 text-center font-bold text-blue-400">
                                            <span class="px-2 py-0.5 rounded bg-blue-950 text-blue-400 border border-blue-900/40 text-[10px]">
                                                {{ strtoupper($day->nama_hari) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-3.5 text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <button type="button" onclick="openEditModal({{ json_encode($day) }})" class="p-1.5 border border-slate-700 hover:border-emerald-500 hover:text-emerald-400 rounded text-slate-500 transition" title="Ubah Hari">
                                                    <i class="fa-solid fa-pen text-xs"></i>
                                                </button>
                                                <form action="{{ route('days.destroy', $day->id) }}" method="POST" onsubmit="return confirm('Menghapus hari ini dapat mempengaruhi dropdown pilihan hari pengujian di dashboard. Apakah Anda yakin?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="p-1.5 border border-slate-700 hover:border-rose-500 hover:text-rose-400 rounded text-slate-500 transition" title="Hapus Hari">
                                                        <i class="fa-solid fa-trash text-xs"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-10 text-center text-slate-500">
                                            <i class="fa-solid fa-folder-open text-3xl mb-3 block"></i> Belum ada hari terdaftar.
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

    <!-- Modal Form (Edit Day) -->
    <div id="day-modal" class="fixed inset-0 z-50 overflow-y-auto hidden">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm transition-opacity"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center">
            <div class="relative transform overflow-hidden rounded-xl bg-slate-900 border border-slate-800 p-6 text-left shadow-2xl transition-all w-full max-w-md">
                
                <div class="flex justify-between items-center border-b border-slate-800 pb-3 mb-5">
                    <h3 class="text-base font-semibold leading-6 text-slate-100">Ubah Hari</h3>
                    <button type="button" onclick="closeModal()" class="text-slate-400 hover:text-slate-200">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                <form id="day-form" method="POST" action="">
                    @csrf
                    @method('PUT')
                    
                    <div class="space-y-4">
                        <div class="flex flex-col gap-1.5">
                            <label for="edit_nama_hari" class="text-xs font-semibold text-slate-450 uppercase">Nama Hari</label>
                            <input type="text" name="nama_hari" id="edit_nama_hari" required placeholder="Nama Hari" class="bg-slate-950 border border-slate-800 rounded-lg text-sm text-slate-200 focus:ring-blue-500 focus:border-blue-500 p-2.5">
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 border-t border-slate-800 pt-4 mt-6">
                        <button type="button" onclick="closeModal()" class="inline-flex items-center px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-lg font-semibold text-xs text-slate-300 uppercase tracking-widest hover:bg-slate-700 active:bg-slate-900 transition">Batal</button>
                        <button type="submit" class="inline-flex items-center px-6 py-2.5 bg-blue-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 active:bg-blue-700 transition">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JS Actions -->
    <script>
        const modal = document.getElementById('day-modal');
        const form = document.getElementById('day-form');
        const editInput = document.getElementById('edit_nama_hari');

        function openEditModal(day) {
            form.action = `/days/${day.id}`;
            editInput.value = day.nama_hari;
            modal.classList.remove('hidden');
        }

        function closeModal() {
            modal.classList.add('hidden');
        }
    </script>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <h2 class="font-semibold text-xl text-slate-100 leading-tight">
                {{ __('Manajemen Akun User') }}
            </h2>
            <button type="button" onclick="openAddModal()" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 active:bg-blue-700 focus:outline-none focus:border-blue-700 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                <i class="fa-solid fa-user-plus mr-2"></i> Tambah User Baru
            </button>
        </div>
    </x-slot>

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <div class="py-12 bg-slate-950 min-h-screen text-slate-100">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Notification Banners -->
            @if(session('success'))
                <div class="p-4 mb-4 text-sm bg-emerald-50 dark:bg-emerald-950 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-400 rounded-lg" role="alert">
                    <i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 mb-4 text-sm bg-rose-50 dark:bg-rose-950 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-400 rounded-lg" role="alert">
                    <i class="fa-solid fa-circle-exclamation mr-2"></i> {{ session('error') }}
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

            <!-- Users Table Card -->
            <div class="bg-slate-900 border border-slate-800 rounded-xl shadow-lg p-6">
                <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-350 border-b border-slate-800 pb-3 mb-5">Daftar Akun Pengguna</h3>

                <div class="overflow-x-auto border border-slate-800 rounded-lg bg-slate-950/40">
                    <table class="w-full border-collapse text-left text-sm text-slate-400">
                        <thead>
                            <tr class="bg-slate-900 border-b border-slate-800 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                                <th scope="col" class="px-6 py-3.5 w-[8%]">ID</th>
                                <th scope="col" class="px-6 py-3.5 w-[25%]">Nama</th>
                                <th scope="col" class="px-6 py-3.5 w-[30%]">Email</th>
                                <th scope="col" class="px-6 py-3.5 w-[15%] text-center">Role</th>
                                <th scope="col" class="px-6 py-3.5 w-[12%]">Dibuat Pada</th>
                                <th scope="col" class="px-6 py-3.5 w-[10%] text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                                <tr class="hover:bg-slate-900/60 border-b border-slate-800/50 transition">
                                    <td class="px-6 py-3.5 font-mono text-xs text-slate-500">#{{ $user->id }}</td>
                                    <td class="px-6 py-3.5 font-semibold text-slate-200">{{ $user->name }}</td>
                                    <td class="px-6 py-3.5 text-xs">{{ $user->email }}</td>
                                    <td class="px-6 py-3.5 text-center">
                                        @if($user->isAdmin())
                                            <span class="px-2 py-1 rounded text-[9px] font-bold border bg-indigo-950/30 text-indigo-400 border-indigo-900/40 uppercase">
                                                Admin
                                            </span>
                                        @else
                                            <span class="px-2 py-1 rounded text-[9px] font-bold border bg-blue-950/30 text-blue-400 border-blue-900/40 uppercase">
                                                IT Support
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3.5 text-xs text-slate-500">{{ $user->created_at ? $user->created_at->format('d-m-Y') : '-' }}</td>
                                    <td class="px-6 py-3.5 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <button type="button" onclick="openEditModal({{ json_encode($user) }})" class="p-1 border border-slate-700 hover:border-emerald-500 hover:text-emerald-400 rounded text-slate-500 transition" title="Ubah User">
                                                <i class="fa-solid fa-pen text-xs"></i>
                                            </button>
                                            
                                            @if($user->id !== Auth::id())
                                                <button type="button" onclick="deleteUser({{ $user->id }})" class="p-1 border border-slate-700 hover:border-rose-500 hover:text-rose-400 rounded text-slate-500 transition" title="Hapus User">
                                                    <i class="fa-solid fa-trash text-xs"></i>
                                                </button>
                                            @else
                                                <span class="p-1 border border-slate-800 text-slate-800 rounded cursor-not-allowed" title="Anda tidak dapat menghapus diri sendiri">
                                                    <i class="fa-solid fa-trash text-xs"></i>
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-slate-500">
                                        <i class="fa-solid fa-users-slash text-3xl mb-3 block"></i> Belum ada user terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Hidden delete form -->
    <form id="delete-user-form" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    <!-- Modal Form (Add / Edit User) -->
    <div id="user-modal" class="fixed inset-0 z-50 overflow-y-auto hidden">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm transition-opacity"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center">
            <div class="relative transform overflow-hidden rounded-xl bg-slate-900 border border-slate-800 p-6 text-left shadow-2xl transition-all w-full max-w-md">
                
                <div class="flex justify-between items-center border-b border-slate-800 pb-3 mb-5">
                    <h3 id="modal-title" class="text-base font-semibold leading-6 text-slate-100">Tambah User Baru</h3>
                    <button type="button" onclick="closeModal()" class="text-slate-400 hover:text-slate-200">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                <form id="user-form" method="POST" action="{{ route('users.store') }}">
                    @csrf
                    <input type="hidden" name="_method" id="form-method" value="POST">
                    
                    <div class="space-y-4">
                        <!-- Nama -->
                        <div class="flex flex-col gap-1.5">
                            <label for="input-name" class="text-xs font-semibold text-slate-450 uppercase">Nama Lengkap</label>
                            <input type="text" name="name" id="input-name" required placeholder="Nama User" class="bg-slate-950 border border-slate-800 rounded-lg text-sm text-slate-200 focus:ring-blue-500 focus:border-blue-500 p-2.5">
                        </div>

                        <!-- Email -->
                        <div class="flex flex-col gap-1.5">
                            <label for="input-email" class="text-xs font-semibold text-slate-450 uppercase">Email Address</label>
                            <input type="email" name="email" id="input-email" required placeholder="user@gmail.com" class="bg-slate-950 border border-slate-800 rounded-lg text-sm text-slate-200 focus:ring-blue-500 focus:border-blue-500 p-2.5">
                        </div>

                        <!-- Password -->
                        <div class="flex flex-col gap-1.5">
                            <label for="input-password" class="text-xs font-semibold text-slate-450 uppercase" id="label-password">Password</label>
                            <input type="password" name="password" id="input-password" placeholder="Minimal 6 karakter" class="bg-slate-950 border border-slate-800 rounded-lg text-sm text-slate-200 focus:ring-blue-500 focus:border-blue-500 p-2.5">
                            <span class="text-[10px] text-slate-500 hidden" id="password-hint">Kosongkan password jika tidak ingin diubah.</span>
                        </div>

                        <!-- Role -->
                        <div class="flex flex-col gap-1.5">
                            <label for="input-role" class="text-xs font-semibold text-slate-450 uppercase">User Role</label>
                            <select name="role" id="input-role" required class="bg-slate-950 border border-slate-800 rounded-lg text-sm text-slate-200 focus:ring-blue-500 focus:border-blue-500 p-2.5">
                                <option value="it_support">IT Support (Standard User)</option>
                                <option value="admin">Admin (Administrator)</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 border-t border-slate-800 pt-4 mt-6">
                        <button type="button" onclick="closeModal()" class="inline-flex items-center px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-lg font-semibold text-xs text-slate-300 uppercase tracking-widest hover:bg-slate-700 active:bg-slate-900 transition">Batal</button>
                        <button type="submit" class="inline-flex items-center px-6 py-2.5 bg-blue-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 active:bg-blue-700 transition">Simpan User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JS Actions -->
    <script>
        const modal = document.getElementById('user-modal');
        const form = document.getElementById('user-form');
        const modalTitle = document.getElementById('modal-title');
        const formMethod = document.getElementById('form-method');
        const passwordInput = document.getElementById('input-password');
        const passwordHint = document.getElementById('password-hint');

        function openAddModal() {
            modalTitle.textContent = "Tambah User Baru";
            form.action = "{{ route('users.store') }}";
            formMethod.value = "POST";
            form.reset();
            passwordInput.required = true;
            passwordHint.classList.add('hidden');
            modal.classList.remove('hidden');
        }

        function openEditModal(user) {
            modalTitle.textContent = "Ubah Akun User";
            form.action = `/users/${user.id}`;
            formMethod.value = "PUT";
            
            // Populate
            document.getElementById('input-name').value = user.name;
            document.getElementById('input-email').value = user.email;
            document.getElementById('input-role').value = user.role;
            
            // Password is optional for edit
            passwordInput.value = '';
            passwordInput.required = false;
            passwordHint.classList.remove('hidden');
            
            modal.classList.remove('hidden');
        }

        function closeModal() {
            modal.classList.add('hidden');
        }

        function deleteUser(id) {
            if (confirm('Apakah Anda yakin ingin menghapus akun user ini?')) {
                const deleteForm = document.getElementById('delete-user-form');
                deleteForm.action = `/users/${id}`;
                deleteForm.submit();
            }
        }
    </script>
</x-app-layout>

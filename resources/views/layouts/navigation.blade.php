<!-- Mobile Top Bar -->
<div class="lg:hidden bg-slate-900 border-b border-slate-800 px-4 h-16 flex items-center justify-between sticky top-0 z-30">
    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
        <x-application-logo class="w-9 h-9 border border-slate-700 bg-white rounded-lg shadow-sm p-1" />
        <div class="flex flex-col">
            <span class="font-extrabold text-xs tracking-wider text-slate-100 uppercase font-mono leading-none">PROJECT LAB</span>
            <span class="text-[9px] text-blue-400 font-bold tracking-wider uppercase font-mono leading-none mt-1">UTB MONITORING</span>
        </div>
    </a>

    <div class="flex items-center gap-2">
        <!-- Mobile Theme Toggle -->
        <div x-data="{ theme: document.documentElement.classList.contains('light') ? 'light' : 'dark' }">
            <button @click="
                if (theme === 'light') {
                    document.documentElement.classList.remove('light');
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                    theme = 'dark';
                } else {
                    document.documentElement.classList.remove('dark');
                    document.documentElement.classList.add('light');
                    localStorage.setItem('color-theme', 'light');
                    theme = 'light';
                }
            " type="button" class="text-slate-400 hover:text-slate-200 focus:outline-none p-2 rounded-lg hover:bg-slate-800 transition" title="Ganti Tema">
                <svg x-show="theme === 'dark'" class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m0-12.728l.707.707m12.728 12.728l.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"></path>
                </svg>
                <svg x-show="theme === 'light'" class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                </svg>
            </button>
        </div>

        <button @click="sidebarOpen = !sidebarOpen" type="button" class="inline-flex items-center justify-center p-2 rounded-lg text-slate-400 hover:text-slate-100 hover:bg-slate-800 focus:outline-none transition" aria-label="Toggle Menu">
            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                <path :class="{ 'hidden': sidebarOpen, 'inline-flex': !sidebarOpen }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                <path :class="{ 'hidden': !sidebarOpen, 'inline-flex': sidebarOpen }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
</div>

<!-- Mobile Backdrop -->
<div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false" class="fixed inset-0 bg-black/60 z-40 lg:hidden" style="display: none;"></div>

<!-- Sidebar Navigation -->
<aside
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 border-r border-slate-800 flex flex-col justify-between transform transition-transform duration-200 ease-in-out lg:translate-x-0 lg:static lg:inset-auto lg:shrink-0 lg:min-h-screen"
>
    <!-- Top: Logo & Menu -->
    <div class="flex flex-col overflow-y-auto">
        <!-- Brand -->
        <div class="h-16 px-5 flex items-center justify-between border-b border-slate-800 shrink-0">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                <x-application-logo class="w-9 h-9 border border-slate-700 bg-white rounded-lg shadow-sm p-1" />
                <div class="flex flex-col">
                    <span class="font-extrabold text-xs tracking-wider text-slate-100 uppercase font-mono leading-none">PROJECT LAB</span>
                    <span class="text-[9px] text-blue-400 font-bold tracking-wider uppercase font-mono leading-none mt-1">UTB MONITORING</span>
                </div>
            </a>
            <button @click="sidebarOpen = false" type="button" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-slate-100 hover:bg-slate-800">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Menu Links -->
        <nav class="p-4 space-y-6">
            <div>
                <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-slate-500">Menu Utama</p>
                <div class="space-y-1">
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-blue-600/15 text-blue-400 border border-blue-500/30' : 'text-slate-300 hover:bg-slate-800 hover:text-slate-100' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 13h2v8H3v-8zm6-4h2v12H9V9zm6-6h2v18h-2V3zm6 10h2v8h-2v-8z" />
                        </svg>
                        <span>{{ __('Dashboard Jaringan') }}</span>
                    </a>

                    <a href="{{ route('lab-checklist.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('lab-checklist.*') ? 'bg-blue-600/15 text-blue-400 border border-blue-500/30' : 'text-slate-300 hover:bg-slate-800 hover:text-slate-100' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span>{{ __('Checklist PC Lab') }}</span>
                    </a>

                    <a href="{{ route('piket.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('piket.*') ? 'bg-blue-600/15 text-blue-400 border border-blue-500/30' : 'text-slate-300 hover:bg-slate-800 hover:text-slate-100' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                        <span>{{ __('Piket Pengecekan') }}</span>
                    </a>
                </div>
            </div>

            @if(Auth::user()->isAdmin())
            <div>
                <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-slate-500">Master &amp; Admin</p>
                <div class="space-y-1">
                    <a href="{{ route('locations.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('locations.*') ? 'bg-blue-600/15 text-blue-400 border border-blue-500/30' : 'text-slate-300 hover:bg-slate-800 hover:text-slate-100' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>{{ __('Master Lokasi') }}</span>
                    </a>

                    <a href="{{ route('days.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('days.*') ? 'bg-blue-600/15 text-blue-400 border border-blue-500/30' : 'text-slate-300 hover:bg-slate-800 hover:text-slate-100' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>{{ __('Master Hari') }}</span>
                    </a>

                    <a href="{{ route('users.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('users.*') ? 'bg-blue-600/15 text-blue-400 border border-blue-500/30' : 'text-slate-300 hover:bg-slate-800 hover:text-slate-100' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span>{{ __('Manajemen User') }}</span>
                    </a>
                </div>
            </div>
            @endif
        </nav>
    </div>

    <!-- Bottom: Theme Toggle & User Account -->
    <div class="p-4 border-t border-slate-800 space-y-3 shrink-0">
        <!-- Theme Toggle (Desktop) -->
        <div x-data="{ theme: document.documentElement.classList.contains('light') ? 'light' : 'dark' }" class="hidden lg:block">
            <button @click="
                if (theme === 'light') {
                    document.documentElement.classList.remove('light');
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                    theme = 'dark';
                } else {
                    document.documentElement.classList.remove('dark');
                    document.documentElement.classList.add('light');
                    localStorage.setItem('color-theme', 'light');
                    theme = 'light';
                }
            " type="button" class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-xs font-medium text-slate-300 hover:bg-slate-800 hover:text-slate-100 border border-slate-800 transition">
                <span x-text="theme === 'dark' ? 'Mode Gelap' : 'Mode Terang'"></span>
                <svg x-show="theme === 'dark'" class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m0-12.728l.707.707m12.728 12.728l.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"></path>
                </svg>
                <svg x-show="theme === 'light'" class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                </svg>
            </button>
        </div>

        <!-- User Info -->
        <div class="px-3 py-2.5 rounded-lg bg-slate-950/60 border border-slate-800">
            <div class="flex items-center justify-between gap-2 mb-1">
                <span class="text-xs font-semibold text-slate-200 truncate">{{ Auth::user()->name }}</span>
                <span class="px-1.5 py-0.5 rounded text-[9px] font-bold shrink-0 {{ Auth::user()->isAdmin() ? 'bg-indigo-950 text-indigo-400 border border-indigo-900/40' : 'bg-blue-950 text-blue-400 border border-blue-900/40' }}">
                    {{ Auth::user()->isAdmin() ? 'ADMIN' : 'IT SUPPORT' }}
                </span>
            </div>
            <p class="text-[11px] text-slate-400 truncate">{{ Auth::user()->email }}</p>
        </div>

        <!-- Profile & Logout -->
        <div class="grid grid-cols-2 gap-2">
            <a href="{{ route('profile.edit') }}"
               class="flex items-center justify-center gap-1.5 px-2.5 py-2 rounded-lg text-xs font-medium border border-slate-800 transition {{ request()->routeIs('profile.*') ? 'bg-blue-600/15 text-blue-400 border-blue-500/30' : 'text-slate-300 hover:bg-slate-800 hover:text-slate-100' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span>{{ __('Profile') }}</span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full flex items-center justify-center gap-1.5 px-2.5 py-2 rounded-lg text-xs font-medium text-rose-400 hover:bg-rose-950/40 border border-slate-800 hover:border-rose-900/50 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>{{ __('Log Out') }}</span>
                </button>
            </form>
        </div>
    </div>
</aside>

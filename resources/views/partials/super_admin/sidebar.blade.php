<aside id="super-sidebar"
    class="fixed inset-y-0 left-0 z-50 flex w-[270px] -translate-x-full flex-col p-4 transition-transform duration-300 ease-in-out lg:translate-x-0">
    <div
        class="flex h-full flex-col overflow-hidden rounded-[28px] border border-white/80 bg-white/75 shadow-[0_20px_60px_-20px_rgba(30,41,59,0.18)] backdrop-blur-2xl">

        {{-- Brand --}}
        <div class="flex items-center gap-3 px-6 pb-7 pt-7">
            <div
                class="relative flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 via-violet-500 to-purple-600 text-xl font-black text-white shadow-lg shadow-indigo-500/30">
                P
                <div class="absolute -right-1 -top-1 h-3.5 w-3.5 rounded-full border-[3px] border-white bg-emerald-400">
                </div>
            </div>

            <div>
                <h1 class="text-lg font-extrabold tracking-tight text-slate-900">
                    Pinjam<span class="text-indigo-600">Ruang.</span>
                </h1>
                <p class="mt-0.5 text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">
                    Management System
                </p>
            </div>
        </div>

        <div class="mx-5 border-t border-slate-100"></div>

        {{-- Admin Profile --}}
        <div class="mx-4 mt-5 flex items-center gap-3 rounded-2xl bg-gradient-to-br from-indigo-50 to-violet-50 p-3">
            <div
                class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-indigo-100 font-bold text-indigo-700">
                @if (auth()->user()->profile_picture)
                    <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" alt="Profile"
                        class="h-full w-full object-cover">
                @else
                    {{ strtoupper(substr(auth()->user()->fullname, 0, 1)) }}
                @endif
            </div>

            <div class="min-w-0">
                <p class="truncate text-sm font-bold text-slate-800">
                    {{ auth()->user()->fullname }}
                </p>
                <p class="mt-0.5 text-[11px] font-medium text-indigo-600">
                    Super Administrator
                </p>
            </div>

            <span class="ml-auto h-2 w-2 shrink-0 rounded-full bg-emerald-400 ring-4 ring-emerald-100"></span>
        </div>

        {{-- Navigation --}}
        <nav class="mt-7 flex-1 space-y-7 overflow-y-auto px-4 pb-5">

            {{-- Overview --}}
            <div>
                <p class="mb-3 px-3 text-[10px] font-extrabold uppercase tracking-[0.18em] text-slate-400">
                    Overview
                </p>

                <a href="{{ route('super-admin.dashboard') }}"
                    class="group flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-semibold transition-all duration-200
                   {{ request()->routeIs('super-admin.dashboard') ? 'bg-gradient-to-r from-indigo-500 to-violet-600 text-white shadow-lg shadow-indigo-500/20' : 'text-slate-500 hover:bg-indigo-50 hover:text-indigo-700' }}">

                    <svg class="h-[19px] w-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.8">
                        <rect x="3" y="3" width="7" height="7" rx="2" />
                        <rect x="14" y="3" width="7" height="7" rx="2" />
                        <rect x="3" y="14" width="7" height="7" rx="2" />
                        <rect x="14" y="14" width="7" height="7" rx="2" />
                    </svg>

                    Dashboard

                    @if (request()->routeIs('super-admin.dashboard'))
                        <span class="ml-auto h-1.5 w-1.5 rounded-full bg-white"></span>
                    @endif
                </a>
            </div>

            {{-- Master Data --}}
            <div>
                <p class="mb-3 px-3 text-[10px] font-extrabold uppercase tracking-[0.18em] text-slate-400">
                    Master Data
                </p>

                <div class="space-y-1">

                    <a href="{{ route('super-admin.majors.index') }}"
                        class="group flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-semibold transition-all
                       {{ request()->routeIs('super-admin.majors.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-500 hover:bg-indigo-50 hover:text-indigo-700' }}">
                        <svg class="h-[19px] w-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 19.5A2.5 2.5 0 016.5 17H20M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z" />
                        </svg>
                        Jurusan
                    </a>

                    <a href="{{ route('super-admin.study-programs.index') }}"
                        class="group flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-semibold transition-all
                       {{ request()->routeIs('super-admin.study-programs.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-500 hover:bg-indigo-50 hover:text-indigo-700' }}">
                        <svg class="h-[19px] w-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M5 12v5c4.5 3 9.5 3 14 0v-5M21 9v6" />
                        </svg>
                        Program Studi
                    </a>

                    <a href="{{ route('super-admin.buildings.index') }}"
                        class="group flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-semibold transition-all
                       {{ request()->routeIs('super-admin.buildings.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-500 hover:bg-indigo-50 hover:text-indigo-700' }}">
                        <svg class="h-[19px] w-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 21h18M5 21V5l7-3v19M19 21V9l-7-4" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 8h1m-1 4h1m-1 4h1m7-3h1m-1 4h1" />
                        </svg>
                        Gedung
                    </a>

                    <a href="{{ route('super-admin.classes.index') }}"
                        class="group flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-semibold transition-all
                       {{ request()->routeIs('super-admin.classes.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-500 hover:bg-indigo-50 hover:text-indigo-700' }}">
                        <svg class="h-[19px] w-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 5.5A2.5 2.5 0 016.5 3H20v17H6.5A2.5 2.5 0 014 17.5v-12z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 17.5A2.5 2.5 0 016.5 15H20M8 7h8M8 10h5" />
                        </svg>
                        Kelas
                    </a>

                    <a href="{{ route('super-admin.rooms.index') }}"
                        class="group flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-semibold transition-all
                       {{ request()->routeIs('super-admin.rooms.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-500 hover:bg-indigo-50 hover:text-indigo-700' }}">
                        <svg class="h-[19px] w-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 21h18M5 21V4h14v17M9 8h2m2 0h2m-6 4h2m2 0h2m-6 4h2m2 0h2" />
                        </svg>
                        Ruangan
                    </a>

                </div>
            </div>

            {{-- Management --}}
            <div>
                <p class="mb-3 px-3 text-[10px] font-extrabold uppercase tracking-[0.18em] text-slate-400">
                    Management
                </p>

                <a href="{{ route('super-admin.users.index') }}"
                    class="group flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-semibold transition-all
                   {{ request()->routeIs('super-admin.users.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-500 hover:bg-indigo-50 hover:text-indigo-700' }}">
                    <svg class="h-[19px] w-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m7-10a4 4 0 100-8 4 4 0 000 8zm13 10v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />
                    </svg>
                    Pengguna
                </a>
            </div>

        </nav>

        {{-- Sidebar Bottom --}}
        <div class="p-4">
            <div
                class="relative overflow-hidden rounded-2xl border border-indigo-100 bg-gradient-to-br from-indigo-50 via-white to-violet-50 p-4 shadow-[0_8px_25px_-15px_rgba(99,102,241,0.25)]">

                {{-- Decorative Accent --}}
                <div class="absolute -right-5 -top-5 h-20 w-20 rounded-full bg-indigo-200/30 blur-2xl"></div>

                <div class="relative">
                    <div class="mb-3 flex items-center justify-between">
                        <span class="text-[10px] font-extrabold uppercase tracking-[0.15em] text-indigo-500">
                            System Status
                        </span>

                        <div
                            class="flex items-center gap-1.5 rounded-full border border-emerald-100 bg-emerald-50 px-2 py-1">
                            <span
                                class="h-1.5 w-1.5 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.5)]"></span>
                            <span class="text-[9px] font-bold text-emerald-600">Online</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-500/20">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5v-9Z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m3.5 7.5 8.5 4.5 8.5-4.5M12 12v9" />
                            </svg>
                        </div>

                        <div>
                            <p class="text-sm font-extrabold tracking-tight text-slate-800">
                                PinjamRuang
                            </p>
                            <p class="mt-0.5 text-[10px] font-medium text-slate-400">
                                Management Platform
                            </p>
                        </div>
                    </div>

                    <div class="mt-4 h-1 overflow-hidden rounded-full bg-indigo-100">
                        <div class="h-full w-full rounded-full bg-gradient-to-r from-indigo-500 to-violet-500"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</aside>

<aside
    id="admin-sidebar"
    class="fixed bottom-4 left-4 top-4 z-50 flex w-[270px] -translate-x-[115%] flex-col rounded-[28px] border border-white/80 bg-white/80 shadow-[0_20px_60px_-20px_rgba(30,41,59,0.2)] backdrop-blur-2xl transition-transform duration-300 ease-in-out lg:translate-x-0">

    {{-- Brand --}}
    <div class="flex items-center justify-between px-6 pb-5 pt-6">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-500/20">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5v-9Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="m3.5 7.5 8.5 4.5 8.5-4.5M12 12v9"/>
                </svg>
            </div>

            <div>
                <h1 class="text-base font-black tracking-tight text-slate-800">
                    Pinjam<span class="text-indigo-600">Ruang</span>
                </h1>
                <p class="text-[10px] font-semibold text-slate-400">
                    Platform Manajemen Ruangan
                </p>
            </div>
        </a>

        {{-- Mobile Close --}}
        <button
            type="button"
            onclick="toggleSidebar()"
            class="flex h-8 w-8 items-center justify-center rounded-xl text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 lg:hidden"
            aria-label="Tutup sidebar">

            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18"/>
            </svg>
        </button>
    </div>

    {{-- User Profile --}}
    <div class="mx-4 mb-6 rounded-2xl border border-indigo-100/80 bg-gradient-to-br from-indigo-50 via-white to-violet-50 p-3">
        <div class="flex items-center gap-3">

            @if (Auth::user()->profile_picture)
                <img
                    src="{{ asset('storage/' . Auth::user()->profile_picture) }}"
                    alt="Profile"
                    class="h-10 w-10 rounded-xl border border-white object-cover shadow-sm">
            @else
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-violet-500 text-sm font-extrabold text-white shadow-md shadow-indigo-500/20">
                    {{ strtoupper(substr(Auth::user()->fullname, 0, 1)) }}
                </div>
            @endif

            <div class="min-w-0 flex-1">
                <p class="truncate text-xs font-extrabold text-slate-700">
                    {{ Auth::user()->fullname }}
                </p>
                <p class="mt-0.5 text-[10px] font-semibold text-indigo-500">
                    Administrator
                </p>
            </div>

            <span class="h-2 w-2 shrink-0 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.5)]"></span>
        </div>
    </div>

    {{-- Navigation --}}
    <div class="flex-1 overflow-y-auto px-4">
        <p class="mb-3 px-3 text-[10px] font-extrabold uppercase tracking-[0.15em] text-slate-400">
            Menu Utama
        </p>

        <nav class="space-y-1.5">

            {{-- Dashboard --}}
            <a
                href="{{ route('admin.dashboard') }}"
                class="group flex items-center gap-3 rounded-xl px-3.5 py-3 text-xs font-bold transition duration-200
                {{ request()->routeIs('admin.dashboard')
                    ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-500/20'
                    : 'text-slate-500 hover:bg-indigo-50 hover:text-indigo-600' }}">

                <svg class="h-[18px] w-[18px] shrink-0 transition group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="3" width="8" height="8" rx="2"/>
                    <rect x="13" y="3" width="8" height="5" rx="2"/>
                    <rect x="13" y="10" width="8" height="11" rx="2"/>
                    <rect x="3" y="13" width="8" height="8" rx="2"/>
                </svg>

                Dashboard
            </a>

            {{-- Room Requests --}}
            <a
                href="{{ route('admin.requests.index') }}"
                class="group flex items-center gap-3 rounded-xl px-3.5 py-3 text-xs font-bold transition duration-200
                {{ request()->routeIs('admin.requests.*')
                    ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-500/20'
                    : 'text-slate-500 hover:bg-indigo-50 hover:text-indigo-600' }}">

                <svg class="h-[18px] w-[18px] shrink-0 transition group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 3h8l4 4v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h3Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 3v5h8V3M8 13h8m-8 4h5"/>
                </svg>

                Permintaan Ruangan
            </a>

            {{-- Rooms --}}
            <a
                href="{{ route('admin.rooms.index') }}"
                class="group flex items-center gap-3 rounded-xl px-3.5 py-3 text-xs font-bold transition duration-200
                {{ request()->routeIs('admin.rooms.*')
                    ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-500/20'
                    : 'text-slate-500 hover:bg-indigo-50 hover:text-indigo-600' }}">

                <svg class="h-[18px] w-[18px] shrink-0 transition group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21V7l9-4 9 4v14M3 21h18M7 21v-7h10v7M8 8h.01M12 8h.01M16 8h.01"/>
                </svg>

                Data Ruangan
            </a>


            {{-- Room Schedules --}}
            <a
                href="{{ route('admin.schedules.index') }}"
                class="group flex items-center gap-3 rounded-xl px-3.5 py-3 text-xs font-bold transition duration-200
                {{ request()->routeIs('admin.schedules.*')
                    ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-500/20'
                    : 'text-slate-500 hover:bg-indigo-50 hover:text-indigo-600' }}">

                <svg class="h-[18px] w-[18px] shrink-0 transition group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18M8 14h3m-3 3h7"/>
                </svg>

                Manajemen Jadwal
            </a>
        </nav>
    </div>

    {{-- Sidebar Bottom --}}
    <div class="p-4">
        <div class="relative overflow-hidden rounded-2xl border border-indigo-100 bg-gradient-to-br from-indigo-50 via-white to-violet-50 p-4 shadow-[0_8px_25px_-15px_rgba(99,102,241,0.25)]">

            <div class="absolute -right-5 -top-5 h-20 w-20 rounded-full bg-indigo-200/30 blur-2xl"></div>

            <div class="relative">
                <div class="mb-3 flex items-center justify-between">
                    <span class="text-[10px] font-extrabold uppercase tracking-[0.15em] text-indigo-500">
                        Status Sistem
                    </span>

                    <div class="flex items-center gap-1.5 rounded-full border border-emerald-100 bg-emerald-50 px-2 py-1">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        <span class="text-[9px] font-bold text-emerald-600">Aktif</span>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-500/20">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5v-9Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="m3.5 7.5 8.5 4.5 8.5-4.5M12 12v9"/>
                        </svg>
                    </div>

                    <div>
                        <p class="text-sm font-extrabold tracking-tight text-slate-800">
                            PinjamRuang
                        </p>
                        <p class="mt-0.5 text-[10px] font-medium text-slate-400">
                            Admin Menu Utama
                        </p>
                    </div>
                </div>

                <div class="mt-4 h-1 overflow-hidden rounded-full bg-indigo-100">
                    <div class="h-full w-full rounded-full bg-gradient-to-r from-indigo-500 to-violet-500"></div>
                </div>
            </div>
        </div>
    </div>

</aside>

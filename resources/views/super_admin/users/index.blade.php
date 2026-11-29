@extends('layouts.super_admin')

@section('title', 'Data Pengguna')

@section('content')
    <div class="space-y-8">

        {{-- Hero --}}
        <section
            class="relative isolate overflow-hidden rounded-[30px] bg-gradient-to-br from-indigo-600 via-indigo-600 to-violet-700 p-7 shadow-xl shadow-indigo-500/15 sm:p-9">
            <div class="absolute -right-16 -top-24 h-72 w-72 rounded-full bg-white/10 blur-3xl"></div>
            <div class="absolute -bottom-24 left-1/3 h-64 w-64 rounded-full bg-violet-300/20 blur-3xl"></div>

            <div class="relative flex flex-col justify-between gap-6 sm:flex-row sm:items-center">
                <div>
                    <div
                        class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.18em] text-indigo-100 backdrop-blur-md">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                        User Management
                    </div>

                    <h1 class="text-2xl font-black tracking-tight text-white sm:text-3xl">
                        Data Pengguna
                    </h1>

                    <p class="mt-2 max-w-lg text-sm leading-6 text-indigo-100/80">
                        Kelola akun admin dan siswa, termasuk hak akses serta penempatan masing-masing pengguna.
                    </p>
                </div>

                <a href="{{ route('super-admin.users.create') }}"
                    class="inline-flex shrink-0 items-center justify-center gap-2 rounded-2xl bg-white px-5 py-3.5 text-sm font-extrabold text-indigo-700 shadow-lg shadow-indigo-950/10 transition duration-300 hover:-translate-y-1 hover:bg-indigo-50">

                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5" />
                    </svg>

                    Tambah Pengguna
                </a>
            </div>
        </section>

        {{-- Summary --}}
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div
                class="group rounded-[24px] border border-white/80 bg-white/80 p-5 shadow-[0_10px_35px_-18px_rgba(30,41,59,0.2)] backdrop-blur-xl transition duration-300 hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-400">Total Pengguna</p>
                        <h2 class="mt-2 text-3xl font-black tracking-tight text-slate-800">
                            {{ $users->total() }}
                        </h2>
                        <p class="mt-1 text-xs text-slate-400">Seluruh akun dalam daftar</p>
                    </div>

                    <div
                        class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 transition duration-300 group-hover:rotate-6 group-hover:scale-110">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16 18.5h5v-1.25A3.25 3.25 0 0 0 17.75 14h-.5M8 18.5H3v-1.25A3.25 3.25 0 0 1 6.25 14h.5M12 14a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm5-6a3 3 0 1 1 0 6M7 8a3 3 0 1 0 0 6" />
                        </svg>
                    </div>
                </div>
            </div>

            <div
                class="group rounded-[24px] border border-white/80 bg-white/80 p-5 shadow-[0_10px_35px_-18px_rgba(30,41,59,0.2)] backdrop-blur-xl transition duration-300 hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-400">Ditampilkan</p>
                        <h2 class="mt-2 text-3xl font-black tracking-tight text-slate-800">
                            {{ $users->count() }}
                        </h2>
                        <p class="mt-1 text-xs text-slate-400">Pengguna pada halaman ini</p>
                    </div>

                    <div
                        class="flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-50 text-violet-600 transition duration-300 group-hover:rotate-6 group-hover:scale-110">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16M4 10h16M4 15h10M4 20h7" />
                        </svg>
                    </div>
                </div>
            </div>

        </section>

        {{-- Live Search --}}
        <section>
            <form id="user-search-form" action="{{ route('super-admin.users.index') }}" method="GET">

                <div
                    class="group flex items-center rounded-[22px] border border-white bg-white/80 px-4 py-2 shadow-[0_10px_35px_-15px_rgba(30,41,59,0.15)] backdrop-blur-xl transition duration-300 focus-within:border-indigo-200 focus-within:shadow-[0_15px_40px_-15px_rgba(79,70,229,0.2)]">

                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-500 transition group-focus-within:bg-indigo-100 group-focus-within:text-indigo-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16 16 4 4" />
                        </svg>
                    </div>

                    <div class="min-w-0 flex-1 px-3">
                        <input id="user-search" type="search" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama, email, role, kelas, atau gedung..." autocomplete="off"
                            class="w-full border-0 bg-transparent py-2 text-sm font-semibold text-slate-700 outline-none placeholder:font-medium placeholder:text-slate-400 focus:ring-0">

                        <p class="text-[10px] text-slate-400">
                            Pencarian otomatis berdasarkan identitas dan penempatan pengguna
                        </p>
                    </div>

                    <div id="search-loading" class="hidden shrink-0">
                        <svg class="h-5 w-5 animate-spin text-indigo-500" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4" />
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z" />
                        </svg>
                    </div>

                    <button id="clear-user-search" type="button"
                        class="{{ request('search') ? '' : 'hidden' }} ml-2 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-slate-400 transition hover:bg-rose-50 hover:text-rose-500"
                        title="Hapus pencarian">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m18 6-12 12M6 6l12 12" />
                        </svg>
                    </button>

                </div>
            </form>
        </section>

        {{-- Section Heading --}}
        <section class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <p class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-indigo-500">
                    User Directory
                </p>

                <h2 class="mt-1 text-xl font-black tracking-tight text-slate-800">
                    Semua Pengguna
                </h2>

                <p class="mt-1 text-xs text-slate-400">
                    Informasi akun, role, dan penempatan pengguna.
                </p>
            </div>

            <span
                class="inline-flex w-fit items-center gap-2 rounded-full border border-slate-200/70 bg-white/70 px-3 py-2 text-[11px] font-bold text-slate-500">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                {{ $users->total() }} Data
            </span>
        </section>

        {{-- User Cards --}}
        @if ($users->isNotEmpty())

            <section class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">

                @foreach ($users as $user)
                    <article
                        class="group relative overflow-hidden rounded-[26px] border border-white/90 bg-white/85 p-5 shadow-[0_12px_40px_-20px_rgba(30,41,59,0.2)] backdrop-blur-xl transition duration-300 hover:-translate-y-1.5 hover:shadow-[0_20px_45px_-18px_rgba(79,70,229,0.2)]">

                        {{-- Decorative Background --}}
                        <div
                            class="pointer-events-none absolute -right-10 -top-10 h-32 w-32 rounded-full bg-indigo-50/80 blur-2xl transition duration-500 group-hover:bg-violet-100">
                        </div>

                        <div class="relative">

                            {{-- Card Top --}}
                            <div class="flex items-start justify-between gap-3">

                                <div
                                    class="flex h-14 w-14 items-center justify-center overflow-hidden rounded-[18px] bg-gradient-to-br from-indigo-500 to-violet-600 text-lg font-black text-white shadow-lg shadow-indigo-500/20 transition duration-300 group-hover:rotate-3 group-hover:scale-110">

                                    @if ($user->profile_picture)
                                        <img src="{{ asset('storage/' . $user->profile_picture) }}"
                                            alt="{{ $user->fullname }}" class="h-full w-full object-cover">
                                    @else
                                        {{ strtoupper(substr($user->fullname, 0, 1)) }}
                                    @endif

                                </div>

                                <span
                                    class="rounded-xl border border-slate-100 bg-slate-50 px-2.5 py-1.5 font-mono text-[10px] font-bold text-slate-500">
                                    #{{ str_pad($user->id, 3, '0', STR_PAD_LEFT) }}
                                </span>

                            </div>

                            {{-- User Identity --}}
                            <div class="mt-5 min-h-[90px]">
                                {{-- <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-indigo-500">
                                Nama Pengguna
                            </p> --}}

                                <h3
                                    class="mt-1 break-words text-lg font-extrabold leading-7 text-slate-800 transition group-hover:text-indigo-700">
                                    {{ $user->fullname }}
                                </h3>

                                <p class="mt-1 break-all text-xs font-medium text-slate-400">
                                    {{ $user->email }}
                                </p>
                            </div>

                            {{-- Role Badge --}}
                            <div class="mt-3">
                                @if ($user->role === 'admin')
                                    <span
                                        class="inline-flex items-center gap-2 rounded-full border border-sky-100 bg-sky-50 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-wider text-sky-600">
                                        <span class="h-1.5 w-1.5 rounded-full bg-sky-500"></span>
                                        Admin
                                    </span>
                                @elseif ($user->role === 'student')
                                    <span
                                        class="inline-flex items-center gap-2 rounded-full border border-violet-100 bg-violet-50 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-wider text-violet-600">
                                        <span class="h-1.5 w-1.5 rounded-full bg-violet-500"></span>
                                        Student
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-wider text-slate-600">
                                        {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                                    </span>
                                @endif
                            </div>

                            {{-- Assignment Information --}}
                            <div class="mt-4 rounded-2xl bg-slate-50/90 px-4 py-3">

                                @if ($user->role === 'student')
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white text-violet-500 shadow-sm">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M3.75 5.75A1.75 1.75 0 0 1 5.5 4h13a1.75 1.75 0 0 1 1.75 1.75v12.5A1.75 1.75 0 0 1 18.5 20h-13a1.75 1.75 0 0 1-1.75-1.75V5.75Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M8 8h8M8 12h8M8 16h4" />
                                            </svg>
                                        </div>

                                        <div class="min-w-0">
                                            <p class="text-[9px] font-bold uppercase tracking-wider text-slate-400">
                                                Kelas
                                            </p>

                                            <p class="mt-0.5 truncate text-sm font-bold text-slate-700">
                                                {{ $user->schoolClass?->name ?? 'Belum ditentukan' }}
                                            </p>

                                            @if ($user->schoolClass?->studyProgram)
                                                <p class="mt-0.5 truncate text-[10px] text-slate-400">
                                                    {{ $user->schoolClass->studyProgram->study_program }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                @elseif ($user->role === 'admin')
                                    <div class="flex items-start gap-3">
                                        <div
                                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white text-sky-500 shadow-sm">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M3.75 20.25h16.5M5.25 20.25V5.75A1.75 1.75 0 0 1 7 4h10a1.75 1.75 0 0 1 1.75 1.75v14.5M9 8h1.5m3 0H15" />
                                            </svg>
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <p class="text-[9px] font-bold uppercase tracking-wider text-slate-400">
                                                Gedung Dikelola
                                            </p>

                                            @if ($user->buildings->isNotEmpty())
                                                <div class="mt-1 flex flex-wrap gap-1.5">
                                                    @foreach ($user->buildings as $building)
                                                        <span
                                                            class="rounded-lg border border-sky-100 bg-white px-2 py-1 text-[10px] font-semibold text-sky-700">
                                                            {{ $building->building }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @else
                                                <p class="mt-1 text-xs font-semibold text-slate-400">
                                                    Belum ada gedung
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="flex h-9 w-9 items-center justify-center rounded-xl bg-white text-slate-500 shadow-sm">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="1.8">
                                                <circle cx="12" cy="12" r="9" />
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 11v5m0-8h.01" />
                                            </svg>
                                        </div>

                                        <div>
                                            <p class="text-[9px] font-bold uppercase tracking-wider text-slate-400">
                                                Penempatan
                                            </p>
                                            <p class="mt-0.5 text-xs font-semibold text-slate-500">
                                                Tidak tersedia
                                            </p>
                                        </div>
                                    </div>
                                @endif

                            </div>

                            {{-- Card Footer --}}
                            <div class="mt-4 flex items-center justify-between gap-3 border-t border-slate-100 pt-4">

                                <div>
                                    <p class="text-[9px] font-bold uppercase tracking-wider text-slate-400">
                                        Tanggal Dibuat
                                    </p>

                                    <p class="mt-1 text-xs font-semibold text-slate-600">
                                        {{ $user->created_at->format('d M Y') }}
                                    </p>
                                </div>

                                {{-- Actions --}}
                                <div class="flex shrink-0 items-center gap-2">

                                    <a href="{{ route('super-admin.users.edit', $user) }}" title="Edit pengguna"
                                        class="flex h-10 w-10 items-center justify-center rounded-xl border border-amber-100 bg-amber-50 text-amber-600 transition duration-200 hover:-translate-y-1 hover:border-amber-300 hover:bg-amber-500 hover:text-white hover:shadow-lg hover:shadow-amber-500/20">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m16.862 4.487 2.651 2.651M4 20l4.5-1 11.5-11.5a2.121 2.121 0 0 0-3-3L5.5 16 4 20z" />
                                        </svg>
                                    </a>

                                    <form action="{{ route('super-admin.users.destroy', $user) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus pengguna {{ $user->fullname }}?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" title="Hapus pengguna"
                                            class="flex h-10 w-10 items-center justify-center rounded-xl border border-rose-100 bg-rose-50 text-rose-500 transition duration-200 hover:-translate-y-1 hover:border-rose-300 hover:bg-rose-500 hover:text-white hover:shadow-lg hover:shadow-rose-500/20">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M6 7h12m-10 0 1 13h6l1-13M9 7V4h6v3m-5 4v5m4-5v5" />
                                            </svg>
                                        </button>
                                    </form>

                                </div>
                            </div>

                        </div>
                    </article>
                @endforeach

            </section>

            {{-- Pagination --}}

            {{-- Modern Pagination --}}
            @if ($users->hasPages())
                <div
                    class="flex flex-col gap-4 rounded-[24px] border border-white/80 bg-white/75 p-4 shadow-[0_10px_35px_-18px_rgba(30,41,59,0.2)] backdrop-blur-xl sm:flex-row sm:items-center sm:justify-between sm:p-5">

                    {{-- Information --}}
                    <div class="text-center sm:text-left">
                        <p class="text-xs font-medium text-slate-400">
                            Menampilkan
                            <span class="font-extrabold text-slate-700">{{ $users->firstItem() }}</span>
                            sampai
                            <span class="font-extrabold text-slate-700">{{ $users->lastItem() }}</span>
                            dari
                            <span class="font-extrabold text-indigo-600">{{ $users->total() }}</span>
                            pengguna
                        </p>

                        <p class="mt-1 text-[10px] font-medium text-slate-400">
                            Halaman {{ $users->currentPage() }} dari {{ $users->lastPage() }}
                        </p>
                    </div>

                    {{-- Navigation --}}
                    <div class="flex items-center justify-center gap-1.5">

                        {{-- Previous --}}
                        @if ($users->onFirstPage())
                            <span
                                class="flex h-10 w-10 cursor-not-allowed items-center justify-center rounded-xl border border-slate-100 bg-slate-50 text-slate-300">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                                </svg>
                            </span>
                        @else
                            <a href="{{ $users->previousPageUrl() }}"
                                class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 shadow-sm transition duration-200 hover:-translate-x-0.5 hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                                </svg>
                            </a>
                        @endif

                        {{-- Page Numbers --}}
                        @foreach ($users->getUrlRange(max(1, $users->currentPage() - 2), min($users->lastPage(), $users->currentPage() + 2)) as $page => $url)
                            @if ($page == $users->currentPage())
                                <span
                                    class="flex h-10 min-w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 px-3 text-xs font-extrabold text-white shadow-lg shadow-indigo-500/25">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}"
                                    class="flex h-10 min-w-10 items-center justify-center rounded-xl border border-slate-200 bg-white px-3 text-xs font-bold text-slate-500 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                        {{-- Next --}}
                        @if ($users->hasMorePages())
                            <a href="{{ $users->nextPageUrl() }}"
                                class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 shadow-sm transition duration-200 hover:translate-x-0.5 hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
                                </svg>
                            </a>
                        @else
                            <span
                                class="flex h-10 w-10 cursor-not-allowed items-center justify-center rounded-xl border border-slate-100 bg-slate-50 text-slate-300">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
                                </svg>
                            </span>
                        @endif

                    </div>
                </div>
            @endif
        @else
            {{-- Empty State --}}
            <section
                class="rounded-[28px] border border-white/80 bg-white/75 px-6 py-16 text-center shadow-sm backdrop-blur-xl">

                <div
                    class="mx-auto flex h-20 w-20 items-center justify-center rounded-[26px] bg-gradient-to-br from-indigo-50 to-violet-100 text-indigo-500">
                    <svg class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16 18.5h5v-1.25A3.25 3.25 0 0 0 17.75 14h-.5M8 18.5H3v-1.25A3.25 3.25 0 0 1 6.25 14h.5M12 14a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" />
                    </svg>
                </div>

                <h3 class="mt-6 text-lg font-extrabold text-slate-800">
                    {{ request('search') ? 'Pengguna Tidak Ditemukan' : 'Belum Ada Pengguna' }}
                </h3>

                <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-slate-400">
                    @if (request('search'))
                        Tidak ditemukan pengguna dengan kata kunci "{{ request('search') }}".
                        Coba gunakan kata kunci lainnya.
                    @else
                        Belum ada pengguna yang terdaftar. Tambahkan akun baru untuk mulai mengelola pengguna PinjamRuang.
                    @endif
                </p>

                @if (request('search'))
                    <a href="{{ route('super-admin.users.index') }}"
                        class="mt-6 inline-flex items-center gap-2 rounded-xl bg-indigo-50 px-4 py-2.5 text-xs font-bold text-indigo-600 transition hover:bg-indigo-100">
                        Reset Pencarian
                    </a>
                @else
                    <a href="{{ route('super-admin.users.create') }}"
                        class="mt-6 inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-500 to-violet-600 px-5 py-3 text-xs font-bold text-white shadow-lg shadow-indigo-500/20 transition hover:-translate-y-1 hover:shadow-xl">
                        <span class="text-base">+</span>
                        Tambah Pengguna
                    </a>
                @endif

            </section>

        @endif

    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('user-search');
            const form = document.getElementById('user-search-form');
            const clearButton = document.getElementById('clear-user-search');
            const loading = document.getElementById('search-loading');

            let debounceTimer;

            input.addEventListener('input', function() {
                clearTimeout(debounceTimer);

                clearButton.classList.toggle('hidden', input.value.length === 0);
                loading.classList.add('hidden');

                debounceTimer = setTimeout(function() {
                    loading.classList.remove('hidden');
                    form.requestSubmit();
                }, 400);
            });

            clearButton.addEventListener('click', function() {
                clearTimeout(debounceTimer);
                input.value = '';
                form.requestSubmit();
            });
        });
    </script>
@endpush

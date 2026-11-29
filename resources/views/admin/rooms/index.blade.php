@extends('layouts.admin')

@section('title', 'Kelola Ruangan')

@section('content')
<div class="space-y-6">

    {{-- Hero Header --}}
    <section class="relative overflow-hidden rounded-[30px] bg-gradient-to-br from-indigo-600 via-indigo-700 to-violet-700 p-6 text-white shadow-xl shadow-indigo-200/50 sm:p-8">
        <div class="absolute -right-16 -top-20 h-64 w-64 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute -bottom-24 left-1/3 h-64 w-64 rounded-full bg-violet-300/20 blur-3xl"></div>

        <div class="relative">
            <div class="mb-5 flex items-center gap-2">
                <span class="rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.18em] text-indigo-100 backdrop-blur">
                    Facility Management
                </span>
                <span class="text-xs text-indigo-200">/ Kelola Ruangan</span>
            </div>

            <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
                <div>
                    <h2 class="text-2xl font-black tracking-tight sm:text-3xl">
                        Kelola Ruangan
                    </h2>
                    <p class="mt-2 max-w-xl text-sm leading-relaxed text-indigo-100">
                        Kelola seluruh ruangan pada gedung yang menjadi tanggung jawab Anda.
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('admin.rooms.create') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-indigo-700 shadow-lg transition hover:-translate-y-0.5 hover:bg-indigo-50">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <path d="M12 5v14M5 12h14"/>
                        </svg>
                        Tambah Ruangan
                    </a>

                    <a href="{{ route('admin.dashboard') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/20 bg-white/10 px-5 py-3 text-sm font-bold text-white backdrop-blur transition hover:bg-white/20">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m15 18-6-6 6-6"/>
                            <path d="M9 12h12"/>
                        </svg>
                        Dashboard
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-[24px] border border-white/80 bg-white/80 p-5 shadow-lg shadow-slate-200/40 backdrop-blur-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400">Hasil Pencarian</p>
                    <h3 class="mt-2 text-3xl font-black tracking-tight text-slate-800">
                        {{ $rooms->total() }}
                    </h3>
                    <p class="mt-1 text-xs text-slate-400">Ruangan yang sesuai filter</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 21h18M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/>
                        <path d="M9 7h2m2 0h2M9 11h2m2 0h2M9 15h2m2 0h2"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-[24px] border border-white/80 bg-white/80 p-5 shadow-lg shadow-slate-200/40 backdrop-blur-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400">Ditampilkan</p>
                    <h3 class="mt-2 text-3xl font-black tracking-tight text-slate-800">
                        {{ $rooms->count() }}
                    </h3>
                    <p class="mt-1 text-xs text-slate-400">Ruangan pada halaman ini</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-50 text-sky-600">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                        <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                        <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                        <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Room List Header --}}
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h3 class="text-lg font-black text-slate-800">Daftar Ruangan</h3>
            <p class="mt-1 text-sm text-slate-400">
                Cari dan filter ruangan berdasarkan gedung.
            </p>
        </div>

        <span class="inline-flex w-fit items-center gap-2 rounded-full border border-indigo-100 bg-indigo-50 px-3 py-1.5 text-xs font-bold text-indigo-600">
            <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
            {{ $rooms->total() }} Ruangan Ditemukan
        </span>
    </div>

    {{-- Search & Filter --}}
    <section class="rounded-[26px] border border-white/80 bg-white/80 p-5 shadow-lg shadow-slate-200/40 backdrop-blur-xl sm:p-6">
        <form action="{{ route('admin.rooms.index') }}" method="GET">
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">

                {{-- Search --}}
                <div class="lg:col-span-6">
                    <label for="search" class="mb-2 block text-xs font-bold text-slate-600">
                        Cari Ruangan
                    </label>

                    <div class="group relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 transition group-focus-within:text-indigo-500">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"/>
                                <path d="m21 21-4.35-4.35"/>
                            </svg>
                        </div>

                        <input
                            type="text"
                            name="search"
                            id="search"
                            value="{{ request('search') }}"
                            placeholder="Cari nama ruangan, gedung, atau jurusan..."
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 py-3.5 pl-12 pr-4 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-100"
                        >
                    </div>
                </div>

                {{-- Building Filter --}}
                <div class="lg:col-span-4">
                    <label for="building_id" class="mb-2 block text-xs font-bold text-slate-600">
                        Filter Gedung
                    </label>

                    <div class="group relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 transition group-focus-within:text-indigo-500">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 21h18M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/>
                                <path d="M9 7h2m2 0h2M9 11h2m2 0h2"/>
                            </svg>
                        </div>

                        <select
                            name="building_id"
                            id="building_id"
                            class="w-full appearance-none rounded-2xl border border-slate-200 bg-slate-50/70 py-3.5 pl-12 pr-10 text-sm text-slate-700 outline-none transition focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-100"
                        >
                            <option value="">Semua Gedung</option>

                            @foreach($buildings as $building)
                                <option
                                    value="{{ $building->id }}"
                                    {{ request('building_id') == $building->id ? 'selected' : '' }}
                                >
                                    {{ $building->building }}
                                </option>
                            @endforeach
                        </select>

                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Buttons --}}
                <div class="flex items-end gap-2 lg:col-span-2">
                    <button
                        type="submit"
                        class="inline-flex min-h-[48px] flex-1 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-200/60 transition hover:-translate-y-0.5 hover:shadow-xl"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                        Cari
                    </button>

                    @if(request()->filled('search') || request()->filled('building_id'))
                        <a
                            href="{{ route('admin.rooms.index') }}"
                            title="Reset filter"
                            class="inline-flex min-h-[48px] w-12 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600"
                        >
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 6h18"/>
                                <path d="M8 6V4h8v2m-9 0 1 14h8l1-14"/>
                                <path d="m10 11 4 4m0-4-4 4"/>
                            </svg>
                        </a>
                    @endif
                </div>
            </div>

            @if(request()->filled('search') || request()->filled('building_id'))
                <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-4">
                    <span class="text-xs text-slate-400">Filter aktif:</span>

                    @if(request()->filled('search'))
                        <span class="rounded-full border border-indigo-100 bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-600">
                            Pencarian: {{ request('search') }}
                        </span>
                    @endif

                    @if(request()->filled('building_id'))
                        @php
                            $selectedBuilding = $buildings->firstWhere('id', request('building_id'));
                        @endphp

                        @if($selectedBuilding)
                            <span class="rounded-full border border-sky-100 bg-sky-50 px-3 py-1 text-xs font-semibold text-sky-600">
                                Gedung: {{ $selectedBuilding->building }}
                            </span>
                        @endif
                    @endif
                </div>
            @endif
        </form>
    </section>

    {{-- Room Cards --}}
    @if($rooms->count())
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach($rooms as $room)
                <article class="group relative overflow-hidden rounded-[26px] border border-white/80 bg-white/80 p-5 shadow-lg shadow-slate-200/40 backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-indigo-100/70">

                    <div class="absolute right-0 top-0 h-24 w-24 rounded-bl-[70px] bg-gradient-to-br from-indigo-50 to-violet-100/60 transition duration-300 group-hover:scale-125"></div>

                    <div class="relative">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 transition duration-300 group-hover:rotate-3 group-hover:scale-110">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 21h18M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/>
                                    <path d="M9 7h2m2 0h2M9 11h2m2 0h2M9 15h2m2 0h2M10 21v-3h4v3"/>
                                </svg>
                            </div>

                            <span class="rounded-full border border-emerald-100 bg-emerald-50 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-emerald-700">
                                Terdaftar
                            </span>
                        </div>

                        <div class="mt-5">
                            <p class="text-xs font-medium text-slate-400">Nama Ruangan</p>
                            <h4 class="mt-1 break-words text-xl font-black tracking-tight text-slate-800">
                                {{ $room->room }}
                            </h4>
                        </div>

                        <div class="mt-5 space-y-3">
                            <div class="flex items-start gap-3 rounded-xl bg-slate-50/80 p-3">
                                <div class="mt-0.5 text-slate-400">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 21h18M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/>
                                        <path d="M9 7h2m2 0h2M9 11h2m2 0h2"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Gedung</p>
                                    <p class="mt-1 break-words text-sm font-bold text-slate-700">
                                        {{ $room->building->building }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3 rounded-xl bg-slate-50/80 p-3">
                                <div class="mt-0.5 text-slate-400">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M4 21V5l8-3 8 3v16M4 21h16"/>
                                        <path d="M9 9h2m2 0h2m-6 4h2m2 0h2m-6 4h2m2 0h2"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Jurusan</p>
                                    <p class="mt-1 break-words text-sm font-bold text-slate-700">
                                        {{ $room->building->major->major }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 grid grid-cols-2 gap-3 border-t border-slate-100 pt-4">
                            <a
                                href="{{ route('admin.rooms.edit', $room) }}"
                                class="inline-flex items-center justify-center gap-2 rounded-xl border border-amber-200 bg-amber-50 px-3 py-2.5 text-xs font-bold text-amber-700 transition hover:-translate-y-0.5 hover:border-amber-300 hover:bg-amber-100"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 20h9"/>
                                    <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                                </svg>
                                Edit
                            </a>

                            <form
                                action="{{ route('admin.rooms.destroy', $room) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus ruangan ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2.5 text-xs font-bold text-rose-700 transition hover:-translate-y-0.5 hover:border-rose-300 hover:bg-rose-100"
                                >
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 6h18m-2 0-.9 14H5.9L5 6m4 0V4h6v2m-5 4v6m4-6v6"/>
                                    </svg>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($rooms->hasPages())
            <div class="flex flex-col gap-4 rounded-[24px] border border-white/80 bg-white/80 p-5 shadow-lg shadow-slate-200/40 backdrop-blur-xl sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-bold text-slate-700">
                        Menampilkan
                        <span class="text-indigo-600">{{ $rooms->firstItem() }}</span>
                        -
                        <span class="text-indigo-600">{{ $rooms->lastItem() }}</span>
                        dari
                        <span class="text-indigo-600">{{ $rooms->total() }}</span>
                        ruangan
                    </p>
                    <p class="mt-1 text-xs text-slate-400">
                        Halaman {{ $rooms->currentPage() }} dari {{ $rooms->lastPage() }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @if($rooms->onFirstPage())
                        <span class="flex h-10 w-10 cursor-not-allowed items-center justify-center rounded-xl border border-slate-100 bg-slate-50 text-slate-300">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m15 18-6-6 6-6"/>
                            </svg>
                        </span>
                    @else
                        <a href="{{ $rooms->previousPageUrl() }}"
                            class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m15 18-6-6 6-6"/>
                            </svg>
                        </a>
                    @endif

                    @php
                        $startPage = max(1, $rooms->currentPage() - 2);
                        $endPage = min($rooms->lastPage(), $rooms->currentPage() + 2);
                    @endphp

                    @if($startPage > 1)
                        <a href="{{ $rooms->url(1) }}"
                            class="flex h-10 min-w-10 items-center justify-center rounded-xl border border-slate-200 bg-white px-3 text-sm font-bold text-slate-600 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                            1
                        </a>
                        @if($startPage > 2)
                            <span class="px-1 text-slate-400">...</span>
                        @endif
                    @endif

                    @for($page = $startPage; $page <= $endPage; $page++)
                        @if($page === $rooms->currentPage())
                            <span class="flex h-10 min-w-10 items-center justify-center rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-3 text-sm font-bold text-white shadow-lg shadow-indigo-200/60">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $rooms->url($page) }}"
                                class="flex h-10 min-w-10 items-center justify-center rounded-xl border border-slate-200 bg-white px-3 text-sm font-bold text-slate-600 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                                {{ $page }}
                            </a>
                        @endif
                    @endfor

                    @if($endPage < $rooms->lastPage())
                        @if($endPage < $rooms->lastPage() - 1)
                            <span class="px-1 text-slate-400">...</span>
                        @endif
                        <a href="{{ $rooms->url($rooms->lastPage()) }}"
                            class="flex h-10 min-w-10 items-center justify-center rounded-xl border border-slate-200 bg-white px-3 text-sm font-bold text-slate-600 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                            {{ $rooms->lastPage() }}
                        </a>
                    @endif

                    @if($rooms->hasMorePages())
                        <a href="{{ $rooms->nextPageUrl() }}"
                            class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9 18 6-6-6-6"/>
                            </svg>
                        </a>
                    @else
                        <span class="flex h-10 w-10 cursor-not-allowed items-center justify-center rounded-xl border border-slate-100 bg-slate-50 text-slate-300">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m9 18 6-6-6-6"/>
                            </svg>
                        </span>
                    @endif
                </div>
            </div>
        @endif

    @else
        {{-- Empty State --}}
        <div class="rounded-[28px] border border-white/80 bg-white/80 px-6 py-16 text-center shadow-lg shadow-slate-200/40 backdrop-blur-xl">
            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-[26px] bg-indigo-50 text-indigo-500">
                @if(request()->filled('search') || request()->filled('building_id'))
                    <svg class="h-9 w-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="m21 21-4.35-4.35M8 11h6"/>
                    </svg>
                @else
                    <svg class="h-9 w-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 21h18M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/>
                        <path d="M9 7h2m2 0h2M9 11h2m2 0h2"/>
                    </svg>
                @endif
            </div>

            @if(request()->filled('search') || request()->filled('building_id'))
                <h3 class="mt-5 text-lg font-black text-slate-800">
                    Ruangan Tidak Ditemukan
                </h3>
                <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-slate-400">
                    Tidak ada ruangan yang sesuai dengan pencarian atau filter gedung yang dipilih.
                </p>

                <a href="{{ route('admin.rooms.index') }}"
                    class="mt-6 inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-200/60 transition hover:-translate-y-0.5">
                    Reset Pencarian
                </a>
            @else
                <h3 class="mt-5 text-lg font-black text-slate-800">
                    Belum Ada Ruangan
                </h3>
                <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-slate-400">
                    Belum ada ruangan pada gedung yang Anda kelola. Tambahkan ruangan baru untuk mulai mengelola fasilitas.
                </p>

                <a href="{{ route('admin.rooms.create') }}"
                    class="mt-6 inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-200/60 transition hover:-translate-y-0.5">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                    Tambah Ruangan
                </a>
            @endif
        </div>
    @endif

</div>
@endsection

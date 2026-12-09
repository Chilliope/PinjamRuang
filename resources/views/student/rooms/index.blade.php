@extends('layouts.student')

@section('title', 'Katalog Ruangan')

@section('content')

<div class="space-y-7">

    <!-- Hero -->
    <section class="relative overflow-hidden rounded-[28px] bg-gradient-to-br from-indigo-600 via-indigo-600 to-violet-700 p-7 text-white shadow-xl shadow-indigo-200/50 sm:p-9">

        <div class="pointer-events-none absolute -right-16 -top-24 h-64 w-64 rounded-full border-[35px] border-white/10"></div>
        <div class="pointer-events-none absolute -bottom-28 right-1/4 h-56 w-56 rounded-full bg-violet-400/20 blur-3xl"></div>

        <div class="relative z-10 flex flex-col justify-between gap-6 sm:flex-row sm:items-center">

            <div class="max-w-2xl">
                <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3.5 py-2 text-xs font-semibold text-indigo-50 backdrop-blur-md">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4"/>
                    </svg>
                    Room Directory
                </div>

                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl">
                    Katalog Ruangan
                </h1>

                <p class="mt-3 max-w-xl text-sm leading-7 text-indigo-100 sm:text-base">
                    Temukan ruangan yang sesuai dengan kebutuhan kegiatan sekolahmu. Jelajahi fasilitas dan ajukan peminjaman dengan mudah.
                </p>
            </div>

            <div class="hidden min-w-[150px] rounded-2xl border border-white/15 bg-white/10 p-5 text-center backdrop-blur-xl sm:block">
                <svg class="mx-auto h-8 w-8 text-indigo-100" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01M15 12v.01M15 15v.01M15 18v.01"/>
                </svg>

                <p class="mt-3 text-3xl font-extrabold">
                    {{ $rooms->total() }}
                </p>

                <p class="mt-1 text-xs font-medium text-indigo-100">
                    Total Ruangan
                </p>
            </div>

        </div>
    </section>


    <!-- Search -->
    <section class="rounded-[24px] border border-white/80 bg-white/75 p-5 shadow-[0_8px_30px_-15px_rgba(30,41,59,0.15)] backdrop-blur-xl sm:p-6">

        <div class="mb-4">
            <h2 class="text-base font-extrabold text-slate-800">
                Cari Ruangan
            </h2>
            <p class="mt-1 text-xs text-slate-400">
                Cari berdasarkan nama ruangan, gedung, atau jurusan.
            </p>
        </div>

        <form action="{{ route('student.rooms.index') }}" method="GET" class="flex flex-col gap-3 sm:flex-row">

            <div class="relative flex-1">
                <svg class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <circle cx="11" cy="11" r="7"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="m20 20-4-4"/>
                </svg>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama ruangan, gedung, atau jurusan..."
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 py-3.5 pl-12 pr-4 text-sm font-medium text-slate-700 outline-none transition placeholder:font-normal placeholder:text-slate-400 focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-100">
            </div>

            <div class="flex gap-2">
                <button
                    type="submit"
                    class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-indigo-200 transition hover:-translate-y-0.5 hover:shadow-indigo-300 sm:flex-none">

                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="m20 20-4-4"/>
                    </svg>

                    Cari
                </button>

                @if (request()->filled('search'))
                    <a
                        href="{{ route('student.rooms.index') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm font-semibold text-slate-500 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600">

                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18"/>
                        </svg>

                        Reset
                    </a>
                @endif
            </div>

        </form>

        @if (request()->filled('search'))
            <div class="mt-4 flex flex-wrap items-center gap-2">
                <span class="text-xs font-medium text-slate-400">
                    Hasil pencarian:
                </span>

                <span class="inline-flex items-center gap-2 rounded-full border border-indigo-100 bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-600">
                    {{ request('search') }}
                </span>
            </div>
        @endif

    </section>


    <!-- Room List Header -->
    <section>

        <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">

            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-500">
                    Available Facilities
                </p>

                <h2 class="mt-1 text-xl font-extrabold tracking-tight text-slate-800">
                    Daftar Ruangan
                </h2>

                <p class="mt-1 text-sm text-slate-400">
                    Menampilkan {{ $rooms->count() }} dari {{ $rooms->total() }} ruangan.
                </p>
            </div>

            <div class="inline-flex items-center gap-2 self-start rounded-xl border border-slate-200/80 bg-white/70 px-3.5 py-2 text-xs font-semibold text-slate-500 shadow-sm sm:self-auto">
                <svg class="h-4 w-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="3" width="7" height="7" rx="1"/>
                    <rect x="14" y="3" width="7" height="7" rx="1"/>
                    <rect x="3" y="14" width="7" height="7" rx="1"/>
                    <rect x="14" y="14" width="7" height="7" rx="1"/>
                </svg>

                {{ $rooms->total() }} Ruangan
            </div>

        </div>


        <!-- Room Cards -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

            @forelse($rooms as $room)

                <article class="group relative flex flex-col overflow-hidden rounded-[25px] border border-white/80 bg-white/80 p-5 shadow-[0_8px_30px_-15px_rgba(30,41,59,0.15)] backdrop-blur-xl transition duration-300 hover:-translate-y-1.5 hover:border-indigo-100 hover:shadow-xl hover:shadow-indigo-100/50 sm:p-6">

                    <!-- Card Top -->
                    <div class="flex items-start justify-between">

                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-100 to-violet-100 text-indigo-600 transition duration-300 group-hover:scale-110 group-hover:rotate-3">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01M15 12v.01M15 15v.01M15 18v.01"/>
                            </svg>
                        </div>

                        <span class="inline-flex items-center gap-1.5 rounded-full border border-indigo-100 bg-indigo-50 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-indigo-600">
                            <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
                            Cek Ketersediaan
                        </span>

                    </div>


                    <!-- Room Name -->
                    <div class="mt-5">
                        <h3 class="text-xl font-extrabold tracking-tight text-slate-800 transition-colors group-hover:text-indigo-600">
                            {{ $room->room }}
                        </h3>

                        <p class="mt-1 text-xs font-medium text-slate-400">
                            Informasi fasilitas ruangan
                        </p>
                    </div>


                    <!-- Information -->
                    <div class="mt-5 space-y-3 rounded-2xl border border-slate-100 bg-slate-50/80 p-4">

                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white text-indigo-500 shadow-sm">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4"/>
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                    Gedung
                                </p>

                                <p class="mt-1 truncate text-sm font-bold text-slate-700">
                                    {{ $room->building->building }}
                                </p>
                            </div>
                        </div>

                        <div class="h-px bg-slate-200/70"></div>

                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white text-violet-500 shadow-sm">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 21h16M6 18V7l6-4 6 4v11M9 10h.01M15 10h.01M9 14h.01M15 14h.01"/>
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                    Jurusan
                                </p>

                                <p class="mt-1 truncate text-sm font-bold text-slate-700">
                                    {{ $room->building->major->major }}
                                </p>
                            </div>
                        </div>

                    </div>


                    <!-- Action -->
                    <div class="mt-auto pt-5">
                        <a
                            href="{{ route('student.requests.create', $room) }}"
                            class="group/button flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-4 py-3.5 text-sm font-bold text-white shadow-lg shadow-indigo-200/70 transition duration-200 hover:-translate-y-0.5 hover:shadow-indigo-300">

                            Ajukan Peminjaman

                            <svg class="h-4 w-4 transition-transform duration-200 group-hover/button:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                            </svg>
                        </a>
                    </div>

                </article>

            @empty

                <!-- Empty State -->
                <div class="col-span-full rounded-[28px] border-2 border-dashed border-slate-200 bg-white/60 px-5 py-16 text-center">

                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-400">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <circle cx="11" cy="11" r="7"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="m20 20-4-4m-8-5h6"/>
                        </svg>
                    </div>

                    <h3 class="mt-5 text-lg font-extrabold text-slate-700">
                        Ruangan Tidak Ditemukan
                    </h3>

                    <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-slate-400">
                        @if (request()->filled('search'))
                            Kami tidak menemukan ruangan yang sesuai dengan kata kunci "{{ request('search') }}". Coba gunakan kata kunci lainnya.
                        @else
                            Saat ini belum ada data ruangan yang tersedia di katalog.
                        @endif
                    </p>

                    @if (request()->filled('search'))
                        <a
                            href="{{ route('student.rooms.index') }}"
                            class="mt-6 inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-200 transition hover:-translate-y-1">

                            Tampilkan Semua Ruangan

                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                            </svg>
                        </a>
                    @endif

                </div>

            @endforelse

        </div>

    </section>


    <!-- Pagination -->
    @if ($rooms->hasPages())

        <section class="flex flex-col items-center justify-between gap-4 rounded-2xl border border-white/80 bg-white/75 px-5 py-4 shadow-sm backdrop-blur-xl sm:flex-row">

            <p class="text-xs font-medium text-slate-400">
                Menampilkan
                <span class="font-bold text-slate-700">{{ $rooms->firstItem() }}</span>
                sampai
                <span class="font-bold text-slate-700">{{ $rooms->lastItem() }}</span>
                dari
                <span class="font-bold text-slate-700">{{ $rooms->total() }}</span>
                ruangan
            </p>

            <div class="flex flex-wrap items-center justify-center gap-1.5">

                {{-- Previous --}}
                @if ($rooms->onFirstPage())
                    <span class="flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-xl border border-slate-100 bg-slate-50 text-slate-300">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6"/>
                        </svg>
                    </span>
                @else
                    <a
                        href="{{ $rooms->previousPageUrl() }}"
                        class="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6"/>
                        </svg>
                    </a>
                @endif

                {{-- Page Numbers --}}
                @php
                    $startPage = max(1, $rooms->currentPage() - 2);
                    $endPage = min($rooms->lastPage(), $rooms->currentPage() + 2);
                @endphp

                @if ($startPage > 1)
                    <a href="{{ $rooms->url(1) }}"
                        class="flex h-9 min-w-9 items-center justify-center rounded-xl border border-slate-200 bg-white px-3 text-xs font-bold text-slate-500 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                        1
                    </a>

                    @if ($startPage > 2)
                        <span class="px-1 text-slate-400">...</span>
                    @endif
                @endif

                @for ($page = $startPage; $page <= $endPage; $page++)
                    @if ($page == $rooms->currentPage())
                        <span class="flex h-9 min-w-9 items-center justify-center rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-3 text-xs font-bold text-white shadow-md shadow-indigo-200">
                            {{ $page }}
                        </span>
                    @else
                        <a
                            href="{{ $rooms->url($page) }}"
                            class="flex h-9 min-w-9 items-center justify-center rounded-xl border border-slate-200 bg-white px-3 text-xs font-bold text-slate-500 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                            {{ $page }}
                        </a>
                    @endif
                @endfor

                @if ($endPage < $rooms->lastPage())
                    @if ($endPage < $rooms->lastPage() - 1)
                        <span class="px-1 text-slate-400">...</span>
                    @endif

                    <a href="{{ $rooms->url($rooms->lastPage()) }}"
                        class="flex h-9 min-w-9 items-center justify-center rounded-xl border border-slate-200 bg-white px-3 text-xs font-bold text-slate-500 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                        {{ $rooms->lastPage() }}
                    </a>
                @endif

                {{-- Next --}}
                @if ($rooms->hasMorePages())
                    <a
                        href="{{ $rooms->nextPageUrl() }}"
                        class="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/>
                        </svg>
                    </a>
                @else
                    <span class="flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-xl border border-slate-100 bg-slate-50 text-slate-300">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/>
                        </svg>
                    </span>
                @endif

            </div>

        </section>

    @endif

</div>

@endsection

@extends('layouts.admin')

@section('title', 'Pengajuan Ruangan')

@section('content')

    {{-- Hero Section --}}
    <section class="relative mb-8 overflow-hidden rounded-[28px] bg-gradient-to-br from-indigo-600 via-indigo-600 to-violet-600 p-6 text-white shadow-[0_20px_50px_-20px_rgba(79,70,229,0.45)] sm:p-8">

        {{-- Decorative Elements --}}
        <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full border-[35px] border-white/5"></div>
        <div class="pointer-events-none absolute -bottom-24 right-32 h-56 w-56 rounded-full bg-violet-400/20 blur-3xl"></div>

        <div class="relative flex flex-col justify-between gap-6 lg:flex-row lg:items-center">

            <div class="max-w-xl">
                <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 backdrop-blur-md">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                    <span class="text-[10px] font-bold uppercase tracking-[0.15em] text-indigo-100">
                        Booking Management
                    </span>
                </div>

                <h1 class="text-2xl font-black tracking-tight sm:text-3xl">
                    Pengajuan Ruangan
                </h1>

                <p class="mt-3 max-w-lg text-sm leading-relaxed text-indigo-100/90">
                    Kelola dan tinjau permohonan peminjaman ruangan dari Student yang berada dalam pengelolaan Anda.
                </p>
            </div>

            <div class="hidden h-28 w-28 shrink-0 items-center justify-center rounded-[28px] border border-white/20 bg-white/10 shadow-xl backdrop-blur-xl lg:flex">
                <svg class="h-14 w-14 text-white/90" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 3h8l4 4v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h3Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 3v5h8V3M8 13h8m-8 4h5"/>
                </svg>
            </div>

        </div>
    </section>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-100 bg-emerald-50/90 px-5 py-4 text-sm text-emerald-700 shadow-sm">
            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-emerald-100">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                </svg>
            </div>
            <p class="font-semibold">{{ session('success') }}</p>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 flex items-center gap-3 rounded-2xl border border-rose-100 bg-rose-50/90 px-5 py-4 text-sm text-rose-700 shadow-sm">
            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-rose-100">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9 2.8 17.5A2 2 0 0 0 4.5 20h15a2 2 0 0 0 1.7-2.5L13.7 3.9a2 2 0 0 0-3.4 0Z"/>
                </svg>
            </div>
            <p class="font-semibold">{{ session('error') }}</p>
        </div>
    @endif

    {{-- Filter Section --}}
    <section class="mb-7 rounded-[24px] border border-white/90 bg-white/75 p-5 shadow-[0_10px_35px_-20px_rgba(30,41,59,0.2)] backdrop-blur-xl sm:p-6">

        <div class="mb-4">
            <p class="text-[10px] font-extrabold uppercase tracking-[0.15em] text-indigo-500">
                Search & Filter
            </p>

            <h2 class="mt-1 text-base font-extrabold text-slate-800">
                Filter Pengajuan
            </h2>

            <p class="mt-1 text-xs text-slate-400">
                Pilih status untuk menyaring daftar pengajuan ruangan.
            </p>
        </div>

        <form action="{{ route('admin.requests.index') }}" method="GET" class="flex flex-col gap-3 sm:flex-row sm:items-end">

            <div class="w-full sm:max-w-xs">
                <label for="status" class="mb-2 block text-xs font-bold text-slate-600">
                    Status Pengajuan
                </label>

                <div class="relative">
                    <select
                        name="status"
                        id="status"
                        class="w-full appearance-none rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3 pr-10 text-xs font-semibold text-slate-600 outline-none transition focus:border-indigo-300 focus:bg-white focus:ring-4 focus:ring-indigo-500/10">

                        <option value="">Semua Status</option>

                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>
                            Menunggu Persetujuan
                        </option>

                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>
                            Disetujui
                        </option>

                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>
                            Ditolak
                        </option>

                    </select>

                    <svg class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                    </svg>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-3 text-xs font-extrabold text-white shadow-lg shadow-indigo-500/20 transition hover:-translate-y-0.5 hover:shadow-xl">

                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h18l-7 8v6l-4 2v-8L3 4Z"/>
                    </svg>

                    Terapkan Filter
                </button>

                <a
                    href="{{ route('admin.requests.index') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-xs font-bold text-slate-500 shadow-sm transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600">

                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                    </svg>

                    Reset
                </a>
            </div>

        </form>
    </section>

    {{-- Request List Header --}}
    <div class="mb-5 flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
        <div>
            <p class="text-[10px] font-extrabold uppercase tracking-[0.15em] text-indigo-500">
                Request Records
            </p>

            <h2 class="mt-1 text-lg font-extrabold tracking-tight text-slate-800">
                Daftar Pengajuan
            </h2>

            <p class="mt-1 text-xs text-slate-400">
                Menampilkan data pengajuan berdasarkan filter yang dipilih.
            </p>
        </div>

        <div class="inline-flex w-fit items-center gap-2 rounded-xl border border-indigo-100 bg-indigo-50/70 px-3 py-2">
            <svg class="h-4 w-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
            </svg>

            <span class="text-[10px] font-extrabold text-indigo-600">
                {{ $requests->total() }} Pengajuan
            </span>
        </div>
    </div>

    {{-- Request Cards --}}
    <section class="space-y-4">

        @forelse($requests as $item)

            @php
                $statusStyles = [
                    'pending' => 'border-amber-100 bg-amber-50 text-amber-700',
                    'approved' => 'border-emerald-100 bg-emerald-50 text-emerald-700',
                    'rejected' => 'border-rose-100 bg-rose-50 text-rose-700',
                ];

                $statusLabels = [
                    'pending' => 'Menunggu',
                    'approved' => 'Disetujui',
                    'rejected' => 'Ditolak',
                ];

                $statusStyle = $statusStyles[$item->status] ?? 'border-slate-100 bg-slate-50 text-slate-600';
            @endphp

            <article class="group relative overflow-hidden rounded-[24px] border border-white/90 bg-white/80 p-5 shadow-[0_10px_35px_-20px_rgba(30,41,59,0.2)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-indigo-500/10 sm:p-6">

                {{-- Card Accent --}}
                <div class="absolute left-0 top-0 h-full w-1 bg-gradient-to-b from-indigo-500 to-violet-500 opacity-0 transition group-hover:opacity-100"></div>

                {{-- Top Section --}}
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">

                    {{-- Student --}}
                    <div class="flex min-w-0 items-center gap-3">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-100 to-violet-100 text-base font-extrabold text-indigo-600">
                            {{ strtoupper(substr($item->user->fullname, 0, 1)) }}
                        </div>

                        <div class="min-w-0">
                            <p class="truncate text-sm font-extrabold text-slate-800">
                                {{ $item->user->fullname }}
                            </p>

                            <p class="mt-1 text-[10px] font-medium text-slate-400">
                                Student
                            </p>
                        </div>
                    </div>

                    {{-- Status and Number --}}
                    <div class="flex items-center justify-between gap-3 sm:justify-end">
                        <span class="text-[10px] font-bold text-slate-300">
                            #{{ str_pad($requests->firstItem() + $loop->index, 3, '0', STR_PAD_LEFT) }}
                        </span>

                        <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1.5 text-[10px] font-extrabold {{ $statusStyle }}">
                            <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                            {{ $statusLabels[$item->status] ?? ucfirst($item->status) }}
                        </span>
                    </div>

                </div>

                {{-- Divider --}}
                <div class="my-5 border-t border-slate-100"></div>

                {{-- Information Grid --}}
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                    {{-- Room --}}
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <rect x="3" y="4" width="18" height="17" rx="2"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 21v-7h8v7M8 9h.01M12 9h.01M16 9h.01"/>
                            </svg>
                        </div>

                        <div class="min-w-0">
                            <p class="text-[9px] font-bold uppercase tracking-wider text-slate-400">
                                Ruangan
                            </p>

                            <p class="mt-1 truncate text-xs font-extrabold text-slate-700">
                                {{ $item->room->room }}
                            </p>
                        </div>
                    </div>

                    {{-- Building --}}
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 21V7l9-4 9 4v14M3 21h18M7 21v-7h10v7"/>
                            </svg>
                        </div>

                        <div class="min-w-0">
                            <p class="text-[9px] font-bold uppercase tracking-wider text-slate-400">
                                Gedung
                            </p>

                            <p class="mt-1 truncate text-xs font-extrabold text-slate-700">
                                {{ $item->room->building->building }}
                            </p>
                        </div>
                    </div>

                    {{-- Date --}}
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <rect x="3" y="4" width="18" height="17" rx="3"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-[9px] font-bold uppercase tracking-wider text-slate-400">
                                Tanggal
                            </p>

                            <p class="mt-1 text-xs font-extrabold text-slate-700">
                                {{ \Carbon\Carbon::parse($item->date)->translatedFormat('d M Y') }}
                            </p>
                        </div>
                    </div>

                    {{-- Time --}}
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-[9px] font-bold uppercase tracking-wider text-slate-400">
                                Waktu
                            </p>

                            <p class="mt-1 text-xs font-extrabold text-slate-700">
                                {{ substr($item->start_time, 0, 5) }}
                                -
                                {{ substr($item->end_time, 0, 5) }}
                            </p>
                        </div>
                    </div>

                </div>

                {{-- Bottom Action --}}
                <div class="mt-5 flex justify-end border-t border-slate-100 pt-4">
                    <a
                        href="{{ route('admin.requests.show', $item) }}"
                        class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-4 py-2.5 text-[11px] font-extrabold text-white shadow-md shadow-indigo-500/20 transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-indigo-500/30">

                        Lihat Detail

                        <svg class="h-3.5 w-3.5 transition group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                        </svg>
                    </a>
                </div>

            </article>

        @empty

            {{-- Empty State --}}
            <div class="rounded-[26px] border border-white/90 bg-white/75 px-6 py-16 text-center shadow-[0_10px_35px_-20px_rgba(30,41,59,0.2)] backdrop-blur-xl">

                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-400">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 3h8l4 4v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h3Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 3v5h8V3M8 13h8m-8 4h5"/>
                    </svg>
                </div>

                <h3 class="mt-5 text-sm font-extrabold text-slate-700">
                    Belum Ada Pengajuan
                </h3>

                <p class="mx-auto mt-2 max-w-sm text-xs leading-relaxed text-slate-400">
                    Belum ada pengajuan ruangan yang sesuai dengan filter yang dipilih.
                </p>

                @if (request()->filled('status'))
                    <a
                        href="{{ route('admin.requests.index') }}"
                        class="mt-5 inline-flex items-center gap-2 rounded-xl border border-indigo-100 bg-indigo-50 px-4 py-2.5 text-xs font-bold text-indigo-600 transition hover:bg-indigo-100">
                        Reset Filter
                    </a>
                @endif

            </div>

        @endforelse

    </section>

    {{-- Modern Pagination --}}
    @if ($requests->hasPages())
        <div class="mt-7 flex flex-col gap-4 rounded-[24px] border border-white/80 bg-white/75 p-4 shadow-[0_10px_35px_-18px_rgba(30,41,59,0.2)] backdrop-blur-xl sm:flex-row sm:items-center sm:justify-between sm:p-5">

            {{-- Information --}}
            <div class="text-center sm:text-left">
                <p class="text-xs font-medium text-slate-400">
                    Menampilkan
                    <span class="font-extrabold text-slate-700">{{ $requests->firstItem() }}</span>
                    sampai
                    <span class="font-extrabold text-slate-700">{{ $requests->lastItem() }}</span>
                    dari
                    <span class="font-extrabold text-indigo-600">{{ $requests->total() }}</span>
                    pengajuan
                </p>

                <p class="mt-1 text-[10px] font-medium text-slate-400">
                    Halaman {{ $requests->currentPage() }} dari {{ $requests->lastPage() }}
                </p>
            </div>

            {{-- Navigation --}}
            <div class="flex items-center justify-center gap-1.5">

                {{-- Previous --}}
                @if ($requests->onFirstPage())
                    <span class="flex h-10 w-10 cursor-not-allowed items-center justify-center rounded-xl border border-slate-100 bg-slate-50 text-slate-300">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6"/>
                        </svg>
                    </span>
                @else
                    <a href="{{ $requests->previousPageUrl() }}"
                        class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 shadow-sm transition hover:-translate-x-0.5 hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6"/>
                        </svg>
                    </a>
                @endif

                {{-- Page Numbers --}}
                @foreach ($requests->getUrlRange(
                    max(1, $requests->currentPage() - 2),
                    min($requests->lastPage(), $requests->currentPage() + 2)
                ) as $page => $url)

                    @if ($page == $requests->currentPage())
                        <span class="flex h-10 min-w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 px-3 text-xs font-extrabold text-white shadow-lg shadow-indigo-500/25">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}"
                            class="flex h-10 min-w-10 items-center justify-center rounded-xl border border-slate-200 bg-white px-3 text-xs font-bold text-slate-500 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                            {{ $page }}
                        </a>
                    @endif

                @endforeach

                {{-- Next --}}
                @if ($requests->hasMorePages())
                    <a href="{{ $requests->nextPageUrl() }}"
                        class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 shadow-sm transition hover:translate-x-0.5 hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/>
                        </svg>
                    </a>
                @else
                    <span class="flex h-10 w-10 cursor-not-allowed items-center justify-center rounded-xl border border-slate-100 bg-slate-50 text-slate-300">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/>
                        </svg>
                    </span>
                @endif

            </div>
        </div>
    @endif

@endsection

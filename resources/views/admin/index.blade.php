@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

    {{-- Welcome Hero --}}
    <section class="relative mb-8 overflow-hidden rounded-[28px] bg-gradient-to-br from-indigo-600 via-indigo-600 to-violet-600 p-6 text-white shadow-[0_20px_50px_-20px_rgba(79,70,229,0.45)] sm:p-8">

        {{-- Decorative Background --}}
        <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full border-[35px] border-white/5"></div>
        <div class="pointer-events-none absolute -bottom-24 right-32 h-56 w-56 rounded-full bg-violet-400/20 blur-3xl"></div>
        <div class="pointer-events-none absolute right-10 top-10 h-32 w-32 rounded-full bg-indigo-300/20 blur-3xl"></div>

        <div class="relative flex flex-col justify-between gap-7 lg:flex-row lg:items-center">

            {{-- Welcome Text --}}
            <div class="max-w-xl">
                <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 backdrop-blur-md">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-300 shadow-[0_0_8px_rgba(110,231,183,0.8)]"></span>

                    <span class="text-[10px] font-bold uppercase tracking-[0.15em] text-indigo-100">
                        Administrator Workspace
                    </span>
                </div>

                <h1 class="text-2xl font-black tracking-tight sm:text-3xl lg:text-4xl">
                    Selamat Datang,
                    <span class="text-indigo-200">{{ $user->fullname }}!</span>
                </h1>

                <p class="mt-3 max-w-lg text-sm leading-relaxed text-indigo-100/90">
                    Berikut ringkasan pengelolaan fasilitas dan aktivitas peminjaman ruangan yang berada dalam tanggung jawab Anda.
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <div class="flex items-center gap-2 rounded-xl border border-white/15 bg-white/10 px-3 py-2 backdrop-blur-md">
                        <svg class="h-4 w-4 text-indigo-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="4" width="18" height="17" rx="3"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18"/>
                        </svg>

                        <span class="text-xs font-semibold text-white">
                            {{ now()->translatedFormat('d F Y') }}
                        </span>
                    </div>

                    <div class="flex items-center gap-2 rounded-xl border border-white/15 bg-white/10 px-3 py-2 backdrop-blur-md">
                        <svg class="h-4 w-4 text-indigo-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l2.5 2.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                        </svg>

                        <span class="text-xs font-semibold text-white">
                            {{ now()->format('H:i') }} WITA
                        </span>
                    </div>
                </div>
            </div>

            {{-- Hero Illustration --}}
            <div class="hidden shrink-0 items-center justify-center lg:flex">
                <div class="relative flex h-40 w-40 items-center justify-center rounded-[32px] border border-white/20 bg-white/10 shadow-2xl shadow-indigo-950/10 backdrop-blur-xl">
                    <div class="absolute inset-3 rounded-[24px] border border-white/10"></div>

                    <svg class="h-20 w-20 text-white/90" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.1">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 21V7l9-4 9 4v14M3 21h18M7 21v-7h10v7M8 8h.01M12 8h.01M16 8h.01"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 14h4"/>
                    </svg>

                    <div class="absolute -right-4 -top-4 flex h-12 w-12 items-center justify-center rounded-2xl border border-white/20 bg-white/20 text-white shadow-lg backdrop-blur-xl">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                        </svg>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- Statistics Header --}}
    <div class="mb-4 flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
        <div>
            <p class="text-[10px] font-extrabold uppercase tracking-[0.15em] text-indigo-500">
                Overview
            </p>

            <h2 class="mt-1 text-lg font-extrabold tracking-tight text-slate-800">
                Ringkasan Aktivitas
            </h2>

            <p class="mt-1 text-xs text-slate-400">
                Informasi keseluruhan fasilitas dan pengajuan ruangan.
            </p>
        </div>
    </div>

    {{-- Statistics Cards --}}
    <section class="mb-9 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

        {{-- Buildings --}}
        <div class="group relative overflow-hidden rounded-[24px] border border-white/90 bg-white/80 p-5 shadow-[0_10px_35px_-20px_rgba(30,41,59,0.2)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-indigo-500/10">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400">
                        Gedung Dikelola
                    </p>

                    <h3 class="mt-3 text-3xl font-black tracking-tight text-slate-800">
                        {{ $totalBuildings }}
                    </h3>

                    <p class="mt-2 text-[10px] font-medium text-slate-400">
                        Total gedung dalam pengelolaan
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 transition duration-300 group-hover:rotate-6 group-hover:scale-110">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 21V7l9-4 9 4v14M3 21h18M7 21v-7h10v7M8 8h.01M12 8h.01M16 8h.01"/>
                    </svg>
                </div>
            </div>

            <div class="absolute -bottom-8 -right-5 h-24 w-24 rounded-full bg-indigo-100/40 blur-2xl"></div>
        </div>

        {{-- Rooms --}}
        <div class="group relative overflow-hidden rounded-[24px] border border-white/90 bg-white/80 p-5 shadow-[0_10px_35px_-20px_rgba(30,41,59,0.2)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-sky-500/10">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400">
                        Total Ruangan
                    </p>

                    <h3 class="mt-3 text-3xl font-black tracking-tight text-slate-800">
                        {{ $totalRooms }}
                    </h3>

                    <p class="mt-2 text-[10px] font-medium text-slate-400">
                        Ruangan yang tersedia dalam pengelolaan
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-50 text-sky-600 transition duration-300 group-hover:rotate-6 group-hover:scale-110">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <rect x="3" y="4" width="18" height="17" rx="2"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 21v-7h8v7M8 9h.01M12 9h.01M16 9h.01"/>
                    </svg>
                </div>
            </div>

            <div class="absolute -bottom-8 -right-5 h-24 w-24 rounded-full bg-sky-100/40 blur-2xl"></div>
        </div>

        {{-- Pending Requests --}}
        <div class="group relative overflow-hidden rounded-[24px] border border-white/90 bg-white/80 p-5 shadow-[0_10px_35px_-20px_rgba(30,41,59,0.2)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-amber-500/10">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400">
                        Menunggu Persetujuan
                    </p>

                    <h3 class="mt-3 text-3xl font-black tracking-tight text-slate-800">
                        {{ $pendingRequests }}
                    </h3>

                    <p class="mt-2 text-[10px] font-medium text-slate-400">
                        Pengajuan yang belum ditinjau
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-600 transition duration-300 group-hover:rotate-6 group-hover:scale-110">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <circle cx="12" cy="12" r="9"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                    </svg>
                </div>
            </div>

            <div class="absolute -bottom-8 -right-5 h-24 w-24 rounded-full bg-amber-100/40 blur-2xl"></div>
        </div>

        {{-- Approved Requests --}}
        <div class="group relative overflow-hidden rounded-[24px] border border-white/90 bg-white/80 p-5 shadow-[0_10px_35px_-20px_rgba(30,41,59,0.2)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-emerald-500/10">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400">
                        Pengajuan Disetujui
                    </p>

                    <h3 class="mt-3 text-3xl font-black tracking-tight text-slate-800">
                        {{ $approvedRequests }}
                    </h3>

                    <p class="mt-2 text-[10px] font-medium text-slate-400">
                        Total pengajuan yang telah disetujui
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 transition duration-300 group-hover:rotate-6 group-hover:scale-110">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <circle cx="12" cy="12" r="9"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8 12 2.5 2.5L16 9"/>
                    </svg>
                </div>
            </div>

            <div class="absolute -bottom-8 -right-5 h-24 w-24 rounded-full bg-emerald-100/40 blur-2xl"></div>
        </div>

        {{-- Rejected Requests --}}
        <div class="group relative overflow-hidden rounded-[24px] border border-white/90 bg-white/80 p-5 shadow-[0_10px_35px_-20px_rgba(30,41,59,0.2)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-rose-500/10">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400">
                        Pengajuan Ditolak
                    </p>

                    <h3 class="mt-3 text-3xl font-black tracking-tight text-slate-800">
                        {{ $rejectedRequests }}
                    </h3>

                    <p class="mt-2 text-[10px] font-medium text-slate-400">
                        Total pengajuan yang ditolak
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-50 text-rose-600 transition duration-300 group-hover:rotate-6 group-hover:scale-110">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <circle cx="12" cy="12" r="9"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 9 6 6m0-6-6 6"/>
                    </svg>
                </div>
            </div>

            <div class="absolute -bottom-8 -right-5 h-24 w-24 rounded-full bg-rose-100/40 blur-2xl"></div>
        </div>

        {{-- Total Requests --}}
        <div class="group relative overflow-hidden rounded-[24px] border border-white/90 bg-white/80 p-5 shadow-[0_10px_35px_-20px_rgba(30,41,59,0.2)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-violet-500/10">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400">
                        Total Pengajuan
                    </p>

                    <h3 class="mt-3 text-3xl font-black tracking-tight text-slate-800">
                        {{ $totalRequests }}
                    </h3>

                    <p class="mt-2 text-[10px] font-medium text-slate-400">
                        Keseluruhan aktivitas peminjaman
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-violet-50 text-violet-600 transition duration-300 group-hover:rotate-6 group-hover:scale-110">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                    </svg>
                </div>
            </div>

            <div class="absolute -bottom-8 -right-5 h-24 w-24 rounded-full bg-violet-100/40 blur-2xl"></div>
        </div>

    </section>

    {{-- Quick Actions --}}
    <section class="mb-9">
        <div class="mb-4">
            <p class="text-[10px] font-extrabold uppercase tracking-[0.15em] text-indigo-500">
                Quick Access
            </p>

            <h2 class="mt-1 text-lg font-extrabold tracking-tight text-slate-800">
                Akses Cepat
            </h2>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            {{-- Manage Requests --}}
            <a href="{{ route('admin.requests.index') }}"
                class="group flex items-center justify-between gap-4 rounded-[22px] border border-white/90 bg-white/80 p-5 shadow-[0_10px_35px_-20px_rgba(30,41,59,0.2)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:border-indigo-100 hover:shadow-xl hover:shadow-indigo-500/10">

                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 transition group-hover:scale-110 group-hover:bg-indigo-100">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 3h8l4 4v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h3Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 3v5h8V3M8 13h8m-8 4h5"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="text-sm font-extrabold text-slate-700">
                            Kelola Pengajuan
                        </h3>

                        <p class="mt-1 text-[11px] text-slate-400">
                            Tinjau dan proses permintaan ruangan.
                        </p>
                    </div>
                </div>

                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-50 text-slate-400 transition group-hover:translate-x-1 group-hover:bg-indigo-50 group-hover:text-indigo-600">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                    </svg>
                </div>
            </a>

            {{-- Manage Rooms --}}
            <a href="{{ route('admin.rooms.index') }}"
                class="group flex items-center justify-between gap-4 rounded-[22px] border border-white/90 bg-white/80 p-5 shadow-[0_10px_35px_-20px_rgba(30,41,59,0.2)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:border-sky-100 hover:shadow-xl hover:shadow-sky-500/10">

                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-sky-50 text-sky-600 transition group-hover:scale-110 group-hover:bg-sky-100">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 21V7l9-4 9 4v14M3 21h18M7 21v-7h10v7M8 8h.01M12 8h.01M16 8h.01"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="text-sm font-extrabold text-slate-700">
                            Kelola Ruangan
                        </h3>

                        <p class="mt-1 text-[11px] text-slate-400">
                            Atur informasi dan data ruangan.
                        </p>
                    </div>
                </div>

                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-50 text-slate-400 transition group-hover:translate-x-1 group-hover:bg-sky-50 group-hover:text-sky-600">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                    </svg>
                </div>
            </a>

        </div>
    </section>

    {{-- Latest Requests --}}
    <section>

        {{-- Section Header --}}
        <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <p class="text-[10px] font-extrabold uppercase tracking-[0.15em] text-indigo-500">
                    Recent Activity
                </p>

                <h2 class="mt-1 text-lg font-extrabold tracking-tight text-slate-800">
                    Pengajuan Ruangan Terbaru
                </h2>

                <p class="mt-1 text-xs text-slate-400">
                    Aktivitas pengajuan ruangan yang terakhir masuk.
                </p>
            </div>

            <a href="{{ route('admin.requests.index') }}"
                class="inline-flex w-fit items-center gap-2 rounded-xl border border-indigo-100 bg-white/80 px-4 py-2.5 text-[11px] font-bold text-indigo-600 shadow-sm transition hover:-translate-y-0.5 hover:bg-indigo-50">
                Lihat Semua

                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                </svg>
            </a>
        </div>

        {{-- Request Cards --}}
        @forelse($latestRequests as $request)
            <div class="mb-3 rounded-[22px] border border-white/90 bg-white/80 p-4 shadow-[0_8px_30px_-20px_rgba(30,41,59,0.2)] backdrop-blur-xl transition duration-200 hover:-translate-y-0.5 hover:shadow-lg sm:p-5">

                <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">

                    {{-- Student Information --}}
                    <div class="flex min-w-0 items-center gap-3">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-100 to-violet-100 text-sm font-extrabold text-indigo-600">
                            {{ strtoupper(substr($request->user->fullname, 0, 1)) }}
                        </div>

                        <div class="min-w-0">
                            <p class="truncate text-xs font-extrabold text-slate-700">
                                {{ $request->user->fullname }}
                            </p>

                            <p class="mt-1 text-[10px] font-medium text-slate-400">
                                Student
                            </p>
                        </div>
                    </div>

                    {{-- Room Information --}}
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:flex lg:items-center lg:gap-8">

                        <div class="flex items-center gap-2.5">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 21v-7h8v7M8 9h.01M12 9h.01M16 9h.01"/>
                                </svg>
                            </div>

                            <div>
                                <p class="text-[9px] font-semibold uppercase tracking-wider text-slate-400">
                                    Ruangan
                                </p>

                                <p class="mt-0.5 text-xs font-bold text-slate-700">
                                    {{ $request->room->room }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2.5">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21V7l9-4 9 4v14M3 21h18M7 21v-7h10v7"/>
                                </svg>
                            </div>

                            <div>
                                <p class="text-[9px] font-semibold uppercase tracking-wider text-slate-400">
                                    Gedung
                                </p>

                                <p class="mt-0.5 text-xs font-bold text-slate-700">
                                    {{ $request->room->building->building }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2.5">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <rect x="3" y="4" width="18" height="17" rx="3"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18"/>
                                </svg>
                            </div>

                            <div>
                                <p class="text-[9px] font-semibold uppercase tracking-wider text-slate-400">
                                    Tanggal
                                </p>

                                <p class="mt-0.5 text-xs font-bold text-slate-700">
                                    {{ \Carbon\Carbon::parse($request->date)->translatedFormat('d M Y') }}
                                </p>
                            </div>
                        </div>

                    </div>

                    {{-- Status --}}
                    <div class="flex items-center justify-between gap-3 border-t border-slate-100 pt-3 lg:border-0 lg:pt-0">
                        @php
                            $statusStyles = [
                                'pending' => 'border-amber-100 bg-amber-50 text-amber-700',
                                'approved' => 'border-emerald-100 bg-emerald-50 text-emerald-700',
                                'rejected' => 'border-rose-100 bg-rose-50 text-rose-700',
                            ];

                            $statusStyle = $statusStyles[$request->status] ?? 'border-slate-100 bg-slate-50 text-slate-600';
                        @endphp

                        <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1.5 text-[10px] font-extrabold {{ $statusStyle }}">
                            <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                            {{ ucfirst($request->status) }}
                        </span>

                        <a href="{{ route('admin.requests.show', $request) }}"
                            class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-slate-100 bg-white text-slate-400 transition hover:border-indigo-100 hover:bg-indigo-50 hover:text-indigo-600"
                            title="Lihat pengajuan">

                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/>
                                <circle cx="12" cy="12" r="2.5"/>
                            </svg>
                        </a>
                    </div>

                </div>
            </div>
        @empty

            {{-- Empty State --}}
            <div class="rounded-[26px] border border-white/90 bg-white/75 px-6 py-14 text-center shadow-[0_10px_35px_-20px_rgba(30,41,59,0.2)] backdrop-blur-xl">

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
                    Saat ini belum ada pengajuan ruangan yang masuk ke dalam pengelolaan Anda.
                </p>

            </div>

        @endforelse

    </section>

@endsection

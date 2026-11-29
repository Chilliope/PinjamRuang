@extends('layouts.student')

@section('title', 'Dashboard')

@section('content')

<div class="space-y-8">

    <!-- Welcome Hero -->
    <section class="relative overflow-hidden rounded-[30px] bg-gradient-to-br from-indigo-600 via-indigo-600 to-violet-700 p-7 text-white shadow-xl shadow-indigo-200/50 sm:p-9">

        <!-- Decorative Background -->
        <div class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full border-[35px] border-white/10"></div>
        <div class="pointer-events-none absolute -bottom-28 right-1/4 h-64 w-64 rounded-full bg-violet-400/20 blur-3xl"></div>

        <div class="relative z-10 flex flex-col justify-between gap-8 lg:flex-row lg:items-center">

            <div class="max-w-2xl">
                <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3.5 py-2 text-xs font-semibold text-indigo-50 backdrop-blur-md">
                    <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                    Student Workspace
                </div>

                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl">
                    Halo, {{ $user->fullname }}!
                </h1>

                <p class="mt-3 max-w-xl text-sm leading-7 text-indigo-100 sm:text-base">
                    Selamat datang di PinjamRuang. Kelola pengajuan peminjaman ruangan dan temukan fasilitas yang kamu butuhkan dengan mudah.
                </p>

                <div class="mt-7 flex flex-wrap gap-3">

                    <a
                        href="{{ route('student.rooms.index') }}"
                        class="group inline-flex items-center gap-2.5 rounded-xl bg-white px-5 py-3 text-sm font-bold text-indigo-700 shadow-lg shadow-indigo-950/10 transition duration-200 hover:-translate-y-1 hover:bg-indigo-50">

                        <svg class="h-4 w-4 transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4"/>
                        </svg>

                        Jelajahi Ruangan

                        <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                        </svg>
                    </a>

                    <a
                        href="{{ route('student.requests.index') }}"
                        class="inline-flex items-center gap-2.5 rounded-xl border border-white/25 bg-white/10 px-5 py-3 text-sm font-bold text-white backdrop-blur-md transition duration-200 hover:-translate-y-1 hover:bg-white/20">

                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/>
                            <rect x="9" y="3" width="6" height="4" rx="1"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 14h6m-6 4h4"/>
                        </svg>

                        Riwayat Pengajuan
                    </a>

                </div>
            </div>

            <!-- Hero Side Information -->
            <div class="hidden min-w-[210px] rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur-xl lg:block">
                <p class="text-xs font-medium text-indigo-100">Tanggal hari ini</p>

                <p class="mt-2 text-2xl font-extrabold">
                    {{ now()->translatedFormat('d F Y') }}
                </p>

                <div class="mt-5 border-t border-white/15 pt-4">
                    <p class="text-xs text-indigo-100">Status akun</p>

                    <div class="mt-2 flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                        <span class="text-sm font-bold">Aktif</span>
                    </div>
                </div>
            </div>

        </div>
    </section>


    <!-- Statistics -->
    <section>
        <div class="mb-5 flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-500">
                    Overview
                </p>
                <h2 class="mt-1 text-xl font-extrabold tracking-tight text-slate-800">
                    Ringkasan Pengajuan
                </h2>
                <p class="mt-1 text-sm text-slate-400">
                    Pantau perkembangan seluruh pengajuan ruanganmu.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <!-- Total -->
            <div class="group relative overflow-hidden rounded-[24px] border border-white/80 bg-white/80 p-5 shadow-[0_8px_30px_-15px_rgba(30,41,59,0.15)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                <div class="absolute -right-7 -top-7 h-28 w-28 rounded-full bg-indigo-100/70 transition-transform duration-500 group-hover:scale-125"></div>

                <div class="relative flex items-start justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-500">Total Pengajuan</p>
                        <h3 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-800">
                            {{ $totalRequests }}
                        </h3>
                        <p class="mt-2 text-xs font-medium text-slate-400">
                            Seluruh pengajuanmu
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-600 transition-transform duration-300 group-hover:rotate-6">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/>
                            <rect x="9" y="3" width="6" height="4" rx="1"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 14h6m-6 4h4"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Pending -->
            <div class="group relative overflow-hidden rounded-[24px] border border-white/80 bg-white/80 p-5 shadow-[0_8px_30px_-15px_rgba(30,41,59,0.15)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                <div class="absolute -right-7 -top-7 h-28 w-28 rounded-full bg-amber-100/70 transition-transform duration-500 group-hover:scale-125"></div>

                <div class="relative flex items-start justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-500">Menunggu Persetujuan</p>
                        <h3 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-800">
                            {{ $pendingRequests }}
                        </h3>
                        <p class="mt-2 text-xs font-medium text-slate-400">
                            Sedang ditinjau admin
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-100 text-amber-600 transition-transform duration-300 group-hover:rotate-6">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Approved -->
            <div class="group relative overflow-hidden rounded-[24px] border border-white/80 bg-white/80 p-5 shadow-[0_8px_30px_-15px_rgba(30,41,59,0.15)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                <div class="absolute -right-7 -top-7 h-28 w-28 rounded-full bg-emerald-100/70 transition-transform duration-500 group-hover:scale-125"></div>

                <div class="relative flex items-start justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-500">Disetujui</p>
                        <h3 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-800">
                            {{ $approvedRequests }}
                        </h3>
                        <p class="mt-2 text-xs font-medium text-slate-400">
                            Pengajuan berhasil disetujui
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-600 transition-transform duration-300 group-hover:rotate-6">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                            <circle cx="12" cy="12" r="9"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Rejected -->
            <div class="group relative overflow-hidden rounded-[24px] border border-white/80 bg-white/80 p-5 shadow-[0_8px_30px_-15px_rgba(30,41,59,0.15)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                <div class="absolute -right-7 -top-7 h-28 w-28 rounded-full bg-rose-100/70 transition-transform duration-500 group-hover:scale-125"></div>

                <div class="relative flex items-start justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-500">Ditolak</p>
                        <h3 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-800">
                            {{ $rejectedRequests }}
                        </h3>
                        <p class="mt-2 text-xs font-medium text-slate-400">
                            Pengajuan tidak disetujui
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-100 text-rose-600 transition-transform duration-300 group-hover:rotate-6">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m9 9 6 6m0-6-6 6"/>
                            <circle cx="12" cy="12" r="9"/>
                        </svg>
                    </div>
                </div>
            </div>

        </div>
    </section>


    <!-- Latest Requests -->
    <section class="rounded-[28px] border border-white/80 bg-white/75 p-5 shadow-[0_8px_30px_-15px_rgba(30,41,59,0.15)] backdrop-blur-xl sm:p-7">

        <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-500">
                    Activity
                </p>
                <h2 class="mt-1 text-xl font-extrabold tracking-tight text-slate-800">
                    Pengajuan Terbaru
                </h2>
                <p class="mt-1 text-sm text-slate-400">
                    Aktivitas peminjaman ruangan terakhirmu.
                </p>
            </div>

            <a
                href="{{ route('student.requests.index') }}"
                class="group inline-flex items-center gap-2 self-start rounded-xl border border-indigo-100 bg-indigo-50 px-4 py-2.5 text-xs font-bold text-indigo-600 transition hover:bg-indigo-100 sm:self-auto">

                Lihat Semua

                <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                </svg>
            </a>
        </div>


        <div class="space-y-4">

            @forelse($latestRequests as $item)

                @php
                    $statusConfig = [
                        'pending' => [
                            'label' => 'Menunggu',
                            'class' => 'bg-amber-50 text-amber-700 border-amber-200',
                            'dot' => 'bg-amber-500',
                        ],
                        'approved' => [
                            'label' => 'Disetujui',
                            'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'dot' => 'bg-emerald-500',
                        ],
                        'rejected' => [
                            'label' => 'Ditolak',
                            'class' => 'bg-rose-50 text-rose-700 border-rose-200',
                            'dot' => 'bg-rose-500',
                        ],
                    ];

                    $status = $statusConfig[$item->status] ?? [
                        'label' => ucfirst($item->status),
                        'class' => 'bg-slate-50 text-slate-600 border-slate-200',
                        'dot' => 'bg-slate-400',
                    ];
                @endphp

                <div class="group rounded-2xl border border-slate-100 bg-white p-4 transition duration-300 hover:-translate-y-0.5 hover:border-indigo-100 hover:shadow-lg hover:shadow-indigo-100/40 sm:p-5">

                    <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">

                        <!-- Room Information -->
                        <div class="flex min-w-0 items-start gap-4">

                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-100 to-violet-100 text-indigo-600 transition-transform duration-300 group-hover:scale-105">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01M15 12v.01M15 15v.01M15 18v.01"/>
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <h3 class="truncate text-base font-bold text-slate-800">
                                    {{ $item->room->room }}
                                </h3>

                                <p class="mt-1 flex items-center gap-1.5 text-xs font-medium text-slate-400">
                                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-4.5 7-11a7 7 0 1 0-14 0c0 6.5 7 11 7 11Z"/>
                                        <circle cx="12" cy="10" r="2"/>
                                    </svg>
                                    {{ $item->room->building->building }}
                                </p>
                            </div>

                        </div>


                        <!-- Schedule -->
                        <div class="grid grid-cols-2 gap-4 sm:gap-8 lg:min-w-[300px]">

                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                    Tanggal
                                </p>

                                <p class="mt-1.5 text-sm font-bold text-slate-700">
                                    {{ \Carbon\Carbon::parse($item->date)->translatedFormat('d M Y') }}
                                </p>
                            </div>

                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                    Waktu
                                </p>

                                <p class="mt-1.5 text-sm font-bold text-slate-700">
                                    {{ substr($item->start_time, 0, 5) }}
                                    -
                                    {{ substr($item->end_time, 0, 5) }}
                                </p>
                            </div>

                        </div>


                        <!-- Status -->
                        <div class="flex items-center justify-between gap-3 lg:min-w-[140px] lg:justify-end">
                            <span class="inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-bold {{ $status['class'] }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $status['dot'] }}"></span>
                                {{ $status['label'] }}
                            </span>
                        </div>

                    </div>

                </div>

            @empty

                <div class="rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/70 px-5 py-14 text-center">

                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-400">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/>
                            <rect x="9" y="3" width="6" height="4" rx="1"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 11v6m-3-3h6"/>
                        </svg>
                    </div>

                    <h3 class="mt-5 text-base font-bold text-slate-700">
                        Belum Ada Pengajuan
                    </h3>

                    <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-slate-400">
                        Kamu belum memiliki pengajuan peminjaman ruangan. Mulai dengan menjelajahi katalog ruangan yang tersedia.
                    </p>

                    <a
                        href="{{ route('student.rooms.index') }}"
                        class="mt-6 inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-200 transition hover:-translate-y-1 hover:shadow-indigo-300">

                        Jelajahi Ruangan

                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                        </svg>
                    </a>

                </div>

            @endforelse

        </div>

    </section>

</div>

@endsection

@extends('layouts.student')

@section('title', 'Riwayat Peminjaman')

@section('content')

    <div class="space-y-7">

        <!-- Hero -->
        <section
            class="relative overflow-hidden rounded-[28px] bg-gradient-to-br from-indigo-600 via-indigo-600 to-violet-700 p-7 text-white shadow-xl shadow-indigo-200/50 sm:p-9">

            <div class="pointer-events-none absolute -right-16 -top-24 h-64 w-64 rounded-full border-[35px] border-white/10">
            </div>
            <div class="pointer-events-none absolute -bottom-28 right-1/4 h-56 w-56 rounded-full bg-violet-400/20 blur-3xl">
            </div>

            <div class="relative z-10 flex flex-col justify-between gap-6 sm:flex-row sm:items-center">

                <div class="max-w-2xl">
                    <div
                        class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3.5 py-2 text-xs font-semibold text-indigo-50 backdrop-blur-md">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
                            <rect x="9" y="3" width="6" height="4" rx="1" />
                        </svg>
                        Booking History
                    </div>

                    <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl">
                        Riwayat Peminjaman
                    </h1>

                    <p class="mt-3 max-w-xl text-sm leading-7 text-indigo-100 sm:text-base">
                        Pantau seluruh pengajuan peminjaman ruanganmu, mulai dari yang sedang diproses hingga keputusan
                        akhir dari administrator.
                    </p>
                </div>

                <a href="{{ route('student.rooms.index') }}"
                    class="inline-flex items-center justify-center gap-2 self-start rounded-xl bg-white px-5 py-3 text-sm font-bold text-indigo-700 shadow-lg shadow-indigo-950/10 transition duration-200 hover:-translate-y-1 hover:bg-indigo-50 sm:self-auto">

                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                    </svg>

                    Buat Pengajuan
                </a>

            </div>
        </section>


        <!-- Summary -->
        @php
            $totalRequests = $requests->total();

            $pendingCount = $requests->getCollection()->where('status', 'pending')->count();
            $approvedCount = $requests->getCollection()->where('status', 'approved')->count();
            $rejectedCount = $requests->getCollection()->where('status', 'rejected')->count();
        @endphp

        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <!-- Total -->
            <div
                class="group relative overflow-hidden rounded-[24px] border border-white/80 bg-white/80 p-5 shadow-[0_8px_30px_-15px_rgba(30,41,59,0.15)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                <div
                    class="absolute -right-7 -top-7 h-28 w-28 rounded-full bg-indigo-100/70 transition-transform duration-500 group-hover:scale-125">
                </div>

                <div class="relative flex items-start justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-500">Total Pengajuan</p>
                        <h3 class="mt-4 text-3xl font-extrabold text-slate-800">{{ $totalRequests }}</h3>
                        <p class="mt-2 text-xs font-medium text-slate-400">Seluruh riwayatmu</p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
                            <rect x="9" y="3" width="6" height="4" rx="1" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 14h6m-6 4h4" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Pending -->
            <div
                class="group relative overflow-hidden rounded-[24px] border border-white/80 bg-white/80 p-5 shadow-[0_8px_30px_-15px_rgba(30,41,59,0.15)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                <div
                    class="absolute -right-7 -top-7 h-28 w-28 rounded-full bg-amber-100/70 transition-transform duration-500 group-hover:scale-125">
                </div>

                <div class="relative flex items-start justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-500">Menunggu</p>
                        <h3 class="mt-4 text-3xl font-extrabold text-slate-800">{{ $pendingCount }}</h3>
                        <p class="mt-2 text-xs font-medium text-slate-400">Sedang diproses</p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-100 text-amber-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Approved -->
            <div
                class="group relative overflow-hidden rounded-[24px] border border-white/80 bg-white/80 p-5 shadow-[0_8px_30px_-15px_rgba(30,41,59,0.15)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                <div
                    class="absolute -right-7 -top-7 h-28 w-28 rounded-full bg-emerald-100/70 transition-transform duration-500 group-hover:scale-125">
                </div>

                <div class="relative flex items-start justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-500">Disetujui</p>
                        <h3 class="mt-4 text-3xl font-extrabold text-slate-800">{{ $approvedCount }}</h3>
                        <p class="mt-2 text-xs font-medium text-slate-400">Berhasil disetujui</p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8 12 3 3 5-6" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Rejected -->
            <div
                class="group relative overflow-hidden rounded-[24px] border border-white/80 bg-white/80 p-5 shadow-[0_8px_30px_-15px_rgba(30,41,59,0.15)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                <div
                    class="absolute -right-7 -top-7 h-28 w-28 rounded-full bg-rose-100/70 transition-transform duration-500 group-hover:scale-125">
                </div>

                <div class="relative flex items-start justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-500">Ditolak</p>
                        <h3 class="mt-4 text-3xl font-extrabold text-slate-800">{{ $rejectedCount }}</h3>
                        <p class="mt-2 text-xs font-medium text-slate-400">Tidak disetujui</p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-100 text-rose-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m9 9 6 6m0-6-6 6" />
                        </svg>
                    </div>
                </div>
            </div>

        </section>


        <!-- Request List -->
        <section
            class="rounded-[28px] border border-white/80 bg-white/75 p-5 shadow-[0_8px_30px_-15px_rgba(30,41,59,0.15)] backdrop-blur-xl sm:p-7">

            <div class="mb-7 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-500">
                        Transaction History
                    </p>

                    <h2 class="mt-1 text-xl font-extrabold tracking-tight text-slate-800">
                        Semua Pengajuan
                    </h2>

                    <p class="mt-1 text-sm text-slate-400">
                        Daftar pengajuan peminjaman ruangan milikmu.
                    </p>
                </div>

                <div
                    class="inline-flex items-center gap-2 self-start rounded-xl border border-slate-200/80 bg-white/70 px-3.5 py-2 text-xs font-semibold text-slate-500 shadow-sm">
                    <svg class="h-4 w-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                    </svg>

                    {{ $requests->total() }} Pengajuan
                </div>
            </div>


            <div class="space-y-5">

                @forelse ($requests as $item)
                    @php
                        $statusConfig = [
                            'pending' => [
                                'label' => 'Menunggu Persetujuan',
                                'class' => 'border-amber-200 bg-amber-50 text-amber-700',
                                'dot' => 'bg-amber-500',
                            ],
                            'approved' => [
                                'label' => 'Disetujui',
                                'class' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                                'dot' => 'bg-emerald-500',
                            ],
                            'rejected' => [
                                'label' => 'Ditolak',
                                'class' => 'border-rose-200 bg-rose-50 text-rose-700',
                                'dot' => 'bg-rose-500',
                            ],
                            'canceled' => [
                                'label' => 'Dibatalkan',
                                'class' => 'border-slate-200 bg-slate-50 text-slate-600',
                                'dot' => 'bg-slate-400',
                            ],
                        ];

                        $status = $statusConfig[$item->status] ?? [
                            'label' => ucfirst($item->status),
                            'class' => 'border-slate-200 bg-slate-50 text-slate-600',
                            'dot' => 'bg-slate-400',
                        ];
                    @endphp

                    <article
                        class="group overflow-hidden rounded-2xl border border-slate-100 bg-white transition duration-300 hover:border-indigo-100 hover:shadow-lg hover:shadow-indigo-100/40">

                        <!-- Card Header -->
                        <div
                            class="flex flex-col justify-between gap-4 border-b border-slate-100 p-5 sm:flex-row sm:items-center">

                            <div class="flex min-w-0 items-center gap-4">
                                <div
                                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-100 to-violet-100 text-indigo-600 transition-transform duration-300 group-hover:scale-105">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4" />
                                    </svg>
                                </div>

                                <div class="min-w-0">
                                    <h3 class="truncate text-base font-extrabold text-slate-800">
                                        {{ $item->room->room }}
                                    </h3>

                                    <p class="mt-1 truncate text-xs font-medium text-slate-400">
                                        {{ $item->room->building->building }}
                                    </p>
                                </div>
                            </div>

                            <span
                                class="inline-flex w-fit shrink-0 items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-bold {{ $status['class'] }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $status['dot'] }}"></span>
                                {{ $status['label'] }}
                            </span>

                        </div>


                        <!-- Card Body -->
                        <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 lg:grid-cols-3">

                            <!-- Date -->
                            <div class="flex items-start gap-3">
                                <div
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="1.8">
                                        <rect x="3" y="5" width="18" height="16" rx="2" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 3v4M8 3v4M3 11h18" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                        Tanggal Peminjaman
                                    </p>

                                    <p class="mt-1.5 text-sm font-bold text-slate-700">
                                        {{ $item->date->translatedFormat('d F Y') }}
                                    </p>
                                </div>
                            </div>

                            <!-- Time -->
                            <div class="flex items-start gap-3">
                                <div
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="1.8">
                                        <circle cx="12" cy="12" r="9" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                        Waktu Peminjaman
                                    </p>

                                    <p class="mt-1.5 text-sm font-bold text-slate-700">
                                        {{ substr($item->start_time, 0, 5) }}
                                        -
                                        {{ substr($item->end_time, 0, 5) }}
                                    </p>
                                </div>
                            </div>

                            <!-- Building -->
                            <div class="flex items-start gap-3">
                                <div
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                        Gedung
                                    </p>

                                    <p class="mt-1.5 text-sm font-bold text-slate-700">
                                        {{ $item->room->building->building }}
                                    </p>
                                </div>
                            </div>

                        </div>


                        <!-- Admin Feedback -->
                        @if ($item->admin_feedback)
                            <div
                                class="mx-5 mb-5 rounded-2xl border {{ $item->status === 'rejected' ? 'border-rose-100 bg-rose-50/70' : 'border-slate-100 bg-slate-50/80' }} p-4">

                                <div class="flex items-start gap-3">
                                    <div
                                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $item->status === 'rejected' ? 'bg-rose-100 text-rose-600' : 'bg-indigo-100 text-indigo-600' }}">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M8 10h8M8 14h5m-9 6 3.5-3H18a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v11l0 3Z" />
                                        </svg>
                                    </div>

                                    <div class="min-w-0">
                                        <p
                                            class="text-xs font-bold {{ $item->status === 'rejected' ? 'text-rose-700' : 'text-slate-700' }}">
                                            Feedback Administrator
                                        </p>

                                        <p
                                            class="mt-1.5 text-sm leading-6 {{ $item->status === 'rejected' ? 'text-rose-600' : 'text-slate-500' }}">
                                            {{ $item->admin_feedback }}
                                        </p>
                                    </div>
                                </div>

                            </div>
                        @endif

                        {{-- Cancel Request --}}
                        @if ($item->status === 'pending')
                            <div class="flex justify-end border-t border-slate-100 bg-slate-50/50 px-5 py-4">

                                <form action="{{ route('student.requests.cancel', $item->id) }}" method="POST"
                                    data-swal-confirm data-swal-icon="warning" data-swal-title="Batalkan pengajuan?" data-swal-text="Pengajuan peminjaman ruangan ini akan dibatalkan." data-swal-confirm-text="Ya, batalkan">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                        class="inline-flex items-center gap-2 rounded-xl border border-rose-200 bg-white px-4 py-2.5 text-xs font-bold text-rose-600 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-rose-300 hover:bg-rose-50 hover:shadow-md">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M6 6l12 12M18 6 6 18" />
                                        </svg>

                                        Batalkan Pengajuan
                                    </button>
                                </form>

                            </div>
                        @endif

                    </article>

                @empty

                    <!-- Empty State -->
                    <div
                        class="rounded-[24px] border-2 border-dashed border-slate-200 bg-slate-50/70 px-5 py-16 text-center">

                        <div
                            class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-400">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
                                <rect x="9" y="3" width="6" height="4" rx="1" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 11v6m-3-3h6" />
                            </svg>
                        </div>

                        <h3 class="mt-5 text-lg font-extrabold text-slate-700">
                            Belum Ada Pengajuan
                        </h3>

                        <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-slate-400">
                            Kamu belum pernah mengajukan peminjaman ruangan. Jelajahi katalog dan temukan ruangan yang
                            sesuai dengan kebutuhanmu.
                        </p>

                        <a href="{{ route('student.rooms.index') }}"
                            class="mt-6 inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-200 transition hover:-translate-y-1 hover:shadow-indigo-300">

                            Lihat Katalog Ruangan

                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                        </a>

                    </div>
                @endforelse

            </div>

        </section>


        <!-- Pagination -->
        @if ($requests->hasPages())

            <section
                class="flex flex-col items-center justify-between gap-4 rounded-2xl border border-white/80 bg-white/75 px-5 py-4 shadow-sm backdrop-blur-xl sm:flex-row">

                <p class="text-xs font-medium text-slate-400">
                    Menampilkan
                    <span class="font-bold text-slate-700">{{ $requests->firstItem() }}</span>
                    sampai
                    <span class="font-bold text-slate-700">{{ $requests->lastItem() }}</span>
                    dari
                    <span class="font-bold text-slate-700">{{ $requests->total() }}</span>
                    pengajuan
                </p>

                <div class="flex flex-wrap items-center justify-center gap-1.5">

                    <!-- Previous -->
                    @if ($requests->onFirstPage())
                        <span
                            class="flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-xl border border-slate-100 bg-slate-50 text-slate-300">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                            </svg>
                        </span>
                    @else
                        <a href="{{ $requests->previousPageUrl() }}"
                            class="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                            </svg>
                        </a>
                    @endif

                    <!-- Page Numbers -->
                    @php
                        $startPage = max(1, $requests->currentPage() - 2);
                        $endPage = min($requests->lastPage(), $requests->currentPage() + 2);
                    @endphp

                    @if ($startPage > 1)
                        <a href="{{ $requests->url(1) }}"
                            class="flex h-9 min-w-9 items-center justify-center rounded-xl border border-slate-200 bg-white px-3 text-xs font-bold text-slate-500 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                            1
                        </a>

                        @if ($startPage > 2)
                            <span class="px-1 text-slate-400">...</span>
                        @endif
                    @endif

                    @for ($page = $startPage; $page <= $endPage; $page++)
                        @if ($page == $requests->currentPage())
                            <span
                                class="flex h-9 min-w-9 items-center justify-center rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-3 text-xs font-bold text-white shadow-md shadow-indigo-200">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $requests->url($page) }}"
                                class="flex h-9 min-w-9 items-center justify-center rounded-xl border border-slate-200 bg-white px-3 text-xs font-bold text-slate-500 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                                {{ $page }}
                            </a>
                        @endif
                    @endfor

                    @if ($endPage < $requests->lastPage())
                        @if ($endPage < $requests->lastPage() - 1)
                            <span class="px-1 text-slate-400">...</span>
                        @endif

                        <a href="{{ $requests->url($requests->lastPage()) }}"
                            class="flex h-9 min-w-9 items-center justify-center rounded-xl border border-slate-200 bg-white px-3 text-xs font-bold text-slate-500 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                            {{ $requests->lastPage() }}
                        </a>
                    @endif

                    <!-- Next -->
                    @if ($requests->hasMorePages())
                        <a href="{{ $requests->nextPageUrl() }}"
                            class="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
                            </svg>
                        </a>
                    @else
                        <span
                            class="flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-xl border border-slate-100 bg-slate-50 text-slate-300">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
                            </svg>
                        </span>
                    @endif

                </div>

            </section>

        @endif

    </div>

@endsection

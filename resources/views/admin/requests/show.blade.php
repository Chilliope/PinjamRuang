@extends('layouts.admin')

@section('title', 'Detail Pengajuan')

@section('content')
@php
    $statusStyles = [
        'pending' => 'border-amber-200 bg-amber-50 text-amber-700',
        'approved' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
        'rejected' => 'border-rose-200 bg-rose-50 text-rose-700',
    ];

    $statusLabels = [
        'pending' => 'Menunggu',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
    ];

    $statusStyle = $statusStyles[$roomRequest->status] ?? 'border-slate-200 bg-slate-50 text-slate-600';
    $statusLabel = $statusLabels[$roomRequest->status] ?? ucfirst($roomRequest->status);
@endphp

<div class="space-y-6">

    {{-- Header --}}
    <section class="relative overflow-hidden rounded-[30px] bg-gradient-to-br from-indigo-600 via-indigo-700 to-violet-700 p-6 text-white shadow-xl shadow-indigo-200/50 sm:p-8">
        <div class="absolute -right-16 -top-20 h-64 w-64 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute -bottom-24 left-1/3 h-64 w-64 rounded-full bg-violet-300/20 blur-3xl"></div>

        <div class="relative">
            <div class="mb-5 flex items-center gap-2">
                <span class="rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.18em] text-indigo-100 backdrop-blur">
                    Booking Management
                </span>
                <span class="text-xs text-indigo-200">/ Detail Pengajuan</span>
            </div>

            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                <div>
                    <h2 class="text-2xl font-black tracking-tight sm:text-3xl">
                        Detail Pengajuan
                    </h2>
                    <p class="mt-2 max-w-xl text-sm leading-relaxed text-indigo-100">
                        Periksa informasi peminjaman ruangan dan berikan keputusan berdasarkan detail pengajuan mahasiswa.
                    </p>
                </div>

                <div class="w-fit rounded-2xl border border-white/20 bg-white/10 px-4 py-3 backdrop-blur-md">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-indigo-200">
                        Status Pengajuan
                    </p>
                    <div class="mt-2 flex items-center gap-2">
                        @if($roomRequest->status === 'pending')
                            <svg class="h-5 w-5 text-amber-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 7v5l3 2"/>
                            </svg>
                        @elseif($roomRequest->status === 'approved')
                            <svg class="h-5 w-5 text-emerald-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="m8 12 3 3 5-6"/>
                            </svg>
                        @else
                            <svg class="h-5 w-5 text-rose-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="m15 9-6 6m0-6 6 6"/>
                            </svg>
                        @endif

                        <span class="text-sm font-bold">{{ $statusLabel }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 shadow-sm">
            <div class="flex items-start gap-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-rose-100 text-rose-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 8v4m0 4h.01"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-bold text-rose-800">Periksa kembali data pengajuan</p>
                    <ul class="mt-2 space-y-1 text-sm text-rose-700">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- Main Information --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        {{-- Student Information --}}
        <section class="rounded-[26px] border border-white/80 bg-white/80 p-6 shadow-lg shadow-slate-200/50 backdrop-blur-xl xl:col-span-2">
            <div class="mb-6 flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800">Informasi Mahasiswa</h3>
                    <p class="text-xs text-slate-400">Identitas pemohon ruangan</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div class="rounded-2xl border border-slate-100 bg-slate-50/80 p-4">
                    <p class="text-xs font-medium text-slate-400">Nama Lengkap</p>
                    <p class="mt-2 break-words text-sm font-bold text-slate-800">
                        {{ $roomRequest->user->fullname }}
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-100 bg-slate-50/80 p-4">
                    <p class="text-xs font-medium text-slate-400">Email</p>
                    <p class="mt-2 break-all text-sm font-bold text-slate-800">
                        {{ $roomRequest->user->email }}
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-100 bg-slate-50/80 p-4 sm:col-span-2">
                    <p class="text-xs font-medium text-slate-400">Kelas</p>
                    <p class="mt-2 text-sm font-bold text-slate-800">
                        {{ $roomRequest->user->schoolClass?->name ?? '-' }}
                    </p>
                </div>
            </div>
        </section>

        {{-- Status Card --}}
        <section class="rounded-[26px] border border-white/80 bg-white/80 p-6 shadow-lg shadow-slate-200/50 backdrop-blur-xl">
            <div class="mb-5 flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-violet-50 text-violet-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="5" y="4" width="14" height="17" rx="2"/>
                        <path d="M9 4.5V3h6v1.5M9 10h6m-6 4h6m-6 4h3"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800">Status Pengajuan</h3>
                    <p class="text-xs text-slate-400">Informasi proses</p>
                </div>
            </div>

            <div class="rounded-2xl border p-5 {{ $statusStyle }}">
                <p class="text-xs font-semibold opacity-70">Status saat ini</p>
                <div class="mt-3 flex items-center gap-3">
                    @if($roomRequest->status === 'pending')
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 7v5l3 2"/>
                        </svg>
                    @elseif($roomRequest->status === 'approved')
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="m8 12 3 3 5-6"/>
                        </svg>
                    @else
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="m15 9-6 6m0-6 6 6"/>
                        </svg>
                    @endif

                    <span class="text-xl font-black">{{ $statusLabel }}</span>
                </div>
            </div>

            @if($roomRequest->reviewed_by)
                <div class="mt-4 space-y-3">
                    <div>
                        <p class="text-xs text-slate-400">Diproses oleh</p>
                        <p class="mt-1 text-sm font-bold text-slate-700">
                            {{ $roomRequest->reviewer?->fullname ?? '-' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Feedback Admin</p>
                        <p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-slate-700">
                            {{ $roomRequest->admin_feedback ?? '-' }}
                        </p>
                    </div>
                </div>
            @endif
        </section>

        {{-- Room Information --}}
        <section class="rounded-[26px] border border-white/80 bg-white/80 p-6 shadow-lg shadow-slate-200/50 backdrop-blur-xl xl:col-span-2">
            <div class="mb-6 flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-sky-50 text-sky-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 21h18M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/>
                        <path d="M9 7h2m2 0h2M9 11h2m2 0h2M9 15h2m2 0h2M10 21v-3h4v3"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800">Informasi Ruangan</h3>
                    <p class="text-xs text-slate-400">Lokasi fasilitas yang diajukan</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div class="rounded-2xl border border-slate-100 bg-slate-50/80 p-4">
                    <p class="text-xs font-medium text-slate-400">Nama Ruangan</p>
                    <p class="mt-2 text-lg font-black text-indigo-600">
                        {{ $roomRequest->room->room }}
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-100 bg-slate-50/80 p-4">
                    <p class="text-xs font-medium text-slate-400">Gedung</p>
                    <p class="mt-2 text-sm font-bold text-slate-800">
                        {{ $roomRequest->room->building->building }}
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-100 bg-slate-50/80 p-4 sm:col-span-2">
                    <p class="text-xs font-medium text-slate-400">Jurusan</p>
                    <p class="mt-2 text-sm font-bold text-slate-800">
                        {{ $roomRequest->room->building->major->major }}
                    </p>
                </div>
            </div>
        </section>

        {{-- Schedule Information --}}
        <section class="rounded-[26px] border border-white/80 bg-white/80 p-6 shadow-lg shadow-slate-200/50 backdrop-blur-xl">
            <div class="mb-6 flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-amber-50 text-amber-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <path d="M16 3v4M8 3v4M3 10h18m-13 4h2m3 0h2m-7 4h2"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800">Jadwal</h3>
                    <p class="text-xs text-slate-400">Waktu peminjaman</p>
                </div>
            </div>

            <div class="rounded-2xl border border-indigo-100 bg-indigo-50/70 p-4">
                <p class="text-xs font-medium text-indigo-400">Tanggal Penggunaan</p>
                <p class="mt-2 text-lg font-black text-indigo-700">
                    {{ \Carbon\Carbon::parse($roomRequest->date)->translatedFormat('d F Y') }}
                </p>
            </div>

            <div class="mt-3 rounded-2xl border border-slate-100 bg-slate-50/80 p-4">
                <p class="text-xs font-medium text-slate-400">Waktu Penggunaan</p>
                <p class="mt-2 text-base font-black text-slate-800">
                    {{ substr($roomRequest->start_time, 0, 5) }}
                    <span class="mx-1 text-slate-300">—</span>
                    {{ substr($roomRequest->end_time, 0, 5) }}
                </p>
            </div>
        </section>

        {{-- Reason --}}
        <section class="rounded-[26px] border border-white/80 bg-white/80 p-6 shadow-lg shadow-slate-200/50 backdrop-blur-xl xl:col-span-3">
            <div class="mb-4 flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-violet-50 text-violet-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <path d="M14 2v6h6M8 13h8m-8 4h8"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800">Alasan Peminjaman</h3>
                    <p class="text-xs text-slate-400">Tujuan penggunaan ruangan</p>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-100 bg-slate-50/80 p-5">
                <p class="whitespace-pre-line text-sm leading-7 text-slate-700">{{ $roomRequest->reason }}</p>
            </div>
        </section>
    </div>

    {{-- Decision Section --}}
    @if($roomRequest->status === 'pending')
        <section class="overflow-hidden rounded-[26px] border border-white/80 bg-white/80 shadow-lg shadow-slate-200/50 backdrop-blur-xl">
            <div class="border-b border-slate-100 p-6 sm:p-7">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3v18m-7-7 7 7 7-7"/>
                            <path d="M5 5h14"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-800">Keputusan Pengajuan</h3>
                        <p class="text-xs text-slate-400">Tentukan hasil pemeriksaan pengajuan ini</p>
                    </div>
                </div>

                <div class="mt-5 flex items-start gap-3 rounded-2xl border border-amber-100 bg-amber-50/70 p-4">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m10.3 3.9-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.7-3.1l-8-14a2 2 0 0 0-3.4 0Z"/>
                        <path d="M12 9v4m0 4h.01"/>
                    </svg>
                    <p class="text-sm leading-relaxed text-amber-800">
                        <span class="font-bold">Perhatian:</span>
                        Periksa kembali informasi mahasiswa, ruangan, dan jadwal sebelum memberikan keputusan.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 p-6 sm:p-7 lg:grid-cols-2">

                {{-- Approve Form --}}
                <div class="rounded-2xl border border-emerald-100 bg-emerald-50/40 p-5">
                    <div class="mb-5 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m5 12 4 4L19 6"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-emerald-900">Setujui Pengajuan</h4>
                            <p class="text-xs text-emerald-700/70">Berikan izin penggunaan ruangan</p>
                        </div>
                    </div>

                    <form
                        action="{{ route('admin.requests.update-status', $roomRequest) }}"
                        method="POST"
                        data-swal-confirm data-swal-icon="question" data-swal-title="Setujui pengajuan?" data-swal-text="Pengajuan ini akan disetujui dan ruangan dijadwalkan." data-swal-confirm-text="Ya, setujui"
                    >
                        @csrf
                        @method('PATCH')

                        <input type="hidden" name="status" value="approved">

                        <label for="approval_feedback" class="text-xs font-bold text-slate-700">
                            Feedback <span class="font-normal text-slate-400">(opsional)</span>
                        </label>

                        <textarea
                            id="approval_feedback"
                            name="admin_feedback"
                            maxlength="500"
                            rows="4"
                            placeholder="Contoh: Silakan gunakan ruangan sesuai jadwal yang diajukan."
                            class="mt-2 w-full resize-y rounded-2xl border border-emerald-200 bg-white/90 p-4 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-emerald-400 focus:ring-4 focus:ring-emerald-100"
                        >{{ old('status') === 'approved' ? old('admin_feedback') : '' }}</textarea>

                        <button
                            type="submit"
                            class="mt-4 flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-500 to-green-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-200/60 transition hover:-translate-y-0.5 hover:shadow-xl hover:shadow-emerald-200"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m5 12 4 4L19 6"/>
                            </svg>
                            Setujui Pengajuan
                        </button>
                    </form>
                </div>

                {{-- Reject Form --}}
                <div class="rounded-2xl border border-rose-100 bg-rose-50/40 p-5">
                    <div class="mb-5 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-100 text-rose-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m18 6-12 12M6 6l12 12"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-rose-900">Tolak Pengajuan</h4>
                            <p class="text-xs text-rose-700/70">Sertakan alasan penolakan</p>
                        </div>
                    </div>

                    <form
                        action="{{ route('admin.requests.update-status', $roomRequest) }}"
                        method="POST"
                        data-swal-confirm data-swal-icon="warning" data-swal-title="Tolak pengajuan?" data-swal-text="Pengajuan ini akan ditolak. Pastikan alasan penolakan sudah diisi." data-swal-confirm-text="Ya, tolak"
                    >
                        @csrf
                        @method('PATCH')

                        <input type="hidden" name="status" value="rejected">

                        <label for="rejection_feedback" class="text-xs font-bold text-slate-700">
                            Alasan Penolakan <span class="text-rose-500">*</span>
                        </label>

                        <textarea
                            id="rejection_feedback"
                            name="admin_feedback"
                            maxlength="500"
                            rows="4"
                            required
                            placeholder="Tuliskan alasan pengajuan ditolak..."
                            class="mt-2 w-full resize-y rounded-2xl border border-rose-200 bg-white/90 p-4 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-rose-400 focus:ring-4 focus:ring-rose-100"
                        >{{ old('status') === 'rejected' ? old('admin_feedback') : '' }}</textarea>

                        <button
                            type="submit"
                            class="mt-4 flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-rose-500 to-red-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-rose-200/60 transition hover:-translate-y-0.5 hover:shadow-xl hover:shadow-rose-200"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m18 6-12 12M6 6l12 12"/>
                            </svg>
                            Tolak Pengajuan
                        </button>
                    </form>
                </div>
            </div>
        </section>
    @else
        <section class="rounded-[26px] border border-slate-200 bg-white/80 p-6 shadow-lg shadow-slate-200/40 backdrop-blur-xl">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-slate-100 text-slate-500">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="10" width="16" height="11" rx="2"/>
                        <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800">Pengajuan Sudah Diproses</h3>
                    <p class="mt-1 text-sm leading-relaxed text-slate-500">
                        Status pengajuan ini sudah final dan tidak dapat diubah kembali.
                    </p>
                </div>
                <div class="sm:ml-auto">
                    <span class="inline-flex rounded-full border px-4 py-2 text-xs font-bold {{ $statusStyle }}">
                        {{ $statusLabel }}
                    </span>
                </div>
            </div>
        </section>
    @endif

    {{-- Back Button --}}
    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
        <a
            href="{{ route('admin.requests.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white/80 px-5 py-3 text-sm font-bold text-slate-600 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600"
        >
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m15 18-6-6 6-6"/>
                <path d="M9 12h12"/>
            </svg>
            Kembali ke Daftar Pengajuan
        </a>

        <p class="text-center text-xs text-slate-400 sm:text-right">
            PinjamRuang · Booking Management
        </p>
    </div>

</div>
@endsection

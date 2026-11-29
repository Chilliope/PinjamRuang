@extends('layouts.admin')

@section('title', 'Edit Ruangan')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">

    {{-- Hero Header --}}
    <section class="relative overflow-hidden rounded-[30px] bg-gradient-to-br from-indigo-600 via-indigo-700 to-violet-700 p-6 text-white shadow-xl shadow-indigo-200/50 sm:p-8">
        <div class="absolute -right-16 -top-20 h-64 w-64 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute -bottom-24 left-1/3 h-64 w-64 rounded-full bg-violet-300/20 blur-3xl"></div>

        <div class="relative">
            <div class="mb-5 flex items-center gap-2">
                <span class="rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.18em] text-indigo-100 backdrop-blur">
                    Facility Management
                </span>
                <span class="text-xs text-indigo-200">/ Edit Ruangan</span>
            </div>

            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                <div>
                    <h2 class="text-2xl font-black tracking-tight sm:text-3xl">
                        Edit Ruangan
                    </h2>
                    <p class="mt-2 max-w-xl text-sm leading-relaxed text-indigo-100">
                        Perbarui informasi ruangan yang berada dalam pengelolaan Anda.
                    </p>
                </div>

                <div class="flex h-14 w-14 items-center justify-center rounded-2xl border border-white/20 bg-white/10 backdrop-blur-md">
                    <svg class="h-7 w-7 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 20h9"/>
                        <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                        <path d="M3 21h18"/>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 shadow-sm">
            <div class="flex items-start gap-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-rose-100 text-rose-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 8v4m0 4h.01"/>
                    </svg>
                </div>

                <div>
                    <p class="text-sm font-bold text-rose-800">
                        Terdapat kesalahan pada input
                    </p>
                    <ul class="mt-2 space-y-1 text-sm text-rose-700">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- Form Card --}}
    <section class="overflow-hidden rounded-[28px] border border-white/80 bg-white/80 shadow-lg shadow-slate-200/50 backdrop-blur-xl">

        {{-- Form Header --}}
        <div class="border-b border-slate-100 p-6 sm:p-7">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 20h9"/>
                        <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                    </svg>
                </div>

                <div>
                    <h3 class="font-bold text-slate-800">
                        Informasi Ruangan
                    </h3>
                    <p class="text-xs text-slate-400">
                        Perbarui data ruangan di bawah ini
                    </p>
                </div>
            </div>
        </div>

        {{-- Form Body --}}
        <form action="{{ route('admin.rooms.update', $room) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-6 p-6 sm:p-7">

                {{-- Room Name --}}
                <div>
                    <label for="room" class="mb-2 block text-sm font-bold text-slate-700">
                        Nama Ruangan
                        <span class="text-rose-500">*</span>
                    </label>

                    <div class="group relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 transition group-focus-within:text-indigo-500">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 21h18M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/>
                                <path d="M9 7h2m2 0h2M9 11h2m2 0h2M9 15h2m2 0h2"/>
                            </svg>
                        </div>

                        <input
                            type="text"
                            id="room"
                            name="room"
                            value="{{ old('room', $room->room) }}"
                            placeholder="Contoh: Laboratorium Komputer 1"
                            required
                            maxlength="255"
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 py-3.5 pl-12 pr-4 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-100"
                        >
                    </div>

                    <p class="mt-2 text-xs text-slate-400">
                        Masukkan nama ruangan yang mudah dikenali.
                    </p>
                </div>

                {{-- Building --}}
                <div>
                    <label for="building_id" class="mb-2 block text-sm font-bold text-slate-700">
                        Gedung
                        <span class="text-rose-500">*</span>
                    </label>

                    <div class="group relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 transition group-focus-within:text-indigo-500">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 21h18M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/>
                                <path d="M9 7h2m2 0h2M9 11h2m2 0h2M9 15h2m2 0h2"/>
                            </svg>
                        </div>

                        <select
                            id="building_id"
                            name="building_id"
                            required
                            class="w-full appearance-none rounded-2xl border border-slate-200 bg-slate-50/70 py-3.5 pl-12 pr-12 text-sm text-slate-700 outline-none transition focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-100"
                        >
                            @foreach($buildings as $building)
                                <option
                                    value="{{ $building->id }}"
                                    {{ old('building_id', $room->building_id) == $building->id ? 'selected' : '' }}
                                >
                                    {{ $building->building }} - {{ $building->major->major }}
                                </option>
                            @endforeach
                        </select>

                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </div>
                    </div>

                    <p class="mt-2 text-xs text-slate-400">
                        Pilih gedung yang menjadi tanggung jawab Anda.
                    </p>
                </div>

                {{-- Current Room Information --}}
                <div class="rounded-2xl border border-indigo-100 bg-indigo-50/60 p-4">
                    <div class="flex items-start gap-3">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 11v5m0-8h.01"/>
                        </svg>

                        <div>
                            <p class="text-sm font-bold text-indigo-800">
                                Informasi Perubahan
                            </p>
                            <p class="mt-1 text-xs leading-relaxed text-indigo-700">
                                Pastikan perubahan data sudah benar sebelum menyimpan. Perubahan gedung dapat dibatasi jika ruangan sudah memiliki riwayat pengajuan peminjaman.
                            </p>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Form Actions --}}
            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 bg-slate-50/50 p-6 sm:flex-row sm:justify-end sm:p-7">
                <a
                    href="{{ route('admin.rooms.index') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-600 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6"/>
                        <path d="M9 12h12"/>
                    </svg>
                    Kembali
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-200/60 transition hover:-translate-y-0.5 hover:shadow-xl hover:shadow-indigo-200"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m5 12 4 4L19 6"/>
                    </svg>
                    Perbarui Ruangan
                </button>
            </div>
        </form>
    </section>

</div>
@endsection

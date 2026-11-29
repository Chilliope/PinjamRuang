@extends('layouts.super_admin')

@section('title', 'Edit Kelas')

@section('content')
<div class="mx-auto max-w-4xl">

    {{-- Breadcrumb --}}
    <div class="mb-6 flex items-center gap-2 text-sm font-medium text-slate-400">
        <a href="{{ route('super-admin.dashboard') }}" class="transition hover:text-indigo-600">
            Dashboard
        </a>
        <span>/</span>
        <a href="{{ route('super-admin.classes.index') }}" class="transition hover:text-indigo-600">
            Data Kelas
        </a>
        <span>/</span>
        <span class="text-indigo-600">Edit Kelas</span>
    </div>

    {{-- Hero --}}
    <section class="relative isolate mb-8 overflow-hidden rounded-[30px] bg-gradient-to-br from-indigo-600 via-indigo-600 to-violet-700 p-7 shadow-xl shadow-indigo-500/15 sm:p-9">
        <div class="absolute -right-16 -top-24 h-72 w-72 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute -bottom-24 left-1/3 h-64 w-64 rounded-full bg-violet-300/20 blur-3xl"></div>

        <div class="relative">
            <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.18em] text-indigo-100 backdrop-blur-md">
                <span class="h-1.5 w-1.5 rounded-full bg-amber-300"></span>
                Academic Management
            </div>

            <h1 class="text-2xl font-black tracking-tight text-white sm:text-3xl">
                Edit Kelas
            </h1>

            <p class="mt-2 max-w-lg text-sm leading-6 text-indigo-100/80">
                Perbarui identitas kelas, semester, dan program studi yang menaunginya.
            </p>
        </div>
    </section>

    {{-- Current Data --}}
    <div class="mb-6 rounded-[24px] border border-indigo-100 bg-indigo-50/70 p-5">
        <div class="flex items-center gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-white text-indigo-600 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M3 21h18M5 21V7l8-4 6 4v14M9 21v-6h6v6M9 9h.01M15 9h.01"/>
                </svg>
            </div>

            <div class="min-w-0 flex-1">
                <p class="text-[10px] font-bold uppercase tracking-widest text-indigo-400">
                    Kelas yang Sedang Diedit
                </p>

                <h2 class="mt-1 truncate text-base font-extrabold text-slate-800">
                    {{ $schoolClass->name }}
                </h2>

                <div class="mt-2 flex flex-wrap items-center gap-2">
                    <span class="rounded-lg border border-indigo-100 bg-white px-2 py-1 text-[10px] font-bold text-indigo-600">
                        Semester {{ $schoolClass->semester }}
                    </span>

                    <span class="rounded-lg border border-indigo-100 bg-white px-2 py-1 text-[10px] font-bold text-indigo-600">
                        {{ $schoolClass->studyProgram->code ?? 'N/A' }}
                    </span>

                    <span class="text-xs text-slate-400">
                        ID: #{{ $schoolClass->id }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="overflow-hidden rounded-[28px] border border-white/80 bg-white/80 shadow-xl shadow-slate-200/50 backdrop-blur-xl">

        <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="m16 4 4 4M4 20l4-.8L19 8a2.12 2.12 0 0 0-3-3L5 16l-1 4Z"/>
                    </svg>
                </div>

                <div>
                    <h2 class="font-extrabold text-slate-800">
                        Perbarui Informasi
                    </h2>
                    <p class="mt-0.5 text-xs text-slate-400">
                        Ubah informasi kelas melalui formulir berikut.
                    </p>
                </div>
            </div>
        </div>

        <form
            action="{{ route('super-admin.classes.update', $schoolClass->id) }}"
            method="POST"
            class="p-6 sm:p-8"
        >
            @csrf
            @method('PUT')

            <div class="space-y-6">

                {{-- Nama Kelas --}}
                <div class="space-y-2">
                    <label for="name" class="text-sm font-bold text-slate-700">
                        Nama Kelas
                        <span class="text-rose-500">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name', $schoolClass->name) }}"
                        placeholder="Contoh: X RPL 1"
                        maxlength="100"
                        required
                        autofocus
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 px-4 py-3.5 text-sm font-medium text-slate-700 outline-none transition placeholder:font-normal placeholder:text-slate-400 hover:border-indigo-200 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 @error('name') border-rose-300 focus:border-rose-500 focus:ring-rose-500/10 @enderror"
                    >

                    @error('name')
                        <p class="flex items-center gap-1.5 text-xs font-semibold text-rose-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="M12 8v4m0 4h.01"/>
                            </svg>
                            {{ $message }}
                        </p>
                    @else
                        <p class="text-xs text-slate-400">
                            Nama kelas, misalnya X RPL 1.
                        </p>
                    @enderror
                </div>

                {{-- Semester --}}
                <div class="space-y-2">
                    <label for="semester" class="text-sm font-bold text-slate-700">
                        Semester
                        <span class="text-rose-500">*</span>
                    </label>

                    <input
                        type="number"
                        name="semester"
                        id="semester"
                        value="{{ old('semester', $schoolClass->semester) }}"
                        min="1"
                        max="255"
                        placeholder="Masukkan semester"
                        required
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 px-4 py-3.5 text-sm font-medium text-slate-700 outline-none transition placeholder:font-normal placeholder:text-slate-400 hover:border-indigo-200 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 @error('semester') border-rose-300 focus:border-rose-500 focus:ring-rose-500/10 @enderror"
                    >

                    @error('semester')
                        <p class="flex items-center gap-1.5 text-xs font-semibold text-rose-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="M12 8v4m0 4h.01"/>
                            </svg>
                            {{ $message }}
                        </p>
                    @else
                        <p class="text-xs text-slate-400">
                            Semester minimal 1 dan maksimal 255.
                        </p>
                    @enderror
                </div>

                {{-- Program Studi --}}
                <div class="space-y-2">
                    <label for="study_program_id" class="text-sm font-bold text-slate-700">
                        Program Studi
                        <span class="text-rose-500">*</span>
                    </label>

                    <div class="relative">
                        <select
                            name="study_program_id"
                            id="study_program_id"
                            required
                            class="w-full appearance-none rounded-2xl border border-slate-200 bg-slate-50/70 px-4 py-3.5 pr-11 text-sm font-medium text-slate-700 outline-none transition hover:border-indigo-200 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 @error('study_program_id') border-rose-300 focus:border-rose-500 focus:ring-rose-500/10 @enderror"
                        >
                            <option value="">-- Pilih Program Studi --</option>

                            @foreach ($studyPrograms as $studyProgram)
                                <option
                                    value="{{ $studyProgram->id }}"
                                    {{ old('study_program_id', $schoolClass->study_program_id) == $studyProgram->id ? 'selected' : '' }}
                                >
                                    {{ $studyProgram->study_program }}
                                    ({{ $studyProgram->code }})
                                </option>
                            @endforeach
                        </select>

                        <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </div>
                    </div>

                    @error('study_program_id')
                        <p class="flex items-center gap-1.5 text-xs font-semibold text-rose-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="M12 8v4m0 4h.01"/>
                            </svg>
                            {{ $message }}
                        </p>
                    @else
                        <p class="text-xs text-slate-400">
                            Pilih program studi yang menaungi kelas ini.
                        </p>
                    @enderror
                </div>

            </div>

            {{-- Actions --}}
            <div class="mt-9 flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-between">

                <a
                    href="{{ route('super-admin.classes.index') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-2xl border border-slate-200 bg-white px-5 py-3.5 text-sm font-bold text-slate-500 transition duration-300 hover:-translate-y-0.5 hover:border-slate-300 hover:bg-slate-50 hover:text-slate-700"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="m15 18-6-6 6-6"/>
                    </svg>
                    Kembali
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-indigo-600 to-violet-600 px-6 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-indigo-500/20 transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-indigo-500/25 active:translate-y-0"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Perubahan
                </button>

            </div>
        </form>
    </div>

    <p class="mt-5 text-center text-xs text-slate-400">
        Perubahan akan diterapkan setelah data berhasil disimpan.
    </p>

</div>
@endsection

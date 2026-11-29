@extends('layouts.super_admin')

@section('title', 'Edit Pengguna')

@section('content')
<div class="mx-auto max-w-4xl">

    {{-- Breadcrumb --}}
    <div class="mb-6 flex items-center gap-2 text-sm font-medium text-slate-400">
        <a href="{{ route('super-admin.dashboard') }}" class="transition hover:text-indigo-600">
            Dashboard
        </a>
        <span>/</span>
        <a href="{{ route('super-admin.users.index') }}" class="transition hover:text-indigo-600">
            Data Pengguna
        </a>
        <span>/</span>
        <span class="text-indigo-600">Edit Pengguna</span>
    </div>

    {{-- Hero --}}
    <section class="relative isolate mb-8 overflow-hidden rounded-[30px] bg-gradient-to-br from-indigo-600 via-indigo-600 to-violet-700 p-7 shadow-xl shadow-indigo-500/15 sm:p-9">
        <div class="absolute -right-16 -top-24 h-72 w-72 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute -bottom-24 left-1/3 h-64 w-64 rounded-full bg-violet-300/20 blur-3xl"></div>

        <div class="relative">
            <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.18em] text-indigo-100 backdrop-blur-md">
                <span class="h-1.5 w-1.5 rounded-full bg-amber-300"></span>
                User Management
            </div>

            <h1 class="text-2xl font-black tracking-tight text-white sm:text-3xl">
                Edit Pengguna
            </h1>

            <p class="mt-2 max-w-lg text-sm leading-6 text-indigo-100/80">
                Perbarui informasi akun dan sesuaikan hak akses pengguna dalam sistem PinjamRuang.
            </p>
        </div>
    </section>

    {{-- Error Summary --}}
    @if($errors->any())
        <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-5">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-100 text-rose-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 8v4m0 4h.01"/>
                    </svg>
                </div>

                <div>
                    <h3 class="text-sm font-extrabold text-rose-700">
                        Terdapat kesalahan pada formulir
                    </h3>
                    <p class="mt-0.5 text-xs text-rose-500">
                        Periksa kembali informasi yang kamu masukkan.
                    </p>
                </div>
            </div>

            <ul class="mt-3 space-y-1 pl-1 text-xs font-medium text-rose-600">
                @foreach($errors->all() as $error)
                    <li class="flex gap-2">
                        <span>•</span>
                        {{ $error }}
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Current User --}}
    <div class="mb-6 rounded-[24px] border border-indigo-100 bg-indigo-50/70 p-5">
        <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-500 to-violet-600 text-xl font-black text-white shadow-lg shadow-indigo-500/20">
                @if($user->profile_picture)
                    <img
                        src="{{ asset('storage/' . $user->profile_picture) }}"
                        alt="{{ $user->fullname }}"
                        class="h-full w-full object-cover"
                    >
                @else
                    {{ strtoupper(substr($user->fullname, 0, 1)) }}
                @endif
            </div>

            <div class="min-w-0 flex-1">
                <p class="text-[10px] font-bold uppercase tracking-widest text-indigo-400">
                    Pengguna yang Sedang Diedit
                </p>

                <h2 class="mt-1 truncate text-base font-extrabold text-slate-800">
                    {{ $user->fullname }}
                </h2>

                <p class="mt-0.5 truncate text-xs text-slate-500">
                    {{ $user->email }}
                </p>

                <div class="mt-2 flex flex-wrap items-center gap-2">
                    <span class="rounded-lg border border-indigo-100 bg-white px-2 py-1 text-[10px] font-bold uppercase text-indigo-600">
                        {{ $user->role }}
                    </span>

                    <span class="text-xs text-slate-400">
                        ID: #{{ $user->id }}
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
                        Perbarui Informasi Pengguna
                    </h2>
                    <p class="mt-0.5 text-xs text-slate-400">
                        Ubah identitas akun dan pengaturan hak akses.
                    </p>
                </div>
            </div>
        </div>

        <form
            action="{{ route('super-admin.users.update', $user) }}"
            method="POST"
            class="p-6 sm:p-8"
        >
            @csrf
            @method('PUT')

            <div class="space-y-8">

                {{-- Account Information --}}
                <section>
                    <div class="mb-5">
                        <h3 class="text-sm font-extrabold text-slate-800">
                            Informasi Akun
                        </h3>
                        <p class="mt-1 text-xs text-slate-400">
                            Perbarui identitas dasar pengguna.
                        </p>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">

                        {{-- Nama Lengkap --}}
                        <div class="space-y-2 sm:col-span-2">
                            <label for="fullname" class="text-sm font-bold text-slate-700">
                                Nama Lengkap
                                <span class="text-rose-500">*</span>
                            </label>

                            <input
                                type="text"
                                name="fullname"
                                id="fullname"
                                value="{{ old('fullname', $user->fullname) }}"
                                placeholder="Masukkan nama lengkap"
                                required
                                autofocus
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 px-4 py-3.5 text-sm font-medium text-slate-700 outline-none transition placeholder:font-normal placeholder:text-slate-400 hover:border-indigo-200 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 @error('fullname') border-rose-300 focus:border-rose-500 focus:ring-rose-500/10 @enderror"
                            >

                            @error('fullname')
                                <p class="text-xs font-semibold text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="space-y-2 sm:col-span-2">
                            <label for="email" class="text-sm font-bold text-slate-700">
                                Email
                                <span class="text-rose-500">*</span>
                            </label>

                            <input
                                type="email"
                                name="email"
                                id="email"
                                value="{{ old('email', $user->email) }}"
                                placeholder="contoh@email.com"
                                required
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 px-4 py-3.5 text-sm font-medium text-slate-700 outline-none transition placeholder:font-normal placeholder:text-slate-400 hover:border-indigo-200 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 @error('email') border-rose-300 focus:border-rose-500 focus:ring-rose-500/10 @enderror"
                            >

                            @error('email')
                                <p class="text-xs font-semibold text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div class="space-y-2 sm:col-span-2">
                            <label for="password" class="text-sm font-bold text-slate-700">
                                Password Baru
                            </label>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                minlength="8"
                                placeholder="Kosongkan jika tidak ingin mengganti password"
                                autocomplete="new-password"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 px-4 py-3.5 text-sm font-medium text-slate-700 outline-none transition placeholder:font-normal placeholder:text-slate-400 hover:border-indigo-200 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 @error('password') border-rose-300 focus:border-rose-500 focus:ring-rose-500/10 @enderror"
                            >

                            @error('password')
                                <p class="text-xs font-semibold text-rose-500">{{ $message }}</p>
                            @else
                                <p class="text-xs text-slate-400">
                                    Opsional. Minimal 8 karakter jika ingin mengganti password.
                                </p>
                            @enderror
                        </div>

                    </div>
                </section>

                <div class="border-t border-slate-100"></div>

                {{-- Role Configuration --}}
                <section>
                    <div class="mb-5">
                        <h3 class="text-sm font-extrabold text-slate-800">
                            Hak Akses Pengguna
                        </h3>
                        <p class="mt-1 text-xs text-slate-400">
                            Sesuaikan peran pengguna dalam sistem.
                        </p>
                    </div>

                    <div class="space-y-2">
                        <label for="role" class="text-sm font-bold text-slate-700">
                            Role Pengguna
                            <span class="text-rose-500">*</span>
                        </label>

                        <div class="relative">
                            <select
                                name="role"
                                id="role"
                                required
                                class="w-full appearance-none rounded-2xl border border-slate-200 bg-slate-50/70 px-4 py-3.5 pr-11 text-sm font-medium text-slate-700 outline-none transition hover:border-indigo-200 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 @error('role') border-rose-300 focus:border-rose-500 focus:ring-rose-500/10 @enderror"
                            >
                                <option value="student" {{ old('role', $user->role) === 'student' ? 'selected' : '' }}>
                                    Student
                                </option>

                                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
                                    Admin
                                </option>
                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-slate-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </div>
                        </div>

                        @error('role')
                            <p class="text-xs font-semibold text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                {{-- Student Class Section --}}
                <section id="class-section" class="hidden rounded-[24px] border border-sky-100 bg-sky-50/50 p-5 sm:p-6">
                    <div class="mb-5 flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-sky-100 text-sky-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3 21h18M5 21V7l8-4 6 4v14M9 21v-6h6v6"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-sm font-extrabold text-slate-800">
                                Penempatan Kelas Student
                            </h3>
                            <p class="mt-0.5 text-xs text-slate-400">
                                Tentukan kelas untuk pengguna Student.
                            </p>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="class_id" class="text-sm font-bold text-slate-700">
                            Kelas
                        </label>

                        <div class="relative">
                            <select
                                name="class_id"
                                id="class_id"
                                class="w-full appearance-none rounded-2xl border border-slate-200 bg-white px-4 py-3.5 pr-11 text-sm font-medium text-slate-700 outline-none transition hover:border-sky-200 focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 @error('class_id') border-rose-300 focus:border-rose-500 focus:ring-rose-500/10 @enderror"
                            >
                                <option value="">-- Pilih Kelas --</option>

                                @foreach($classes as $class)
                                    <option
                                        value="{{ $class->id }}"
                                        {{ old('class_id', $user->class_id) == $class->id ? 'selected' : '' }}
                                    >
                                        {{ $class->name }} - {{ $class->studyProgram->study_program }}
                                    </option>
                                @endforeach
                            </select>

                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-slate-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </div>
                        </div>

                        @error('class_id')
                            <p class="text-xs font-semibold text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                {{-- Admin Building Section --}}
                <section id="building-section" class="hidden rounded-[24px] border border-violet-100 bg-violet-50/50 p-5 sm:p-6">
                    <div class="mb-5 flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-violet-100 text-violet-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3 21h18M5 21V7l8-4 6 4v14M9 21v-6h6v6"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-sm font-extrabold text-slate-800">
                                Pengelolaan Gedung Admin
                            </h3>
                            <p class="mt-0.5 text-xs text-slate-400">
                                Pilih gedung yang menjadi tanggung jawab Admin.
                            </p>
                        </div>
                    </div>

                    @error('building_ids')
                        <p class="mb-3 text-xs font-semibold text-rose-500">{{ $message }}</p>
                    @enderror

                    @error('building_ids.*')
                        <p class="mb-3 text-xs font-semibold text-rose-500">{{ $message }}</p>
                    @enderror

                    @forelse($buildings as $building)
                        <label class="group mb-3 flex cursor-pointer items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 transition duration-200 last:mb-0 hover:border-violet-300 hover:bg-violet-50/50">
                            <input
                                type="checkbox"
                                name="building_ids[]"
                                value="{{ $building->id }}"
                                {{ in_array($building->id, old('building_ids', $selectedBuildings)) ? 'checked' : '' }}
                                class="h-5 w-5 shrink-0 rounded-md border-slate-300 text-violet-600 focus:ring-violet-500/20"
                            >

                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-bold text-slate-700 transition group-hover:text-violet-700">
                                    {{ $building->building }}
                                </p>

                                <p class="mt-0.5 text-xs text-slate-400">
                                    {{ $building->major->major ?? 'Tanpa Jurusan' }}
                                </p>
                            </div>

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 text-slate-300 transition group-hover:text-violet-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m9 18 6-6-6-6"/>
                            </svg>
                        </label>
                    @empty
                        <div class="rounded-2xl border border-dashed border-violet-200 bg-white/70 p-6 text-center">
                            <p class="text-sm font-bold text-slate-600">
                                Belum Ada Gedung
                            </p>
                            <p class="mt-1 text-xs text-slate-400">
                                Tambahkan data gedung terlebih dahulu.
                            </p>
                        </div>
                    @endforelse
                </section>

            </div>

            {{-- Actions --}}
            <div class="mt-9 flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-between">

                <a
                    href="{{ route('super-admin.users.index') }}"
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
        Perubahan informasi dan hak akses akan diterapkan setelah disimpan.
    </p>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const role = document.getElementById('role');
        const classSection = document.getElementById('class-section');
        const buildingSection = document.getElementById('building-section');

        function toggleRoleFields() {
            const selectedRole = role.value;

            classSection.classList.toggle('hidden', selectedRole !== 'student');
            buildingSection.classList.toggle('hidden', selectedRole !== 'admin');
        }

        role.addEventListener('change', toggleRoleFields);

        // Tampilkan bagian yang sesuai dengan role pengguna saat ini.
        toggleRoleFields();
    });
</script>
@endpush

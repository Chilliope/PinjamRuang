@extends('layouts.auth')

@section('title', 'Login')

@section('content')

    <div class="mb-8 text-center">
        <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-600 to-violet-600 text-white shadow-xl shadow-indigo-500/25">
            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 7.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 20a7 7 0 0 1 14 0M19 8h3m-1.5-1.5v3"/>
            </svg>
        </div>

        <span class="inline-flex items-center gap-2 rounded-full border border-indigo-100 bg-indigo-50 px-3 py-1 text-[10px] font-extrabold uppercase tracking-[0.15em] text-indigo-600">
            Welcome Back
        </span>

        <h1 class="mt-4 text-3xl font-black tracking-tight text-slate-800">
            Selamat Datang!
        </h1>

        <p class="mt-2 text-sm leading-relaxed text-slate-400">
            Masuk ke akunmu untuk melanjutkan pengelolaan ruang.
        </p>
    </div>

    {{-- Login Card --}}
    <div class="rounded-[28px] border border-white/90 bg-white/80 p-6 shadow-[0_20px_60px_-25px_rgba(79,70,229,0.2)] backdrop-blur-2xl sm:p-8">

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="mb-6 flex gap-3 rounded-2xl border border-rose-100 bg-rose-50/80 p-4">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-rose-100 text-rose-500">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9 2.8 17.5A2 2 0 0 0 4.5 20h15a2 2 0 0 0 1.7-2.5L13.7 3.9a2 2 0 0 0-3.4 0Z"/>
                    </svg>
                </div>

                <div>
                    <p class="text-xs font-bold text-rose-700">
                        Login gagal
                    </p>

                    @foreach ($errors->all() as $error)
                        <p class="mt-1 text-xs leading-relaxed text-rose-500">
                            {{ $error }}
                        </p>
                    @endforeach
                </div>
            </div>
        @endif

        <form action="{{ route('login.authenticate') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Email --}}
            <div>
                <label for="email" class="mb-2 block text-xs font-bold text-slate-600">
                    Alamat Email
                </label>

                <div class="group relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 transition group-focus-within:text-indigo-500">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="5" width="18" height="14" rx="3"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4 7 8 6 8-6"/>
                        </svg>
                    </div>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        autocomplete="email"
                        required
                        autofocus
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 py-3.5 pl-12 pr-4 text-sm font-medium text-slate-700 outline-none transition placeholder:text-slate-300 focus:border-indigo-300 focus:bg-white focus:ring-4 focus:ring-indigo-500/10"
                    >
                </div>
            </div>

            {{-- Password --}}
            <div>
                <div class="mb-2 flex items-center justify-between">
                    <label for="password" class="block text-xs font-bold text-slate-600">
                        Password
                    </label>
                </div>

                <div class="group relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 transition group-focus-within:text-indigo-500">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <rect x="4" y="10" width="16" height="11" rx="3"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 0 1 8 0v3m-4 5v2"/>
                        </svg>
                    </div>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50/70 py-3.5 pl-12 pr-12 text-sm font-medium text-slate-700 outline-none transition placeholder:text-slate-300 focus:border-indigo-300 focus:bg-white focus:ring-4 focus:ring-indigo-500/10"
                    >

                    <button
                        type="button"
                        id="toggle-password"
                        class="absolute inset-y-0 right-0 flex items-center px-4 text-slate-400 transition hover:text-indigo-600"
                        aria-label="Tampilkan password"
                    >
                        <svg id="eye-open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/>
                            <circle cx="12" cy="12" r="2.5"/>
                        </svg>

                        <svg id="eye-closed" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6 0 9.5 7 9.5 7a15 15 0 0 1-3.1 3.8M6.2 6.2C3.8 7.8 2.5 12 2.5 12s3.5 7 9.5 7c1.2 0 2.3-.3 3.3-.8"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Remember Me --}}
            {{-- <div class="flex items-center justify-between">
                <label class="flex cursor-pointer items-center gap-2.5">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        class="h-4 w-4 rounded border-slate-300 text-indigo-600 accent-indigo-600 focus:ring-indigo-500"
                    >

                    <span class="text-xs font-medium text-slate-500">
                        Ingat saya
                    </span>
                </label>
            </div> --}}

            {{-- Submit --}}
            <button
                type="submit"
                class="group flex w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-indigo-500/25 transition duration-300 hover:-translate-y-0.5 hover:from-indigo-700 hover:to-violet-700 hover:shadow-xl hover:shadow-indigo-500/30 active:translate-y-0"
            >
                Masuk ke Akun

                <svg class="h-4 w-4 transition duration-300 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                </svg>
            </button>
        </form>

        <div class="my-6 flex items-center gap-3">
            <div class="h-px flex-1 bg-slate-100"></div>
            <span class="text-[9px] font-bold uppercase tracking-widest text-slate-300">
                Secure Access
            </span>
            <div class="h-px flex-1 bg-slate-100"></div>
        </div>

        <div class="flex items-center justify-center gap-2 text-[10px] font-medium text-slate-400">
            <svg class="h-4 w-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3 4.5 6v5c0 4.5 3.2 8.2 7.5 10 4.3-1.8 7.5-5.5 7.5-10V6L12 3Z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/>
            </svg>

            Akses akun dilindungi dengan aman.
        </div>
    </div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const passwordInput = document.getElementById('password');
        const toggleButton = document.getElementById('toggle-password');
        const eyeOpen = document.getElementById('eye-open');
        const eyeClosed = document.getElementById('eye-closed');

        toggleButton.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';

            eyeOpen.classList.toggle('hidden', isPassword);
            eyeClosed.classList.toggle('hidden', !isPassword);

            toggleButton.setAttribute(
                'aria-label',
                isPassword ? 'Sembunyikan password' : 'Tampilkan password'
            );
        });
    });
</script>
@endpush

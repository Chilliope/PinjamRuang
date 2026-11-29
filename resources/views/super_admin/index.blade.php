@extends('layouts.super_admin')

@section('title', 'Dashboard')

@section('content')

    {{-- Welcome Hero --}}
    <section class="relative mb-7 overflow-hidden rounded-[28px] bg-gradient-to-br from-indigo-600 via-violet-600 to-purple-700 p-6 text-white shadow-[0_20px_50px_-15px_rgba(99,102,241,0.45)] sm:p-8">

        {{-- Decorative Blobs --}}
        <div class="pointer-events-none absolute -right-10 -top-20 h-64 w-64 rounded-full bg-white/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-28 right-1/4 h-64 w-64 rounded-full bg-sky-300/20 blur-3xl"></div>

        <div class="relative z-10 flex flex-col justify-between gap-8 md:flex-row md:items-center">

            <div class="max-w-xl">
                <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 backdrop-blur-xl">
                    <span class="h-2 w-2 rounded-full bg-emerald-300 shadow-[0_0_10px_rgba(110,231,183,0.9)]"></span>
                    <span class="text-[10px] font-bold uppercase tracking-[0.18em] text-white/90">
                        Super Admin Workspace
                    </span>
                </div>

                <h1 class="text-2xl font-extrabold leading-tight tracking-tight sm:text-3xl lg:text-4xl">
                    Welcome back,
                    <span class="text-indigo-200">{{ $user->fullname }}!</span>
                </h1>

                <p class="mt-3 max-w-lg text-sm leading-6 text-indigo-100/90 sm:text-base">
                    Kelola seluruh data dan operasional PinjamRuang dari satu tempat.
                    Pastikan sistem berjalan dengan baik dan terorganisir.
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a href="{{ route('super-admin.users.index') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-xs font-bold text-indigo-700 shadow-lg shadow-indigo-950/10 transition duration-200 hover:-translate-y-1 hover:shadow-xl">
                        Kelola Pengguna
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/>
                        </svg>
                    </a>

                    <span class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-3 text-xs font-semibold text-white backdrop-blur-xl">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1z"/>
                        </svg>
                        {{ now()->translatedFormat('l, d F Y') }}
                    </span>
                </div>
            </div>

            {{-- Hero Illustration --}}
            <div class="relative hidden h-44 w-44 shrink-0 items-center justify-center md:flex">
                <div class="absolute inset-0 rounded-full border border-white/10"></div>
                <div class="absolute inset-4 rounded-full border border-white/15"></div>
                <div class="absolute inset-8 rounded-full bg-white/10 backdrop-blur-md"></div>

                <div class="relative flex h-24 w-24 items-center justify-center rounded-[28px] border border-white/30 bg-white/15 shadow-2xl backdrop-blur-xl">
                    <svg class="h-12 w-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V4l7-2 7 2v17M9 8h2m2 0h2m-6 4h2m2 0h2m-6 4h2m2 0h2"/>
                    </svg>
                </div>

                <div class="absolute right-1 top-5 flex h-10 w-10 items-center justify-center rounded-xl border border-white/30 bg-white/20 shadow-lg backdrop-blur-xl">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m7-10a4 4 0 100-8 4 4 0 000 8zm13 10v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                    </svg>
                </div>

                <div class="absolute bottom-3 left-0 flex h-11 w-11 items-center justify-center rounded-2xl border border-white/30 bg-white/20 shadow-lg backdrop-blur-xl">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>

        </div>
    </section>

    {{-- Section Heading --}}
    <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-indigo-500">
                Account Overview
            </p>
            <h2 class="mt-1 text-xl font-extrabold tracking-tight text-slate-900">
                Ringkasan Akun
            </h2>
        </div>

        <span class="rounded-full border border-slate-200 bg-white/80 px-3 py-1.5 text-[11px] font-semibold text-slate-500 shadow-sm">
            Administrator Profile
        </span>
    </div>

    {{-- Floating Summary Cards --}}
    <section class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

        {{-- Role --}}
        <div class="group relative overflow-hidden rounded-[24px] border border-white bg-white/80 p-5 shadow-[0_10px_35px_-15px_rgba(30,41,59,0.15)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-[0_18px_40px_-15px_rgba(79,70,229,0.2)]">
            <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-indigo-100/70 blur-2xl transition group-hover:bg-indigo-200/80"></div>

            <div class="relative flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400">Account Role</p>
                    <h3 class="mt-3 text-xl font-extrabold text-slate-900">Super Admin</h3>
                    <p class="mt-1 text-xs text-slate-400">Full system access</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100 transition group-hover:scale-110">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4z"/>
                    </svg>
                </div>
            </div>

            <div class="relative mt-5 flex items-center gap-2 border-t border-slate-100 pt-4">
                <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
                <span class="text-[11px] font-medium text-slate-500">Administrator privileges</span>
            </div>
        </div>

        {{-- Account Status --}}
        <div class="group relative overflow-hidden rounded-[24px] border border-white bg-white/80 p-5 shadow-[0_10px_35px_-15px_rgba(30,41,59,0.15)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-[0_18px_40px_-15px_rgba(16,185,129,0.2)]">
            <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-emerald-100/70 blur-2xl transition group-hover:bg-emerald-200/80"></div>

            <div class="relative flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400">Account Status</p>
                    <h3 class="mt-3 text-xl font-extrabold text-emerald-600">Authenticated</h3>
                    <p class="mt-1 text-xs text-slate-400">Current session</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100 transition group-hover:scale-110">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>

            <div class="relative mt-5 flex items-center gap-2 border-t border-slate-100 pt-4">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                <span class="text-[11px] font-medium text-slate-500">You are securely logged in</span>
            </div>
        </div>

        {{-- User ID --}}
        <div class="group relative overflow-hidden rounded-[24px] border border-white bg-white/80 p-5 shadow-[0_10px_35px_-15px_rgba(30,41,59,0.15)] backdrop-blur-xl transition duration-300 hover:-translate-y-1 hover:shadow-[0_18px_40px_-15px_rgba(14,165,233,0.2)] sm:col-span-2 xl:col-span-1">
            <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-sky-100/70 blur-2xl transition group-hover:bg-sky-200/80"></div>

            <div class="relative flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400">User Identifier</p>
                    <h3 class="mt-3 text-xl font-extrabold text-slate-900">#{{ $user->id }}</h3>
                    <p class="mt-1 text-xs text-slate-400">Your account ID</p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-50 text-sky-600 ring-1 ring-sky-100 transition group-hover:scale-110">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h8m-8 4h8m-8 4h5M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                    </svg>
                </div>
            </div>

            <div class="relative mt-5 flex items-center gap-2 border-t border-slate-100 pt-4">
                <span class="h-1.5 w-1.5 rounded-full bg-sky-500"></span>
                <span class="text-[11px] font-medium text-slate-500">Unique account identifier</span>
            </div>
        </div>

    </section>

    {{-- Bottom Content --}}
    <section class="grid grid-cols-1 gap-5 xl:grid-cols-5">

        {{-- Profile Card --}}
        <div class="overflow-hidden rounded-[26px] border border-white bg-white/80 shadow-[0_10px_35px_-15px_rgba(30,41,59,0.15)] backdrop-blur-xl xl:col-span-3">

            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Profile Information</h2>
                    <p class="mt-1 text-xs text-slate-400">Informasi akun administrator</p>
                </div>

                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 12a4 4 0 100-8 4 4 0 000 8zm7 9a7 7 0 00-14 0"/>
                    </svg>
                </div>
            </div>

            <div class="p-6">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                    <div class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-[24px] bg-gradient-to-br from-indigo-500 to-violet-600 text-3xl font-extrabold text-white shadow-lg shadow-indigo-500/20">
                        @if ($user->profile_picture)
                            <img
                                src="{{ asset('storage/' . $user->profile_picture) }}"
                                alt="Profile"
                                class="h-full w-full object-cover"
                            >
                        @else
                            {{ strtoupper(substr($user->fullname, 0, 1)) }}
                        @endif
                    </div>

                    <div class="min-w-0">
                        <h3 class="truncate text-xl font-extrabold text-slate-900">
                            {{ $user->fullname }}
                        </h3>
                        <p class="mt-1 truncate text-sm text-slate-500">
                            {{ $user->email }}
                        </p>

                        <div class="mt-3 inline-flex items-center gap-2 rounded-full bg-indigo-50 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-indigo-600">
                            <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
                            Super Administrator
                        </div>
                    </div>
                </div>

                <div class="my-6 border-t border-dashed border-slate-200"></div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div class="rounded-2xl bg-slate-50/80 p-4">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">
                            Full Name
                        </p>
                        <p class="mt-2 break-words text-sm font-bold text-slate-800">
                            {{ $user->fullname }}
                        </p>
                    </div>

                    <div class="rounded-2xl bg-slate-50/80 p-4">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">
                            Email Address
                        </p>
                        <p class="mt-2 break-all text-sm font-bold text-slate-800">
                            {{ $user->email }}
                        </p>
                    </div>

                    <div class="rounded-2xl bg-slate-50/80 p-4">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">
                            System Role
                        </p>
                        <p class="mt-2 text-sm font-bold capitalize text-slate-800">
                            {{ str_replace('_', ' ', $user->role) }}
                        </p>
                    </div>

                    <div class="rounded-2xl bg-slate-50/80 p-4">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">
                            Account ID
                        </p>
                        <p class="mt-2 text-sm font-bold text-slate-800">
                            #{{ $user->id }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="rounded-[26px] border border-white bg-white/80 p-6 shadow-[0_10px_35px_-15px_rgba(30,41,59,0.15)] backdrop-blur-xl xl:col-span-2">

            <div class="mb-6">
                <p class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-indigo-500">
                    Shortcuts
                </p>
                <h2 class="mt-1 text-lg font-extrabold text-slate-900">
                    Quick Actions
                </h2>
                <p class="mt-1 text-xs text-slate-400">
                    Akses cepat ke modul pengelolaan.
                </p>
            </div>

            <div class="space-y-3">

                <a href="{{ route('super-admin.users.index') }}"
                   class="group flex items-center gap-3 rounded-2xl border border-slate-100 bg-white p-3.5 transition duration-200 hover:-translate-y-0.5 hover:border-indigo-200 hover:bg-indigo-50/60 hover:shadow-lg hover:shadow-indigo-500/5">

                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-violet-600 transition group-hover:bg-violet-100">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m7-10a4 4 0 100-8 4 4 0 000 8zm13 10v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                        </svg>
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-bold text-slate-800">Manage Users</p>
                        <p class="mt-0.5 text-[11px] text-slate-400">Kelola akun pengguna</p>
                    </div>

                    <span class="text-lg text-slate-300 transition group-hover:translate-x-1 group-hover:text-indigo-500">→</span>
                </a>

                <a href="{{ route('super-admin.buildings.index') }}"
                   class="group flex items-center gap-3 rounded-2xl border border-slate-100 bg-white p-3.5 transition duration-200 hover:-translate-y-0.5 hover:border-sky-200 hover:bg-sky-50/60 hover:shadow-lg hover:shadow-sky-500/5">

                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-600 transition group-hover:bg-sky-100">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V4l7-2 7 2v17M9 8h2m2 0h2m-6 4h2m2 0h2m-6 4h2m2 0h2"/>
                        </svg>
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-bold text-slate-800">Manage Buildings</p>
                        <p class="mt-0.5 text-[11px] text-slate-400">Kelola data gedung</p>
                    </div>

                    <span class="text-lg text-slate-300 transition group-hover:translate-x-1 group-hover:text-sky-500">→</span>
                </a>

                <a href="{{ route('super-admin.rooms.index') }}"
                   class="group flex items-center gap-3 rounded-2xl border border-slate-100 bg-white p-3.5 transition duration-200 hover:-translate-y-0.5 hover:border-emerald-200 hover:bg-emerald-50/60 hover:shadow-lg hover:shadow-emerald-500/5">

                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 transition group-hover:bg-emerald-100">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V4h14v17M9 8h2m2 0h2m-6 4h2m2 0h2m-6 4h2m2 0h2"/>
                        </svg>
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-bold text-slate-800">Manage Rooms</p>
                        <p class="mt-0.5 text-[11px] text-slate-400">Kelola data ruangan</p>
                    </div>

                    <span class="text-lg text-slate-300 transition group-hover:translate-x-1 group-hover:text-emerald-500">→</span>
                </a>

                <a href="{{ route('super-admin.majors.index') }}"
                   class="group flex items-center gap-3 rounded-2xl border border-slate-100 bg-white p-3.5 transition duration-200 hover:-translate-y-0.5 hover:border-amber-200 hover:bg-amber-50/60 hover:shadow-lg hover:shadow-amber-500/5">

                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600 transition group-hover:bg-amber-100">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 19.5A2.5 2.5 0 016.5 17H20M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/>
                        </svg>
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-bold text-slate-800">Manage Majors</p>
                        <p class="mt-0.5 text-[11px] text-slate-400">Kelola data jurusan</p>
                    </div>

                    <span class="text-lg text-slate-300 transition group-hover:translate-x-1 group-hover:text-amber-500">→</span>
                </a>

            </div>
        </div>

    </section>

@endsection

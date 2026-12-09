@php
    $user = Auth::user();
    $currentRoute = Route::currentRouteName();

    $breadcrumbs = [
        'student.dashboard' => 'Dashboard',
        'student.rooms.index' => 'Katalog Ruangan',
        'student.requests.index' => 'Pengajuan Saya',
        'student.requests.create' => 'Buat Pengajuan',
    ];

    $pageTitle = $breadcrumbs[$currentRoute] ?? 'Student Workspace';
@endphp

<header class="sticky top-4 z-30 mb-7">
    <div class="flex min-h-[76px] items-center justify-between gap-4 rounded-[22px] border border-white/80 bg-white/75 px-4 py-3 shadow-[0_8px_30px_-12px_rgba(30,41,59,0.12)] backdrop-blur-2xl sm:px-6">

        <!-- Left -->
        <div class="flex min-w-0 items-center gap-3">

            <button
                type="button"
                onclick="toggleSidebar()"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200/80 bg-white text-slate-600 shadow-sm transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600 lg:hidden"
                aria-label="Buka menu">

                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <div class="min-w-0">
                <div class="hidden items-center gap-2 text-[11px] font-medium text-slate-400 sm:flex">
                    <span>Workspace</span>

                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/>
                    </svg>

                    <span class="truncate text-indigo-500">Mahasiswa</span>
                </div>

                <h2 class="mt-0.5 truncate text-lg font-extrabold tracking-tight text-slate-800 sm:text-xl">
                    @yield('title', $pageTitle)
                </h2>
            </div>
        </div>

        <!-- Right -->
        <div class="flex shrink-0 items-center gap-3 sm:gap-5">

            <!-- Date -->
            <div class="hidden text-right md:block">
                <p class="text-xs font-bold text-slate-700">
                    {{ now()->translatedFormat('d F Y') }}
                </p>
                <p class="mt-0.5 text-[10px] font-medium text-slate-400">
                    Student Portal
                </p>
            </div>

            <div class="hidden h-9 w-px bg-slate-200 md:block"></div>

            <!-- Profile -->
            <div class="flex items-center gap-2.5">
                @if ($user->profile_picture)
                    <img
                        src="{{ asset('storage/' . $user->profile_picture) }}"
                        alt="Foto profil"
                        class="h-10 w-10 rounded-xl border-2 border-white object-cover shadow-md">
                @else
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 text-sm font-bold text-white shadow-md shadow-indigo-200">
                        {{ strtoupper(substr($user->fullname, 0, 1)) }}
                    </div>
                @endif

                <div class="hidden max-w-[130px] sm:block">
                    <p class="truncate text-xs font-bold text-slate-700">
                        {{ $user->fullname }}
                    </p>
                    <p class="mt-0.5 text-[10px] font-medium text-slate-400">
                        Student
                    </p>
                </div>
            </div>

             <form action="{{ route('logout') }}" method="POST" data-confirm-logout>
                @csrf

                <button
                    type="submit"
                    title="Keluar" aria-label="Keluar dari akun"
                    class="flex h-10 w-10 items-center justify-center rounded-xl border border-rose-100 bg-rose-50 text-rose-500 transition duration-200 hover:-translate-y-0.5 hover:bg-rose-500 hover:text-white hover:shadow-lg hover:shadow-rose-500/20"
                >
                    <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M18 15l3-3m0 0l-3-3m3 3H9"/>
                    </svg>
                </button>
            </form>

        </div>
    </div>
</header>

<header class="sticky top-0 z-30 pt-4 sm:pt-5">
    <div class="flex min-h-[76px] items-center justify-between gap-3 rounded-[22px] border border-white/80 bg-white/75 px-4 shadow-[0_8px_30px_-12px_rgba(30,41,59,0.15)] backdrop-blur-2xl sm:px-6">

        {{-- Left --}}
        <div class="flex min-w-0 items-center gap-3">

            {{-- Mobile Menu --}}
            <button
                type="button"
                onclick="toggleSidebar()"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600 lg:hidden"
                aria-label="Buka menu"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <div class="min-w-0">
                <div class="hidden items-center gap-2 text-[11px] font-medium text-slate-400 sm:flex">
                    <span>PinjamRuang</span>
                    <span>/</span>
                    <span class="text-indigo-600">Super Admin</span>
                </div>

                <h2 class="truncate text-base font-extrabold tracking-tight text-slate-800 sm:mt-1 sm:text-lg">
                    @yield('title', 'Dashboard')
                </h2>
            </div>
        </div>

        {{-- Right --}}
        <div class="flex shrink-0 items-center gap-2 sm:gap-4">

            {{-- Date --}}
            <div class="hidden items-center gap-2 rounded-xl bg-slate-50 px-3 py-2 md:flex">
                <svg class="h-4 w-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18"/>
                </svg>

                <span class="text-xs font-semibold text-slate-600">
                    {{ now()->translatedFormat('d M Y') }}
                </span>
            </div>

            {{-- Divider --}}
            <div class="hidden h-9 w-px bg-slate-200 sm:block"></div>

            {{-- User --}}
            <div class="flex items-center gap-2.5">
                <div class="hidden text-right sm:block">
                    <p class="max-w-[140px] truncate text-xs font-bold text-slate-800">
                        {{ auth()->user()->fullname }}
                    </p>
                    <p class="mt-0.5 text-[10px] font-medium text-slate-400">
                        Super Administrator
                    </p>
                </div>

                <div class="flex h-10 w-10 items-center justify-center overflow-hidden rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 text-sm font-bold text-white shadow-lg shadow-indigo-500/20 ring-2 ring-white">
                    @if (auth()->user()->profile_picture)
                        <img
                            src="{{ asset('storage/' . auth()->user()->profile_picture) }}"
                            alt="Profile"
                            class="h-full w-full object-cover"
                        >
                    @else
                        {{ strtoupper(substr(auth()->user()->fullname, 0, 1)) }}
                    @endif
                </div>
            </div>

            {{-- Logout --}}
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

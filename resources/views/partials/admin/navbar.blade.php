<header class="sticky top-0 z-30 px-4 pt-4 sm:px-6 lg:px-8">
    <div class="flex min-h-[76px] items-center justify-between gap-4 rounded-[22px] border border-white/80 bg-white/75 px-4 shadow-[0_8px_30px_-18px_rgba(30,41,59,0.2)] backdrop-blur-2xl sm:px-6">

        {{-- Left Section --}}
        <div class="flex min-w-0 items-center gap-3">

            {{-- Mobile Menu --}}
            <button
                type="button"
                onclick="toggleSidebar()"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-100 bg-white text-slate-500 shadow-sm transition hover:border-indigo-100 hover:bg-indigo-50 hover:text-indigo-600 lg:hidden"
                aria-label="Buka sidebar">

                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <div class="min-w-0">
                <div class="mb-1 hidden items-center gap-2 text-[10px] font-semibold text-slate-400 sm:flex">
                    <span>Workspace</span>

                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/>
                    </svg>

                    <span class="text-indigo-500">Administrator</span>
                </div>

                <h2 class="truncate text-base font-extrabold tracking-tight text-slate-800 sm:text-lg">
                    @yield('title', 'Dashboard')
                </h2>
            </div>
        </div>

        {{-- Right Section --}}
        <div class="flex shrink-0 items-center gap-3">

            {{-- Date --}}
            <div class="hidden text-right md:block">
                <p class="text-xs font-bold text-slate-700">
                    {{ now()->translatedFormat('d F Y') }}
                </p>
                <p class="mt-0.5 text-[10px] font-medium text-slate-400">
                    Admin Portal
                </p>
            </div>

            <div class="hidden h-9 w-px bg-slate-100 sm:block"></div>

            {{-- Profile --}}
            <div class="flex items-center gap-2.5">
                @if (Auth::user()->profile_picture)
                    <img
                        src="{{ asset('storage/' . Auth::user()->profile_picture) }}"
                        alt="Profile"
                        class="h-9 w-9 rounded-xl border border-slate-100 object-cover shadow-sm">
                @else
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-violet-500 text-xs font-extrabold text-white shadow-md shadow-indigo-500/20">
                        {{ strtoupper(substr(Auth::user()->fullname, 0, 1)) }}
                    </div>
                @endif

                <div class="hidden min-w-0 md:block">
                    <p class="max-w-[130px] truncate text-xs font-extrabold text-slate-700">
                        {{ Auth::user()->fullname }}
                    </p>

                    <p class="text-[10px] font-medium text-slate-400">
                        Administrator
                    </p>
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

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') — PinjamRuang</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="super-admin-interface min-h-screen bg-[#f5f6fc] text-slate-800 antialiased selection:bg-indigo-100 selection:text-indigo-700">

    {{-- Ambient Background --}}
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute -left-40 -top-40 h-[420px] w-[420px] rounded-full bg-violet-200/30 blur-[100px]"></div>
        <div class="absolute right-0 top-20 h-[380px] w-[380px] rounded-full bg-sky-200/30 blur-[110px]"></div>
        <div class="absolute bottom-0 left-1/3 h-[300px] w-[300px] rounded-full bg-indigo-100/40 blur-[100px]"></div>
    </div>

    {{-- Mobile Overlay --}}
    <div id="sidebar-overlay" class="fixed inset-0 z-40 hidden bg-slate-950/30 backdrop-blur-sm lg:hidden"
        onclick="toggleSidebar()"></div>

    {{-- Sidebar --}}
    @include('partials.super_admin.sidebar')

    {{-- Main Area --}}
    <div class="min-h-screen lg:pl-[292px]">

        <div class="mx-auto max-w-[1800px] px-4 pb-8 sm:px-6 lg:px-8">

            {{-- Navbar --}}
            @include('partials.super_admin.navbar')

            {{-- Notifications --}}
            <div class="pt-6">
                @if (session('success'))
                    <div
                        class="mb-5 flex items-center gap-3 rounded-2xl border border-emerald-200/70 bg-white/80 px-5 py-4 text-sm text-emerald-700 shadow-sm backdrop-blur-xl">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-100">
                            ✓
                        </span>
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div
                        class="mb-5 flex items-center gap-3 rounded-2xl border border-rose-200/70 bg-white/80 px-5 py-4 text-sm text-rose-700 shadow-sm backdrop-blur-xl">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-rose-100">
                            !
                        </span>
                        {{ session('error') }}
                    </div>
                @endif
            </div>

            {{-- Page Content --}}
            <main class="pt-2">
                @yield('content')
            </main>

            {{-- Floating Footer --}}
            <footer class="mt-10 pb-5">
                <div
                    class="flex flex-col items-center justify-between gap-3 rounded-[22px] border border-white/80 bg-white/70 px-5 py-4 shadow-[0_8px_30px_-18px_rgba(30,41,59,0.2)] backdrop-blur-xl sm:flex-row">

                    {{-- Copyright --}}
                    <div class="flex items-center gap-2.5">
                        <div
                            class="flex h-8 w-8 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-violet-500 text-white shadow-md shadow-indigo-500/20">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5v-9Z" />
                            </svg>
                        </div>

                        <div>
                            <p class="text-[11px] font-bold text-slate-600">
                                © {{ date('Y') }} PinjamRuang
                            </p>
                            <p class="text-[10px] font-medium text-slate-400">
                                All rights reserved.
                            </p>
                        </div>
                    </div>

                    {{-- Made For --}}
                    <div class="flex items-center gap-2">
                        <span class="h-1.5 w-1.5 rounded-full bg-indigo-400"></span>
                        <p class="text-[10px] font-medium tracking-wide text-slate-400">
                            Made for better space management.
                        </p>
                    </div>

                </div>
            </footer>

        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('super-sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const sidebar = document.getElementById('super-sidebar');
                const overlay = document.getElementById('sidebar-overlay');

                if (sidebar && !sidebar.classList.contains('-translate-x-full')) {
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('hidden');
                }
            }
        });
    </script>

    @stack('scripts')
</body>

</html>

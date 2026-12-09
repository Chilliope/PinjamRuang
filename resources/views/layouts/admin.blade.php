<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Dashboard') - {{ config('app.name', 'PinjamRuang') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="admin-interface min-h-screen bg-[#f5f7ff] font-sans text-slate-800 antialiased">

    {{-- Ambient Background --}}
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute -left-32 -top-32 h-96 w-96 rounded-full bg-indigo-200/30 blur-[100px]"></div>
        <div class="absolute -bottom-32 right-0 h-96 w-96 rounded-full bg-violet-200/30 blur-[100px]"></div>
        <div class="absolute right-1/3 top-1/3 h-80 w-80 rounded-full bg-sky-100/40 blur-[100px]"></div>
    </div>

    {{-- Mobile Sidebar Overlay --}}
    <div
        id="sidebar-overlay"
        class="fixed inset-0 z-40 hidden bg-slate-900/30 backdrop-blur-sm lg:hidden"
        onclick="toggleSidebar()">
    </div>

    {{-- Sidebar Partial --}}
    @include('partials.admin.sidebar')

    {{-- Main Area --}}
    <div class="relative min-h-screen lg:pl-[292px]">

        {{-- Navbar Partial --}}
        @include('partials.admin.navbar')

        {{-- Main Content --}}
        <main class="px-4 pb-2 pt-7 sm:px-6 lg:px-8">

            {{-- Success Alert --}}
            @if (session('success'))
                <div class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-100 bg-emerald-50/90 px-5 py-4 text-sm text-emerald-700 shadow-sm">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-emerald-100">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                        </svg>
                    </div>

                    <p class="font-semibold">{{ session('success') }}</p>
                </div>
            @endif

            {{-- Error Alert --}}
            @if (session('error'))
                <div class="mb-6 flex items-center gap-3 rounded-2xl border border-rose-100 bg-rose-50/90 px-5 py-4 text-sm text-rose-700 shadow-sm">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-rose-100">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9 2.8 17.5A2 2 0 0 0 4.5 20h15a2 2 0 0 0 1.7-2.5L13.7 3.9a2 2 0 0 0-3.4 0Z"/>
                        </svg>
                    </div>

                    <p class="font-semibold">{{ session('error') }}</p>
                </div>
            @endif

            @yield('content')

        </main>

        {{-- Floating Footer --}}
        <footer class="px-4 pb-5 pt-8 sm:px-6 lg:px-8">
            <div class="flex flex-col items-center justify-between gap-3 rounded-[22px] border border-white/80 bg-white/70 px-5 py-4 shadow-[0_8px_30px_-18px_rgba(30,41,59,0.2)] backdrop-blur-xl sm:flex-row">

                <div class="flex items-center gap-2.5">
                    <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-violet-500 text-white shadow-md shadow-indigo-500/20">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5v-9Z"/>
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

                <div class="flex items-center gap-2">
                    <span class="h-1.5 w-1.5 rounded-full bg-indigo-400"></span>
                    <p class="text-[10px] font-medium tracking-wide text-slate-400">
                        Made for better space management.
                    </p>
                </div>

            </div>
        </footer>

    </div>

    {{-- Sidebar Script --}}
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            sidebar.classList.toggle('-translate-x-[115%]');
            overlay.classList.toggle('hidden');

            document.body.classList.toggle('overflow-hidden');
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                const sidebar = document.getElementById('admin-sidebar');
                const overlay = document.getElementById('sidebar-overlay');

                if (!overlay.classList.contains('hidden')) {
                    sidebar.classList.add('-translate-x-[115%]');
                    overlay.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden');
                }
            }
        });
    </script>

    @stack('scripts')

</body>
</html>

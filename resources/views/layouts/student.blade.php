<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') - PinjamRuang</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="min-h-screen bg-[#f5f7ff] text-slate-800 antialiased">

    <!-- Ambient Background -->
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute -top-40 -left-40 h-[450px] w-[450px] rounded-full bg-indigo-200/40 blur-[100px]"></div>
        <div class="absolute top-1/3 -right-40 h-[450px] w-[450px] rounded-full bg-violet-200/30 blur-[110px]"></div>
        <div class="absolute -bottom-40 left-1/3 h-[400px] w-[400px] rounded-full bg-sky-200/30 blur-[100px]"></div>
    </div>

    <!-- Mobile Overlay -->
    <div
        id="sidebar-overlay"
        onclick="toggleSidebar()"
        class="fixed inset-0 z-40 hidden bg-slate-950/40 backdrop-blur-sm lg:hidden">
    </div>

    <!-- Sidebar -->
    @include('partials.student.sidebar')

    <!-- Main Content -->
    <main class="min-h-screen lg:pl-[292px]">

        <div class="mx-auto max-w-[1600px] px-4 py-4 sm:px-6 lg:px-8">

            <!-- Navbar -->
            @include('partials.student.navbar')

            <!-- Alerts -->
            @if (session('success'))
                <div class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50/90 px-5 py-4 text-emerald-700 shadow-sm">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                    </svg>
                    <p class="text-sm font-medium">{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50/90 px-5 py-4 text-rose-700 shadow-sm">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9 2.7 17.1A2 2 0 0 0 4.4 20h15.2a2 2 0 0 0 1.7-2.9L13.7 3.9a2 2 0 0 0-3.4 0Z"/>
                    </svg>
                    <p class="text-sm font-medium">{{ session('error') }}</p>
                </div>
            @endif

            <!-- Page Content -->
            <div class="py-5">
                @yield('content')
            </div>

            <!-- Footer -->
            <footer class="mt-8 mb-4">
                <div class="flex flex-col items-center justify-between gap-3 rounded-2xl border border-white/80 bg-white/65 px-6 py-4 text-center shadow-sm backdrop-blur-xl sm:flex-row sm:text-left">
                    <p class="text-xs font-medium text-slate-500">
                        &copy; {{ date('Y') }} PinjamRuang. All rights reserved.
                    </p>

                    <p class="text-xs text-slate-400">
                        Student Workspace
                    </p>
                </div>
            </footer>

        </div>
    </main>

    <!-- Sidebar Script -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('student-sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            sidebar.classList.toggle('-translate-x-[115%]');
            overlay.classList.toggle('hidden');

            document.body.classList.toggle('overflow-hidden');
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                const sidebar = document.getElementById('student-sidebar');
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

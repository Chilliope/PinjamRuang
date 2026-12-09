<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Authentication') - {{ config('app.name', 'PinjamRuang') }}</title>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="min-h-screen bg-[#f5f7ff] font-sans text-slate-800 antialiased">

    {{-- Background Decoration --}}
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute -left-32 -top-32 h-96 w-96 rounded-full bg-indigo-200/40 blur-[100px]"></div>
        <div class="absolute -bottom-32 -right-32 h-96 w-96 rounded-full bg-violet-200/40 blur-[100px]"></div>
        <div class="absolute left-1/2 top-1/2 h-80 w-80 -translate-x-1/2 -translate-y-1/2 rounded-full bg-sky-100/50 blur-[100px]"></div>
    </div>

    {{-- Main Content --}}
    <main class="relative flex min-h-screen flex-col">

        {{-- Top Brand --}}
        <header class="px-5 pt-6 sm:px-8 sm:pt-8">
            <a href="{{ url('/') }}" class="mx-auto flex w-fit items-center gap-3 rounded-2xl border border-white/80 bg-white/70 px-4 py-2.5 shadow-[0_8px_30px_-18px_rgba(30,41,59,0.2)] backdrop-blur-xl transition hover:-translate-y-0.5 hover:shadow-lg">

                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-500/20">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5v-9Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="m3.5 7.5 8.5 4.5 8.5-4.5M12 12v9"/>
                    </svg>
                </div>

                <div>
                    <p class="text-sm font-extrabold tracking-tight text-slate-800">
                        Pinjam<span class="text-indigo-600">Ruang</span>
                    </p>
                    <p class="text-[10px] font-medium text-slate-400">
                        Space Platform Manajemen Ruangan
                    </p>
                </div>
            </a>
        </header>

        {{-- Page Content --}}
        <section class="flex flex-1 items-center justify-center px-5 py-10 sm:px-8">
            <div class="w-full max-w-md">
                @yield('content')
            </div>
        </section>

        {{-- Footer --}}
        <footer class="px-5 pb-6 sm:px-8 sm:pb-8">
            <div class="mx-auto flex max-w-5xl flex-col items-center justify-between gap-2 rounded-2xl border border-white/80 bg-white/60 px-5 py-3 shadow-[0_8px_25px_-18px_rgba(30,41,59,0.2)] backdrop-blur-xl sm:flex-row">
                <p class="text-[10px] font-semibold text-slate-400">
                    © {{ date('Y') }} PinjamRuang. Hak cipta dilindungi.
                </p>

                <p class="text-[10px] font-medium text-slate-400">
                    Dirancang untuk pengelolaan ruangan yang lebih baik.
                </p>
            </div>
        </footer>

    </main>

    @stack('scripts')
    <div id="app-flash-messages" class="hidden" data-success="{{ session('success') }}" data-error="{{ session('error') }}" aria-hidden="true"></div>
</body>
</html>

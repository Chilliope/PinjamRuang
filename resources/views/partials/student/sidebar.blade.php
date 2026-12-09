@php
    $user = Auth::user();
    $currentRoute = Route::currentRouteName();

    $navigation = [
        [
            'label' => 'Ringkasan',
            'items' => [
                [
                    'name' => 'Dashboard',
                    'route' => 'student.dashboard',
                    'active' => 'student.dashboard',
                    'icon' => 'dashboard',
                ],
            ],
        ],
        [
            'label' => 'Menu Utama',
            'items' => [
                [
                    'name' => 'Katalog Ruangan',
                    'route' => 'student.rooms.index',
                    'active' => 'student.rooms.*',
                    'icon' => 'building',
                ],
                [
                    'name' => 'Pengajuan Saya',
                    'route' => 'student.requests.index',
                    'active' => 'student.requests.*',
                    'icon' => 'clipboard',
                ],
            ],
        ],
    ];
@endphp

<aside
    id="student-sidebar"
    class="fixed left-4 top-4 bottom-4 z-50 flex w-[270px] -translate-x-[115%] flex-col rounded-[28px] border border-white/80 bg-white/80 p-5 shadow-[0_20px_60px_-20px_rgba(30,41,59,0.2)] backdrop-blur-2xl transition-transform duration-300 ease-in-out lg:translate-x-0">

    <!-- Brand -->
    <div class="flex items-center justify-between px-2">
        <a href="{{ route('student.dashboard') }}" class="flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-200">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01M15 12v.01M15 15v.01M15 18v.01"/>
                </svg>
            </div>

            <div>
                <h1 class="text-lg font-extrabold tracking-tight text-slate-800">
                    Pinjam<span class="text-indigo-600">Ruang</span>
                </h1>
                <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-400">
                    Portal Mahasiswa
                </p>
            </div>
        </a>

        <button
            type="button"
            onclick="toggleSidebar()"
            class="rounded-xl p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 lg:hidden"
            aria-label="Tutup sidebar">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- Profile -->
    <div class="mt-8 rounded-2xl border border-indigo-100/80 bg-gradient-to-br from-indigo-50/90 to-violet-50/80 p-4">
        <div class="flex items-center gap-3">
            @if ($user->profile_picture)
                <img
                    src="{{ asset('storage/' . $user->profile_picture) }}"
                    alt="Foto profil"
                    class="h-11 w-11 rounded-xl border-2 border-white object-cover shadow-sm">
            @else
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 text-sm font-bold text-white shadow-md">
                    {{ strtoupper(substr($user->fullname, 0, 1)) }}
                </div>
            @endif

            <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-bold text-slate-800">
                    {{ $user->fullname }}
                </p>
                <p class="mt-0.5 text-xs font-medium text-indigo-500">
                    Akun Mahasiswa
                </p>
            </div>
        </div>

        @if ($user->schoolClass)
            <div class="mt-3 border-t border-indigo-100 pt-3">
                <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                    Kelas
                </p>
                <p class="mt-1 text-xs font-semibold text-slate-600">
                    {{ $user->schoolClass->name }}
                    @if ($user->schoolClass->studyProgram)
                        <span class="font-normal text-slate-400">
                            · {{ $user->schoolClass->studyProgram->code }}
                        </span>
                    @endif
                </p>
            </div>
        @endif
    </div>

    <!-- Navigation -->
    <nav class="mt-8 flex-1 space-y-7 overflow-y-auto pr-1">

        @foreach ($navigation as $group)
            <div>
                <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">
                    {{ $group['label'] }}
                </p>

                <div class="space-y-1.5">
                    @foreach ($group['items'] as $item)
                        @php
                            $isActive = request()->routeIs($item['active']);
                        @endphp

                        <a
                            href="{{ route($item['route']) }}"
                            class="group flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-semibold transition-all duration-200
                            {{ $isActive
                                ? 'bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-lg shadow-indigo-200/70'
                                : 'text-slate-500 hover:bg-indigo-50 hover:text-indigo-600' }}">

                            @if ($item['icon'] === 'dashboard')
                                <svg class="h-5 w-5 shrink-0 transition-transform duration-200 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                                    <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                                    <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                                    <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                                </svg>
                            @elseif ($item['icon'] === 'building')
                                <svg class="h-5 w-5 shrink-0 transition-transform duration-200 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01M15 12v.01M15 15v.01M15 18v.01"/>
                                </svg>
                            @elseif ($item['icon'] === 'clipboard')
                                <svg class="h-5 w-5 shrink-0 transition-transform duration-200 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/>
                                    <rect x="9" y="3" width="6" height="4" rx="1"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 14 2 2 4-4"/>
                                </svg>
                            @endif

                            <span>{{ $item['name'] }}</span>

                            @if ($isActive)
                                <span class="ml-auto h-1.5 w-1.5 rounded-full bg-white"></span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach

    </nav>

    <!-- Bottom Status -->
    <div class="mt-6 rounded-2xl border border-sky-100 bg-gradient-to-br from-sky-50 to-indigo-50 p-4">
        <div class="flex items-center gap-2">
            <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-white text-sky-600 shadow-sm">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2m7.07.93-1.42 1.42M21 12h-2M5 12H3m3.35-5.65L4.93 4.93M12 19v2m5.66-2.34 1.41 1.41M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8Z"/>
                </svg>
            </div>

            <div>
                <p class="text-xs font-bold text-slate-700">Student Menu Utama</p>
                <p class="text-[10px] text-slate-400">PinjamRuang Portal</p>
            </div>
        </div>
    </div>


</aside>

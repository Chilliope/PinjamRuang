@extends('layouts.super_admin')

@section('title', 'Data Jurusan')

@section('content')


{{-- Hero --}}
    <section class="relative isolate mb-8 overflow-hidden rounded-[30px] bg-gradient-to-br from-indigo-600 via-indigo-600 to-violet-700 p-7 shadow-xl shadow-indigo-500/15 sm:p-9">

        {{-- Decorative Background --}}
        <div class="absolute -right-16 -top-24 h-72 w-72 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute -bottom-24 left-1/3 h-64 w-64 rounded-full bg-violet-300/20 blur-3xl"></div>

        <div class="relative flex flex-col justify-between gap-6 sm:flex-row sm:items-center">

            {{-- Hero Content --}}
            <div>
                <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.18em] text-indigo-100 backdrop-blur-md">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                    Academic Management
                </div>

                <h1 class="text-2xl font-black tracking-tight text-white sm:text-3xl">
                    Data Jurusan
                </h1>

                <p class="mt-2 max-w-lg text-sm leading-6 text-indigo-100/80">
                    Kelola dan organisasikan seluruh jurusan sekolah dalam satu tempat.
                </p>
            </div>

            {{-- Action Button --}}
            <a href="{{ route('super-admin.majors.create') }}"
            class="inline-flex shrink-0 items-center justify-center gap-2 rounded-2xl bg-white px-5 py-3.5 text-sm font-extrabold text-indigo-700 shadow-lg shadow-indigo-950/10 transition duration-300 hover:-translate-y-1 hover:bg-indigo-50">

                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5"/>
                </svg>

                Tambah Jurusan
            </a>

        </div>
    </section>


    {{-- Overview --}}
    <section class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div class="relative overflow-hidden rounded-[24px] border border-white bg-white/80 p-5 shadow-[0_10px_35px_-15px_rgba(30,41,59,0.15)] backdrop-blur-xl">
            <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-indigo-100/70 blur-2xl"></div>

            <div class="relative flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400">Total Jurusan</p>
                    <h2 class="mt-3 text-3xl font-extrabold text-slate-900">
                        {{ $majors->total() }}
                    </h2>
                    <p class="mt-1 text-xs text-slate-400">Jurusan terdaftar dalam sistem</p>
                </div>

                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 19.5A2.5 2.5 0 016.5 17H20M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="relative overflow-hidden rounded-[24px] border border-white bg-white/80 p-5 shadow-[0_10px_35px_-15px_rgba(30,41,59,0.15)] backdrop-blur-xl">
            <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-violet-100/70 blur-2xl"></div>

            <div class="relative flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400">Ditampilkan</p>
                    <h2 class="mt-3 text-3xl font-extrabold text-slate-900">
                        {{ $majors->count() }}
                    </h2>
                    <p class="mt-1 text-xs text-slate-400">Data pada halaman ini</p>
                </div>

                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-50 text-violet-600">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16M4 10h16M4 15h10M4 20h7"/>
                    </svg>
                </div>
            </div>
        </div>

    </section>

    {{-- Live Search --}}
    <section class="mb-7">
        <form
            id="major-search-form"
            action="{{ route('super-admin.majors.index') }}"
            method="GET"
        >
            <div class="group relative flex items-center rounded-[22px] border border-white bg-white/80 px-4 py-2 shadow-[0_10px_35px_-15px_rgba(30,41,59,0.15)] backdrop-blur-xl transition duration-300 focus-within:border-indigo-200 focus-within:shadow-[0_15px_40px_-15px_rgba(79,70,229,0.2)]">

                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-500 transition group-focus-within:bg-indigo-100 group-focus-within:text-indigo-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <circle cx="11" cy="11" r="7"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16 16 4 4"/>
                    </svg>
                </div>

                <div class="min-w-0 flex-1 px-3">
                    <input
                        id="major-search"
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama jurusan..."
                        autocomplete="off"
                        class="w-full border-0 bg-transparent py-2 text-sm font-medium text-slate-700 outline-none placeholder:text-slate-400 focus:ring-0"
                    >

                    <p class="text-[10px] text-slate-400">
                        Pencarian otomatis berdasarkan nama jurusan
                    </p>
                </div>


                <div id="search-loading" class="hidden shrink-0">
                    <svg class="h-5 w-5 animate-spin text-indigo-500" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/>
                    </svg>
                </div>

                <button
                    id="clear-major-search"
                    type="button"
                    class="{{ request('search') ? '' : 'hidden' }} ml-2 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-slate-400 transition hover:bg-rose-50 hover:text-rose-500"
                    title="Hapus pencarian"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m18 6-12 12M6 6l12 12"/>
                    </svg>
                </button>

            </div>
        </form>
    </section>

    {{-- Card Section Heading --}}
    <section class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">

        <div>
            <p class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-indigo-500">
                Academic Directory
            </p>
            <h2 class="text-lg font-extrabold tracking-tight text-slate-900">
                Semua Jurusan
            </h2>

            <p class="mt-1 text-xs text-slate-400">
                Pilih kartu untuk mengelola data jurusan.
            </p>
        </div>

        <div class="inline-flex items-center gap-2 self-start rounded-full border border-slate-200 bg-white/80 px-3 py-2 shadow-sm">
            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">
                {{ $majors->total() }} Registered
            </span>
        </div>

    </section>


    {{-- Major Cards --}}
    @if ($majors->isNotEmpty())

        <section class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

            @foreach ($majors as $index => $major)

                <article
                    class="group relative overflow-hidden rounded-[26px] border border-white bg-white/85 p-5 shadow-[0_10px_35px_-15px_rgba(30,41,59,0.15)] backdrop-blur-xl transition-all duration-300 hover:-translate-y-2 hover:border-indigo-100 hover:shadow-[0_24px_50px_-18px_rgba(79,70,229,0.25)]"
                >

                    {{-- Decorative Background --}}
                    <div class="pointer-events-none absolute -right-12 -top-12 h-40 w-40 rounded-full bg-gradient-to-br from-indigo-100 to-violet-100 opacity-50 blur-2xl transition duration-500 group-hover:scale-150 group-hover:opacity-80"></div>

                    <div class="relative">

                        {{-- Card Top --}}
                        <div class="flex items-start justify-between">

                            <div class="flex h-14 w-14 items-center justify-center rounded-[18px] bg-gradient-to-br from-indigo-500 to-violet-600 text-white shadow-lg shadow-indigo-500/20 transition duration-300 group-hover:scale-110 group-hover:rotate-3">

                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 19.5A2.5 2.5 0 016.5 17H20M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h8M8 10h5"/>
                                </svg>

                            </div>

                            <span class="rounded-xl border border-indigo-100 bg-indigo-50/80 px-3 py-1.5 text-[10px] font-extrabold tracking-wider text-indigo-600">
                                #{{ str_pad($major->id, 3, '0', STR_PAD_LEFT) }}
                            </span>

                        </div>


                        {{-- Card Content --}}
                        <div class="mt-6 min-h-[90px]">

                            <p class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-indigo-500">
                                Academic Department
                            </p>

                            <h3 class="mt-2 break-words text-xl font-extrabold leading-snug tracking-tight text-slate-900 transition group-hover:text-indigo-700">
                                {{ $major->major }}
                            </h3>

                        </div>


                        {{-- Divider --}}
                        <div class="my-5 border-t border-dashed border-slate-200"></div>


                        {{-- Card Footer --}}
                        <div class="flex items-center justify-between gap-3">

                            <div class="min-w-0">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                    Created At
                                </p>

                                <p class="mt-1 truncate text-xs font-semibold text-slate-600">
                                    {{ $major->created_at->format('d M Y') }}
                                </p>
                            </div>


                            {{-- Action Buttons --}}
                            <div class="flex shrink-0 items-center gap-2">

                                <a
                                    href="{{ route('super-admin.majors.edit', $major->id) }}"
                                    title="Edit Jurusan"
                                    class="flex h-10 w-10 items-center justify-center rounded-xl border border-amber-100 bg-amber-50 text-amber-600 transition duration-200 hover:-translate-y-1 hover:border-amber-300 hover:bg-amber-500 hover:text-white hover:shadow-lg hover:shadow-amber-500/20"
                                >
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l2.651 2.651M4 20l4.5-1 11.5-11.5a2.121 2.121 0 00-3-3L5.5 16 4 20z"/>
                                    </svg>
                                </a>

                                <form
                                    action="{{ route('super-admin.majors.destroy', $major->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus jurusan {{ $major->major }}?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        title="Hapus Jurusan"
                                        class="flex h-10 w-10 items-center justify-center rounded-xl border border-rose-100 bg-rose-50 text-rose-500 transition duration-200 hover:-translate-y-1 hover:border-rose-300 hover:bg-rose-500 hover:text-white hover:shadow-lg hover:shadow-rose-500/20"
                                    >
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12m-10 0l1 13h6l1-13M9 7V4h6v3m-5 4v5m4-5v5"/>
                                        </svg>
                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </article>

            @endforeach

        </section>

    @else

        {{-- Empty State --}}
        <section class="rounded-[28px] border border-white bg-white/80 px-6 py-16 text-center shadow-[0_10px_35px_-15px_rgba(30,41,59,0.15)] backdrop-blur-xl">

            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-[26px] bg-gradient-to-br from-indigo-50 to-violet-100 text-indigo-500">
                <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 19.5A2.5 2.5 0 016.5 17H20M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/>
                </svg>
            </div>

            <h3 class="mt-6 text-lg font-extrabold text-slate-800">
                Belum Ada Jurusan
            </h3>

            <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-slate-400">
                Belum ada data jurusan yang terdaftar. Tambahkan jurusan baru untuk mulai mengelola data akademik.
            </p>

            <a href="{{ route('super-admin.majors.create') }}"
               class="mt-6 inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-500 to-violet-600 px-5 py-3 text-xs font-bold text-white shadow-lg shadow-indigo-500/20 transition hover:-translate-y-1 hover:shadow-xl">

                <span class="text-base">+</span>
                Tambah Jurusan
            </a>

        </section>

    @endif


    {{-- Pagination --}}
    @if ($majors->hasPages())

        <div class="mt-7 flex flex-col justify-between gap-4 rounded-[22px] border border-white bg-white/75 px-5 py-4 shadow-sm backdrop-blur-xl sm:flex-row sm:items-center">

            <p class="text-xs text-slate-400">
                Menampilkan
                <span class="font-bold text-slate-700">{{ $majors->firstItem() }}</span>
                -
                <span class="font-bold text-slate-700">{{ $majors->lastItem() }}</span>
                dari
                <span class="font-bold text-slate-700">{{ $majors->total() }}</span>
                jurusan
            </p>

            <div class="pagination-modern">
                {{ $majors->links() }}
            </div>

        </div>

    @endif

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('major-search');
        const form = document.getElementById('major-search-form');
        const clearButton = document.getElementById('clear-major-search');
        const loading = document.getElementById('search-loading');

        let debounceTimer;

        input.addEventListener('input', function () {
            clearTimeout(debounceTimer);

            clearButton.classList.toggle('hidden', input.value.length === 0);

            loading.classList.add('hidden');

            debounceTimer = setTimeout(function () {
                loading.classList.remove('hidden');
                form.requestSubmit();
            }, 400);
        });

        clearButton.addEventListener('click', function () {
            clearTimeout(debounceTimer);
            input.value = '';
            form.requestSubmit();
        });

        form.addEventListener('submit', function () {
            loading.classList.remove('hidden');
        });
    });
</script>
@endpush

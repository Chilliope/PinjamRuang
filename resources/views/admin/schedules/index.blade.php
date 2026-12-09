@extends('layouts.admin')

@section('title', 'Manajemen Jadwal')

@section('content')
<div class="space-y-6">
    <section class="rounded-[28px] bg-gradient-to-br from-indigo-600 via-indigo-700 to-violet-700 p-7 text-white shadow-xl">
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-bold uppercase tracking-[.18em] text-indigo-200">Academic Schedule</p>
                <h1 class="mt-2 text-3xl font-black">Manajemen Jadwal Ruangan</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-indigo-100">Atur penggunaan ruangan oleh kelas selama periode semester. Jadwal ini otomatis menjadi waktu yang tidak tersedia untuk peminjaman.</p>
            </div>
            <a href="{{ route('admin.schedules.create') }}" class="rounded-xl bg-white px-5 py-3 text-sm font-bold text-indigo-700 shadow transition hover:bg-indigo-50">+ Tambah Jadwal</a>
        </div>
    </section>

    <form method="GET" class="grid gap-3 rounded-2xl border border-slate-100 bg-white p-5 shadow-sm sm:grid-cols-4">
        <select name="room_id" class="rounded-xl border-slate-200 text-sm">
            <option value="">Semua Ruangan</option>
            @foreach($rooms as $room)
                <option value="{{ $room->id }}" @selected(request('room_id') == $room->id)>{{ $room->room }} - {{ $room->building->building }}</option>
            @endforeach
        </select>
        <select name="semester" class="rounded-xl border-slate-200 text-sm">
            <option value="">Semua Semester</option>
            <option value="Ganjil" @selected(request('semester') === 'Ganjil')>Ganjil</option>
            <option value="Genap" @selected(request('semester') === 'Genap')>Genap</option>
        </select>
        <input name="academic_year" value="{{ request('academic_year') }}" placeholder="Tahun akademik, mis. 2026/2027" class="rounded-xl border-slate-200 text-sm">
        <button class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-bold text-white hover:bg-indigo-700">Terapkan Filter</button>
    </form>

    <section class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="font-extrabold text-slate-800">Daftar Jadwal Akademik</h2>
            <p class="mt-1 text-xs text-slate-400">{{ $schedules->total() }} jadwal ditemukan</p>
        </div>
        @if($schedules->isEmpty())
            <div class="px-6 py-16 text-center">
                <p class="font-bold text-slate-700">Belum ada jadwal akademik</p>
                <p class="mt-1 text-sm text-slate-400">Tambahkan jadwal kelas untuk mulai mengatur ketersediaan ruangan.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr><th class="px-5 py-3">Ruangan</th><th class="px-5 py-3">Kelas / Mata Kuliah</th><th class="px-5 py-3">Semester</th><th class="px-5 py-3">Hari & Waktu</th><th class="px-5 py-3">Periode</th><th class="px-5 py-3 text-right">Aksi</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($schedules as $schedule)
                            <tr>
                                <td class="px-5 py-4"><p class="font-bold text-slate-800">{{ $schedule->room->room }}</p><p class="text-xs text-slate-400">{{ $schedule->room->building->building }}</p></td>
                                <td class="px-5 py-4"><p class="font-bold text-slate-700">{{ $schedule->schoolClass->name }}</p><p class="text-xs text-slate-400">{{ $schedule->subject ?: $schedule->schoolClass->studyProgram->study_program }}</p></td>
                                <td class="px-5 py-4"><p class="font-semibold">{{ $schedule->semester }}</p><p class="text-xs text-slate-400">{{ $schedule->academic_year }}</p></td>
                                <td class="px-5 py-4"><p class="font-bold">{{ $days[$schedule->day_of_week] }}</p><p class="text-xs text-slate-500">{{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }}</p></td>
                                <td class="px-5 py-4 text-xs text-slate-500">{{ $schedule->start_date->format('d M Y') }}<br>s.d. {{ $schedule->end_date->format('d M Y') }}</td>
                                <td class="px-5 py-4"><div class="flex justify-end gap-2"><a href="{{ route('admin.schedules.edit', $schedule) }}" class="rounded-lg bg-indigo-50 px-3 py-2 text-xs font-bold text-indigo-600">Edit</a><form method="POST" action="{{ route('admin.schedules.destroy', $schedule) }}" data-swal-confirm data-swal-title="Hapus jadwal?" data-swal-text="Jadwal akademik ini akan dihapus. Tindakan ini tidak dapat dibatalkan.">@csrf @method('DELETE')<button class="rounded-lg bg-rose-50 px-3 py-2 text-xs font-bold text-rose-600">Hapus</button></form></div></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @include('partials.pagination', ['paginator' => $schedules, 'label' => 'jadwal'])
        @endif
    </section>
</div>
@endsection
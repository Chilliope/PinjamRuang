@if($errors->any())
    <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
        <ul class="list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<form method="POST" action="{{ $schedule ? route('admin.schedules.update', $schedule) : route('admin.schedules.store') }}" class="space-y-5 rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
    @csrf
    @if($schedule) @method('PUT') @endif
    <div class="grid gap-5 sm:grid-cols-2">
        <div><label class="mb-2 block text-sm font-bold">Ruangan</label><select name="room_id" required class="w-full rounded-xl border-slate-200 text-sm"><option value="">Pilih ruangan</option>@foreach($rooms as $room)<option value="{{ $room->id }}" @selected(old('room_id', $schedule?->room_id) == $room->id)>{{ $room->room }} — {{ $room->building->building }}</option>@endforeach</select></div>
        <div><label class="mb-2 block text-sm font-bold">Kelas</label><select name="class_id" required class="w-full rounded-xl border-slate-200 text-sm"><option value="">Pilih kelas</option>@foreach($classes as $class)<option value="{{ $class->id }}" @selected(old('class_id', $schedule?->class_id) == $class->id)>{{ $class->name }} — {{ $class->studyProgram->study_program }}</option>@endforeach</select></div>
        <div><label class="mb-2 block text-sm font-bold">Semester</label><select name="semester" required class="w-full rounded-xl border-slate-200 text-sm"><option value="Ganjil" @selected(old('semester', $schedule?->semester) === 'Ganjil')>Ganjil</option><option value="Genap" @selected(old('semester', $schedule?->semester) === 'Genap')>Genap</option></select></div>
        <div><label class="mb-2 block text-sm font-bold">Tahun Akademik</label><input name="academic_year" required pattern="\d{4}/\d{4}" placeholder="2026/2027" value="{{ old('academic_year', $schedule?->academic_year) }}" class="w-full rounded-xl border-slate-200 text-sm"></div>
        <div><label class="mb-2 block text-sm font-bold">Tanggal Mulai Semester</label><input type="date" name="start_date" required value="{{ old('start_date', $schedule?->start_date?->format('Y-m-d')) }}" class="w-full rounded-xl border-slate-200 text-sm"></div>
        <div><label class="mb-2 block text-sm font-bold">Tanggal Akhir Semester</label><input type="date" name="end_date" required value="{{ old('end_date', $schedule?->end_date?->format('Y-m-d')) }}" class="w-full rounded-xl border-slate-200 text-sm"></div>
        <div><label class="mb-2 block text-sm font-bold">Hari</label><select name="day_of_week" required class="w-full rounded-xl border-slate-200 text-sm">@foreach([1=>'Senin',2=>'Selasa',3=>'Rabu',4=>'Kamis',5=>'Jumat',6=>'Sabtu',7=>'Minggu'] as $number=>$day)<option value="{{ $number }}" @selected(old('day_of_week', $schedule?->day_of_week) == $number)>{{ $day }}</option>@endforeach</select></div>
        <div><label class="mb-2 block text-sm font-bold">Mata Kuliah (Opsional)</label><input name="subject" maxlength="150" value="{{ old('subject', $schedule?->subject) }}" placeholder="Contoh: Pemrograman Web" class="w-full rounded-xl border-slate-200 text-sm"></div>
        <div><label class="mb-2 block text-sm font-bold">Jam Mulai</label><input type="time" name="start_time" required value="{{ old('start_time', $schedule?->start_time ? substr($schedule->start_time, 0, 5) : '') }}" class="w-full rounded-xl border-slate-200 text-sm"></div>
        <div><label class="mb-2 block text-sm font-bold">Jam Selesai</label><input type="time" name="end_time" required value="{{ old('end_time', $schedule?->end_time ? substr($schedule->end_time, 0, 5) : '') }}" class="w-full rounded-xl border-slate-200 text-sm"></div>
    </div>
    <div class="rounded-xl bg-sky-50 p-4 text-xs leading-6 text-sky-800">Jadwal akan berulang setiap minggu pada hari yang dipilih, selama rentang tanggal semester. Sistem menolak jadwal yang bertabrakan pada ruangan yang sama.</div>
    <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-100 pt-5 sm:flex-row"><a href="{{ route('admin.schedules.index') }}" class="rounded-xl border border-slate-200 px-5 py-3 text-center text-sm font-bold text-slate-600">Batal</a><button class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-bold text-white hover:bg-indigo-700">Simpan Jadwal</button></div>
</form>
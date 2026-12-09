@extends('layouts.admin')
@section('title', 'Edit Jadwal')
@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <section class="rounded-[28px] bg-gradient-to-br from-indigo-600 to-violet-700 p-7 text-white"><p class="text-xs font-bold uppercase tracking-widest text-indigo-200">Academic Schedule</p><h1 class="mt-2 text-2xl font-black">Edit Jadwal Kelas</h1><p class="mt-2 text-sm text-indigo-100">Perbarui jadwal penggunaan ruangan.</p></section>
    @include('admin.schedules._form')
</div>
@endsection
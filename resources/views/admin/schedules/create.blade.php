@extends('layouts.admin')
@section('title', 'Tambah Jadwal')
@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <section class="rounded-[28px] bg-gradient-to-br from-indigo-600 to-violet-700 p-7 text-white"><p class="text-xs font-bold uppercase tracking-widest text-indigo-200">Academic Schedule</p><h1 class="mt-2 text-2xl font-black">Tambah Jadwal Kelas</h1><p class="mt-2 text-sm text-indigo-100">Tentukan penggunaan ruangan oleh kelas selama satu semester.</p></section>
    @include('admin.schedules._form', ['schedule' => null])
</div>
@endsection
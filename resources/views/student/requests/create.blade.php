@extends('layouts.student')

@section('title', 'Ajukan Peminjaman')

@section('content')

<div class="mx-auto max-w-4xl space-y-7">

    <!-- Hero -->
    <section class="relative overflow-hidden rounded-[28px] bg-gradient-to-br from-indigo-600 via-indigo-600 to-violet-700 p-7 text-white shadow-xl shadow-indigo-200/50 sm:p-9">

        <div class="pointer-events-none absolute -right-16 -top-24 h-64 w-64 rounded-full border-[35px] border-white/10"></div>
        <div class="pointer-events-none absolute -bottom-28 right-1/4 h-56 w-56 rounded-full bg-violet-400/20 blur-3xl"></div>

        <div class="relative z-10">
            <a
                href="{{ route('student.rooms.index') }}"
                class="mb-5 inline-flex items-center gap-2 text-sm font-semibold text-indigo-100 transition hover:text-white">

                <svg class="h-4 w-4 transition-transform group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6 7-7-7 7-7"/>
                </svg>

                Kembali ke katalog
            </a>

            <div class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3.5 py-2 text-xs font-semibold text-indigo-50 backdrop-blur-md">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/>
                </svg>
                New Room Request
            </div>

            <h1 class="mt-4 text-3xl font-extrabold tracking-tight sm:text-4xl">
                Ajukan Peminjaman
            </h1>

            <p class="mt-3 max-w-xl text-sm leading-7 text-indigo-100 sm:text-base">
                Lengkapi formulir berikut untuk mengajukan penggunaan ruangan. Pastikan tanggal dan waktu peminjaman sudah sesuai.
            </p>
        </div>
    </section>


    <!-- Room Information -->
    <section class="overflow-hidden rounded-[26px] border border-white/80 bg-white/75 p-5 shadow-[0_8px_30px_-15px_rgba(30,41,59,0.15)] backdrop-blur-xl sm:p-6">

        <div class="mb-5 flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-100 to-violet-100 text-indigo-600">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4"/>
                </svg>
            </div>

            <div>
                <p class="text-xs font-bold uppercase tracking-[0.15em] text-indigo-500">
                    Selected Facility
                </p>
                <h2 class="mt-1 text-lg font-extrabold text-slate-800">
                    Informasi Ruangan
                </h2>
            </div>
        </div>

        <div class="rounded-2xl border border-indigo-100 bg-gradient-to-br from-indigo-50/80 to-violet-50/70 p-5">

            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">

                <div>
                    <p class="text-xs font-semibold text-indigo-500">
                        Ruangan yang dipilih
                    </p>

                    <h3 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-800">
                        {{ $room->room }}
                    </h3>
                </div>

                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-indigo-600 shadow-sm">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01M15 12v.01M15 15v.01M15 18v.01"/>
                    </svg>
                </div>

            </div>

            <div class="mt-5 grid grid-cols-1 gap-4 border-t border-indigo-100 pt-5 sm:grid-cols-2">

                <div class="flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-white text-indigo-500 shadow-sm">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-4"/>
                        </svg>
                    </div>

                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            Gedung
                        </p>
                        <p class="mt-1 text-sm font-bold text-slate-700">
                            {{ $room->building->building }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-white text-violet-500 shadow-sm">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 21h16M6 18V7l6-4 6 4v11M9 10h.01M15 10h.01M9 14h.01M15 14h.01"/>
                        </svg>
                    </div>

                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            Jurusan
                        </p>
                        <p class="mt-1 text-sm font-bold text-slate-700">
                            {{ $room->building->major->major }}
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- Room Availability -->
    <section
        id="room-availability"
        data-availability-url="{{ route('student.requests.availability', $room) }}"
        class="rounded-2xl border border-slate-200 bg-white/80 p-5 shadow-sm"
        aria-live="polite">

        <div class="flex items-start gap-3">
            <div id="availability-icon" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-500">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="9"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01"/>
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Status Ketersediaan</p>
                <p id="availability-title" class="mt-1 text-sm font-extrabold text-slate-700">Pilih tanggal dan waktu</p>
                <p id="availability-message" class="mt-1 text-xs leading-6 text-slate-500">
                    Ketersediaan ruangan akan diperiksa berdasarkan jadwal yang kamu pilih.
                </p>
            </div>
        </div>
    </section>


    <!-- Validation Errors -->
    @if ($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50/90 p-5 text-rose-700 shadow-sm">

            <div class="flex items-start gap-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-rose-100">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9 2.7 17.1A2 2 0 0 0 4.4 20h15.2a2 2 0 0 0 1.7-2.9L13.7 3.9a2 2 0 0 0-3.4 0Z"/>
                    </svg>
                </div>

                <div class="min-w-0">
                    <h3 class="text-sm font-extrabold">
                        Pengajuan belum dapat diproses
                    </h3>

                    <p class="mt-1 text-xs text-rose-600">
                        Periksa kembali informasi berikut:
                    </p>

                    <ul class="mt-3 space-y-1.5 text-sm">
                        @foreach ($errors->all() as $error)
                            <li class="flex items-start gap-2">
                                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-rose-500"></span>
                                <span>{{ $error }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

        </div>
    @endif


    <!-- Request Form -->
    <section class="rounded-[26px] border border-white/80 bg-white/80 p-5 shadow-[0_8px_30px_-15px_rgba(30,41,59,0.15)] backdrop-blur-xl sm:p-8">

        <div class="mb-7">
            <p class="text-xs font-bold uppercase tracking-[0.15em] text-indigo-500">
                Booking Details
            </p>

            <h2 class="mt-1 text-xl font-extrabold tracking-tight text-slate-800">
                Detail Pengajuan
            </h2>

            <p class="mt-1 text-sm text-slate-400">
                Isi informasi jadwal dan keperluan peminjaman.
            </p>
        </div>


        <form
            action="{{ route('student.requests.store', $room) }}"
            method="POST"
            class="space-y-6">

            @csrf

            <!-- Date -->
            <div>
                <label for="date" class="mb-2 block text-sm font-bold text-slate-700">
                    Tanggal Peminjaman
                    <span class="text-rose-500">*</span>
                </label>

                <div class="relative">
                    <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 3v4M8 3v4M3 11h18"/>
                    </svg>

                    <input
                        type="date"
                        id="date"
                        name="date"
                        min="{{ now()->toDateString() }}"
                        value="{{ old('date') }}"
                        required
                        class="w-full rounded-xl border {{ $errors->has('date') ? 'border-rose-300 bg-rose-50' : 'border-slate-200 bg-slate-50/70' }} py-3.5 pl-12 pr-4 text-sm font-medium text-slate-700 outline-none transition focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-100">
                </div>

                @error('date')
                    <p class="mt-2 flex items-center gap-1.5 text-xs font-medium text-rose-500">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>


            <!-- Time -->
            <div>
                <div class="mb-3">
                    <label class="block text-sm font-bold text-slate-700">
                        Jadwal Peminjaman
                        <span class="text-rose-500">*</span>
                    </label>

                    <p class="mt-1 text-xs text-slate-400">
                        Tentukan waktu mulai dan selesai penggunaan ruangan.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    <!-- Start Time -->
                    <div>
                        <label for="start_time" class="mb-2 block text-xs font-semibold text-slate-500">
                            Jam Mulai
                        </label>

                        <div class="relative">
                            <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                            </svg>

                            <input
                                type="time"
                                id="start_time"
                                name="start_time"
                                value="{{ old('start_time') }}"
                                required
                                class="w-full rounded-xl border {{ $errors->has('start_time') ? 'border-rose-300 bg-rose-50' : 'border-slate-200 bg-slate-50/70' }} py-3.5 pl-12 pr-4 text-sm font-medium text-slate-700 outline-none transition focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-100">
                        </div>

                        @error('start_time')
                            <p class="mt-2 text-xs font-medium text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>


                    <!-- End Time -->
                    <div>
                        <label for="end_time" class="mb-2 block text-xs font-semibold text-slate-500">
                            Jam Selesai
                        </label>

                        <div class="relative">
                            <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                            </svg>

                            <input
                                type="time"
                                id="end_time"
                                name="end_time"
                                value="{{ old('end_time') }}"
                                required
                                class="w-full rounded-xl border {{ $errors->has('end_time') ? 'border-rose-300 bg-rose-50' : 'border-slate-200 bg-slate-50/70' }} py-3.5 pl-12 pr-4 text-sm font-medium text-slate-700 outline-none transition focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-100">
                        </div>

                        @error('end_time')
                            <p class="mt-2 text-xs font-medium text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>


            <!-- Reason -->
            <div>
                <div class="mb-2 flex items-center justify-between gap-3">
                    <label for="reason" class="block text-sm font-bold text-slate-700">
                        Alasan Peminjaman
                        <span class="text-rose-500">*</span>
                    </label>

                    <span id="reason-counter" class="text-xs font-medium text-slate-400">
                        0 / 1000
                    </span>
                </div>

                <textarea
                    id="reason"
                    name="reason"
                    maxlength="1000"
                    rows="5"
                    required
                    placeholder="Jelaskan tujuan penggunaan ruangan, kegiatan yang akan dilaksanakan, dan informasi lain yang diperlukan..."
                    class="w-full resize-y rounded-xl border {{ $errors->has('reason') ? 'border-rose-300 bg-rose-50' : 'border-slate-200 bg-slate-50/70' }} px-4 py-3.5 text-sm leading-7 text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-indigo-400 focus:bg-white focus:ring-4 focus:ring-indigo-100">{{ old('reason') }}</textarea>

                @error('reason')
                    <p class="mt-2 text-xs font-medium text-rose-500">{{ $message }}</p>
                @enderror

                <p class="mt-2 text-xs text-slate-400">
                    Maksimal 1.000 karakter. Jelaskan kebutuhan peminjaman secara singkat dan jelas.
                </p>
            </div>


            <!-- Information Notice -->
            <div class="flex items-start gap-3 rounded-2xl border border-sky-100 bg-sky-50/80 p-4">

                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white text-sky-600 shadow-sm">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 11v5m0-8h.01"/>
                    </svg>
                </div>

                <div>
                    <p class="text-xs font-extrabold text-sky-800">
                        Informasi Pengajuan
                    </p>

                    <p class="mt-1 text-xs leading-6 text-sky-700">
                        Pengajuan akan berstatus menunggu persetujuan setelah dikirim. Ruangan baru dapat dianggap terjadwal setelah administrator menyetujuinya.
                    </p>
                </div>

            </div>


            <!-- Submit -->
            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">

                <a
                    href="{{ route('student.rooms.index') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-6 py-3.5 text-sm font-bold text-slate-500 transition hover:border-slate-300 hover:bg-slate-50 hover:text-slate-700">
                    Batal
                </a>

                <button
                    id="submit-request"
                    type="submit"
                    disabled
                    class="group inline-flex cursor-not-allowed items-center justify-center gap-2 rounded-xl bg-slate-300 px-7 py-3.5 text-sm font-bold text-white shadow-sm transition duration-200 disabled:cursor-not-allowed">

                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                    </svg>

                    Kirim Pengajuan

                </button>

            </div>

        </form>
    </section>

</div>

@endsection


@push('scripts')
<script>
    const reasonInput = document.getElementById('reason');
    const reasonCounter = document.getElementById('reason-counter');
    const availabilityPanel = document.getElementById('room-availability');
    const availabilityTitle = document.getElementById('availability-title');
    const availabilityMessage = document.getElementById('availability-message');
    const availabilityIcon = document.getElementById('availability-icon');
    const submitButton = document.getElementById('submit-request');
    const dateInput = document.getElementById('date');
    const startTimeInput = document.getElementById('start_time');
    const endTimeInput = document.getElementById('end_time');
    let availabilityController = null;

    function updateReasonCounter() {
        const length = reasonInput.value.length;
        reasonCounter.textContent = `${length} / 1000`;

        if (length >= 950) {
            reasonCounter.classList.add('text-rose-500');
            reasonCounter.classList.remove('text-slate-400');
        } else {
            reasonCounter.classList.remove('text-rose-500');
            reasonCounter.classList.add('text-slate-400');
        }
    }

    function setAvailability(state, title, message) {
        availabilityTitle.textContent = title;
        availabilityMessage.textContent = message;

        const styles = {
            idle: ['border-slate-200', 'bg-white/80', 'bg-slate-100', 'text-slate-500'],
            checking: ['border-sky-200', 'bg-sky-50', 'bg-sky-100', 'text-sky-600'],
            available: ['border-emerald-200', 'bg-emerald-50', 'bg-emerald-100', 'text-emerald-600'],
            unavailable: ['border-rose-200', 'bg-rose-50', 'bg-rose-100', 'text-rose-600'],
            error: ['border-amber-200', 'bg-amber-50', 'bg-amber-100', 'text-amber-600']
        };

        availabilityPanel.className = 'rounded-2xl border p-5 shadow-sm ' + styles[state].slice(0, 2).join(' ');
        availabilityIcon.className = 'flex h-10 w-10 shrink-0 items-center justify-center rounded-xl ' + styles[state].slice(2).join(' ');
        submitButton.disabled = state !== 'available';
        submitButton.className = state === 'available'
            ? 'group inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-7 py-3.5 text-sm font-bold text-white shadow-lg shadow-indigo-200 transition duration-200 hover:-translate-y-0.5 hover:shadow-indigo-300'
            : 'group inline-flex cursor-not-allowed items-center justify-center gap-2 rounded-xl bg-slate-300 px-7 py-3.5 text-sm font-bold text-white shadow-sm transition duration-200 disabled:cursor-not-allowed';
    }

    async function checkRoomAvailability() {
        const date = dateInput.value;
        const startTime = startTimeInput.value;
        const endTime = endTimeInput.value;

        if (!date || !startTime || !endTime) {
            setAvailability('idle', 'Pilih tanggal dan waktu', 'Lengkapi tanggal, jam mulai, dan jam selesai untuk memeriksa ketersediaan.');
            return;
        }

        if (endTime <= startTime) {
            setAvailability('error', 'Rentang waktu tidak valid', 'Jam selesai harus lebih besar daripada jam mulai.');
            return;
        }

        if (availabilityController) availabilityController.abort();
        availabilityController = new AbortController();
        setAvailability('checking', 'Memeriksa ketersediaan...', 'Sedang memeriksa jadwal ruangan. Tunggu sebentar.');

        const params = new URLSearchParams({
            date: date,
            start_time: startTime,
            end_time: endTime
        });

        try {
            const response = await fetch(availabilityPanel.dataset.availabilityUrl + '?' + params.toString(), {
                headers: { 'Accept': 'application/json' },
                signal: availabilityController.signal
            });
            const data = await response.json();

            if (!response.ok) {
                setAvailability('error', 'Jadwal belum valid', data.message || 'Periksa kembali tanggal dan waktu yang dipilih.');
                return;
            }

            setAvailability(
                data.available ? 'available' : 'unavailable',
                data.available ? 'Ruangan tersedia' : 'Ruangan tidak tersedia',
                data.message
            );
        } catch (error) {
            if (error.name !== 'AbortError') {
                setAvailability('error', 'Gagal memeriksa jadwal', 'Periksa koneksi lalu ubah kembali salah satu jadwal untuk mencoba lagi.');
            }
        }
    }

    [dateInput, startTimeInput, endTimeInput].forEach(input => {
        input.addEventListener('change', checkRoomAvailability);
    });

    reasonInput.addEventListener('input', updateReasonCounter);
    updateReasonCounter();
    checkRoomAvailability();
</script>
@endpush
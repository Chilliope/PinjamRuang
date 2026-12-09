<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\RoomSchedule;
use App\Models\SchoolClass;
use Illuminate\Database\Seeder;
use RuntimeException;

class RoomScheduleSeeder extends Seeder
{
    /**
     * Seed jadwal mingguan untuk seluruh kelas yang tersedia.
     *
     * Periode contoh: Semester Ganjil Tahun Akademik 2026/2027.
     * Setiap kelas memperoleh satu ruangan tetap agar jadwal antarkelas
     * tidak saling menggunakan ruangan yang sama pada jam bersamaan.
     */
    public function run(): void
    {
        $semester = 'Ganjil';
        $academicYear = '2026/2027';
        $startDate = '2026-08-03';
        $endDate = '2027-01-16';

        $majorByProgram = [
            'RPL' => 'Teknik Komputer dan Informatika',
            'TKJ' => 'Teknik Komputer dan Informatika',
            'MM' => 'Teknik Komputer dan Informatika',
            'TITL' => 'Teknik Elektro',
            'TPM' => 'Teknik Mesin',
            'DPIB' => 'Teknik Bangunan',
            'TKR' => 'Teknik Otomotif',
            'AKL' => 'Bisnis dan Manajemen',
            'PH' => 'Pariwisata',
            'DKV' => 'Seni dan Industri Kreatif',
        ];

        $subjectsByProgram = [
            'RPL' => ['Pemrograman Web', 'Basis Data', 'Rekayasa Perangkat Lunak', 'Algoritma dan Pemrograman', 'Proyek Perangkat Lunak'],
            'TKJ' => ['Administrasi Jaringan', 'Jaringan Komputer', 'Sistem Operasi', 'Keamanan Jaringan', 'Teknologi WAN'],
            'MM' => ['Desain Grafis', 'Fotografi', 'Produksi Multimedia', 'Animasi', 'Editing Video'],
            'TITL' => ['Instalasi Tenaga Listrik', 'Dasar Elektronika', 'Mesin Listrik', 'Pengukuran Listrik', 'Gambar Teknik'],
            'TPM' => ['Teknik Pemesinan', 'Gambar Teknik Mesin', 'CNC Dasar', 'Teknologi Bahan', 'Perawatan Mesin'],
            'DPIB' => ['Gambar Konstruksi', 'Konstruksi Bangunan', 'Perencanaan Bangunan', 'Autodesk CAD', 'Estimasi Biaya Konstruksi'],
            'TKR' => ['Pemeliharaan Mesin Kendaraan', 'Sistem Kelistrikan Kendaraan', 'Chassis Kendaraan', 'Teknik Dasar Otomotif', 'Diagnosis Kendaraan'],
            'AKL' => ['Akuntansi Dasar', 'Komputer Akuntansi', 'Administrasi Pajak', 'Ekonomi Bisnis', 'Praktikum Akuntansi'],
            'PH' => ['Front Office', 'Housekeeping', 'Tata Hidang', 'Bahasa Inggris Perhotelan', 'Operasional Hotel'],
            'DKV' => ['Desain Komunikasi Visual', 'Ilustrasi', 'Tipografi', 'Fotografi Desain', 'Produksi Desain'],
        ];

        $roomsByMajor = Room::with('building.major')
            ->get()
            ->groupBy(fn (Room $room) => $room->building->major->major)
            ->map(fn ($rooms) => $rooms->values());

        $classes = SchoolClass::with('studyProgram')->orderBy('id')->get();

        if ($classes->isEmpty()) {
            throw new RuntimeException('Tidak ada data kelas. Jalankan seeder data master sebelum RoomScheduleSeeder.');
        }

        $roomIndexes = [];
        $slots = [
            ['07:30:00', '09:00:00'],
            ['09:15:00', '10:45:00'],
            ['11:00:00', '12:30:00'],
            ['13:00:00', '14:30:00'],
        ];

        // Lima hari kegiatan belajar, Senin sampai Jumat.
        for ($day = 1; $day <= 5; $day++) {
            foreach ($classes as $class) {
                $programCode = $class->studyProgram->code;
                $majorName = $majorByProgram[$programCode] ?? null;

                if (!$majorName || !isset($roomsByMajor[$majorName]) || $roomsByMajor[$majorName]->isEmpty()) {
                    throw new RuntimeException("Ruangan untuk program {$programCode} belum tersedia. Periksa data gedung dan jurusan.");
                }

                $availableRooms = $roomsByMajor[$majorName];
                $roomIndex = $roomIndexes[$class->id] ?? null;

                if ($roomIndex === null) {
                    $roomIndex = $availableRooms->search(
                        fn (Room $room) => !in_array($room->id, $roomIndexes, true)
                    );

                    if ($roomIndex === false) {
                        throw new RuntimeException("Jumlah ruangan untuk jurusan {$majorName} tidak mencukupi untuk menempatkan seluruh kelas tanpa bentrok.");
                    }

                    $roomIndexes[$class->id] = $availableRooms[$roomIndex]->id;
                }

                $roomId = $roomIndexes[$class->id];
                $subjects = $subjectsByProgram[$programCode] ?? ['Pembelajaran Produktif'];
                $subject = $subjects[($day - 1) % count($subjects)];

                foreach ($slots as $slotIndex => [$startTime, $endTime]) {
                    RoomSchedule::updateOrCreate(
                        [
                            'class_id' => $class->id,
                            'day_of_week' => $day,
                            'semester' => $semester,
                            'academic_year' => $academicYear,
                            'start_date' => $startDate,
                            'start_time' => $startTime,
                        ],
                        [
                            'room_id' => $roomId,
                            'end_date' => $endDate,
                            'end_time' => $endTime,
                            'subject' => $subjects[($day + $slotIndex - 1) % count($subjects)],
                        ]
                    );
                }
            }
        }
    }
}

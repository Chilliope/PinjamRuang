<?php

namespace Database\Seeders;

use App\Models\Building;
use App\Models\Major;
use App\Models\Room;
use App\Models\RoomRequest;
use App\Models\SchoolClass;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');

        /*
        |--------------------------------------------------------------------------
        | 1. MAJORS
        |--------------------------------------------------------------------------
        */

        $majorNames = [
            'Teknik Komputer dan Informatika',
            'Teknik Elektro',
            'Teknik Mesin',
            'Teknik Bangunan',
            'Teknik Otomotif',
            'Bisnis dan Manajemen',
            'Pariwisata',
            'Seni dan Industri Kreatif',
        ];

        $majors = [];

        foreach ($majorNames as $name) {
            $majors[$name] = Major::firstOrCreate([
                'major' => $name,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | 2. STUDY PROGRAMS
        |--------------------------------------------------------------------------
        */

        $programData = [
            ['study_program' => 'Rekayasa Perangkat Lunak', 'code' => 'RPL'],
            ['study_program' => 'Teknik Komputer dan Jaringan', 'code' => 'TKJ'],
            ['study_program' => 'Multimedia', 'code' => 'MM'],
            ['study_program' => 'Teknik Instalasi Tenaga Listrik', 'code' => 'TITL'],
            ['study_program' => 'Teknik Pemesinan', 'code' => 'TPM'],
            ['study_program' => 'Desain Pemodelan dan Informasi Bangunan', 'code' => 'DPIB'],
            ['study_program' => 'Teknik Kendaraan Ringan', 'code' => 'TKR'],
            ['study_program' => 'Akuntansi', 'code' => 'AKL'],
            ['study_program' => 'Perhotelan', 'code' => 'PH'],
            ['study_program' => 'Desain Komunikasi Visual', 'code' => 'DKV'],
        ];

        $programs = [];

        foreach ($programData as $data) {
            $programs[$data['code']] = StudyProgram::firstOrCreate(
                ['code' => $data['code']],
                ['study_program' => $data['study_program']]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 3. BUILDINGS
        |--------------------------------------------------------------------------
        */

        $buildingData = [
            ['building' => 'Gedung A', 'major' => 'Teknik Komputer dan Informatika'],
            ['building' => 'Gedung B', 'major' => 'Teknik Komputer dan Informatika'],
            ['building' => 'Gedung C', 'major' => 'Teknik Elektro'],
            ['building' => 'Gedung D', 'major' => 'Teknik Mesin'],
            ['building' => 'Gedung E', 'major' => 'Teknik Bangunan'],
            ['building' => 'Gedung F', 'major' => 'Teknik Otomotif'],
            ['building' => 'Gedung G', 'major' => 'Bisnis dan Manajemen'],
            ['building' => 'Gedung H', 'major' => 'Pariwisata'],
            ['building' => 'Gedung I', 'major' => 'Seni dan Industri Kreatif'],
            ['building' => 'Gedung J', 'major' => 'Teknik Komputer dan Informatika'],
            ['building' => 'Gedung K', 'major' => 'Teknik Elektro'],
            ['building' => 'Gedung L', 'major' => 'Bisnis dan Manajemen'],
        ];

        $buildings = [];

        foreach ($buildingData as $data) {
            $buildings[$data['building']] = Building::firstOrCreate(
                [
                    'building' => $data['building'],
                    'major_id' => $majors[$data['major']]->id,
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 4. CLASSES
        |--------------------------------------------------------------------------
        */

        $classes = [];

        $classNames = ['X', 'XI'];

        foreach ($programs as $program) {
            foreach ($classNames as $semesterIndex => $className) {
                $semester = $semesterIndex + 1;

                $class = SchoolClass::firstOrCreate([
                    'semester' => $semester,
                    'study_program_id' => $program->id,
                    'name' => $className . ' ' . $program->code,
                ]);

                $classes[] = $class;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 5. SUPER ADMIN
        |--------------------------------------------------------------------------
        */

        $superAdmin = User::updateOrCreate(
            ['email' => 'superadmin@pinjamruang.test'],
            [
                'fullname' => 'Super Administrator',
                'password' => $password,
                'role' => 'super_admin',
                'class_id' => null,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | 6. ADMIN USERS
        |--------------------------------------------------------------------------
        */

        $adminData = [
            [
                'fullname' => 'Andi Pratama',
                'email' => 'admin1@pinjamruang.test',
            ],
            [
                'fullname' => 'Siti Rahmawati',
                'email' => 'admin2@pinjamruang.test',
            ],
            [
                'fullname' => 'Budi Santoso',
                'email' => 'admin3@pinjamruang.test',
            ],
        ];

        $admins = [];

        foreach ($adminData as $data) {
            $admins[] = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'fullname' => $data['fullname'],
                    'password' => $password,
                    'role' => 'admin',
                    'class_id' => null,
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 7. STUDENT USERS
        |--------------------------------------------------------------------------
        */

        $studentNames = [
            'Muhammad Rizky',
            'Aulia Putri',
            'Dimas Saputra',
            'Nadia Safitri',
            'Fajar Ramadhan',
            'Intan Permata',
            'Rafi Maulana',
            'Citra Lestari',
            'Rizal Akbar',
            'Anisa Fitriani',
        ];

        $students = [];

        foreach ($studentNames as $index => $name) {
            $number = $index + 1;

            $student = User::updateOrCreate(
                ['email' => "student{$number}@pinjamruang.test"],
                [
                    'fullname' => $name,
                    'password' => $password,
                    'role' => 'student',
                    'class_id' => $classes[$index]->id,
                ]
            );

            $students[] = $student;
        }

        /*
        |--------------------------------------------------------------------------
        | 8. ADMIN BUILDING ASSIGNMENTS
        |--------------------------------------------------------------------------
        */

        $buildingList = array_values($buildings);

        foreach ($admins as $index => $admin) {
            $assignedBuildings = [];

            // Setiap admin mendapatkan empat gedung.
            for ($i = 0; $i < 4; $i++) {
                $buildingIndex = ($index * 4 + $i) % count($buildingList);

                $assignedBuildings[] = $buildingList[$buildingIndex]->id;
            }

            $admin->buildings()->sync($assignedBuildings);
        }

        /*
        |--------------------------------------------------------------------------
        | 9. ROOMS
        |--------------------------------------------------------------------------
        */

        $roomNames = [
            'Ruang Kelas 1',
            'Ruang Kelas 2',
            'Laboratorium 1',
            'Laboratorium 2',
            'Ruang Rapat',
        ];

        $rooms = [];

        foreach ($buildingList as $building) {
            foreach ($roomNames as $roomName) {
                $room = Room::firstOrCreate([
                    'room' => $roomName,
                    'building_id' => $building->id,
                ]);

                $rooms[] = $room;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 10. ROOM REQUESTS
        |--------------------------------------------------------------------------
        */

        $requestData = [
            [
                'days' => 1,
                'status' => 'pending',
                'reason' => 'Kegiatan diskusi kelompok.',
            ],
            [
                'days' => 2,
                'status' => 'approved',
                'reason' => 'Praktik pembelajaran tambahan.',
            ],
            [
                'days' => 3,
                'status' => 'rejected',
                'reason' => 'Kegiatan rapat organisasi siswa.',
            ],
            [
                'days' => 4,
                'status' => 'approved',
                'reason' => 'Persiapan presentasi proyek.',
            ],
            [
                'days' => 5,
                'status' => 'pending',
                'reason' => 'Belajar kelompok menjelang ujian.',
            ],
            [
                'days' => 6,
                'status' => 'approved',
                'reason' => 'Pelaksanaan kegiatan ekstrakurikuler.',
            ],
            [
                'days' => 7,
                'status' => 'rejected',
                'reason' => 'Penggunaan ruangan untuk latihan.',
            ],
            [
                'days' => 8,
                'status' => 'pending',
                'reason' => 'Kegiatan pengerjaan tugas kelompok.',
            ],
            [
                'days' => 9,
                'status' => 'approved',
                'reason' => 'Kegiatan praktik komputer.',
            ],
            [
                'days' => 10,
                'status' => 'pending',
                'reason' => 'Diskusi persiapan lomba.',
            ],
            [
                'days' => 11,
                'status' => 'approved',
                'reason' => 'Kegiatan presentasi hasil proyek.',
            ],
            [
                'days' => 12,
                'status' => 'rejected',
                'reason' => 'Kegiatan latihan presentasi.',
            ],
            [
                'days' => 13,
                'status' => 'pending',
                'reason' => 'Belajar kelompok.',
            ],
            [
                'days' => 14,
                'status' => 'approved',
                'reason' => 'Kegiatan organisasi sekolah.',
            ],
            [
                'days' => 15,
                'status' => 'pending',
                'reason' => 'Persiapan demonstrasi produk.',
            ],
            [
                'days' => 16,
                'status' => 'approved',
                'reason' => 'Praktik penggunaan perangkat komputer.',
            ],
            [
                'days' => 17,
                'status' => 'rejected',
                'reason' => 'Kegiatan pertemuan kelompok.',
            ],
            [
                'days' => 18,
                'status' => 'pending',
                'reason' => 'Pengerjaan proyek akhir semester.',
            ],
            [
                'days' => 19,
                'status' => 'approved',
                'reason' => 'Kegiatan pelatihan siswa.',
            ],
            [
                'days' => 20,
                'status' => 'pending',
                'reason' => 'Diskusi tugas mata pelajaran.',
            ],
            [
                'days' => 21,
                'status' => 'approved',
                'reason' => 'Kegiatan simulasi presentasi.',
            ],
            [
                'days' => 22,
                'status' => 'rejected',
                'reason' => 'Penggunaan ruang untuk kegiatan kelompok.',
            ],
            [
                'days' => 23,
                'status' => 'pending',
                'reason' => 'Persiapan kegiatan kelas.',
            ],
            [
                'days' => 24,
                'status' => 'approved',
                'reason' => 'Kegiatan pembelajaran mandiri.',
            ],
            [
                'days' => 25,
                'status' => 'pending',
                'reason' => 'Kegiatan diskusi proyek.',
            ],
        ];

        foreach ($requestData as $index => $data) {
            $student = $students[$index % count($students)];
            $room = $rooms[$index % count($rooms)];

            $date = now()->addDays($data['days'])->toDateString();

            $reviewedBy = $data['status'] === 'pending'
                ? null
                : $admins[$index % count($admins)]->id;

            RoomRequest::updateOrCreate(
                [
                    'user_id' => $student->id,
                    'room_id' => $room->id,
                    'date' => $date,
                    'start_time' => '09:00:00',
                ],
                [
                    'reason' => $data['reason'],
                    'start_time' => '09:00:00',
                    'end_time' => '11:00:00',
                    'status' => $data['status'],
                    'admin_feedback' => match ($data['status']) {
                        'approved' => 'Pengajuan disetujui.',
                        'rejected' => 'Ruangan tidak tersedia pada waktu tersebut.',
                        default => null,
                    },
                    'reviewed_by' => $reviewedBy,
                ]
            );
        }
        /*
        |--------------------------------------------------------------------------
        | 11. ROOM SCHEDULES
        |--------------------------------------------------------------------------
        */

        $this->call(RoomScheduleSeeder::class);
    }
}

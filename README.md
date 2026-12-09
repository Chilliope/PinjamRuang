# PinjamRuang

**PinjamRuang** adalah aplikasi web untuk mengelola peminjaman ruangan sekolah/kampus. Aplikasi menyediakan katalog ruangan, pengajuan peminjaman oleh mahasiswa, verifikasi oleh Admin Gedung, serta pengelolaan data master oleh Super Admin.

> Dokumentasi ini menjelaskan implementasi pada branch `features`. Branch default repository tetap `dev`.

## Daftar Isi
- [Gambaran Umum](#gambaran-umum)
- [Teknologi](#teknologi)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi dan Menjalankan Aplikasi](#instalasi-dan-menjalankan-aplikasi)
- [Akun Demo](#akun-demo)
- [Role dan Hak Akses](#role-dan-hak-akses)
- [Panduan Mahasiswa](#panduan-mahasiswa)
- [Panduan Admin Gedung](#panduan-admin-gedung)
- [Panduan Super Admin](#panduan-super-admin)
- [Status Pengajuan](#status-pengajuan)
- [Aturan dan Validasi Sistem](#aturan-dan-validasi-sistem)
- [Struktur Data Utama](#struktur-data-utama)
- [Perintah Pengembangan](#perintah-pengembangan)
- [Troubleshooting](#troubleshooting)
- [Catatan Keamanan](#catatan-keamanan)

## Gambaran Umum
PinjamRuang membantu proses peminjaman ruangan secara terpusat. Alur umumnya:
1. Super Admin menyiapkan data jurusan, program studi, kelas, gedung, ruangan, dan akun.
2. Mahasiswa masuk, mencari ruangan, lalu mengirim pengajuan dengan tanggal, jam, dan alasan.
3. Admin Gedung memeriksa pengajuan untuk gedung yang menjadi tanggung jawabnya.
4. Admin menyetujui atau menolak pengajuan. Penolakan wajib disertai alasan.
5. Mahasiswa memeriksa hasilnya pada halaman riwayat pengajuan.

**Penting:** pengajuan yang baru dikirim berstatus *Menunggu* dan ikut menahan slot waktu agar tidak diajukan pengguna lain. Ruangan juga dapat memiliki jadwal akademik berulang yang otomatis menutup slot pada hari dan periode yang ditentukan.

## Teknologi
- PHP `^8.3`
- Laravel `^13.17`
- Laravel Blade
- Tailwind CSS
- Vite
- Database yang didukung Laravel (contoh konfigurasi di bawah menggunakan MySQL)

## Persyaratan Sistem
- PHP 8.3 atau versi yang memenuhi constraint proyek.
- Composer.
- Node.js dan npm.
- MySQL jika menggunakan konfigurasi MySQL.
- Git.

Pastikan ekstensi PHP yang dibutuhkan Laravel aktif, termasuk `openssl`, `pdo_mysql`, `mbstring`, `tokenizer`, `xml`, `ctype`, dan `fileinfo`.

## Instalasi dan Menjalankan Aplikasi
### 1. Clone repository
```bash
git clone https://github.com/Chilliope/PinjamRuang.git
cd PinjamRuang
```

### 2. Gunakan branch aplikasi
Branch default saat ini adalah `dev`. Untuk memakai kode yang menjadi acuan dokumentasi:
```bash
git switch features
git pull origin features
```

### 3. Install dependency PHP
```bash
composer install
```

### 4. Install dependency frontend
```bash
npm install
```

### 5. Siapkan file environment
Salin `.env.example` menjadi `.env`.
```powershell
Copy-Item .env.example .env
```
Pada Command Prompt Windows gunakan `copy .env.example .env`; pada Linux/macOS gunakan `cp .env.example .env`.

Buat application key:
```bash
php artisan key:generate
```

### 6. Konfigurasi database
Buat database kosong, misalnya `pinjamruang`, melalui phpMyAdmin atau MySQL CLI. Pada `.env`, atur:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pinjamruang
DB_USERNAME=root
DB_PASSWORD=
```
Sesuaikan nama database, username, dan password dengan konfigurasi MySQL lokal. Contoh tersebut mengasumsikan user `root` tanpa password.

### 7. Jalankan migration dan seeder
```bash
php artisan migrate --seed
```
Perintah ini membuat tabel dan mengisi data contoh: jurusan, program studi, kelas, gedung, ruangan, akun demo, penugasan gedung Admin, serta contoh pengajuan.

**Peringatan:** jangan menjalankan `php artisan migrate:fresh --seed` pada database yang berisi data penting. Perintah tersebut menghapus tabel sebelum membuat ulang database.

### 8. Jalankan frontend dan server
Untuk mode pengembangan, buka terminal pertama:
```bash
npm run dev
```
Biarkan proses tersebut berjalan. Di terminal kedua jalankan:
```bash
php artisan serve
```
Buka http://127.0.0.1:8000 di browser.

Jika ingin menggunakan asset hasil build, jalankan `npm run build` setelah dependency terpasang, lalu jalankan server Laravel.

### 9. Menjalankan kembali aplikasi
Setiap kali ingin menggunakan aplikasi dalam mode pengembangan, jalankan `npm run dev` dan `php artisan serve` pada dua terminal terpisah. Hentikan proses dengan `Ctrl + C`.

## Akun Demo
Seeder `DatabaseSeeder` menyediakan akun demo berikut. Semua akun demo menggunakan password awal yang sama:

**Password:** `password123`

| Role | Email |
|---|---|
| Super Admin | `superadmin@pinjamruang.test` |
| Admin 1 | `admin1@pinjamruang.test` |
| Admin 2 | `admin2@pinjamruang.test` |
| Admin 3 | `admin3@pinjamruang.test` |
| Mahasiswa 1 | `student1@pinjamruang.test` |
| Mahasiswa 2 | `student2@pinjamruang.test` |
| Mahasiswa 3 | `student3@pinjamruang.test` |
| Mahasiswa 4–10 | `student4@pinjamruang.test` sampai `student10@pinjamruang.test` |

Akun tersebut hanya untuk pengujian lokal. Ganti password dan jangan gunakan akun demo pada server publik.

## Role dan Hak Akses
| Role | Fokus | Hak Akses |
|---|---|---|
| Super Admin | Pengelolaan sistem | Mengelola data master, pengguna, gedung, serta seluruh data ruangan |
| Admin Gedung | Operasional gedung | Melihat dan memproses pengajuan untuk gedung tugasnya serta mengelola ruangan pada gedung tersebut |
| Mahasiswa | Pengajuan peminjaman | Melihat katalog, mengirim pengajuan, melihat riwayat, dan membatalkan pengajuan yang masih menunggu |

### Login dan Logout
1. Buka alamat aplikasi.
2. Masukkan email dan password akun.
3. Klik **Masuk**. Sistem mengarahkan pengguna ke dashboard sesuai role.
4. Untuk mengakhiri sesi, gunakan tombol **Logout/Keluar** pada navigasi.

Jika kredensial tidak cocok, halaman login menampilkan pesan bahwa email atau password salah.

## Panduan Mahasiswa
### 1. Membuka Dashboard
Setelah login dengan role Mahasiswa, dashboard Mahasiswa ditampilkan. Gunakan navigasi untuk membuka katalog ruangan atau riwayat peminjaman.

### 2. Melihat Katalog Ruangan
1. Buka menu **Ruangan/Katalog Ruangan**.
2. Lihat daftar ruangan beserta informasi gedung dan jurusannya.
3. Gunakan kolom pencarian untuk mencari berdasarkan nama ruangan, gedung, atau jurusan.
4. Pilih ruangan yang ingin diajukan.
5. Klik **Ajukan Peminjaman**.

Pencarian hanya membantu menemukan data ruangan; hasil pencarian bukan jaminan bahwa jadwal ruangan kosong.

### 3. Mengirim Pengajuan
Isi formulir pengajuan:
| Kolom | Keterangan |
|---|---|
| Tanggal | Tanggal penggunaan; tidak boleh tanggal lampau |
| Jam Mulai | Waktu mulai penggunaan |
| Jam Selesai | Waktu selesai dan harus setelah jam mulai |
| Alasan Peminjaman | Tujuan kegiatan dan informasi pendukung; maksimal 1.000 karakter |

Langkah:
1. Pastikan nama ruangan benar.
2. Tentukan tanggal, jam mulai, dan jam selesai.
3. Tuliskan alasan penggunaan ruangan dengan jelas.
4. Periksa kembali isian lalu klik **Kirim Pengajuan**.
5. Jika validasi berhasil, pengajuan tersimpan dengan status **Menunggu**.

Jika sudah ada peminjaman **Disetujui** pada ruangan dan tanggal yang sama dengan rentang waktu bertabrakan, sistem menolak pengajuan dan meminta waktu lain.

### 4. Melihat Riwayat
1. Buka menu **Riwayat Peminjaman/Pengajuan Saya**.
2. Daftar pengajuan milik akun yang sedang login ditampilkan.
3. Periksa ruangan, gedung, tanggal, jam, alasan, dan status.
4. Pada pengajuan yang ditolak, baca feedback/alasan Admin pada detail riwayat.

Setiap Mahasiswa hanya dapat melihat pengajuannya sendiri.

### 5. Membatalkan Pengajuan
Pembatalan hanya tersedia untuk status **Menunggu**:
1. Buka **Riwayat Peminjaman**.
2. Temukan pengajuan yang masih Menunggu.
3. Klik tombol **Batalkan** dan konfirmasikan bila diminta.
4. Status berubah menjadi **Dibatalkan**.

Pengajuan yang sudah disetujui atau ditolak tidak dapat dibatalkan melalui fitur ini.

## Panduan Admin Gedung
Admin bertugas memantau pengajuan dan mengelola ruangan pada gedung yang ditugaskan kepadanya.

### 1. Dashboard Admin
Dashboard menampilkan ringkasan pengajuan berdasarkan status serta akses cepat ke pengajuan dan pengelolaan ruangan.

### 2. Melihat Daftar Pengajuan
1. Buka menu **Pengajuan Ruangan**.
2. Daftar pengajuan untuk gedung yang ditugaskan kepada akun Admin akan ditampilkan.
3. Gunakan filter **Semua Status**, **Menunggu**, **Disetujui**, atau **Ditolak**.
4. Pilih pengajuan untuk membuka detail.

Admin tidak otomatis dapat melihat pengajuan dari seluruh gedung. Super Admin harus menetapkan gedung pada akun Admin.

### 3. Memeriksa Detail
Periksa identitas Mahasiswa dan kelas, ruangan dan gedung, tanggal, rentang waktu, alasan peminjaman, serta status pengajuan.

### 4. Menyetujui Pengajuan
1. Buka detail pengajuan berstatus **Menunggu**.
2. Periksa informasi pemohon dan jadwal.
3. Pilih **Setujui Pengajuan**.
4. Isi feedback bila diperlukan.
5. Kirim keputusan. Status berubah menjadi **Disetujui**.

Pengajuan yang sudah diproses tidak dapat diproses ulang dari halaman tersebut.

### 5. Menolak Pengajuan
1. Buka detail pengajuan berstatus **Menunggu**.
2. Pilih **Tolak Pengajuan**.
3. Isi alasan penolakan. Kolom feedback wajib diisi dan maksimal 500 karakter.
4. Kirim keputusan. Status berubah menjadi **Ditolak**.

Feedback penolakan dapat dibaca Mahasiswa pada riwayat/detail pengajuan.

### 6. Mengelola Ruangan
Admin hanya dapat mengelola ruangan pada gedung yang ditugaskan.

**Menambah:** buka **Kelola Ruangan** → **Tambah Ruangan** → isi nama ruangan → pilih gedung yang dikelola → simpan.

**Mengubah:** cari ruangan → klik edit → ubah nama atau gedung (hanya gedung yang ditugaskan) → simpan. Gedung ruangan tidak dapat dipindahkan jika ruangan sudah memiliki riwayat pengajuan.

**Menghapus:** klik hapus dan konfirmasikan. Ruangan yang memiliki riwayat pengajuan tidak dapat dihapus.

### 7. Batas Akses Admin
- Hanya dapat meninjau pengajuan dari gedung yang ditugaskan.
- Hanya dapat mengelola ruangan pada gedung yang ditugaskan.
- Hanya dapat memutuskan pengajuan yang masih Menunggu.
- Wajib memberi alasan saat menolak pengajuan.

## Panduan Super Admin
Super Admin mengelola konfigurasi dan data utama. Untuk instalasi baru, siapkan data master sebelum akun dipakai.

### 1. Dashboard Super Admin
Dashboard menyediakan ringkasan akun dan akses ke modul pengelolaan data.

### 2. Mengelola Jurusan
1. Buka menu **Jurusan** lalu klik **Tambah Jurusan**.
2. Masukkan nama jurusan dan simpan.
3. Gunakan edit untuk memperbarui data.
4. Hapus hanya jika jurusan tidak lagi digunakan gedung.

Jurusan tidak dapat dihapus selama masih mempunyai gedung terkait.

### 3. Mengelola Program Studi
1. Buka menu **Program Studi** lalu klik **Tambah Program Studi**.
2. Isi nama Program Studi dan kode singkat (contoh `RPL`).
3. Simpan. Kode Program Studi harus unik.
4. Gunakan edit untuk memperbarui data.

### 4. Mengelola Kelas
1. Buka menu **Kelas** lalu klik **Tambah Kelas**.
2. Isi nama kelas (contoh `X RPL 1`), semester, dan pilih Program Studi.
3. Simpan.

Kelas tidak dapat dihapus jika masih digunakan akun pengguna.

### 5. Mengelola Gedung
1. Buka menu **Gedung** lalu klik **Tambah Gedung**.
2. Isi nama gedung dan pilih jurusan terkait.
3. Simpan.

Gedung tidak dapat dihapus apabila masih memiliki ruangan.

### 6. Mengelola Ruangan
1. Buka menu **Ruangan** lalu klik **Tambah Ruangan**.
2. Isi nama ruangan dan pilih gedung.
3. Simpan.

Super Admin dapat mengelola ruangan di seluruh gedung. Ruangan yang memiliki riwayat pengajuan tidak dapat dihapus.

### 7. Mengelola Pengguna
Modul **Pengguna** digunakan untuk membuat, mencari, mengubah, dan menghapus akun Admin serta Mahasiswa.

**Membuat akun:**
1. Buka **Pengguna** → **Tambah Pengguna**.
2. Isi nama lengkap, email unik, dan password awal (minimal 8 karakter).
3. Pilih role.
4. Untuk Mahasiswa, pilih kelas (wajib). Untuk Admin, pilih satu atau lebih gedung yang dikelola (wajib).
5. Simpan.

Akun Super Admin tidak dibuat melalui form pengguna biasa pada implementasi saat ini.

**Mengubah akun:** cari pengguna → klik edit → perbarui nama/email/role dan kelas atau penugasan gedung → simpan. Kolom password dapat dikosongkan jika tidak ingin menggantinya.

Jika role berubah menjadi Mahasiswa, penugasan gedung Admin dilepas. Jika role berubah menjadi Admin, tentukan gedung yang dikelolanya.

**Menghapus akun:** klik hapus dan konfirmasikan. Akun Super Admin tidak dapat dihapus melalui modul ini. Pengguna yang memiliki riwayat pengajuan juga tidak dapat dihapus.

### 8. Urutan Konfigurasi yang Disarankan
1. Tambahkan Jurusan.
2. Tambahkan Program Studi.
3. Tambahkan Kelas dan hubungkan dengan Program Studi.
4. Tambahkan Gedung dan hubungkan dengan Jurusan.
5. Tambahkan Ruangan dan hubungkan dengan Gedung.
6. Buat akun Admin dan tetapkan gedung yang dikelolanya.
7. Buat akun Mahasiswa dan tetapkan kelasnya.
8. Minta pengguna login dengan akun masing-masing.

Seeder demo sudah membuat data contoh untuk membantu pengujian awal.

## Status Pengajuan
| Status | Arti | Keterangan |
|---|---|---|
| `pending` / Menunggu | Pengajuan baru | Menunggu keputusan Admin; Mahasiswa masih dapat membatalkan |
| `approved` / Disetujui | Pengajuan diterima | Penggunaan ruangan dijadwalkan sesuai tanggal dan jam |
| `rejected` / Ditolak | Pengajuan ditolak | Feedback penolakan dapat dilihat Mahasiswa |
| `canceled` / Dibatalkan | Mahasiswa membatalkan | Tidak lagi menunggu keputusan |

Nilai status di database menggunakan istilah Inggris, sedangkan antarmuka menampilkan label yang lebih mudah dipahami.

## Aturan dan Validasi Sistem
- Tanggal peminjaman wajib diisi dan tidak boleh sebelum hari ini.
- Jam mulai dan jam selesai wajib diisi; jam selesai harus setelah jam mulai.
- Alasan peminjaman wajib diisi dan maksimal 1.000 karakter.
- Feedback penolakan wajib diisi dan maksimal 500 karakter.
- Pemeriksaan ketersediaan mencakup jadwal akademik berulang serta pengajuan **Menunggu** dan **Disetujui** pada ruangan dan rentang waktu yang sama.
- Pengajuan **Menunggu** menahan slot waktu agar tidak terjadi beberapa permohonan bertabrakan.
- Admin tidak dapat membuat jadwal akademik baru yang bertabrakan dengan pengajuan peminjaman aktif.
- Admin hanya dapat mengakses gedung yang ditugaskan.
- Mahasiswa hanya dapat melihat dan membatalkan pengajuan miliknya sendiri.
- Pengajuan yang sudah diproses tidak dapat diputuskan ulang melalui alur Admin.
- Ruangan yang memiliki riwayat pengajuan tidak dapat dihapus.
- Gedung yang masih memiliki ruangan tidak dapat dihapus.
- Jurusan yang masih digunakan gedung tidak dapat dihapus.
- Kelas yang masih digunakan pengguna tidak dapat dihapus.

## Struktur Data Utama
| Entitas | Fungsi |
|---|---|
| `majors` | Menyimpan jurusan |
| `study_programs` | Menyimpan program studi dan kodenya |
| `classes` | Menyimpan kelas, semester, dan program studi |
| `buildings` | Menyimpan gedung dan jurusan terkait |
| `rooms` | Menyimpan ruangan pada gedung |
| `users` | Menyimpan akun, password terenkripsi, dan role |
| `user_buildings` | Menghubungkan Admin dengan gedung yang dikelolanya |
| `room_requests` | Menyimpan pengajuan, jadwal, alasan, status, feedback, dan pemeriksa |
| `room_schedules` | Menyimpan jadwal akademik berulang berdasarkan ruangan, kelas, hari, waktu, dan periode semester |

## Perintah Pengembangan
| Kebutuhan | Perintah |
|---|---|
| Menjalankan server Laravel | `php artisan serve` |
| Menjalankan Vite | `npm run dev` |
| Build asset frontend | `npm run build` |
| Menjalankan migration | `php artisan migrate` |
| Mengisi data demo | `php artisan db:seed` |
| Migration + seeder | `php artisan migrate --seed` |
| Melihat daftar route | `php artisan route:list` |
| Membersihkan cache konfigurasi | `php artisan config:clear` |
| Menjalankan test | `php artisan test` |
| Memeriksa versi Laravel | `php artisan --version` |

## Troubleshooting
### Error koneksi database
- Pastikan service MySQL berjalan dan database sudah dibuat.
- Periksa `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` pada `.env`.
- Setelah mengubah konfigurasi, jalankan `php artisan config:clear`.

### Error application key
Jalankan `php artisan key:generate`.

### Tabel belum tersedia
Jalankan `php artisan migrate --seed` setelah memastikan `.env` mengarah ke database yang benar.

### CSS/JavaScript tidak tampil
Jalankan `npm install`, lalu `npm run dev` untuk mode pengembangan atau `npm run build` untuk membuat asset produksi.

### Composer dependency bermasalah
Pastikan versi PHP sesuai constraint proyek (`^8.3`), lalu jalankan `composer install`.

### Tidak bisa membuka halaman sesuai role
- Pastikan akun berhasil login dan nilai role sesuai (`super_admin`, `admin`, atau `student`).
- Pastikan Admin sudah mendapat penugasan gedung.
- Pastikan Mahasiswa sudah mempunyai kelas.
- Logout lalu login kembali setelah role atau penugasan akun diubah.

### Pengajuan tidak bisa dikirim
Periksa tanggal, jam mulai, jam selesai, alasan, dan jadwal yang sudah disetujui. Tanggal lampau, jam selesai yang tidak setelah jam mulai, atau bentrok dengan jadwal yang sudah disetujui akan ditolak.

## Catatan Keamanan
- Jangan gunakan password demo pada server produksi.
- Ganti password awal setiap akun setelah instalasi/demo.
- Jangan commit file `.env` ke repository.
- Jangan membagikan database yang berisi password atau informasi akun asli.
- Gunakan HTTPS dan atur `APP_DEBUG=false` pada lingkungan produksi.
- Gunakan kredensial database yang kuat dan batasi aksesnya.
- Backup database sebelum migration yang mengubah struktur atau reset data.

---

## Lisensi
Lisensi proyek mengikuti ketentuan yang ditetapkan pemilik repository.

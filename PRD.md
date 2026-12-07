# PRD — Aplikasi Absensi Karyawan Outsourcing

**Nama Proyek:** OS Attendance System  
**Platform:** Web Application  
**Backend:** Laravel PHP  
**Database:** MySQL  
**Timezone:** Asia/Jakarta  
**Bahasa:** Indonesia

---

## 1. Project Overview

Aplikasi OS Attendance System merupakan aplikasi web sederhana untuk mencatat kehadiran karyawan outsourcing berdasarkan lokasi penempatan (*site*).

Aplikasi memungkinkan karyawan melakukan absensi masuk dan pulang, sedangkan administrator dapat mengelola data karyawan, site, serta memantau riwayat dan rekap absensi.

## 2. Tujuan Aplikasi

1. Mempermudah pencatatan kehadiran karyawan outsourcing.
2. Menghindari pencatatan absensi ganda.
3. Mempermudah monitoring kehadiran berdasarkan site.
4. Menyediakan riwayat dan rekap absensi yang mudah diakses.
5. Mengurangi pencatatan absensi secara manual.

## 3. Tech Stack

| Komponen | Teknologi |
|---|---|
| Backend | Laravel 12 / versi stabil yang kompatibel |
| Programming Language | PHP 8.2+ |
| Database | MySQL 8 |
| Frontend | Blade Template |
| CSS Framework | Bootstrap 5 |
| JavaScript | Vanilla JavaScript |
| Icons | Bootstrap Icons |
| Authentication | Laravel Authentication |
| Date & Time | Carbon |
| Timezone | Asia/Jakarta |

Gunakan arsitektur Laravel MVC dan Blade agar aplikasi sederhana, mudah dipelihara, dan mudah di-deploy ke hosting.

## 4. User Roles

### Administrator

Memiliki akses untuk:
- Melihat dashboard.
- Mengelola data karyawan.
- Mengelola data site.
- Melihat seluruh riwayat absensi.
- Memfilter rekap berdasarkan tanggal dan site.
- Melihat detail absensi.

### Karyawan

Memiliki akses untuk:
- Memilih nama dari daftar karyawan.
- Melihat informasi site penempatan.
- Melakukan absensi masuk.
- Melakukan absensi pulang.
- Melihat status absensi hari ini.

Untuk versi awal, karyawan dapat melakukan absensi melalui halaman publik tanpa login. Administrator tetap menggunakan autentikasi.

## 5. Functional Requirements

### 5.1 Manajemen Site

Administrator dapat:
- Menambahkan site.
- Mengedit site.
- Menghapus site jika tidak memiliki relasi data yang menghalangi.
- Melihat daftar site.

Struktur data:
- ID Site
- Nama Site
- Alamat Site
- Status Aktif

### 5.2 Manajemen Karyawan

Administrator dapat melakukan CRUD data karyawan.

Struktur data:
- ID Karyawan
- Nama Lengkap
- Site Penempatan
- Status Aktif

Contoh data karyawan:

| ID Karyawan | Nama | Site |
|---|---|---|
| OS001 | Andi Saputra | Site Surabaya |
| OS002 | Budi Santoso | Site Surabaya |
| OS003 | Citra Lestari | Site Surabaya |
| OS004 | Deni Pratama | Site Sidoarjo |
| OS005 | Eka Putri | Site Sidoarjo |

Gunakan minimal 5 data karyawan fiktif dan 2 site melalui Laravel Seeder.

### 5.3 Absensi Masuk

Karyawan melakukan langkah berikut:

1. Membuka halaman absensi.
2. Memilih nama dari daftar karyawan aktif.
3. Sistem menampilkan ID dan site penempatan.
4. Karyawan menekan tombol **Absen Masuk**.
5. Sistem mencatat tanggal dan waktu secara otomatis.
6. Sistem menampilkan notifikasi keberhasilan.

Ketentuan:
- Satu karyawan hanya boleh melakukan satu kali absensi masuk per hari.
- Waktu dicatat menggunakan waktu server.
- Tidak boleh memasukkan waktu secara manual.

### 5.4 Absensi Pulang

Alur:
1. Karyawan memilih nama.
2. Sistem memeriksa status absensi hari ini.
3. Karyawan menekan tombol **Absen Pulang**.
4. Sistem mencatat waktu pulang otomatis.
5. Sistem menampilkan notifikasi berhasil.

Ketentuan:
- Karyawan harus memiliki absensi masuk terlebih dahulu.
- Karyawan hanya boleh absen pulang satu kali per hari.
- Waktu pulang tidak boleh lebih awal dari waktu masuk.
- Absensi pulang tidak dapat dilakukan jika belum ada absensi masuk.

### 5.5 Validasi Absensi

Terapkan validasi pada backend, bukan hanya frontend.

Aturan:

| Kondisi | Hasil |
|---|---|
| Absen masuk pertama | Berhasil |
| Absen masuk kedua | Ditolak |
| Absen pulang tanpa masuk | Ditolak |
| Absen pulang pertama | Berhasil |
| Absen pulang kedua | Ditolak |
| Jam pulang sebelum masuk | Ditolak |
| Karyawan tidak aktif | Ditolak |

Gunakan kombinasi database unique constraint dan transaksi database untuk mencegah duplikasi akibat request bersamaan.

### 5.6 Riwayat dan Rekap Absensi

Administrator dapat melihat tabel absensi dengan kolom:

- ID Karyawan
- Nama Karyawan
- Site
- Tanggal
- Jam Masuk
- Jam Pulang
- Status Kehadiran

Fitur filter:
- Filter tanggal mulai.
- Filter tanggal akhir.
- Filter berdasarkan site.
- Tombol reset filter.

Tambahkan pagination untuk data yang banyak.

### 5.7 Dashboard Administrator

Dashboard menampilkan:
- Total karyawan aktif.
- Total site.
- Jumlah karyawan sudah absen masuk hari ini.
- Jumlah karyawan sudah absen pulang hari ini.
- Jumlah karyawan belum melakukan absensi masuk.
- Ringkasan absensi berdasarkan site.

### 5.8 Responsive Design

Gunakan Bootstrap 5.

Ketentuan tampilan:
- Desktop: sidebar dan tabel data.
- Mobile: navigasi ringkas dan layout satu kolom.
- Tombol absensi berukuran besar.
- Informasi jam dan status absensi mudah dibaca.
- Gunakan warna status yang konsisten:
  - Hijau: berhasil.
  - Merah: gagal.
  - Kuning: menunggu.
  - Abu-abu: belum tersedia.

## 6. Database Design

Gunakan tiga tabel utama.

### 6.1 Table: sites

| Field | Type |
|---|---|
| id | BIGINT |
| name | VARCHAR(150) |
| address | TEXT, nullable |
| is_active | BOOLEAN |
| created_at | TIMESTAMP |
| updated_at | TIMESTAMP |

### 6.2 Table: employees

| Field | Type |
|---|---|
| id | BIGINT |
| employee_id | VARCHAR(30), unique |
| name | VARCHAR(150) |
| site_id | BIGINT, foreign key |
| is_active | BOOLEAN |
| created_at | TIMESTAMP |
| updated_at | TIMESTAMP |

### 6.3 Table: attendances

| Field | Type |
|---|---|
| id | BIGINT |
| employee_id | BIGINT, foreign key |
| attendance_date | DATE |
| check_in | DATETIME, nullable |
| check_out | DATETIME, nullable |
| created_at | TIMESTAMP |
| updated_at | TIMESTAMP |

Database constraint:
- Unique combination employee_id + attendance_date.
- Foreign key employee_id mengarah ke employees.id.
- Gunakan nullable pada check_in dan check_out.

## 7. Laravel Architecture

Gunakan struktur MVC.

### Models
- Site.php
- Employee.php
- Attendance.php
- User.php

### Controllers
- DashboardController.php
- SiteController.php
- EmployeeController.php
- AttendanceController.php
- AttendanceReportController.php

### Middleware
- auth
- role:admin (jika menggunakan middleware role khusus)

### Routes

**Public Routes:**
- GET /attendance
- GET /attendance/{employee}/status
- POST /attendance/check-in
- POST /attendance/check-out

**Admin Routes:**
- GET /admin/dashboard
- Resource /admin/sites
- Resource /admin/employees
- GET /admin/attendances
- GET /admin/attendances/{attendance}

Seluruh route admin harus dilindungi middleware authentication dan authorization.

## 8. Business Rules

1. Setiap karyawan hanya memiliki satu catatan absensi per tanggal.
2. Tanggal dan jam mengikuti waktu server.
3. Timezone aplikasi adalah Asia/Jakarta.
4. Tanggal absensi ditentukan berdasarkan waktu lokal Asia/Jakarta.
5. Karyawan nonaktif tidak dapat melakukan absensi.
6. Site harus aktif agar karyawan yang ditempatkan di sana dapat melakukan absensi.
7. Jam pulang harus sama atau lebih besar dari jam masuk.
8. Semua validasi wajib dilakukan di backend.
9. Gunakan database transaction untuk proses absensi.
10. Jangan menerima tanggal atau waktu absensi dari input pengguna.

## 9. UI Pages

### Public Pages
1. Halaman absensi.
2. Halaman status absensi hari ini.
3. Halaman notifikasi berhasil atau gagal.

### Admin Pages
1. Login administrator.
2. Dashboard.
3. Data site.
4. Data karyawan.
5. Riwayat absensi.
6. Detail absensi.

## 10. Security Requirements

- Gunakan Laravel CSRF Protection.
- Validasi seluruh input.
- Gunakan Eloquent ORM.
- Terapkan authorization untuk halaman admin.
- Jangan menyimpan password dalam bentuk plain text.
- Hindari mass assignment yang tidak aman.
- Jangan mempercayai employee ID dari frontend tanpa validasi.
- Terapkan rate limiting pada endpoint absensi.
- Pastikan unique constraint database aktif.

## 11. Acceptance Criteria

Aplikasi dinyatakan berhasil apabila:

- [ ] Terdapat minimal 5 karyawan fiktif.
- [ ] Terdapat minimal 2 site.
- [ ] Administrator dapat mengelola site.
- [ ] Administrator dapat mengelola karyawan.
- [ ] Karyawan dapat melakukan absensi masuk.
- [ ] Karyawan dapat melakukan absensi pulang.
- [ ] Waktu tercatat otomatis.
- [ ] Absensi masuk ganda ditolak.
- [ ] Absensi pulang ganda ditolak.
- [ ] Absensi pulang sebelum masuk ditolak.
- [ ] Riwayat absensi dapat ditampilkan.
- [ ] Filter tanggal berfungsi.
- [ ] Filter site berfungsi.
- [ ] Dashboard menampilkan rekap.
- [ ] Aplikasi responsif pada desktop dan mobile.
- [ ] Halaman admin terlindungi autentikasi.

## 12. Testing

Buat Laravel Feature Tests untuk:

1. Absensi masuk berhasil.
2. Absensi masuk ganda gagal.
3. Absensi pulang berhasil.
4. Absensi pulang tanpa masuk gagal.
5. Absensi pulang ganda gagal.
6. Karyawan nonaktif tidak dapat absen.
7. Filter tanggal berhasil.
8. Filter site berhasil.
9. Pengguna tanpa hak akses tidak dapat membuka halaman admin.
10. Request absensi bersamaan tidak menghasilkan data duplikat.

---

# 13. Prompt Implementasi untuk AI Coding Agent

Bertindaklah sebagai Senior Laravel Developer.

Buat aplikasi web bernama **OS Attendance System** berdasarkan seluruh spesifikasi PRD ini.

Ketentuan implementasi:

1. Gunakan Laravel PHP, MySQL, Blade, Bootstrap 5, dan JavaScript.
2. Implementasikan seluruh fitur sesuai PRD.
3. Buat migration, model, controller, middleware, seeder, factory, route, dan Blade views.
4. Buat minimal 5 karyawan fiktif dalam 2 site.
5. Buat akun administrator melalui seeder dengan password yang aman dan dapat dikonfigurasi.
6. Buat tampilan dashboard admin yang modern, bersih, dan responsif.
7. Buat halaman absensi publik dengan dua tombol utama: Absen Masuk dan Absen Pulang.
8. Tampilkan informasi nama karyawan, ID, site, jam masuk, dan jam pulang.
9. Gunakan waktu server dengan timezone Asia/Jakarta.
10. Terapkan validasi absensi di backend dan database.
11. Gunakan database transaction dan unique constraint untuk mencegah duplikasi.
12. Implementasikan filter riwayat berdasarkan tanggal dan site.
13. Tambahkan notifikasi sukses dan error menggunakan Bootstrap Alerts atau Toast.
14. Buat Feature Tests untuk semua aturan bisnis.
15. Pastikan tidak ada error pada migration, seeder, routing, dan proses absensi.

### Design Direction

Gunakan desain dashboard modern dengan karakteristik:
- Minimalis dan profesional.
- Dominasi warna navy, putih, dan biru.
- Sidebar untuk navigasi admin.
- Card statistik pada dashboard.
- Tabel dengan tampilan rapi.
- Tombol absensi yang besar dan mudah digunakan.
- Mobile-first responsive design.

### Development Workflow

Kerjakan secara bertahap:

**Tahap 1:** Inisialisasi project dan konfigurasi database.

**Tahap 2:** Buat migration, model, relasi, factory, dan seeder.

**Tahap 3:** Implementasikan autentikasi dan role administrator.

**Tahap 4:** Implementasikan CRUD site dan karyawan.

**Tahap 5:** Implementasikan fitur absensi masuk dan pulang.

**Tahap 6:** Implementasikan riwayat, filter, dan dashboard.

**Tahap 7:** Implementasikan responsive UI.

**Tahap 8:** Buat dan jalankan automated tests.

**Tahap 9:** Perbaiki seluruh error dan dokumentasikan instalasi.

Jangan hanya membuat mockup atau tampilan frontend. Seluruh fitur harus benar-benar berfungsi dan terhubung ke database MySQL.

### Expected Deliverables

- Source code Laravel lengkap.
- Database migrations.
- Seeder data dummy.
- Akun administrator untuk pengujian.
- Responsive frontend.
- Automated feature tests.
- README.md berisi panduan instalasi dan penggunaan.
- Aplikasi dapat dijalankan secara lokal menggunakan Laravel development server.
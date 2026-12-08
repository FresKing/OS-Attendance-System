# OS Attendance System

Aplikasi absensi karyawan outsourcing berbasis **Laravel 13 + MySQL + Blade + Bootstrap 5**. Karyawan dapat melakukan absen masuk/pulang tanpa login, sedangkan administrator mengelola data site, karyawan, dan memantau riwayat kehadiran melalui panel admin yang terlindungi autentikasi.

Seluruh waktu menggunakan zona waktu **Asia/Jakarta (WIB)** dan antarmuka berbahasa Indonesia.

## Demo

**Coba aplikasi secara online:** <https://attendancesystem.page.gd/attendance>

> Demo publik menampilkan halaman absensi. Panel admin memerlukan akun administrator (lihat bagian [Akun Administrator](#akun-administrator)).

## Tangkapan Layar

### Halaman absensi publik

<img src="docs/screenshots/attendance.jpeg" alt="Halaman absensi publik OS Attendance System" width="900">

### Login administrator

<img src="docs/screenshots/login.jpeg" alt="Halaman login administrator" width="900">

### Dashboard administrator

<img src="docs/screenshots/dashboard.jpeg" alt="Dashboard administrator dengan ringkasan kehadiran" width="900">

### Data karyawan

<img src="docs/screenshots/employees.jpeg" alt="Daftar karyawan pada panel admin" width="900">

### Riwayat absensi

<img src="docs/screenshots/attendances.jpeg" alt="Riwayat absensi dengan filter tanggal dan site" width="780">

### Data site

<img src="docs/screenshots/sites.jpeg" alt="Daftar site pada panel admin" width="900">

## Fitur

### Halaman absensi (publik)

- Memilih karyawan dari daftar karyawan aktif pada site aktif.
- Menampilkan ID karyawan, nama, site, dan alamat penempatan.
- Absen masuk dan absen pulang dengan validasi di sisi server.
- Jam masuk/pulang hari ini, status kehadiran, dan jam WIB langsung.
- Satu absensi per karyawan per hari (dijamin constraint database).
- Karyawan nonaktif atau karyawan pada site nonaktif tidak dapat absen.

### Panel administrator

- Login admin dengan pembatasan percobaan (throttle).
- Dashboard: jumlah karyawan aktif, site, sudah masuk, sudah pulang, belum masuk, dan rekap per site.
- CRUD site (site yang masih memiliki karyawan tidak dapat dihapus).
- CRUD karyawan (karyawan yang memiliki riwayat absensi tidak dapat dihapus, nonaktifkan sebagai gantinya).
- Riwayat absensi dengan filter rentang tanggal dan site, reset filter, serta pagination.
- Detail absensi per catatan.

## Teknologi

| Komponen | Teknologi |
|---|---|
| Backend | Laravel 13.45 |
| Bahasa | PHP 8.3+ |
| Database | MySQL 8 |
| Tampilan | Blade, Bootstrap 5.3, Bootstrap Icons |
| JavaScript | Vanilla JS |
| Autentikasi | Laravel Auth (session) |
| Waktu | Carbon, timezone `Asia/Jakarta` |

Aset CSS/JS dimuat dari CDN dan file statis di `public/`, sehingga tidak memerlukan build Vite.

## Kebutuhan Sistem

- PHP 8.3 atau lebih baru
- Composer 2
- MySQL 8 (atau MariaDB yang kompatibel)
- Ekstensi PHP: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`
- Untuk menjalankan test: `pdo_sqlite` dan `sqlite3`

## Instalasi

```bash
# 1. Install dependency
composer install

# 2. Buat file environment
copy .env.example .env        # Windows
# cp .env.example .env        # macOS/Linux

# 3. Generate application key
php artisan key:generate

# 4. Sesuaikan koneksi database di .env
#    DB_CONNECTION=mysql
#    DB_HOST=127.0.0.1
#    DB_PORT=3306
#    DB_DATABASE=AttendanceSystem
#    DB_USERNAME=root
#    DB_PASSWORD=

# 5. Buat database
mysql -u root -e "CREATE DATABASE IF NOT EXISTS AttendanceSystem CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 6. Jalankan migrasi dan seeder
php artisan migrate --seed

# 7. Jalankan server
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Akun Administrator

Akun admin dibuat oleh `AdminUserSeeder` dari nilai `.env`:

```env
ADMIN_EMAIL=admin@osattendance.test
ADMIN_PASSWORD="Admin#12345"
```

Nilai default tersebut hanya untuk pengembangan. **Ganti `ADMIN_PASSWORD` sebelum deploy**, lalu jalankan ulang:

```bash
php artisan db:seed --class=AdminUserSeeder --force
```

Login admin: `http://127.0.0.1:8000/login`

## Data Contoh

`php artisan migrate --seed` membuat:

- 2 site: **Site Surabaya** dan **Site Sidoarjo**
- 5 karyawan: `OS001` Andi Saputra, `OS002` Budi Santoso, `OS003` Citra Lestari, `OS004` Deni Pratama, `OS005` Eka Putri
- Riwayat absensi 5 hari kerja terakhir (bukan hari ini) agar dashboard dan filter langsung berisi data
- 1 akun administrator

Untuk mereset seluruh data:

```bash
php artisan migrate:fresh --seed
```

## Rute Utama

| Method | URI | Keterangan |
|---|---|---|
| GET | `/` | Redirect ke halaman absensi |
| GET | `/attendance` | Halaman absensi publik |
| GET | `/attendance/{employee}/status` | Status absensi hari ini (JSON, karyawan aktif) |
| POST | `/attendance/check-in` | Absen masuk |
| POST | `/attendance/check-out` | Absen pulang |
| GET | `/login` | Form login admin |
| POST | `/login` | Proses login admin |
| POST | `/logout` | Logout (auth) |
| GET | `/admin/dashboard` | Dashboard admin |
| Resource | `/admin/sites` | CRUD site |
| Resource | `/admin/employees` | CRUD karyawan |
| GET | `/admin/attendances` | Riwayat + filter absensi |
| GET | `/admin/attendances/{id}` | Detail absensi |

Seluruh rute `/admin/*` menggunakan middleware `auth` dan `role:admin`.

## Aturan Absensi

- Tanggal dan jam diambil dari server (`now()`), bukan dari input klien.
- Kombinasi `employee_id + attendance_date` unik pada tabel `attendances`.
- Absen masuk ditolak jika sudah ada absen masuk pada hari yang sama.
- Absen pulang ditolak jika belum absen masuk atau sudah absen pulang.
- Jam pulang tidak boleh lebih awal dari jam masuk.
- Proses check-in/check-out memakai transaksi database dan `lockForUpdate`, dengan penanganan `UniqueConstraintViolationException` untuk request bersamaan.
- Karyawan nonaktif dan karyawan pada site nonaktif ditolak di server.

## Menjalankan Test

Test menggunakan SQLite in-memory (lihat `phpunit.xml`), sehingga tidak mengubah database MySQL.

```bash
php artisan test
```

Cakupan test mencakup: absen masuk berhasil, absen ganda, absen pulang, absen pulang tanpa absen masuk, absen pulang ganda, karyawan nonaktif, filter tanggal, filter site, akses admin tanpa login, request bersamaan tanpa duplikasi, CRUD site/karyawan, serta validasi form.

## Struktur Penting

```
app/Http/Controllers/        AttendanceController, dashboard, CRUD, laporan
app/Http/Middleware/         EnsureUserIsAdmin
app/Models/                  Site, Employee, Attendance, User
database/migrations/         skema sites, employees, attendances, role user
database/seeders/            site, karyawan, admin, data absensi contoh
resources/views/             layout admin/publik, halaman absensi, panel admin
public/css/app.css           design system antarmuka
public/js/                   jam langsung, status absensi, validasi klien
tests/Feature/               test absensi, laporan, akses admin, CRUD
```

## Catatan Keamanan

- Semua form memakai token CSRF; logout hanya melalui `POST`.
- Login dibatasi `5` percobaan per menit; absen dibatasi `20` permintaan per menit per IP.
- Password disimpan dengan hash dan atribut sensitif disembunyikan dari serialisasi.
- Mass assignment dibatasi dengan atribut `Fillable` pada setiap model.
- Endpoint status publik hanya mengembalikan karyawan aktif pada site aktif.
- Halaman absensi memang publik sesuai kebutuhan, sehingga siapa pun yang mengetahui ID karyawan dapat mencatatkan absensi. Untuk produksi, pertimbangkan kiosk/PIN, pembatasan jaringan, atau verifikasi tambahan.

Checklist produksi:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda.example
SESSION_SECURE_COOKIE=true
ADMIN_PASSWORD="password-kuat-dan-unik"
```

Gunakan HTTPS, ganti kredensial admin default, batasi akses database, dan jalankan `php artisan config:cache` setelah konfigurasi final.

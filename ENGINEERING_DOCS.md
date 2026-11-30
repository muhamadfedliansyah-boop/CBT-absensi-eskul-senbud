# Engineering Documentation — SIBAS Cloud

**SIBAS Cloud (Sistem Informasi & Absensi Ekstrakurikuler dan Seni Budaya)** adalah aplikasi web terpusat untuk pengelolaan kegiatan ekstrakurikuler, seni budaya, ekstrakurikuler produktif, dan pramuka di **SMK Wikrama Bogor**.

---

## 1. Tech Stack & Dependencies

Berdasarkan `composer.json` dan `package.json`:

| Layer | Teknologi | Versi |
|-------|-----------|-------|
| **Backend Runtime** | PHP | `^8.3` |
| **Backend Framework** | Laravel Framework | `^13.17` |
| **Bridge / SPA Layer** | Inertia.js (`inertiajs/inertia-laravel` & `@inertiajs/react`) | `^3.4` / `^3.7.1` |
| **Frontend Library** | React & React DOM | `^19.3.0` |
| **CSS Framework** | Tailwind CSS (`@tailwindcss/vite`) | `^4.0.0` |
| **Build Tool** | Vite (`laravel-vite-plugin`) | `^8.0.0` |
| **Animation & Icons** | GSAP (`gsap`), Lucide React, Bootstrap Icons | `^3.15.1` / `^1.48.0` |
| **Excel Processing** | `maatwebsite/excel` | `^4.0` |
| **Route Helper** | `tightenco/ziggy` | `^2.6` |
| **Database** | MySQL (Port `3308`, DB `absensieskulsenbud`) | MySQL 8.x |

---

## 2. Arsitektur & Alur Request

Aplikasi menggunakan pola **Server-Driven SPA** (Laravel + Inertia.js + React). Controller tidak mengembalikan Blade view atau REST JSON untuk halaman utama, melainkan memanggil `Inertia::render('NamaHalaman', $props)` yang langsung merender komponen React di `resources/js/Pages/`.

```mermaid
flowchart LR
    A["Browser / React (.jsx)"] -->|"Inertia Link / router / axios"| B["routes/web.php"]
    B -->|"Middleware: auth, role, owasp.login"| C["Controller (app/Http/Controllers)"]
    C -->|"Eloquent ORM"| D["Models & MySQL (11 Tabel)"]
    D --> C
    C -->|"Inertia::render() / JSON / Excel"| A
```

---

## 3. Struktur Direktori Utama

```text
absensi-eskul-senbud/
├── app/
│   ├── Exports/                  # Generator file Excel (.xlsx)
│   │   ├── AttendanceExport.php
│   │   ├── DataExport.php
│   │   ├── PSRayonExport.php
│   │   ├── SchedulesExport.php
│   │   └── StudentsExport.php
│   ├── Http/
│   │   ├── Controllers/          # Controller per domain/role
│   │   │   ├── AdminController.php
│   │   │   ├── AuthController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── InstrukturController.php
│   │   │   ├── PSController.php
│   │   │   └── PublicPortalController.php
│   │   └── Middleware/           # Keamanan & Inertia shared props
│   │       ├── CheckRole.php
│   │       ├── EnsureOnlyInstrukturRegistration.php
│   │       ├── HandleInertiaRequests.php
│   │       └── OWASPLoginMiddleware.php
│   ├── Imports/                  # Parser import massal Excel
│   │   ├── EskulsImport.php
│   │   ├── SchedulesImport.php
│   │   ├── StudentsImport.php
│   │   └── UsersImport.php
│   └── Models/                   # 11 Eloquent Models
├── database/
│   ├── migrations/               # Skema 11 tabel utama + cache/jobs
│   └── seeders/
│       └── DatabaseSeeder.php    # Seeder lengkap 11 tabel (min. 10 data/tabel)
├── resources/js/
│   ├── Components/
│   │   ├── CameraModal.jsx       # Modal kamera webcam/HP untuk foto kegiatan
│   │   └── PageLoadingOverlay.jsx# Loading overlay khusus saat pindah halaman
│   ├── Layouts/
│   │   └── AuthenticatedLayout.jsx # Sidebar, Global Search, Notif, Bantuan, Pengaturan
│   └── Pages/
│       ├── Welcome.jsx           # Portal Publik & Cek NIS
│       ├── Auth/Login.jsx        # Halaman Login
│       ├── Dashboard/            # Admin.jsx, Instruktur.jsx, PS.jsx
│       ├── Admin/                # Eskul, Students, Rayons, Instructors, Users, Schedules, Clash, Galeri, Rekap
│       ├── Instruktur/           # MyEskul, Presensi, Materi, Galeri, Rekap, Sangga
│       ├── PS/                   # Rayon, Dispensasi, Laporan
│       └── Errors/               # Forbidden.jsx (403), NotFound.jsx (404)
└── routes/
    └── web.php                   # Definisi seluruh web & API internal routes
```

---

## 4. Database Schema & Entity-Relationship Diagram (ERD)

Sistem terdiri dari **11 tabel relasional utama**:

```mermaid
erDiagram
    roles ||--o{ users : "has"
    users ||--o{ rayons : "ps_id (membimbing)"
    users ||--o{ eskuls : "instruktur_id (mengampu)"
    rayons ||--o{ students : "memiliki"
    students ||--o{ student_eskuls : "mendaftar"
    eskuls ||--o{ student_eskuls : "diikuti"
    eskuls ||--o{ schedules : "memiliki"
    schedules ||--o{ attendances : "mencatat"
    students ||--o{ attendances : "memiliki"
    eskuls ||--o{ sanggas : "memiliki"
    students ||--o{ sanggas : "pic_student_id"
    sanggas ||--o{ sangga_members : "berisi"
    students ||--o{ sangga_members : "anggota"
    schedules ||--o{ sangga_schedule_rooms : "alokasi"
    sanggas ||--o{ sangga_schedule_rooms : "ruangan"
```

### Aturan Bisnis Utama Database
1. **Keanggotaan Siswa (`student_eskuls`):** Setiap siswa wajib memiliki minimal **1 Eskul Umum (`ESKUL`/`PRAMUKA`)**, **1 Seni Budaya (`SENBUD`)**, dan **1 Eskul Produktif (`PRODUKTIF`)** untuk berstatus **Lengkap**.
2. **Unik Presensi (`attendances`):** Kombinasi `(schedule_id, student_id)` bersifat `UNIQUE` sehingga `Attendance::updateOrCreate()` aman dijalankan berulang tanpa duplikasi.
3. **Jenis Eskul (`eskuls.type`):** Mendukung nilai `ESKUL`, `SENBUD`, `PRAMUKA`, dan `PRODUKTIF`.

---

## 5. Keamanan, Autentikasi & Otorisasi

1. **Login Hardening (`AuthController.php` & `OWASPLoginMiddleware.php`):**
   - Route `POST /login` dilindungi `throttle:10,1` (maksimal 10 percobaan per menit) dan `owasp.login`.
   - Regenerasi session ID ganda (`$request->session()->regenerate()` sebelum dan sesudah `Auth::attempt`) untuk mencegah *Session Fixation*.
   - Pesan error login dibuat generik agar tidak membocorkan eksistensi email.
2. **Role-Based Access Control (`CheckRole.php`):**
   - Route `/admin/*` -> `role:admin,koordinator`
   - Route `/instruktur/*` -> `role:instruktur,pembina,admin`
   - Route `/ps/*` -> `role:ps,pembimbing,guru,laboran,admin`
3. **Isolasi Data & Ownership Check:**
   - **PS Rayon Isolation (`PSController@monitoringRayon`):** Pencarian `name` / `nis` dibungkus dalam closure `where(function ($q) { ... })` di dalam `whereIn('rayon_id', $rayonIds)` agar tidak pernah membocorkan data siswa dari rayon lain.
   - **Instruktur Ownership (`InstrukturController`):** Method `presensiIndex`, `presensiStore`, `materiEdit`, `materiUpdate`, `sanggaIndex`, `sanggaStore`, dan `sanggaRoomStore` memverifikasi `$schedule->eskul->instruktur_id === $user->id` (kecuali Admin).
4. **Webhook Security (`AdminController@gformWebhook`):**
   - Endpoint `POST /api/gform/webhook` memvalidasi secret token (`GFORM_WEBHOOK_SECRET`) pada header/payload jika dikonfigurasi di `.env`.

---

## 6. Logika Bisnis Inti & Alur Fitur

### 6.1 Portal Publik (`PublicPortalController.php` & `Welcome.jsx`)
- `GET /`: Mengambil statistik riil dari DB (rata-rata kehadiran global, total siswa, total eskul, progres pertemuan, tren mingguan, dan jadwal terdekat).
- `GET /api/cek-presensi?q={nis_or_name}`: Pencarian instan siswa tanpa login, mengembalikan ringkasan status (`HADIR`, `SAKIT`, `IZIN`, `ALPA`, `DISPEN`), persentase, dan riwayat pertemuan.
- `GET /api/eskul/{id}`: Mengembalikan detail instruktur, anggota, jadwal, dan alokasi ruangan sangga.

### 6.2 Deteksi Jadwal Bentrok (`Schedule::isTimeOverlapping` & `AdminController@clashDetection`)
Deteksi bentrok tidak hanya membandingkan `activity_date` yang sama, tetapi juga mengecek irisan jam (`start_time < other.end_time && end_time > other.start_time`) pada siswa yang mengikuti lebih dari 1 eskul (`Student::has('eskuls', '>=', 2)`).

### 6.3 Sinkronisasi Google Form / Spreadsheet
- **Pull Manual (`POST /admin/sync/google-sheet`):** Admin memasukkan URL Google Spreadsheet (akses *Anyone with the link - Viewer*) pada modal 2-tab di `Admin/Students/Index.jsx`. Sistem menarik CSV export dari Google Sheets dan memetakan kolom NIS, Nama, Rayon, Eskul, Senbud, dan Produktif.
- **Push Otomatis (`POST /api/gform/webhook`):** Google Apps Script trigger `On form submit` mengirim payload JSON langsung ke SIBAS.

### 6.4 Presensi, Kamera & Sangga (`InstrukturController.php`)
- **Presensi Massal (`presensiStore`):** Menyimpan array status seluruh siswa sekaligus + opsional upload foto kegiatan ke `storage/app/public/dokumentasi_eskul` (didukung `CameraModal.jsx` untuk capture langsung dari kamera).
- **Manajemen Sangga (`sanggaStore` & `sanggaRoomStore`):** Membentuk kelompok sangga dengan 1 `pic_student_id` + daftar `member_ids`, serta menyimpan alokasi ruangan per jadwal pada tabel `sangga_schedule_rooms`.

### 6.5 Monitoring & Export PS (`PSController.php`)
- `monitoringRayon`: Menampilkan daftar siswa khusus rayon bimbingan PS.
- `dispensasiStore`: Mencatat status `DISPEN`, `IZIN`, atau `SAKIT` beserta `dispensasi_by = Auth::id()`.
- `exportRayon` (`GET /ps/export`): Menghasilkan file `.xlsx` via `PSRayonExport.php`.

---

## 7. Referensi Lengkap Route Aplikasi

| Group | Method | Endpoint | Controller Action |
|-------|--------|----------|-------------------|
| **Public** | `GET` | `/` | `PublicPortalController@index` |
| **Public API** | `GET` | `/api/cek-presensi` | `PublicPortalController@cekPresensi` |
| **Public API** | `GET` | `/api/eskul/{id}` | `PublicPortalController@getEskulDetail` |
| **Auth** | `GET/POST` | `/login` | `AuthController@showLoginForm` / `login` |
| **Auth** | `POST` | `/logout` | `AuthController@logout` |
| **Dashboard** | `GET` | `/dashboard` | `DashboardController@index` |
| **Admin** | `CRUD` | `/admin/eskul` | `AdminController@eskul*` |
| **Admin** | `CRUD` | `/admin/students` | `AdminController@student*` |
| **Admin** | `CRUD` | `/admin/rayons` | `AdminController@rayon*`, `createPsUser` |
| **Admin** | `CRUD` | `/admin/instructors` | `AdminController@instructor*` |
| **Admin** | `CRUD` | `/admin/users` | `AdminController@user*` |
| **Admin** | `CRUD` | `/admin/schedules` | `AdminController@schedule*` |
| **Admin** | `GET` | `/admin/rekapitulasi` | `AdminController@rekapitulasiIndex` |
| **Admin** | `GET` | `/admin/galeri`, `/admin/galeri/{id}` | `AdminController@galeriIndex`, `galeriDetail` |
| **Admin** | `GET` | `/admin/clash-detection` | `AdminController@clashDetection` |
| **Admin Import** | `POST` | `/admin/import/{students\|users\|eskuls\|schedules}` | `AdminController@import*` |
| **Admin Export** | `GET` | `/admin/export/{attendance\|students\|schedules}` | `AdminController@export*` |
| **Admin Sync** | `POST` | `/admin/sync/google-sheet` | `AdminController@syncGoogleSheet` |
| **Webhook** | `POST` | `/api/gform/webhook` | `AdminController@gformWebhook` |
| **Instruktur** | `GET` | `/instruktur/my-eskul` | `InstrukturController@myEskul` |
| **Instruktur** | `GET/POST` | `/instruktur/presensi/{schedule_id}` | `InstrukturController@presensiIndex` / `presensiStore` |
| **Instruktur** | `GET/POST` | `/instruktur/jadwal/materi/{schedule_id}` | `InstrukturController@materiEdit` / `materiUpdate` |
| **Instruktur** | `GET` | `/instruktur/galeri`, `/instruktur/rekap` | `InstrukturController@galeriIndex`, `rekapIndex` |
| **Instruktur** | `GET/POST` | `/instruktur/sangga/{eskul_id}` | `InstrukturController@sanggaIndex` / `sanggaStore` |
| **Instruktur** | `POST` | `/instruktur/sangga/room/{schedule_id}` | `InstrukturController@sanggaRoomStore` |
| **PS** | `GET` | `/ps/monitoring-rayon`, `/ps/rayon` | `PSController@monitoringRayon` |
| **PS** | `GET/POST` | `/ps/dispensasi` | `PSController@dispensasiIndex` / `dispensasiStore` |
| **PS** | `GET` | `/ps/laporan`, `/ps/export` | `PSController@laporanRayon`, `exportRayon` |

---

## 8. Arsitektur Frontend & Komponen Utama

1. **`PageLoadingOverlay.jsx`:**
   - Menggunakan listener `router.on('start' | 'finish' | 'error')`.
   - Hanya aktif pada perpindahan halaman (`visit.method === 'get' && !visit.prefetch && visit.url.pathname !== window.location.pathname`), sehingga filter tabel dan submit form tidak memunculkan overlay loading.
2. **`AuthenticatedLayout.jsx`:**
   - Menyediakan navigasi sidebar dinamis berdasarkan role, pencarian global topbar, serta popover Notifikasi, Panduan Sistem, dan Pengaturan.
3. **`Welcome.jsx`:**
   - Hero Ribbon menggunakan array data `JURNALKU_STUDENTS` dan konfigurasi `HERO_PRIMARY_AVATARS`, `HERO_SECONDARY_BUBBLES`, `HERO_FLOATING_DOTS`, `HERO_AMBIENT_PARTICLES` yang dirender melalui `.map()` looping dan dianimasikan dengan GSAP (`gsap.timeline({ repeat: -1 })`).

---

## 9. Runbook Setup, Seeding & Build

### Setup Awal Lokal
```bash
# 1. Install dependencies PHP & JS
composer install
npm install

# 2. Konfigurasi environment (.env)
# Pastikan DB_PORT=3308 dan DB_DATABASE=absensieskulsenbud
php artisan key:generate
php artisan storage:link

# 3. Migrasi & Seed Data Awal (11 tabel, min. 10 data per tabel)
php artisan migrate
php artisan db:seed --class=DatabaseSeeder
```

### Menjalankan Server Development & Build Production
```bash
# Development (Laravel + Vite HMR)
php artisan serve
npm run dev

# Build aset production (public/build)
npm run build
```

### Akun Default Hasil Seeder (Password: `password123`)
- **Admin:** `admin@smkwikrama.sch.id`
- **Koordinator:** `koordinator@smkwikrama.sch.id`
- **Instruktur Pramuka:** `arif.pramuka@smkwikrama.sch.id`
- **Pembimbing Siswa (PS):** `lilis.ps@smkwikrama.sch.id`

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $password = Hash::make('password123');

        // Nonaktifkan foreign key checks & bersihkan seluruh tabel
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('kesiswaan_attendances')->truncate();
        DB::table('sangga_schedule_rooms')->truncate();
        DB::table('sangga_members')->truncate();
        DB::table('sanggas')->truncate();
        DB::table('attendances')->truncate();
        DB::table('schedules')->truncate();
        DB::table('student_eskuls')->truncate();
        DB::table('students')->truncate();
        DB::table('eskuls')->truncate();
        DB::table('rayons')->truncate();
        DB::table('users')->truncate();
        DB::table('pegawai')->truncate();
        DB::table('roles')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // =====================================================================
        // 1. ROLES (10 Data)
        // =====================================================================
        $rolesData = [
            ['id' => 1, 'name' => 'Admin'],
            ['id' => 2, 'name' => 'Koordinator Eskul'],
            ['id' => 3, 'name' => 'Instruktur'],
            ['id' => 4, 'name' => 'Pembimbing'],
            ['id' => 5, 'name' => 'Guru'],
            ['id' => 6, 'name' => 'Laboran'],
            ['id' => 7, 'name' => 'Wakil Kesiswaan'],
            ['id' => 8, 'name' => 'Wali Kelas'],
            ['id' => 9, 'name' => 'Pembina Pramuka'],
            ['id' => 10, 'name' => 'Staff Tata Usaha'],
            ['id' => 11, 'name' => 'Kesiswaan'],
        ];
        DB::table('roles')->insert($rolesData);

        // =====================================================================
        // 2. USERS (14 Data — Admin, Koordinator, Instruktur, Pembimbing Siswa)
        // =====================================================================
        $usersData = [
            // Admin & Koordinator
            ['id' => 1,  'name' => 'Administrator Kesiswaan',       'email' => 'admin@smkwikrama.sch.id',       'password' => $password, 'role_id' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2,  'name' => 'Koordinator Ekstrakurikuler',   'email' => 'koordinator@smkwikrama.sch.id', 'password' => $password, 'role_id' => 2, 'created_at' => $now, 'updated_at' => $now],

            // Instruktur Eskul & Senbud (ID 3..8)
            ['id' => 3,  'name' => 'Arif Budiman, S.Pd',            'email' => 'arif.pramuka@smkwikrama.sch.id','password' => $password, 'role_id' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4,  'name' => 'Dodi Nugraha, S.Or',            'email' => 'dodi.olahraga@smkwikrama.sch.id','password' => $password,'role_id' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5,  'name' => 'Rini Puspita, S.Sn',            'email' => 'rini.seni@smkwikrama.sch.id',   'password' => $password, 'role_id' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6,  'name' => 'Hendra Wijaya, S.Kom',          'email' => 'hendra.it@smkwikrama.sch.id',   'password' => $password, 'role_id' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7,  'name' => 'Sari Wulandari, M.Pd',          'email' => 'sari.bahasa@smkwikrama.sch.id', 'password' => $password, 'role_id' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 8,  'name' => 'Bima Pratama, S.Pd',            'email' => 'bima.futsal@smkwikrama.sch.id', 'password' => $password, 'role_id' => 3, 'created_at' => $now, 'updated_at' => $now],

            // Pembimbing Siswa / PS Rayon (ID 9..13)
            ['id' => 9,  'name' => 'Lilis Suryani, S.Pd',           'email' => 'lilis.ps@smkwikrama.sch.id',    'password' => $password, 'role_id' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 10, 'name' => 'Andi Hermawan, S.Kom',          'email' => 'andi.ps@smkwikrama.sch.id',     'password' => $password, 'role_id' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 11, 'name' => 'Dewi Lestari, S.Pd',            'email' => 'dewi.ps@smkwikrama.sch.id',     'password' => $password, 'role_id' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 12, 'name' => 'Reza Pahlevi, S.T',             'email' => 'reza.ps@smkwikrama.sch.id',     'password' => $password, 'role_id' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['id' => 13, 'name' => 'Nadia Putri, S.Psi',            'email' => 'nadia.ps@smkwikrama.sch.id',    'password' => $password, 'role_id' => 4, 'created_at' => $now, 'updated_at' => $now],

            // Laboran (ID 14)
            ['id' => 14, 'name' => 'Fajar Ramadhan, A.Md',          'email' => 'fajar.laboran@smkwikrama.sch.id','password' => $password,'role_id' => 6, 'created_at' => $now, 'updated_at' => $now],
            // Kesiswaan (ID 15)
            ['id' => 15, 'name' => 'Staf Kesiswaan Sekolah',        'email' => 'kesiswaan@smkwikrama.sch.id',   'password' => $password, 'role_id' => 11, 'created_at' => $now, 'updated_at' => $now],
        ];
        DB::table('users')->insert($usersData);

        // Hubungkan setiap user ke record tabel pegawai (roles -> pegawai -> users)
        $rolesById = collect($rolesData)->pluck('name', 'id');
        foreach ($usersData as $idx => $u) {
            $pegawaiId = DB::table('pegawai')->insertGetId([
                'nip' => '198501' . str_pad((string) ($idx + 1), 4, '0', STR_PAD_LEFT),
                'nama' => $u['name'],
                'email' => $u['email'],
                'no_hp' => '08120000' . str_pad((string) ($idx + 1), 4, '0', STR_PAD_LEFT),
                'jabatan' => $rolesById[$u['role_id']] ?? 'Pegawai',
                'role_id' => $u['role_id'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            DB::table('users')->where('id', $u['id'])->update(['pegawai_id' => $pegawaiId]);
        }

        // =====================================================================
        // 3. RAYONS (15 Data — Referensi Rayon SMK Wikrama Bogor dari Jurnalku)
        // =====================================================================
        $rayonsData = [
            ['id' => 1,  'name' => 'Ciawi 1',    'ps_id' => 9],
            ['id' => 2,  'name' => 'Ciawi 4',    'ps_id' => 9],
            ['id' => 3,  'name' => 'Ciawi 5',    'ps_id' => 9],
            ['id' => 4,  'name' => 'Wikrama 1',  'ps_id' => 10],
            ['id' => 5,  'name' => 'Wikrama 2',  'ps_id' => 10],
            ['id' => 6,  'name' => 'Wikrama 3',  'ps_id' => 10],
            ['id' => 7,  'name' => 'Wikrama 5',  'ps_id' => 10],
            ['id' => 8,  'name' => 'Cicurug 4',  'ps_id' => 11],
            ['id' => 9,  'name' => 'Cicurug 5',  'ps_id' => 11],
            ['id' => 10, 'name' => 'Cicurug 6',  'ps_id' => 11],
            ['id' => 11, 'name' => 'Cicurug 10', 'ps_id' => 11],
            ['id' => 12, 'name' => 'Cibedug 1',  'ps_id' => 12],
            ['id' => 13, 'name' => 'Cibedug 2',  'ps_id' => 12],
            ['id' => 14, 'name' => 'Cibedug 3',  'ps_id' => 12],
            ['id' => 15, 'name' => 'Sukasari 2', 'ps_id' => 13],
            ['id' => 16, 'name' => 'Tajur 3',    'ps_id' => 13],
        ];
        DB::table('rayons')->insert($rayonsData);

        // =====================================================================
        // 4. STUDENTS (24 Data — Data Asli Siswa dari jurnalku.smkwikrama.sch.id)
        // =====================================================================
        $studentsData = [
            ['id' => 1,  'nis' => '12510778', 'name' => 'Abdee Munzie Alazkha',             'rayon_id' => 1],  // Cia 1
            ['id' => 2,  'nis' => '12410134', 'name' => 'Abdul Rosyid',                     'rayon_id' => 4],  // Wik 1
            ['id' => 3,  'nis' => '12510779', 'name' => 'Abdurrafi Firlan Putra',           'rayon_id' => 5],  // Wik 2
            ['id' => 4,  'nis' => '12410136', 'name' => 'Abizar Adnan Cahya',               'rayon_id' => 13], // Cib 2
            ['id' => 5,  'nis' => '12510780', 'name' => 'Achiera Qanita Fasyqila',          'rayon_id' => 4],  // Wik 1
            ['id' => 6,  'nis' => '12410137', 'name' => 'Achmad Arya Djayadilaga',          'rayon_id' => 6],  // Wik 3
            ['id' => 7,  'nis' => '12510783', 'name' => 'Adara Nisha Qanita',               'rayon_id' => 10], // Cic 6
            ['id' => 8,  'nis' => '12410141', 'name' => 'Adilla Ruby Kasyafani',            'rayon_id' => 9],  // Cic 5
            ['id' => 9,  'nis' => '12611440', 'name' => 'Aditya Muhamad Bimantoro',         'rayon_id' => 15], // Suk 2
            ['id' => 10, 'nis' => '12510793', 'name' => 'Aditya Rizky Ramadhan Mokodompit', 'rayon_id' => 9],  // Cic 5
            ['id' => 11, 'nis' => '12611442', 'name' => 'Adnyana Rasyid',                   'rayon_id' => 11], // Cic 10
            ['id' => 12, 'nis' => '12510795', 'name' => 'Adrian Herliansyah Ramadhan',      'rayon_id' => 2],  // Cia 4
            ['id' => 13, 'nis' => '12410147', 'name' => 'Afdhal Hadi Solahudin',            'rayon_id' => 8],  // Cic 4
            ['id' => 14, 'nis' => '12510799', 'name' => 'Afifah Khoirunnisa',               'rayon_id' => 13], // Cib 2
            ['id' => 15, 'nis' => '12611447', 'name' => 'Aghisna Ramadhani Junjunan',       'rayon_id' => 16], // Taj 3
            ['id' => 16, 'nis' => '12510803', 'name' => 'Ahmad Adjie Megananda',            'rayon_id' => 7],  // Wik 5
            ['id' => 17, 'nis' => '12611449', 'name' => 'Ahmad Altaf Alhafis',              'rayon_id' => 14], // Cib 3
            ['id' => 18, 'nis' => '12611450', 'name' => 'Ahmad Fajriansyah Saputra',        'rayon_id' => 11], // Cic 10
            ['id' => 19, 'nis' => '12611451', 'name' => 'Ahmad Farhan',                     'rayon_id' => 13], // Cib 2
            ['id' => 20, 'nis' => '12510804', 'name' => 'Ahmad Fathir Almubarok',           'rayon_id' => 3],  // Cia 5
            ['id' => 21, 'nis' => '12510805', 'name' => 'Ahmad Gerry Segoro Rino Putra',    'rayon_id' => 6],  // Wik 3
            ['id' => 22, 'nis' => '12510806', 'name' => 'Ahmad Luthfi Nizam',               'rayon_id' => 12], // Cib 1
            ['id' => 23, 'nis' => '12510807', 'name' => 'Ahmad Rhezki Prasetya',            'rayon_id' => 1],  // Cia 1
            ['id' => 24, 'nis' => '12410150', 'name' => 'Ahtar Maulana Gurning',            'rayon_id' => 2],  // Cia 4
        ];
        DB::table('students')->insert($studentsData);

        // =====================================================================
        // 5. ESKULS (13 Data — PRAMUKA, ESKUL UMUM, SENBUD, PRODUKTIF)
        // =====================================================================
        $eskulsData = [
            // Pramuka Wajib
            ['id' => 1,  'name' => 'Pramuka Ambalan',                       'type' => 'PRAMUKA',   'instruktur_id' => 3],
            // Eskul Umum (ID 2..5)
            ['id' => 2,  'name' => 'Basket Putra & Putri',                  'type' => 'ESKUL',     'instruktur_id' => 4],
            ['id' => 3,  'name' => 'Futsal Wikrama',                        'type' => 'ESKUL',     'instruktur_id' => 8],
            ['id' => 4,  'name' => 'Badminton Club',                        'type' => 'ESKUL',     'instruktur_id' => 4],
            ['id' => 5,  'name' => 'Palang Merah Remaja (PMR)',             'type' => 'ESKUL',     'instruktur_id' => 3],
            // Seni Budaya (ID 6..9)
            ['id' => 6,  'name' => 'Seni Tari Nusantara',                   'type' => 'SENBUD',    'instruktur_id' => 5],
            ['id' => 7,  'name' => 'Vokal & Paduan Suara',                  'type' => 'SENBUD',    'instruktur_id' => 5],
            ['id' => 8,  'name' => 'Teater & Seni Peran',                   'type' => 'SENBUD',    'instruktur_id' => 7],
            ['id' => 9,  'name' => 'Seni Rupa & Desain Grafis',             'type' => 'SENBUD',    'instruktur_id' => 5],
            // Eskul Produktif (ID 10..13)
            ['id' => 10, 'name' => 'Robotika & IoT (TJKT)',                 'type' => 'PRODUKTIF', 'instruktur_id' => 6],
            ['id' => 11, 'name' => 'IT Cyber & Programming (PPLG)',         'type' => 'PRODUKTIF', 'instruktur_id' => 6],
            ['id' => 12, 'name' => 'DKV & Branding Kreatif (DKV)',          'type' => 'PRODUKTIF', 'instruktur_id' => 5],
            ['id' => 13, 'name' => 'English & Digital Marketing (PMN)',     'type' => 'PRODUKTIF', 'instruktur_id' => 7],
        ];
        DB::table('eskuls')->insert($eskulsData);

        // Map eskul_id => instruktur_id untuk recorded_by pada attendances
        $eskulInstruktur = [];
        foreach ($eskulsData as $e) {
            $eskulInstruktur[$e['id']] = $e['instruktur_id'];
        }

        // =====================================================================
        // 6. STUDENT_ESKULS (Setiap siswa wajib: 1 Eskul Umum + 1 Senbud + 1 Produktif)
        // =====================================================================
        $studentEskuls    = [];
        $umumChoices      = [2, 3, 4, 5];     // ESKUL
        $senbudChoices    = [6, 7, 8, 9];     // SENBUD
        $produktifChoices = [10, 11, 12, 13]; // PRODUKTIF

        foreach ($studentsData as $idx => $s) {
            // Pramuka Wajib (ID 1)
            $studentEskuls[] = ['student_id' => $s['id'], 'eskul_id' => 1];
            // 1 Eskul Umum
            $studentEskuls[] = ['student_id' => $s['id'], 'eskul_id' => $umumChoices[$idx % count($umumChoices)]];
            // 1 Seni Budaya
            $studentEskuls[] = ['student_id' => $s['id'], 'eskul_id' => $senbudChoices[$idx % count($senbudChoices)]];
            // 1 Eskul Produktif
            $studentEskuls[] = ['student_id' => $s['id'], 'eskul_id' => $produktifChoices[$idx % count($produktifChoices)]];
        }
        DB::table('student_eskuls')->insert($studentEskuls);

        // =====================================================================
        // 7. SCHEDULES (26 Data — Tersebar di 13 Eskul, Periode Okt–Nov 2026)
        // =====================================================================
        $schedulesData = [
            // Pramuka Ambalan (eskul_id = 1) — 6 jadwal
            ['id' => 1,  'eskul_id' => 1,  'activity_date' => '2026-10-10', 'start_time' => '13:30:00', 'end_time' => '15:30:00', 'location' => 'Lapangan Utama Wikrama',  'material_text' => 'Latihan Baris-Berbaris (PBB) & Apel Pembukaan',       'photo_url' => null, 'created_at' => $now],
            ['id' => 2,  'eskul_id' => 1,  'activity_date' => '2026-10-17', 'start_time' => '13:30:00', 'end_time' => '15:30:00', 'location' => 'Aula Gedung B',           'material_text' => 'Materi Sejarah Kepramukaan & Sandi Morse',            'photo_url' => null, 'created_at' => $now],
            ['id' => 3,  'eskul_id' => 1,  'activity_date' => '2026-10-24', 'start_time' => '13:30:00', 'end_time' => '15:30:00', 'location' => 'Lapangan Utama Wikrama',  'material_text' => 'Praktik Tali-Temali & Pionering Dasar',               'photo_url' => null, 'created_at' => $now],
            ['id' => 4,  'eskul_id' => 1,  'activity_date' => '2026-11-07', 'start_time' => '13:30:00', 'end_time' => '15:30:00', 'location' => 'Taman & Ruang Kelas Lt.2','material_text' => 'Simulasi Pertolongan Pertama Gawat Darurat (PPGD)',   'photo_url' => null, 'created_at' => $now],
            ['id' => 5,  'eskul_id' => 1,  'activity_date' => '2026-11-14', 'start_time' => '13:30:00', 'end_time' => '15:30:00', 'location' => 'Lapangan Utama Wikrama',  'material_text' => 'Navigasi Kompas & Pemetaan Lapangan',                 'photo_url' => null, 'created_at' => $now],
            ['id' => 6,  'eskul_id' => 1,  'activity_date' => '2026-11-21', 'start_time' => '13:30:00', 'end_time' => '15:30:00', 'location' => 'Aula Utama Wikrama',      'material_text' => 'Evaluasi SKU Penegak Bantara & Musyawarah Sangga',    'photo_url' => null, 'created_at' => $now],

            // Eskul Umum (ID 2..5)
            ['id' => 7,  'eskul_id' => 2,  'activity_date' => '2026-11-06', 'start_time' => '15:30:00', 'end_time' => '17:00:00', 'location' => 'Lapangan Basket',         'material_text' => 'Fundamental Dribbling, Passing & Lay-up',             'photo_url' => null, 'created_at' => $now],
            ['id' => 8,  'eskul_id' => 2,  'activity_date' => '2026-11-20', 'start_time' => '15:30:00', 'end_time' => '17:00:00', 'location' => 'Lapangan Basket',         'material_text' => 'Strategi Zone Defense & Mini Scrimmage Game',         'photo_url' => null, 'created_at' => $now],
            ['id' => 9,  'eskul_id' => 3,  'activity_date' => '2026-11-06', 'start_time' => '15:30:00', 'end_time' => '17:00:00', 'location' => 'Lapangan Futsal',         'material_text' => 'Control Bola, Passing Segitiga & Stamina',            'photo_url' => null, 'created_at' => $now],
            ['id' => 10, 'eskul_id' => 3,  'activity_date' => '2026-11-20', 'start_time' => '15:30:00', 'end_time' => '17:00:00', 'location' => 'Lapangan Futsal',         'material_text' => 'Formasi 1-2-1 & Latih Tanding Antar Tim',             'photo_url' => null, 'created_at' => $now],
            ['id' => 11, 'eskul_id' => 4,  'activity_date' => '2026-11-07', 'start_time' => '10:00:00', 'end_time' => '12:00:00', 'location' => 'GOR Wikrama',             'material_text' => 'Teknik Grip, Footwork & Servis Pendek/Panjang',       'photo_url' => null, 'created_at' => $now],
            ['id' => 12, 'eskul_id' => 4,  'activity_date' => '2026-11-21', 'start_time' => '10:00:00', 'end_time' => '12:00:00', 'location' => 'GOR Wikrama',             'material_text' => 'Latihan Smash, Dropshot & Pertandingan Ganda',        'photo_url' => null, 'created_at' => $now],
            ['id' => 13, 'eskul_id' => 5,  'activity_date' => '2026-11-14', 'start_time' => '09:00:00', 'end_time' => '11:00:00', 'location' => 'Ruang UKS Wikrama',       'material_text' => 'Balut Bidai, Evakuasi Korban & Tandu Darurat',        'photo_url' => null, 'created_at' => $now],

            // Seni Budaya (ID 6..9)
            ['id' => 14, 'eskul_id' => 6,  'activity_date' => '2026-11-05', 'start_time' => '15:30:00', 'end_time' => '17:00:00', 'location' => 'Studio Tari Lt.2',         'material_text' => 'Olah Tubuh & Gerak Dasar Tari Jaipong Sunda',         'photo_url' => null, 'created_at' => $now],
            ['id' => 15, 'eskul_id' => 6,  'activity_date' => '2026-11-19', 'start_time' => '15:30:00', 'end_time' => '17:00:00', 'location' => 'Studio Tari Lt.2',         'material_text' => 'Koreografi Tari Kreasi Nusantara untuk Pentas Seni',  'photo_url' => null, 'created_at' => $now],
            ['id' => 16, 'eskul_id' => 7,  'activity_date' => '2026-11-05', 'start_time' => '15:30:00', 'end_time' => '17:00:00', 'location' => 'Ruang Musik',             'material_text' => 'Teknik Pernapasan Diafragma & Harmonisasi Suara 1-2', 'photo_url' => null, 'created_at' => $now],
            ['id' => 17, 'eskul_id' => 7,  'activity_date' => '2026-11-19', 'start_time' => '15:30:00', 'end_time' => '17:00:00', 'location' => 'Ruang Musik',             'material_text' => 'Latihan Lagu Mars SMK Wikrama & Medley Daerah',       'photo_url' => null, 'created_at' => $now],
            ['id' => 18, 'eskul_id' => 8,  'activity_date' => '2026-11-12', 'start_time' => '15:30:00', 'end_time' => '17:00:00', 'location' => 'Aula Gedung A',           'material_text' => 'Olah Vokal, Ekspresi Wajah & Improvisasi Monolog',    'photo_url' => null, 'created_at' => $now],
            ['id' => 19, 'eskul_id' => 9,  'activity_date' => '2026-11-13', 'start_time' => '15:30:00', 'end_time' => '17:00:00', 'location' => 'Studio Seni Rupa',        'material_text' => 'Sketsa Perspektif, Tipografi & Lukis Kanvas',         'photo_url' => null, 'created_at' => $now],

            // Eskul Produktif (ID 10..13)
            ['id' => 20, 'eskul_id' => 10, 'activity_date' => '2026-11-11', 'start_time' => '15:30:00', 'end_time' => '17:00:00', 'location' => 'Lab IoT & Elektronika',   'material_text' => 'Pengenalan Mikrokontroler ESP32 & Sensor Ultrasonik', 'photo_url' => null, 'created_at' => $now],
            ['id' => 21, 'eskul_id' => 10, 'activity_date' => '2026-11-25', 'start_time' => '15:30:00', 'end_time' => '17:00:00', 'location' => 'Lab IoT & Elektronika',   'material_text' => 'Perakitan Line Follower Robot & Kalibrasi PID',       'photo_url' => null, 'created_at' => $now],
            ['id' => 22, 'eskul_id' => 11, 'activity_date' => '2026-11-12', 'start_time' => '15:30:00', 'end_time' => '17:00:00', 'location' => 'Lab PPLG 1',              'material_text' => 'Dasar Web Security & Capture The Flag (CTF)',         'photo_url' => null, 'created_at' => $now],
            ['id' => 23, 'eskul_id' => 11, 'activity_date' => '2026-11-26', 'start_time' => '15:30:00', 'end_time' => '17:00:00', 'location' => 'Lab PPLG 1',              'material_text' => 'Algoritma Kompetitif & Latihan Soal LKS Web Tech',    'photo_url' => null, 'created_at' => $now],
            ['id' => 24, 'eskul_id' => 12, 'activity_date' => '2026-11-13', 'start_time' => '15:30:00', 'end_time' => '17:00:00', 'location' => 'Lab DKV 1',               'material_text' => 'Brand Identity System & Layouting Poster Digital',    'photo_url' => null, 'created_at' => $now],
            ['id' => 25, 'eskul_id' => 13, 'activity_date' => '2026-11-13', 'start_time' => '15:30:00', 'end_time' => '17:00:00', 'location' => 'Ruang Bahasa & PMN',      'material_text' => 'English Pitching & Social Media Copywriting',         'photo_url' => null, 'created_at' => $now],
            ['id' => 26, 'eskul_id' => 13, 'activity_date' => '2026-11-27', 'start_time' => '15:30:00', 'end_time' => '17:00:00', 'location' => 'Ruang Bahasa & PMN',      'material_text' => 'Simulasi Presentasi Produk Bahasa Inggris',           'photo_url' => null, 'created_at' => $now],
        ];
        DB::table('schedules')->insert($schedulesData);

        // =====================================================================
        // 8. ATTENDANCES (Otomatis untuk seluruh siswa terdaftar di tiap jadwal)
        // =====================================================================
        // Kelompokkan student_id per eskul_id
        $membersByEskul = [];
        foreach ($studentEskuls as $se) {
            $membersByEskul[$se['eskul_id']][] = $se['student_id'];
        }

        $attendancesData = [];
        foreach ($schedulesData as $sched) {
            $eskulId     = $sched['eskul_id'];
            $recordedBy  = $eskulInstruktur[$eskulId];
            $memberIds   = $membersByEskul[$eskulId] ?? [];

            foreach ($memberIds as $mIdx => $studentId) {
                // Variasikan status secara deterministik agar data terlihat realistis
                $seed = ($sched['id'] * 7 + $studentId * 3 + $mIdx) % 20;
                if ($seed <= 15) {
                    $status = 'HADIR';
                    $dispensasiBy = null;
                    $notes = null;
                } elseif ($seed === 16) {
                    $status = 'SAKIT';
                    $dispensasiBy = null;
                    $notes = 'Surat keterangan sakit dari orang tua';
                } elseif ($seed === 17) {
                    $status = 'IZIN';
                    $dispensasiBy = null;
                    $notes = 'Izin keperluan keluarga';
                } elseif ($seed === 18) {
                    $status = 'DISPEN';
                    $dispensasiBy = 9; // Disetujui PS
                    $notes = 'Dispensasi mengikuti lomba / tugas sekolah';
                } else {
                    $status = 'ALPA';
                    $dispensasiBy = null;
                    $notes = 'Tidak hadir tanpa keterangan';
                }

                $attendancesData[] = [
                    'schedule_id'   => $sched['id'],
                    'student_id'    => $studentId,
                    'status'        => $status,
                    'recorded_by'   => $recordedBy,
                    'dispensasi_by' => $dispensasiBy,
                    'notes'         => $notes,
                ];
            }
        }
        DB::table('attendances')->insert($attendancesData);

        // =====================================================================
        // 9. SANGGAS (10 Data — Kelompok Sangga Pramuka Ambalan)
        // =====================================================================
        $sanggasData = [
            ['id' => 1,  'name' => 'Sangga Perintis Putra',   'eskul_id' => 1, 'pic_student_id' => 1],
            ['id' => 2,  'name' => 'Sangga Perintis Putri',   'eskul_id' => 1, 'pic_student_id' => 5],
            ['id' => 3,  'name' => 'Sangga Penegas Putra',    'eskul_id' => 1, 'pic_student_id' => 2],
            ['id' => 4,  'name' => 'Sangga Penegas Putri',    'eskul_id' => 1, 'pic_student_id' => 7],
            ['id' => 5,  'name' => 'Sangga Pendobrak Putra',  'eskul_id' => 1, 'pic_student_id' => 3],
            ['id' => 6,  'name' => 'Sangga Pendobrak Putri',  'eskul_id' => 1, 'pic_student_id' => 8],
            ['id' => 7,  'name' => 'Sangga Pelaksana Putra',  'eskul_id' => 1, 'pic_student_id' => 4],
            ['id' => 8,  'name' => 'Sangga Pelaksana Putri',  'eskul_id' => 1, 'pic_student_id' => 14],
            ['id' => 9,  'name' => 'Sangga Pencoba',          'eskul_id' => 1, 'pic_student_id' => 6],
            ['id' => 10, 'name' => 'Sangga Wiratama',         'eskul_id' => 1, 'pic_student_id' => 10],
        ];
        DB::table('sanggas')->insert($sanggasData);

        // =====================================================================
        // 10. SANGGA_MEMBERS (24 Data — Semua siswa masuk ke salah satu dari 10 sangga)
        // =====================================================================
        $sanggaMembersData = [];
        // Pastikan setiap PIC masuk ke sangganya masing-masing dulu
        $assigned = [];
        foreach ($sanggasData as $sg) {
            $sanggaMembersData[] = [
                'sangga_id'  => $sg['id'],
                'student_id' => $sg['pic_student_id'],
            ];
            $assigned[$sg['pic_student_id']] = true;
        }
        // Sisa siswa didistribusikan merata ke 10 sangga
        $sanggaIdx = 0;
        foreach ($studentsData as $s) {
            if (!isset($assigned[$s['id']])) {
                $sanggaMembersData[] = [
                    'sangga_id'  => ($sanggaIdx % 10) + 1,
                    'student_id' => $s['id'],
                ];
                $sanggaIdx++;
            }
        }
        DB::table('sangga_members')->insert($sanggaMembersData);

        // =====================================================================
        // 11. SANGGA_SCHEDULE_ROOMS (20 Data — Alokasi Ruangan per Sangga pada Jadwal Pramuka)
        // =====================================================================
        $rooms = [
            'Ruang 101', 'Ruang 102', 'Ruang 103', 'Ruang 201', 'Ruang 202',
            'Aula Gedung A', 'Aula Gedung B', 'Gazebo Utama', 'Lapangan Tengah', 'Lapangan Upacara',
        ];
        $sanggaScheduleRoomsData = [];
        // Alokasikan semua 10 sangga untuk 2 jadwal Pramuka terbaru (schedule_id 5 & 6)
        foreach ([5, 6] as $schedId) {
            foreach ($sanggasData as $idx => $sg) {
                $sanggaScheduleRoomsData[] = [
                    'schedule_id' => $schedId,
                    'sangga_id'   => $sg['id'],
                    'room_name'   => $rooms[($idx + $schedId) % count($rooms)],
                ];
            }
        }
        DB::table('sangga_schedule_rooms')->insert($sanggaScheduleRoomsData);
    }
}

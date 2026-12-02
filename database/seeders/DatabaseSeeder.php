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

        /*
        |--------------------------------------------------------------------------
        | 1. DATA DIVISI
        |--------------------------------------------------------------------------
        */
        $divisiData = [
            'BPI',
            'PSDM',
            'HUMAS',
            'LITBANG',
            'MEDIATEK',
            'KWU',
        ];

        foreach ($divisiData as $nama) {
            DB::table('divisis')->updateOrInsert(
                ['nama_divisi' => $nama],
                [
                    'nama_divisi' => $nama,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        $bpi = DB::table('divisis')->where('nama_divisi', 'BPI')->value('id_divisi');
        $psdm = DB::table('divisis')->where('nama_divisi', 'PSDM')->value('id_divisi');
        $humas = DB::table('divisis')->where('nama_divisi', 'HUMAS')->value('id_divisi');
        $litbang = DB::table('divisis')->where('nama_divisi', 'LITBANG')->value('id_divisi');
        $mediatek = DB::table('divisis')->where('nama_divisi', 'MEDIATEK')->value('id_divisi');
        $kwu = DB::table('divisis')->where('nama_divisi', 'KWU')->value('id_divisi');

        /*
        |--------------------------------------------------------------------------
        | 2. DATA AKUN (PERIODE ASTRAFERA 2025/2026)
        |--------------------------------------------------------------------------
        */
        $akunData = [
            // BPI (Ketua Umum sebagai atasan, lainnya sebagai staf BPI)
            ['nama_lengkap' => 'Zakha Aditya Hadiansyah', 'email' => 'zakha@hmif.test', 'noHP' => '081234567890', 'is_atasan' => true],
            ['nama_lengkap' => 'Natasya Fifa Cahyanisa', 'email' => 'natasya@hmif.test', 'noHP' => '081234567891', 'is_atasan' => false],
            ['nama_lengkap' => 'Intan Purnama Putri Hidayah', 'email' => 'intan@hmif.test', 'noHP' => '081234567892', 'is_atasan' => false],
            ['nama_lengkap' => 'Nayla Alya Namira', 'email' => 'nayla@hmif.test', 'noHP' => '081234567893', 'is_atasan' => false],

            // PSDM
            ['nama_lengkap' => 'Sulis Gertrudis Ramos', 'email' => 'sulis@hmif.test', 'noHP' => '081234567894', 'is_atasan' => false],
            ['nama_lengkap' => 'Rizky Puspita Indraswari', 'email' => 'rizky@hmif.test', 'noHP' => '081234567895', 'is_atasan' => false],
            ['nama_lengkap' => 'Tristan Tsurayyaa Mumtaaz', 'email' => 'tristan@hmif.test', 'noHP' => '081234567896', 'is_atasan' => false],
            ['nama_lengkap' => 'Nada Maylafaizah Adhim', 'email' => 'nada@hmif.test', 'noHP' => '081234567897', 'is_atasan' => false],
            ['nama_lengkap' => 'Rayhanuun Aura Chantiqa', 'email' => 'rayhanuun@hmif.test', 'noHP' => '081234567898', 'is_atasan' => false],

            // HUMAS
            ['nama_lengkap' => 'Muhammad Fawwaz Aydin', 'email' => 'fawwaz@hmif.test', 'noHP' => '081234567899', 'is_atasan' => false],
            ['nama_lengkap' => 'Muhamad Rohmad Hidayat', 'email' => 'rohmad@hmif.test', 'noHP' => '081234567900', 'is_atasan' => false],
            ['nama_lengkap' => 'Atha Rifyan Adyfy', 'email' => 'atha@hmif.test', 'noHP' => '081234567901', 'is_atasan' => false],
            ['nama_lengkap' => 'Youhana Aulia Zahwa', 'email' => 'youhana@hmif.test', 'noHP' => '081234567902', 'is_atasan' => false],
            ['nama_lengkap' => 'Fakhrian Iqbal Zulkarnain', 'email' => 'fakhrian@hmif.test', 'noHP' => '081234567903', 'is_atasan' => false],
            ['nama_lengkap' => 'Samuel Gurning', 'email' => 'samuel@hmif.test', 'noHP' => '081234567904', 'is_atasan' => false],
            ['nama_lengkap' => 'David Dwi Wahyudi', 'email' => 'david@hmif.test', 'noHP' => '081234567905', 'is_atasan' => false],

            // LITBANG
            ['nama_lengkap' => 'Qurrotu Aini', 'email' => 'qurrotu@hmif.test', 'noHP' => '081234567906', 'is_atasan' => false],
            ['nama_lengkap' => 'Yuri Wicaksono', 'email' => 'yuri@hmif.test', 'noHP' => '081234567907', 'is_atasan' => false],
            ['nama_lengkap' => 'Raditya Fahrizal Diandra', 'email' => 'raditya@hmif.test', 'noHP' => '081234567908', 'is_atasan' => false],
            ['nama_lengkap' => 'Sefia Maharani', 'email' => 'sefia@hmif.test', 'noHP' => '081234567909', 'is_atasan' => false],
            ['nama_lengkap' => 'Abin Mohammad Syafrial', 'email' => 'abin@hmif.test', 'noHP' => '081234567910', 'is_atasan' => false],
            ['nama_lengkap' => 'Augesta Yardha Husna', 'email' => 'augesta@hmif.test', 'noHP' => '081234567911', 'is_atasan' => false],
            ['nama_lengkap' => 'Hayden Putra Pradana Mulyadi', 'email' => 'hayden@hmif.test', 'noHP' => '081234567912', 'is_atasan' => false],

            // MEDIATEK
            ['nama_lengkap' => 'Fakhri Arrafi', 'email' => 'fakhri@hmif.test', 'noHP' => '081234567913', 'is_atasan' => false],
            ['nama_lengkap' => 'Putri Wulan Eka Dini Julianti', 'email' => 'putri@hmif.test', 'noHP' => '081234567914', 'is_atasan' => false],
            ['nama_lengkap' => 'Habibah Zulfatus Sa\'ada', 'email' => 'habibah@hmif.test', 'noHP' => '081234567915', 'is_atasan' => false],
            ['nama_lengkap' => 'Thomas Bedha Rosario Supriyadi', 'email' => 'thomas@hmif.test', 'noHP' => '081234567916', 'is_atasan' => false],
            ['nama_lengkap' => 'Achmad Kavin Rabbani', 'email' => 'kavin@hmif.test', 'noHP' => '081234567917', 'is_atasan' => false],
            ['nama_lengkap' => 'Reloudryan Rosdi Al Rasyid', 'email' => 'reloudryan@hmif.test', 'noHP' => '081234567918', 'is_atasan' => false],
            ['nama_lengkap' => 'Sefa Yoga Farhansani', 'email' => 'sefa@hmif.test', 'noHP' => '081234567919', 'is_atasan' => false],
            ['nama_lengkap' => 'Dava Julian Eka Putra', 'email' => 'dava@hmif.test', 'noHP' => '081234567920', 'is_atasan' => false],
            ['nama_lengkap' => 'Najwan Azhim Muntazhar Anas', 'email' => 'najwan@hmif.test', 'noHP' => '081234567921', 'is_atasan' => false],

            // KWU
            ['nama_lengkap' => 'Vellysia Reva Nazharina', 'email' => 'vellysia@hmif.test', 'noHP' => '081234567922', 'is_atasan' => false],
            ['nama_lengkap' => 'Wilma Abbiyah', 'email' => 'wilma@hmif.test', 'noHP' => '081234567923', 'is_atasan' => false],
            ['nama_lengkap' => 'Keisya Nafia Afza', 'email' => 'keisya@hmif.test', 'noHP' => '081234567924', 'is_atasan' => false],
            ['nama_lengkap' => 'Mohamad Febri Pratama', 'email' => 'febri@hmif.test', 'noHP' => '081234567925', 'is_atasan' => false],
            ['nama_lengkap' => 'Altha Lingga Leksono', 'email' => 'altha@hmif.test', 'noHP' => '081234567926', 'is_atasan' => false],
        ];

        $hashedPassword = Hash::make('password123');

        foreach ($akunData as $akun) {
            DB::table('akuns')->updateOrInsert(
                ['email' => $akun['email']],
                [
                    'nama_lengkap' => $akun['nama_lengkap'],
                    'noHP' => $akun['noHP'],
                    'is_atasan' => $akun['is_atasan'],
                    'password_akun' => $hashedPassword,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        $akunMap = DB::table('akuns')->pluck('id_akun', 'email');

        /*
        |--------------------------------------------------------------------------
        | 3. DATA KARYAWAN (STAF)
        |--------------------------------------------------------------------------
        */
        $stafMapping = [
            // BPI
            ['email' => 'natasya@hmif.test', 'id_divisi' => $bpi, 'NIK' => '20260001'],
            ['email' => 'intan@hmif.test', 'id_divisi' => $bpi, 'NIK' => '20260002'],
            ['email' => 'nayla@hmif.test', 'id_divisi' => $bpi, 'NIK' => '20260003'],

            // PSDM
            ['email' => 'sulis@hmif.test', 'id_divisi' => $psdm, 'NIK' => '20260004'],
            ['email' => 'rizky@hmif.test', 'id_divisi' => $psdm, 'NIK' => '20260005'],
            ['email' => 'tristan@hmif.test', 'id_divisi' => $psdm, 'NIK' => '20260006'],
            ['email' => 'nada@hmif.test', 'id_divisi' => $psdm, 'NIK' => '20260007'],
            ['email' => 'rayhanuun@hmif.test', 'id_divisi' => $psdm, 'NIK' => '20260008'],

            // HUMAS
            ['email' => 'fawwaz@hmif.test', 'id_divisi' => $humas, 'NIK' => '20260009'],
            ['email' => 'rohmad@hmif.test', 'id_divisi' => $humas, 'NIK' => '20260010'],
            ['email' => 'atha@hmif.test', 'id_divisi' => $humas, 'NIK' => '20260011'],
            ['email' => 'youhana@hmif.test', 'id_divisi' => $humas, 'NIK' => '20260012'],
            ['email' => 'fakhrian@hmif.test', 'id_divisi' => $humas, 'NIK' => '20260013'],
            ['email' => 'samuel@hmif.test', 'id_divisi' => $humas, 'NIK' => '20260014'],
            ['email' => 'david@hmif.test', 'id_divisi' => $humas, 'NIK' => '20260015'],

            // LITBANG
            ['email' => 'qurrotu@hmif.test', 'id_divisi' => $litbang, 'NIK' => '20260016'],
            ['email' => 'yuri@hmif.test', 'id_divisi' => $litbang, 'NIK' => '20260017'],
            ['email' => 'raditya@hmif.test', 'id_divisi' => $litbang, 'NIK' => '20260018'],
            ['email' => 'sefia@hmif.test', 'id_divisi' => $litbang, 'NIK' => '20260019'],
            ['email' => 'abin@hmif.test', 'id_divisi' => $litbang, 'NIK' => '20260020'],
            ['email' => 'augesta@hmif.test', 'id_divisi' => $litbang, 'NIK' => '20260021'],
            ['email' => 'hayden@hmif.test', 'id_divisi' => $litbang, 'NIK' => '20260022'],

            // MEDIATEK
            ['email' => 'fakhri@hmif.test', 'id_divisi' => $mediatek, 'NIK' => '20260023'],
            ['email' => 'putri@hmif.test', 'id_divisi' => $mediatek, 'NIK' => '20260024'],
            ['email' => 'habibah@hmif.test', 'id_divisi' => $mediatek, 'NIK' => '20260025'],
            ['email' => 'thomas@hmif.test', 'id_divisi' => $mediatek, 'NIK' => '20260026'],
            ['email' => 'kavin@hmif.test', 'id_divisi' => $mediatek, 'NIK' => '20260027'],
            ['email' => 'reloudryan@hmif.test', 'id_divisi' => $mediatek, 'NIK' => '20260028'],
            ['email' => 'sefa@hmif.test', 'id_divisi' => $mediatek, 'NIK' => '20260029'],
            ['email' => 'dava@hmif.test', 'id_divisi' => $mediatek, 'NIK' => '20260030'],
            ['email' => 'najwan@hmif.test', 'id_divisi' => $mediatek, 'NIK' => '20260031'],

            // KWU
            ['email' => 'vellysia@hmif.test', 'id_divisi' => $kwu, 'NIK' => '20260032'],
            ['email' => 'wilma@hmif.test', 'id_divisi' => $kwu, 'NIK' => '20260033'],
            ['email' => 'keisya@hmif.test', 'id_divisi' => $kwu, 'NIK' => '20260034'],
            ['email' => 'febri@hmif.test', 'id_divisi' => $kwu, 'NIK' => '20260035'],
            ['email' => 'altha@hmif.test', 'id_divisi' => $kwu, 'NIK' => '20260036'],
        ];

        foreach ($stafMapping as $staf) {
            DB::table('karyawans')->updateOrInsert(
                ['NIK' => $staf['NIK']],
                [
                    'id_akun' => $akunMap[$staf['email']],
                    'id_divisi' => $staf['id_divisi'],
                    'NIK' => $staf['NIK'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        $karyawanByNik = DB::table('karyawans')->pluck('id_karyawan', 'NIK');

        $natasya = $karyawanByNik['20260001'];
        $sulis = $karyawanByNik['20260004'];
        $rizky = $karyawanByNik['20260005'];
        $fawwaz = $karyawanByNik['20260009'];
        $rohmad = $karyawanByNik['20260010'];
        $qurrotu = $karyawanByNik['20260016'];
        $yuri = $karyawanByNik['20260017'];
        $fakhri = $karyawanByNik['20260023'];
        $putri = $karyawanByNik['20260024'];
        $vellysia = $karyawanByNik['20260032'];
        $wilma = $karyawanByNik['20260033'];

        /*
        |--------------------------------------------------------------------------
        | 4. DATA KEHADIRAN
        |--------------------------------------------------------------------------
        */
        $kehadiranData = [
            [$natasya, '2026-11-25', 'Hadir'],
            [$sulis, '2026-11-25', 'Hadir'],
            [$fawwaz, '2026-11-25', 'Hadir'],
            [$qurrotu, '2026-11-25', 'Hadir'],
            [$fakhri, '2026-11-25', 'Hadir'],
            [$vellysia, '2026-11-25', 'Izin'],
            [$natasya, '2026-11-26', 'Hadir'],
            [$sulis, '2026-11-26', 'Alpha'],
            [$fawwaz, '2026-11-26', 'Sakit'],
            [$qurrotu, '2026-11-26', 'Hadir'],
            [$fakhri, '2026-11-26', 'Hadir'],
            [$vellysia, '2026-11-26', 'Hadir'],
        ];

        foreach ($kehadiranData as [$idKaryawan, $tanggal, $status]) {
            DB::table('kehadirans')->updateOrInsert(
                [
                    'id_karyawan' => $idKaryawan,
                    'tanggal_kehadiran' => $tanggal,
                ],
                [
                    'status_kehadiran' => $status,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 5. DATA PROGRAM KERJA (PERWAKILAN SEMUA DIVISI)
        |--------------------------------------------------------------------------
        */
        $programData = [
            // BPI
            [
                'nama_program_kerja' => 'Musyawarah Besar dan LPJ',
                'deskripsi' => 'Momen evaluasi kegiatan organisasi periode sebelumnya dan pembentukan kepengurusan HMIF UNEJ periode selanjutnya.',
                'tanggal_dimulai' => '2026-01-15',
                'tanggal_tenggat' => '2026-01-31',
                'id_penanggungjawab' => $natasya,
                'progres' => 100,
                'status_progres' => 'Selesai',
            ],
            // PSDM
            [
                'nama_program_kerja' => 'Malam Keakraban',
                'deskripsi' => 'Kegiatan keakraban untuk mempererat solidaritas dan kebersamaan pengurus serta mahasiswa Informatika.',
                'tanggal_dimulai' => '2026-10-15',
                'tanggal_tenggat' => '2026-12-15',
                'id_penanggungjawab' => $sulis,
                'progres' => 60,
                'status_progres' => 'Sedang',
            ],
            [
                'nama_program_kerja' => 'HMIF Election Vote',
                'deskripsi' => 'Sarana demokrasi mahasiswa Informatika untuk memilih pemimpin dan kepengurusan himpunan periode berikutnya.',
                'tanggal_dimulai' => '2026-12-10',
                'tanggal_tenggat' => '2027-01-20',
                'id_penanggungjawab' => $rizky,
                'progres' => 0,
                'status_progres' => 'Belum',
            ],
            // HUMAS
            [
                'nama_program_kerja' => 'Informatics Olympiad',
                'deskripsi' => 'Ajang kompetisi ilmu pengetahuan dalam bidang teknologi informasi untuk mencetak generasi muda yang kompetitif, kreatif, dan bermutu.',
                'tanggal_dimulai' => '2026-10-01',
                'tanggal_tenggat' => '2026-11-30',
                'id_penanggungjawab' => $fawwaz,
                'progres' => 50,
                'status_progres' => 'Sedang',
            ],
            [
                'nama_program_kerja' => 'Sarasehan',
                'deskripsi' => 'Forum diskusi dan silaturahmi untuk menampung aspirasi mahasiswa Informatika.',
                'tanggal_dimulai' => '2026-10-01',
                'tanggal_tenggat' => '2026-11-25',
                'id_penanggungjawab' => $rohmad,
                'progres' => 100,
                'status_progres' => 'Selesai',
            ],
            // LITBANG
            [
                'nama_program_kerja' => 'Computer Programming Learning',
                'deskripsi' => 'Pelatihan dan pendalaman materi pemrograman web serta algoritma bagi mahasiswa Informatika Fakultas Ilmu Komputer Universitas Jember.',
                'tanggal_dimulai' => '2026-04-18',
                'tanggal_tenggat' => '2026-05-30',
                'id_penanggungjawab' => $qurrotu,
                'progres' => 100,
                'status_progres' => 'Selesai',
            ],
            [
                'nama_program_kerja' => 'Pembinaan Gemastik',
                'deskripsi' => 'Program pembinaan dan pendampingan mahasiswa Informatika untuk mempersiapkan delegasi terbaik pada ajang GEMASTIK.',
                'tanggal_dimulai' => '2026-06-01',
                'tanggal_tenggat' => '2026-09-30',
                'id_penanggungjawab' => $yuri,
                'progres' => 100,
                'status_progres' => 'Selesai',
            ],
            // MEDIATEK
            [
                'nama_program_kerja' => 'Pengembangan Website',
                'deskripsi' => 'Mengembangkan dan memelihara website resmi HMIF UNEJ sebagai pusat informasi dan publikasi.',
                'tanggal_dimulai' => '2026-11-01',
                'tanggal_tenggat' => '2026-12-31',
                'id_penanggungjawab' => $fakhri,
                'progres' => 40,
                'status_progres' => 'Sedang',
            ],
            [
                'nama_program_kerja' => 'Ngobrol Santuy',
                'deskripsi' => 'Program podcast HMIF UNEJ yang membahas topik seputar dunia perkuliahan, teknologi, dan pengembangan diri.',
                'tanggal_dimulai' => '2026-08-01',
                'tanggal_tenggat' => '2026-10-31',
                'id_penanggungjawab' => $putri,
                'progres' => 100,
                'status_progres' => 'Selesai',
            ],
            // KWU
            [
                'nama_program_kerja' => 'IF Merch',
                'deskripsi' => 'Menghadirkan serta memasarkan berbagai merchandise Informatika sebagai identitas mahasiswa dan media pendanaan.',
                'tanggal_dimulai' => '2026-09-01',
                'tanggal_tenggat' => '2026-12-20',
                'id_penanggungjawab' => $vellysia,
                'progres' => 70,
                'status_progres' => 'Sedang',
            ],
            [
                'nama_program_kerja' => 'Create IT',
                'deskripsi' => 'Program kerja yang mewadahi pengembangan bakat dan minat mahasiswa Informatika melalui penyediaan layanan dan karya digital.',
                'tanggal_dimulai' => '2026-11-01',
                'tanggal_tenggat' => '2027-01-31',
                'id_penanggungjawab' => $wilma,
                'progres' => 30,
                'status_progres' => 'Sedang',
            ],
        ];

        foreach ($programData as $program) {
            DB::table('program_kerjas')->updateOrInsert(
                ['nama_program_kerja' => $program['nama_program_kerja']],
                array_merge($program, [
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );
        }

        $programMap = DB::table('program_kerjas')->pluck('id_program_kerja', 'nama_program_kerja');

        /*
        |--------------------------------------------------------------------------
        | 6. DATA KONTRIBUTOR (SEMUA 36 STAF TERBAGI KE PROKER)
        |--------------------------------------------------------------------------
        */
        $kontributorByNik = [
            // BPI -> Musyawarah Besar dan LPJ
            ['20260001', 'Musyawarah Besar dan LPJ'], // Natasya
            ['20260002', 'Musyawarah Besar dan LPJ'], // Intan
            ['20260003', 'Musyawarah Besar dan LPJ'], // Nayla

            // PSDM -> Malam Keakraban & HMIF Election Vote
            ['20260004', 'Malam Keakraban'],           // Sulis
            ['20260005', 'Malam Keakraban'],           // Rizky
            ['20260006', 'Malam Keakraban'],           // Tristan
            ['20260007', 'Malam Keakraban'],           // Nada
            ['20260005', 'HMIF Election Vote'],        // Rizky
            ['20260008', 'HMIF Election Vote'],        // Rayhanuun

            // HUMAS -> Informatics Olympiad & Sarasehan
            ['20260009', 'Informatics Olympiad'],      // Fawwaz
            ['20260011', 'Informatics Olympiad'],      // Atha
            ['20260012', 'Informatics Olympiad'],      // Youhana
            ['20260013', 'Informatics Olympiad'],      // Fakhrian
            ['20260010', 'Sarasehan'],                 // Rohmad
            ['20260014', 'Sarasehan'],                 // Samuel
            ['20260015', 'Sarasehan'],                 // David
            ['20260004', 'Sarasehan'],                 // Sulis (lintas divisi)

            // LITBANG -> Computer Programming Learning & Pembinaan Gemastik
            ['20260016', 'Computer Programming Learning'], // Qurrotu
            ['20260018', 'Computer Programming Learning'], // Raditya
            ['20260019', 'Computer Programming Learning'], // Sefia
            ['20260020', 'Computer Programming Learning'], // Abin
            ['20260017', 'Pembinaan Gemastik'],            // Yuri
            ['20260021', 'Pembinaan Gemastik'],            // Augesta
            ['20260022', 'Pembinaan Gemastik'],            // Hayden

            // MEDIATEK -> Pengembangan Website & Ngobrol Santuy
            ['20260023', 'Pengembangan Website'],      // Fakhri
            ['20260026', 'Pengembangan Website'],      // Thomas
            ['20260027', 'Pengembangan Website'],      // Kavin
            ['20260028', 'Pengembangan Website'],      // Reloudryan
            ['20260030', 'Pengembangan Website'],      // Dava
            ['20260024', 'Ngobrol Santuy'],            // Putri
            ['20260025', 'Ngobrol Santuy'],            // Habibah
            ['20260029', 'Ngobrol Santuy'],            // Sefa
            ['20260031', 'Ngobrol Santuy'],            // Najwan
            ['20260023', 'Informatics Olympiad'],      // Fakhri (lintas divisi)

            // KWU -> IF Merch & Create IT
            ['20260032', 'IF Merch'],                  // Vellysia
            ['20260034', 'IF Merch'],                  // Keisya
            ['20260035', 'IF Merch'],                  // Febri
            ['20260033', 'Create IT'],                 // Wilma
            ['20260036', 'Create IT'],                 // Altha
            ['20260023', 'Create IT'],                 // Fakhri (lintas divisi)
            ['20260032', 'Pengembangan Website'],      // Vellysia (lintas divisi)
        ];

        foreach ($kontributorByNik as [$nik, $namaProker]) {
            DB::table('kontributors')->updateOrInsert(
                [
                    'id_karyawan' => $karyawanByNik[$nik],
                    'id_program_kerja' => $programMap[$namaProker],
                ],
                [
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 7. DATA LAPORAN
        |--------------------------------------------------------------------------
        */
        $laporanData = [
            [$natasya, $programMap['Musyawarah Besar dan LPJ'], '2026-01-31', 'Menyelesaikan rangkaian Musyawarah Besar GBHO & GBHK serta pengesahan LPJ kepengurusan.'],
            [$sulis, $programMap['Malam Keakraban'], '2026-11-25', 'Menyusun konsep acara, pembagian kelompok, dan koordinasi kebutuhan lokasi Malam Keakraban.'],
            [$fawwaz, $programMap['Informatics Olympiad'], '2026-11-25', 'Menyusun teknis pelaksanaan Technical Meeting dan babak penyisihan Informatics Olympiad.'],
            [$fakhri, $programMap['Informatics Olympiad'], '2026-11-26', 'Menyiapkan sistem pendaftaran dan halaman informasi lomba di website.'],
            [$rohmad, $programMap['Sarasehan'], '2026-11-25', 'Menyelesaikan rekapitulasi aspirasi mahasiswa dan laporan evaluasi kegiatan Sarasehan.'],
            [$qurrotu, $programMap['Computer Programming Learning'], '2026-05-02', 'Melaksanakan pemaparan materi pemrograman web dan algoritma serta evaluasi peserta.'],
            [$fakhri, $programMap['Pengembangan Website'], '2026-11-25', 'Memperbarui struktur halaman staf dan daftar program kerja pada website HMIF.'],
            [$vellysia, $programMap['IF Merch'], '2026-11-26', 'Melakukan rekap pemesanan pre-order batch terbaru dan pengecekan kualitas produksi merchandise.'],
        ];

        foreach ($laporanData as [$idKaryawan, $idProgram, $tanggal, $catatan]) {
            $kontributor = DB::table('kontributors')
                ->where('id_karyawan', $idKaryawan)
                ->where('id_program_kerja', $idProgram)
                ->first();

            if (! $kontributor) {
                continue;
            }

            DB::table('laporans')->updateOrInsert(
                [
                    'tanggal_progres' => $tanggal,
                    'id_program_kerja' => $idProgram,
                    'progres_by' => $kontributor->id_kontributor,
                ],
                [
                    'catatan' => $catatan,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}

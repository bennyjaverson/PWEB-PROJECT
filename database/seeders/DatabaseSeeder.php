<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. DATA DIVISI
        |--------------------------------------------------------------------------
        */

        $divisiData = [
            'Human Resource',
            'Teknologi Informasi',
            'Keuangan',
            'Operasional',
        ];

        foreach ($divisiData as $nama) {
            DB::table('divisis')->updateOrInsert(
                ['nama_divisi' => $nama],
                ['nama_divisi' => $nama,
                 'updated_at' => now(),
                 'created_at' => now()]
            );
        }

        // Ambil ID divisi berdasarkan nama
        $hr = DB::table('divisis')
            ->where('nama_divisi', 'Human Resource')
            ->value('id_divisi');

        $ti = DB::table('divisis')
            ->where('nama_divisi', 'Teknologi Informasi')
            ->value('id_divisi');

        $keuangan = DB::table('divisis')
            ->where('nama_divisi', 'Keuangan')
            ->value('id_divisi');

        $operasional = DB::table('divisis')
            ->where('nama_divisi', 'Operasional')
            ->value('id_divisi');


        /*
        |--------------------------------------------------------------------------
        | 2. DATA AKUN
        |--------------------------------------------------------------------------
        */

        $akunData = [
            [
                'nama_lengkap' => 'Admin Utama',
                'email' => 'admin@pweb.test',
                'noHP' => '081234567890',
                'is_atasan' => true,
            ],
            [
                'nama_lengkap' => 'Budi Santoso',
                'email' => 'budi@pweb.test',
                'noHP' => '081234567891',
                'is_atasan' => false,
            ],
            [
                'nama_lengkap' => 'Siti Aminah',
                'email' => 'siti@pweb.test',
                'noHP' => '081234567892',
                'is_atasan' => false,
            ],
            [
                'nama_lengkap' => 'Andi Pratama',
                'email' => 'andi@pweb.test',
                'noHP' => '081234567893',
                'is_atasan' => false,
            ],
        ];

        foreach ($akunData as $akun) {
            DB::table('akuns')->updateOrInsert(
                ['email' => $akun['email']],
                [
                    'nama_lengkap' => $akun['nama_lengkap'],
                    'noHP' => $akun['noHP'],
                    'is_atasan' => $akun['is_atasan'],
                    'password_akun' => Hash::make('password123'),
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        // Ambil ID akun
        $budiAkun = DB::table('akuns')
            ->where('email', 'budi@pweb.test')
            ->value('id_akun');

        $sitiAkun = DB::table('akuns')
            ->where('email', 'siti@pweb.test')
            ->value('id_akun');

        $andiAkun = DB::table('akuns')
            ->where('email', 'andi@pweb.test')
            ->value('id_akun');


        /*
        |--------------------------------------------------------------------------
        | 3. DATA KARYAWAN
        |--------------------------------------------------------------------------
        */

        $karyawanData = [
            [
                'id_akun' => $budiAkun,
                'id_divisi' => $ti,
                'NIK' => '20260001',
            ],
            [
                'id_akun' => $sitiAkun,
                'id_divisi' => $hr,
                'NIK' => '20260002',
            ],
            [
                'id_akun' => $andiAkun,
                'id_divisi' => $operasional,
                'NIK' => '20260003',
            ],
        ];

        foreach ($karyawanData as $karyawan) {
            DB::table('karyawans')->updateOrInsert(
                ['NIK' => $karyawan['NIK']],
                array_merge($karyawan, [
                    'updated_at' => now(),
                    'created_at' => now(),
                ])
            );
        }

        // Ambil ID karyawan
        $budi = DB::table('karyawans')
            ->where('NIK', '20260001')
            ->value('id_karyawan');

        $siti = DB::table('karyawans')
            ->where('NIK', '20260002')
            ->value('id_karyawan');

        $andi = DB::table('karyawans')
            ->where('NIK', '20260003')
            ->value('id_karyawan');


        /*
        |--------------------------------------------------------------------------
        | 4. DATA KEHADIRAN
        |--------------------------------------------------------------------------
        */

        $kehadiranData = [
            [$budi, '2026-11-25', 'Hadir'],
            [$siti, '2026-11-25', 'Hadir'],
            [$andi, '2026-11-25', 'Izin'],
            [$budi, '2026-11-26', 'Hadir'],
            [$siti, '2026-11-26', 'Sakit'],
        ];

        foreach ($kehadiranData as [$idKaryawan, $tanggal, $status]) {
            DB::table('kehadirans')->updateOrInsert(
                [
                    'id_karyawan' => $idKaryawan,
                    'tanggal_kehadiran' => $tanggal,
                ],
                [
                    'status_kehadiran' => $status,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }


        /*
        |--------------------------------------------------------------------------
        | 5. DATA PROGRAM KERJA
        |--------------------------------------------------------------------------
        */

        $programData = [
            [
                'nama_program_kerja' => 'Pengembangan Sistem Informasi',
                'deskripsi' => 'Mengembangkan sistem informasi internal perusahaan.',
                'tanggal_dimulai' => '2026-11-01',
                'tanggal_tenggat' => '2026-12-31',
                'id_penanggungjawab' => $budi,
                'progres' => 50,
                'status_progres' => 'Sedang',
            ],
            [
                'nama_program_kerja' => 'Evaluasi Kinerja Karyawan',
                'deskripsi' => 'Melakukan evaluasi kinerja seluruh karyawan.',
                'tanggal_dimulai' => '2026-11-10',
                'tanggal_tenggat' => '2026-12-15',
                'id_penanggungjawab' => $siti,
                'progres' => 25,
                'status_progres' => 'Sedang',
            ],
            [
                'nama_program_kerja' => 'Digitalisasi Administrasi',
                'deskripsi' => 'Mengubah proses administrasi menjadi digital.',
                'tanggal_dimulai' => '2026-11-20',
                'tanggal_tenggat' => '2027-01-20',
                'id_penanggungjawab' => $andi,
                'progres' => 0,
                'status_progres' => 'Belum',
            ],
        ];

        foreach ($programData as $program) {
            DB::table('program_kerjas')->updateOrInsert(
                ['nama_program_kerja' => $program['nama_program_kerja']],
                array_merge($program, [
                    'updated_at' => now(),
                    'created_at' => now(),
                ])
            );
        }

        // Ambil ID program kerja
        $program1 = DB::table('program_kerjas')
            ->where('nama_program_kerja', 'Pengembangan Sistem Informasi')
            ->value('id_program_kerja');

        $program2 = DB::table('program_kerjas')
            ->where('nama_program_kerja', 'Evaluasi Kinerja Karyawan')
            ->value('id_program_kerja');

        $program3 = DB::table('program_kerjas')
            ->where('nama_program_kerja', 'Digitalisasi Administrasi')
            ->value('id_program_kerja');


        /*
        |--------------------------------------------------------------------------
        | 6. DATA KONTRIBUTOR
        |--------------------------------------------------------------------------
        */

        $kontributorData = [
            [$budi, $program1],
            [$siti, $program1],
            [$siti, $program2],
            [$andi, $program2],
            [$budi, $program3],
        ];

        foreach ($kontributorData as [$idKaryawan, $idProgram]) {
            DB::table('kontributors')->updateOrInsert(
                [
                    'id_karyawan' => $idKaryawan,
                    'id_program_kerja' => $idProgram,
                ],
                [
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        $laporanData = [
            [$budi, $program1, '2026-11-25'],
            [$siti, $program1, '2026-11-26'],
            [$siti, $program2, '2026-11-27'],
            [$andi, $program2, '2026-11-28'],
            [$budi, $program3, '2026-11-29'],
        ];

        foreach ($laporanData as [$idKaryawan, $idProgram, $tanggal]) {
            $kontributor = DB::table('kontributors')
                ->where('id_karyawan', $idKaryawan)
                ->where('id_program_kerja', $idProgram)
                ->first();

            DB::table('laporans')->updateOrInsert(
                [
                    'tanggal_progres' => $tanggal,
                    'id_program_kerja' => $idProgram,
                    'progres_by' => $kontributor->id_kontributor,
                ],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}

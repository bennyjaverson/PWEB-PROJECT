<?php

namespace Database\Seeders;

use App\Models\akun;
use App\Models\divisi;
use App\Models\karyawan;
use App\Models\kontributor;
use App\Models\program_kerja;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HmifSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local', 'testing')) {
            throw new \RuntimeException('Data simulasi HMIF hanya untuk lingkungan local atau testing.');
        }

        $dataStaf = json_decode(file_get_contents(database_path('seeders/data/hmif-staf-2025-2026.json')), true, 512, JSON_THROW_ON_ERROR);

        $daftarDivisi = [
            ['nama' => 'Badan Pengurus Inti', 'program' => 'Rapat Koordinasi Pengurus'],
            ['nama' => 'Hubungan Masyarakat', 'program' => 'Kunjungan Organisasi Mahasiswa'],
            ['nama' => 'Kewirausahaan', 'program' => 'Bazar Kewirausahaan'],
            ['nama' => 'Penelitian dan Pengembangan', 'program' => 'Survei Kebutuhan Mahasiswa'],
            ['nama' => 'Media dan Teknologi', 'program' => 'Pengelolaan Media Informasi'],
            ['nama' => 'Pengembangan Sumber Daya Mahasiswa', 'program' => 'Pelatihan Kepemimpinan'],
        ];

        // Nomor demo lama dipertahankan agar ID akun dan relasi yang sudah ada tidak berubah.
        $nomorDemoLama = [
            'Zakha Aditya Hadiansyah' => '000000000000',
            'Natasya Fifa Cahyanisa' => '000000000001',
            'Muhammad Fawwaz Aydin' => '000000000002',
            'Vellysia Reva Nazharina' => '000000000003',
            'Qurrotu Aini' => '000000000004',
            'Fakhri Arrafi' => '000000000005',
            'Sulis Gertrudis Ramos' => '000000000006',
        ];

        DB::transaction(function () use ($daftarDivisi, $dataStaf, $nomorDemoLama) {
            $daftarAnggota = [];
            $penanggungjawabDivisi = [];

            foreach ($dataStaf['staf'] as $urutan => $staf) {
                $namaLogin = strtolower(explode(' ', $staf['nama'])[0]);
                $divisi = divisi::firstOrCreate(['nama_divisi' => $staf['divisi']]);
                $akun = akun::updateOrCreate([
                    'noHP' => $nomorDemoLama[$staf['nama']] ?? '000000001'.str_pad((string) ($urutan + 1), 3, '0', STR_PAD_LEFT),
                ], [
                    'email' => $namaLogin.'@gmail.com',
                    'nama_lengkap' => $staf['nama'],
                    'is_atasan' => $staf['jabatan'] === 'Ketua Umum',
                    'password_akun' => $namaLogin,
                ]);

                $anggota = karyawan::firstOrCreate(['id_akun' => $akun->id_akun], [
                    'id_divisi' => $divisi->id_divisi,
                    'NIK' => 'HMIF-WEB-'.str_pad((string) ($urutan + 1), 3, '0', STR_PAD_LEFT),
                ]);

                $daftarAnggota[$staf['divisi']][] = $anggota;
                if (in_array($staf['jabatan'], ['Wakil Ketua Umum', 'Kepala Divisi'], true)) {
                    $penanggungjawabDivisi[$staf['divisi']] = $anggota;
                }
            }

            // Penugasan program dan keikutsertaan anggota berikut hanya untuk simulasi.
            foreach ($daftarDivisi as $dataDivisi) {
                $penanggungjawab = $penanggungjawabDivisi[$dataDivisi['nama']];
                $programKerja = program_kerja::firstOrCreate([
                    'nama_program_kerja' => '[Simulasi HMIF] '.$dataDivisi['program'],
                    'id_penanggungjawab' => $penanggungjawab->id_karyawan,
                ], [
                    'deskripsi' => 'Data uji modul program kerja untuk '.$dataDivisi['nama'].'. Bukan program resmi HMIF UNEJ. Tanggal dan progres hanya untuk simulasi.',
                    'tanggal_dimulai' => '2026-11-26',
                    'tanggal_tenggat' => '2026-12-26',
                    'progres' => 0,
                ]);

                foreach ($daftarAnggota[$dataDivisi['nama']] as $anggota) {
                    kontributor::firstOrCreate([
                        'id_karyawan' => $anggota->id_karyawan,
                        'id_program_kerja' => $programKerja->id_program_kerja,
                    ]);
                }
            }
        });
    }
}

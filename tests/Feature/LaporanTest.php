<?php

namespace Tests\Feature;

use App\Models\akun;
use App\Models\kontributor;
use App\Models\laporan;
use App\Models\program_kerja;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LaporanTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:',
            'session.driver' => 'array', 'cache.default' => 'array']);
        DB::purge('sqlite');
        Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);
    }

    public function test_anggota_hanya_bisa_menambah_progres_program_sendiri(): void
    {
        $this->get('/laporan/tambah')->assertRedirect('/login');
        $akun = akun::where('email', 'budi@pweb.test')->firstOrFail();
        $programKerja = program_kerja::where('nama_program_kerja', 'Digitalisasi Administrasi')->firstOrFail();
        $programLain = program_kerja::where('nama_program_kerja', 'Evaluasi Kinerja Karyawan')->firstOrFail();
        $this->assertNotSame($akun->karyawans->id_karyawan, $programKerja->id_penanggungjawab);
        $this->actingAs($akun)->get('/program_kerja/katalog')->assertOk()->assertSee('Tambah progres');
        $this->get('/laporan/tambah?id_program_kerja=' . $programKerja->id_program_kerja)
            ->assertOk()->assertSee($programKerja->nama_program_kerja)->assertDontSee($programLain->nama_program_kerja);
        $this->post('/laporan', [])->assertSessionHasErrors(['id_program_kerja', 'tanggal_progres', 'nilai_progres']);
        $data = ['id_program_kerja' => $programKerja->id_program_kerja,
            'tanggal_progres' => now()->toDateString(), 'nilai_progres' => 60];
        $jumlahAwal = laporan::count();
        $this->post('/laporan', array_replace($data, ['id_program_kerja' => $programLain->id_program_kerja]))->assertSessionHasErrors('id_program_kerja');
        $this->post('/laporan', array_replace($data, ['nilai_progres' => 101, 'tanggal_progres' => now()->addDay()->toDateString()]))
            ->assertSessionHasErrors(['nilai_progres', 'tanggal_progres']);
        $this->assertSame($jumlahAwal, laporan::count());
        $this->post('/laporan', $data + ['progres_by' => 999])->assertRedirect();
        $laporan = laporan::orderByDesc('id_laporan')->firstOrFail();
        $pelapor = kontributor::where('id_karyawan', $akun->karyawans->id_karyawan)
            ->where('id_program_kerja', $programKerja->id_program_kerja)->firstOrFail();
        $this->assertSame($pelapor->id_kontributor, $laporan->progres_by);
        $this->assertSame(60.0, (float) $programKerja->fresh()->progres);
        $this->assertSame('Sedang', $programKerja->fresh()->status_progres->value);
        $this->get('/laporan/' . $laporan->id_laporan)->assertOk()->assertSee('60%');
        $this->post('/laporan', array_replace($data, ['tanggal_progres' => now()->subDay()->toDateString()]))->assertSessionHasErrors('tanggal_progres');
        $this->post('/laporan', array_replace($data, ['nilai_progres' => 100]))->assertRedirect();
        $this->assertSame('Selesai', $programKerja->fresh()->status_progres->value);
        $this->post('/laporan', array_replace($data, ['nilai_progres' => 0]))->assertRedirect();
        $this->assertSame('Belum', $programKerja->fresh()->status_progres->value);
    }

    public function test_penanggungjawab_bisa_melapor_tanpa_keanggotaan_awal(): void
    {
        $akun = akun::where('email', 'andi@pweb.test')->firstOrFail();
        $programKerja = program_kerja::where('id_penanggungjawab', $akun->karyawans->id_karyawan)->firstOrFail();
        $this->assertFalse(kontributor::where('id_karyawan', $akun->karyawans->id_karyawan)
            ->where('id_program_kerja', $programKerja->id_program_kerja)->exists());
        $data = ['id_program_kerja' => $programKerja->id_program_kerja, 'tanggal_progres' => now()->toDateString(), 'nilai_progres' => 25];
        $this->actingAs($akun)->post('/laporan', $data)->assertRedirect();
        $this->assertSame($akun->karyawans->id_karyawan, laporan::orderByDesc('id_laporan')->firstOrFail()->pelapor->id_karyawan);
        $this->post('/laporan', $data)->assertRedirect();
        $this->assertSame(1, kontributor::where('id_karyawan', $akun->karyawans->id_karyawan)
            ->where('id_program_kerja', $programKerja->id_program_kerja)->count());
    }

    public function test_atasan_tanpa_penugasan_tidak_bisa_memperbarui_progres(): void
    {
        $atasan = akun::where('email', 'admin@pweb.test')->firstOrFail();
        $programKerja = program_kerja::firstOrFail();
        $data = ['id_program_kerja' => $programKerja->id_program_kerja, 'tanggal_progres' => now()->toDateString(), 'nilai_progres' => 90];
        $this->actingAs($atasan)->post('/laporan', $data)->assertForbidden();
        DB::table('karyawans')->insert(['id_akun' => $atasan->id_akun,
            'id_divisi' => DB::table('divisis')->value('id_divisi'), 'NIK' => '20269999']);
        $atasan->unsetRelation('karyawans');
        $this->get('/laporan/tambah')->assertOk()->assertSee('Belum ada program kerja');
        $this->post('/laporan', $data)->assertSessionHasErrors('id_program_kerja');
        $this->assertSame(50.0, (float) $programKerja->fresh()->progres);
    }
}

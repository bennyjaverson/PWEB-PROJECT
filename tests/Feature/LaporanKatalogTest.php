<?php

namespace Tests\Feature;

use App\Models\akun;
use App\Models\laporan;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LaporanKatalogTest extends TestCase
{
    public function test_daftar_dan_detail_memuat_nama_pelapor_dari_kontributor(): void
    {
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:',
            'session.driver' => 'array', 'cache.default' => 'array']);
        DB::purge('sqlite');
        Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);

        $atasan = akun::where('email', 'admin@pweb.test')->firstOrFail();
        $laporan = laporan::with('pelapor.karyawans.akuns')->firstOrFail();
        $namaPelapor = $laporan->pelapor->karyawans->akuns->nama_lengkap;

        $this->actingAs($atasan)->get(route('laporan_report.laporan_report'))
            ->assertOk()->assertSee($namaPelapor);
        $this->get(route('laporan.show', $laporan))->assertOk()->assertSee($namaPelapor);
    }
}

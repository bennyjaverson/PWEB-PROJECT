<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kontributors', function (Blueprint $table) {
            $table->id('id_kontributor');
            $table->foreignId('id_karyawan')->constrained('karyawans','id_karyawan')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('id_program_kerja')->constrained('program_kerjas','Id_program_kerja')->onDelete('cascade')->onUpdate('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kontributors');
    }
};

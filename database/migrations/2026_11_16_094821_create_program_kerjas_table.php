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
        Schema::create('program_kerjas', function (Blueprint $table) {
            $table->id('id_program_kerja');
            $table->string('nama_program_kerja',255);
            $table->text('deskripsi');
            $table->date('tanggal_dimulai');
            $table->date('tanggal_tenggat');
            $table->foreignId('id_penanggungjawab')->constrained('karyawans','id_karyawan')->onDelete('cascade')->onUpdate('cascade');
            $table->decimal('progres')->default(0.0);
            $table->enum('status_progres',['Selesai','Belum','Sedang'])->default('Belum');
            // $table->status_progres('status')->default('Belum');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_kerjas');
    }
};

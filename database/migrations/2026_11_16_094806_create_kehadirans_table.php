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
        Schema::create('kehadirans', function (Blueprint $table) {
            $table->id('id_kehadiran');
            $table->foreignId('id_karyawan')->constrained('karyawans','id_karyawan')->onDelete('cascade')->onUpdate('cascade');
            $table->date('tanggal_kehadiran');
            $table->enum('status_kehadiran',['Hadir','Sakit','Izin','Alpha'])->default('Alpha');
            // $table->status_kehadiran('status')->default('Alpha')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kehadirans');
    }
};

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
        Schema::create('karyawans', function (Blueprint $table) {
            $table->id('id_karyawan');
            $table->foreignId('id_akun')->unique()->constrained('akuns','id_akun')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('id_divisi')->constrained('divisis','id_divisi')->onDelete('cascade')->OnUpdate('cascade');
            $table->string('NIK',18)->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('karyawans');
    }
};

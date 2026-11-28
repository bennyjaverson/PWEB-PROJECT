
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporans', function (Blueprint $table) {
            $table->id('id_laporan');

            $table->date('tanggal_progres');

            $table->foreignId('id_program_kerja')
                ->constrained('program_kerjas', 'id_program_kerja')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreignId('progres_by')
                ->constrained('kontributors', 'id_kontributor')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporans');
    }
};

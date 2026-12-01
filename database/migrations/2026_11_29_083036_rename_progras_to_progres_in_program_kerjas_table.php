<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('program_kerjas', 'progras')) {
            Schema::table('program_kerjas', function (Blueprint $table) {
                $table->renameColumn('progras', 'progres');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('program_kerjas', 'progres')) {
            Schema::table('program_kerjas', function (Blueprint $table) {
                $table->renameColumn('progres', 'progras');
            });
        }
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asal_sekolah', function (Blueprint $table) {
            $table->string('npsn', 20)->nullable()->after('status_sekolah');
            $table->decimal('nilai_un', 5, 2)->nullable()->after('npsn');
            $table->year('tahun_lulus')->nullable()->after('nilai_un');
            $table->decimal('nilai_rata_rata', 5, 2)->nullable()->after('tahun_lulus');
            $table->string('no_skhun', 50)->nullable()->after('nilai_rata_rata');
        });
    }

    public function down(): void
    {
        Schema::table('asal_sekolah', function (Blueprint $table) {
            $table->dropColumn(['npsn', 'nilai_un', 'tahun_lulus', 'nilai_rata_rata', 'no_skhun']);
        });
    }
};

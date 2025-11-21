<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('asal_sekolah', function (Blueprint $table) {
            $table->string('no_peserta_ujian')->nullable()->after('no_skhun');
            $table->text('prestasi')->nullable()->after('tahun_lulus');
            $table->string('file_rapor')->nullable()->after('file_skhun');
            $table->string('file_prestasi')->nullable()->after('file_rapor');
        });
    }

    public function down()
    {
        Schema::table('asal_sekolah', function (Blueprint $table) {
            $table->dropColumn(['no_peserta_ujian', 'prestasi', 'file_rapor', 'file_prestasi']);
        });
    }
};

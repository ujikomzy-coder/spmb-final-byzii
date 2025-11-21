<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Add foreign keys to log_aktivitas for polymorphic relation
        Schema::table('log_aktivitas', function (Blueprint $table) {
            $table->index(['target_type', 'target_id']);
            $table->index('user_id');
        });

        // Add indexes to improve query performance
        Schema::table('data_siswa', function (Blueprint $table) {
            $table->unique('nisn');
            $table->unique('nik');
            $table->index('pendaftar_id');
        });

        Schema::table('data_ortu', function (Blueprint $table) {
            $table->index('pendaftar_id');
            $table->index('nik_ayah');
            $table->index('nik_ibu');
        });

        Schema::table('asal_sekolah', function (Blueprint $table) {
            $table->index('pendaftar_id');
            $table->index('npsn');
        });

        Schema::table('berkas_pendaftar', function (Blueprint $table) {
            $table->index(['pendaftar_id', 'jenis_berkas']);
            $table->index('status_verifikasi');
        });

        Schema::table('pendaftar', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('jurusan_id');
            $table->index('status');
            $table->index('tanggal_submit');
        });
    }

    public function down()
    {
        Schema::table('log_aktivitas', function (Blueprint $table) {
            $table->dropIndex(['target_type', 'target_id']);
            $table->dropIndex(['user_id']);
        });

        Schema::table('data_siswa', function (Blueprint $table) {
            $table->dropUnique(['nisn']);
            $table->dropUnique(['nik']);
            $table->dropIndex(['pendaftar_id']);
        });

        Schema::table('data_ortu', function (Blueprint $table) {
            $table->dropIndex(['pendaftar_id']);
            $table->dropIndex(['nik_ayah']);
            $table->dropIndex(['nik_ibu']);
        });

        Schema::table('asal_sekolah', function (Blueprint $table) {
            $table->dropIndex(['pendaftar_id']);
            $table->dropIndex(['npsn']);
        });

        Schema::table('berkas_pendaftar', function (Blueprint $table) {
            $table->dropIndex(['pendaftar_id', 'jenis_berkas']);
            $table->dropIndex(['status_verifikasi']);
        });

        Schema::table('pendaftar', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['jurusan_id']);
            $table->dropIndex(['status']);
            $table->dropIndex(['tanggal_submit']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Fix berkas_pendaftar table column name
        if (Schema::hasColumn('berkas_pendaftar', 'path_file')) {
            Schema::table('berkas_pendaftar', function (Blueprint $table) {
                $table->renameColumn('path_file', 'file_path');
            });
        }

        // Fix data_siswa table column name
        if (Schema::hasColumn('data_siswa', 'no_hp')) {
            Schema::table('data_siswa', function (Blueprint $table) {
                $table->renameColumn('no_hp', 'nomor_hp');
            });
        }
    }

    public function down(): void
    {
        // Reverse the changes
        if (Schema::hasColumn('berkas_pendaftar', 'file_path')) {
            Schema::table('berkas_pendaftar', function (Blueprint $table) {
                $table->renameColumn('file_path', 'path_file');
            });
        }

        if (Schema::hasColumn('data_siswa', 'nomor_hp')) {
            Schema::table('data_siswa', function (Blueprint $table) {
                $table->renameColumn('nomor_hp', 'no_hp');
            });
        }
    }
};
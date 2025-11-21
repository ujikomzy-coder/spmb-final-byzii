<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_ortu', function (Blueprint $table) {
            $table->string('nama_ayah')->nullable()->after('pendaftar_id');
            $table->string('pekerjaan_ayah')->nullable()->after('nama_ayah');
            $table->string('nama_ibu')->nullable()->after('pekerjaan_ayah');
            $table->string('pekerjaan_ibu')->nullable()->after('nama_ibu');
            $table->string('no_telepon')->nullable()->after('pekerjaan_ibu');
        });
    }

    public function down(): void
    {
        Schema::table('data_ortu', function (Blueprint $table) {
            $table->dropColumn(['nama_ayah', 'pekerjaan_ayah', 'nama_ibu', 'pekerjaan_ibu', 'no_telepon']);
        });
    }
};

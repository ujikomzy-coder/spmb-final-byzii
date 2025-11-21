<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_siswa', function (Blueprint $table) {
            $table->foreignId('kabupaten_id')->nullable()->after('alamat')->constrained('kabupaten')->onDelete('set null');
            $table->foreignId('kecamatan_id')->nullable()->after('kabupaten_id')->constrained('kecamatan')->onDelete('set null');
            $table->foreignId('kelurahan_id')->nullable()->after('kecamatan_id')->constrained('kelurahan')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('data_siswa', function (Blueprint $table) {
            $table->dropForeign(['kabupaten_id']);
            $table->dropForeign(['kecamatan_id']);
            $table->dropForeign(['kelurahan_id']);
            $table->dropColumn(['kabupaten_id', 'kecamatan_id', 'kelurahan_id']);
        });
    }
};

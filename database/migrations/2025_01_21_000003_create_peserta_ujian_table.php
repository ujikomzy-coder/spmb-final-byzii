<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('peserta_ujian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftar_id')->constrained('pendaftar')->onDelete('cascade');
            $table->foreignId('jadwal_ujian_id')->constrained('jadwal_ujian')->onDelete('cascade');
            $table->string('nomor_peserta')->unique();
            $table->enum('status_kehadiran', ['HADIR', 'TIDAK_HADIR', 'BELUM_ABSEN'])->default('BELUM_ABSEN');
            $table->decimal('nilai_ujian', 5, 2)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['pendaftar_id', 'jadwal_ujian_id']);
            $table->index('status_kehadiran');
        });
    }

    public function down()
    {
        Schema::dropIfExists('peserta_ujian');
    }
};

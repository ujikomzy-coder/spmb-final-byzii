<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('prestasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftar_id')->constrained('pendaftar')->onDelete('cascade');
            $table->string('nama_prestasi');
            $table->enum('tingkat', ['SEKOLAH', 'KECAMATAN', 'KABUPATEN', 'PROVINSI', 'NASIONAL', 'INTERNASIONAL']);
            $table->string('penyelenggara');
            $table->year('tahun');
            $table->string('peringkat');
            $table->string('file_sertifikat')->nullable();
            $table->timestamps();

            $table->index(['pendaftar_id', 'tingkat']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('prestasi');
    }
};

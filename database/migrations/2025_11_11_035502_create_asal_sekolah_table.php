<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('asal_sekolah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftar_id')->constrained('pendaftar')->onDelete('cascade');
            $table->string('nama_sekolah');
            $table->string('npsn', 8);
            $table->string('alamat_sekolah');
            $table->string('no_ijazah');
            $table->string('no_skhun');
            $table->decimal('nilai_un', 5, 2);
            $table->decimal('nilai_rata', 5, 2);
            $table->string('tahun_lulus');
            $table->string('file_ijazah')->nullable();
            $table->string('file_skhun')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('asal_sekolah');
    }
};
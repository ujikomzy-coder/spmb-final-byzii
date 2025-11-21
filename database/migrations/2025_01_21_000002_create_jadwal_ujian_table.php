<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('jadwal_ujian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jurusan_id')->constrained('jurusan')->onDelete('cascade');
            $table->string('nama_ujian');
            $table->date('tanggal_ujian');
            $table->time('waktu_mulai');
            $table->time('waktu_selesai');
            $table->string('ruangan');
            $table->integer('kapasitas');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->index(['jurusan_id', 'tanggal_ujian']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('jadwal_ujian');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('verifikasi_berkas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('berkas_pendaftar_id')->constrained('berkas_pendaftar')->onDelete('cascade');
            $table->foreignId('verifikator_id')->constrained('users')->onDelete('cascade');
            $table->enum('hasil_verifikasi', ['APPROVED', 'REJECTED', 'NEED_REVISION']);
            $table->text('catatan_verifikasi')->nullable();
            $table->timestamp('tanggal_verifikasi');
            $table->timestamps();

            $table->index(['berkas_pendaftar_id', 'hasil_verifikasi']);
            $table->index('verifikator_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('verifikasi_berkas');
    }
};

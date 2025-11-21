<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('komentar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftar_id')->constrained('pendaftar')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->text('isi_komentar');
            $table->enum('kategori', ['UMUM', 'BERKAS', 'NILAI', 'WAWANCARA']);
            $table->timestamps();

            $table->index(['pendaftar_id', 'kategori']);
            $table->index('user_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('komentar');
    }
};

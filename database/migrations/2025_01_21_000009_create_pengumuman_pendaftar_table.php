<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pengumuman_pendaftar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengumuman_id')->constrained('pengumuman')->onDelete('cascade');
            $table->foreignId('pendaftar_id')->constrained('pendaftar')->onDelete('cascade');
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->unique(['pengumuman_id', 'pendaftar_id']);
            $table->index(['pendaftar_id', 'is_read']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('pengumuman_pendaftar');
    }
};

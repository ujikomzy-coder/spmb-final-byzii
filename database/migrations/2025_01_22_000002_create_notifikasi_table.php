<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('tipe_notifikasi', ['INFO', 'WARNING', 'SUCCESS', 'ERROR', 'APPROVAL', 'PAYMENT', 'DOCUMENT']);
            $table->string('judul')->nullable();
            $table->text('pesan');
            $table->json('data')->nullable();
            $table->enum('status_baca', ['BELUM_DIBACA', 'SUDAH_DIBACA'])->default('BELUM_DIBACA');
            $table->timestamp('tanggal_kirim');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            
            $table->index(['user_id', 'status_baca']);
            $table->index('tanggal_kirim');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('wawancara', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftar_id')->constrained('pendaftar')->onDelete('cascade');
            $table->foreignId('pewawancara_id')->constrained('users')->onDelete('cascade');
            $table->date('tanggal_wawancara');
            $table->time('waktu_wawancara');
            $table->decimal('nilai_wawancara', 5, 2)->nullable();
            $table->text('catatan_wawancara')->nullable();
            $table->enum('status', ['SCHEDULED', 'COMPLETED', 'CANCELLED'])->default('SCHEDULED');
            $table->timestamps();

            $table->index(['pendaftar_id', 'status']);
            $table->index('pewawancara_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('wawancara');
    }
};

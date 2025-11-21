<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('nilai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftar_id')->constrained('pendaftar')->onDelete('cascade');
            $table->string('jenis_nilai');
            $table->decimal('nilai', 5, 2);
            $table->string('mata_pelajaran')->nullable();
            $table->string('semester')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->index(['pendaftar_id', 'jenis_nilai']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('nilai');
    }
};

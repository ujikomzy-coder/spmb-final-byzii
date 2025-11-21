<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pendaftar', function (Blueprint $table) {
            $table->text('keterangan_verifikasi')->nullable();
            $table->text('keterangan_penerimaan')->nullable();
        });
    }

    public function down()
    {
        Schema::table('pendaftar', function (Blueprint $table) {
            $table->dropColumn(['keterangan_verifikasi', 'keterangan_penerimaan']);
        });
    }
};
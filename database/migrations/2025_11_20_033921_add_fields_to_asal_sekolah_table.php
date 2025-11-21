<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asal_sekolah', function (Blueprint $table) {
            $table->string('alamat_sekolah')->nullable()->after('nama_sekolah');
            $table->enum('status_sekolah', ['NEGERI', 'SWASTA'])->nullable()->after('alamat_sekolah');
        });
    }

    public function down(): void
    {
        Schema::table('asal_sekolah', function (Blueprint $table) {
            $table->dropColumn(['alamat_sekolah', 'status_sekolah']);
        });
    }
};

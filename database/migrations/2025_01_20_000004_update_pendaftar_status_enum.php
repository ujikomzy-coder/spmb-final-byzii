<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        DB::statement("ALTER TABLE `pendaftar` MODIFY `status` ENUM('SUBMIT', 'ADM_APPROVE', 'ADM_REJECT', 'PAYMENT_PENDING', 'PAYMENT_VERIFIED', 'ACCEPTED', 'REJECTED', 'ADM_PASS', 'PAID', 'LULUS', 'TIDAK_LULUS') NOT NULL");
        
        Schema::table('pendaftar', function (Blueprint $table) {
            $table->timestamp('tanggal_verifikasi')->nullable()->after('tanggal_submit');
        });
    }

    public function down()
    {
        Schema::table('pendaftar', function (Blueprint $table) {
            $table->dropColumn('tanggal_verifikasi');
        });
        
        DB::statement("ALTER TABLE `pendaftar` MODIFY `status` ENUM('SUBMIT', 'ADM_PASS', 'ADM_REJECT', 'PAID', 'LULUS', 'TIDAK_LULUS') NOT NULL");
    }
};

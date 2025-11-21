<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('data_ortu', function (Blueprint $table) {
            $table->date('tanggal_lahir_ayah')->nullable()->after('nik_ayah');
            $table->string('tempat_lahir_ayah')->nullable()->after('tanggal_lahir_ayah');
            $table->string('pendidikan_ayah')->nullable()->after('tempat_lahir_ayah');
            $table->enum('status_ayah', ['Hidup', 'Meninggal'])->default('Hidup')->after('no_hp_ayah');
            
            $table->date('tanggal_lahir_ibu')->nullable()->after('nik_ibu');
            $table->string('tempat_lahir_ibu')->nullable()->after('tanggal_lahir_ibu');
            $table->string('pendidikan_ibu')->nullable()->after('tempat_lahir_ibu');
            $table->enum('status_ibu', ['Hidup', 'Meninggal'])->default('Hidup')->after('no_hp_ibu');
            
            $table->string('nama_wali')->nullable()->after('alamat');
            $table->string('nik_wali')->nullable()->after('nama_wali');
            $table->date('tanggal_lahir_wali')->nullable()->after('nik_wali');
            $table->string('tempat_lahir_wali')->nullable()->after('tanggal_lahir_wali');
            $table->string('pendidikan_wali')->nullable()->after('tempat_lahir_wali');
            $table->string('pekerjaan_wali')->nullable()->after('pendidikan_wali');
            $table->string('penghasilan_wali')->nullable()->after('pekerjaan_wali');
            $table->string('no_hp_wali')->nullable()->after('penghasilan_wali');
            $table->text('alamat_wali')->nullable()->after('no_hp_wali');
        });
    }

    public function down()
    {
        Schema::table('data_ortu', function (Blueprint $table) {
            $table->dropColumn([
                'tanggal_lahir_ayah', 'tempat_lahir_ayah', 'pendidikan_ayah', 'status_ayah',
                'tanggal_lahir_ibu', 'tempat_lahir_ibu', 'pendidikan_ibu', 'status_ibu',
                'nama_wali', 'nik_wali', 'tanggal_lahir_wali', 'tempat_lahir_wali',
                'pendidikan_wali', 'pekerjaan_wali', 'penghasilan_wali', 'no_hp_wali', 'alamat_wali'
            ]);
        });
    }
};

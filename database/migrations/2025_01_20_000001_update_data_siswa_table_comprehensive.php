<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('data_siswa', function (Blueprint $table) {
            $table->string('email')->nullable()->after('no_hp');
            $table->string('agama')->nullable()->after('jenis_kelamin');
            $table->string('kewarganegaraan')->default('Indonesia')->after('agama');
            $table->string('kebutuhan_khusus')->nullable()->after('kewarganegaraan');
            $table->string('rt_rw')->nullable()->after('alamat');
            $table->string('kelurahan')->nullable()->after('rt_rw');
            $table->string('kecamatan')->nullable()->after('kelurahan');
            $table->string('kabupaten')->nullable()->after('kecamatan');
            $table->string('provinsi')->nullable()->after('kabupaten');
            $table->string('kode_pos')->nullable()->after('provinsi');
            $table->string('status_tempat_tinggal')->nullable()->after('kode_pos');
            $table->string('jarak_ke_sekolah')->nullable()->after('status_tempat_tinggal');
            $table->string('transportasi')->nullable()->after('jarak_ke_sekolah');
            $table->integer('tinggi_badan')->nullable()->after('transportasi');
            $table->integer('berat_badan')->nullable()->after('tinggi_badan');
            $table->string('golongan_darah')->nullable()->after('berat_badan');
            $table->text('riwayat_penyakit')->nullable()->after('golongan_darah');
            $table->string('hobi')->nullable()->after('riwayat_penyakit');
            $table->string('ekstrakurikuler')->nullable()->after('hobi');
            $table->string('kartu_bantuan')->nullable()->after('ekstrakurikuler');
        });
    }

    public function down()
    {
        Schema::table('data_siswa', function (Blueprint $table) {
            $table->dropColumn([
                'email', 'agama', 'kewarganegaraan', 'kebutuhan_khusus',
                'rt_rw', 'kelurahan', 'kecamatan', 'kabupaten', 'provinsi', 'kode_pos',
                'status_tempat_tinggal', 'jarak_ke_sekolah', 'transportasi',
                'tinggi_badan', 'berat_badan', 'golongan_darah', 'riwayat_penyakit',
                'hobi', 'ekstrakurikuler', 'kartu_bantuan'
            ]);
        });
    }
};

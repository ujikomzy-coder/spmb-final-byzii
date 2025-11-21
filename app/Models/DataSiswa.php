<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataSiswa extends Model
{
    use HasFactory;

    protected $table = 'data_siswa';
    
    protected $fillable = [
        'pendaftar_id',
        'nisn',
        'nik',
        'nama_lengkap',
        'jenis_kelamin',
        'tanggal_lahir',
        'tempat_lahir',
        'agama',
        'kewarganegaraan',
        'alamat',
        'rt_rw',
        'kelurahan',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'kode_pos',
        'nomor_hp',
        'email',
        'kebutuhan_khusus',
        'status_tempat_tinggal',
        'jarak_ke_sekolah',
        'transportasi',
        'tinggi_badan',
        'berat_badan',
        'golongan_darah',
        'riwayat_penyakit',
        'hobi',
        'ekstrakurikuler',
        'kartu_bantuan',
        'foto'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class);
    }
}
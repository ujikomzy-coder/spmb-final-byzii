<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsalSekolah extends Model
{
    use HasFactory;

    protected $table = 'asal_sekolah';
    
    protected $fillable = [
        'pendaftar_id',
        'nama_sekolah',
        'npsn',
        'alamat_sekolah',
        'no_ijazah',
        'no_skhun',
        'no_peserta_ujian',
        'nilai_un',
        'nilai_rata',
        'tahun_lulus',
        'prestasi',
        'file_ijazah',
        'file_skhun',
        'file_rapor',
        'file_prestasi'
    ];

    protected $casts = [
        'nilai_un' => 'decimal:2',
        'nilai_rata' => 'decimal:2'
    ];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class);
    }
}
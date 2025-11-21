<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PesertaUjian extends Model
{
    use HasFactory;

    protected $table = 'peserta_ujian';

    protected $fillable = [
        'pendaftar_id',
        'jadwal_ujian_id',
        'nomor_peserta',
        'status_kehadiran',
        'nilai_ujian',
        'catatan'
    ];

    protected $casts = [
        'nilai_ujian' => 'decimal:2',
    ];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class);
    }

    public function jadwalUjian()
    {
        return $this->belongsTo(JadwalUjian::class);
    }
}

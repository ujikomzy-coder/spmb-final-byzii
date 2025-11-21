<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VerifikasiBerkas extends Model
{
    use HasFactory;

    protected $table = 'verifikasi_berkas';

    protected $fillable = [
        'berkas_pendaftar_id',
        'verifikator_id',
        'hasil_verifikasi',
        'catatan_verifikasi',
        'tanggal_verifikasi'
    ];

    protected $casts = [
        'tanggal_verifikasi' => 'datetime',
    ];

    public function berkasPendaftar()
    {
        return $this->belongsTo(BerkasPendaftar::class);
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'verifikator_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalUjian extends Model
{
    use HasFactory;

    protected $table = 'jadwal_ujian';

    protected $fillable = [
        'jurusan_id',
        'nama_ujian',
        'tanggal_ujian',
        'waktu_mulai',
        'waktu_selesai',
        'ruangan',
        'kapasitas',
        'keterangan'
    ];

    protected $casts = [
        'tanggal_ujian' => 'date',
    ];

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }

    public function pendaftar()
    {
        return $this->belongsToMany(Pendaftar::class, 'peserta_ujian')
                    ->withPivot('nomor_peserta', 'status_kehadiran', 'nilai_ujian', 'catatan')
                    ->withTimestamps();
    }

    public function pesertaUjian()
    {
        return $this->hasMany(PesertaUjian::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BerkasPendaftar extends Model
{
    use HasFactory;

    protected $table = 'berkas_pendaftar';

    protected $fillable = [
        'pendaftar_id',
        'jenis_berkas',
        'nama_file',
        'file_path',
        'ukuran_file',
        'status_verifikasi',
        'catatan',
        'verified_by',
        'verified_at'
    ];

    protected $casts = [
        'ukuran_file' => 'integer',
        'verified_at' => 'datetime'
    ];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class);
    }

    public function getFormattedSizeAttribute()
    {
        $bytes = $this->ukuran_file;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }

    public function getFileUrlAttribute()
    {
        return $this->file_path ? asset('storage/' . $this->file_path) : null;
    }

    public function verifikasi()
    {
        return $this->hasMany(VerifikasiBerkas::class);
    }

    public function latestVerifikasi()
    {
        return $this->hasOne(VerifikasiBerkas::class)->latestOfMany();
    }
}
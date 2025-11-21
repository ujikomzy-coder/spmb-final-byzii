<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendaftarBerkas extends Model
{
    use HasFactory;

    protected $table = 'pendaftar_berkas';
    
    protected $fillable = [
        'pendaftar_id',
        'jenis',
        'file_path',
        'valid'
    ];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class);
    }
}
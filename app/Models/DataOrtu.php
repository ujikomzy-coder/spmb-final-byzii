<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataOrtu extends Model
{
    use HasFactory;

    protected $table = 'data_ortu';
    
    protected $fillable = [
        'pendaftar_id',
        'nama_ayah',
        'nik_ayah',
        'tanggal_lahir_ayah',
        'tempat_lahir_ayah',
        'pendidikan_ayah',
        'pekerjaan_ayah',
        'penghasilan_ayah',
        'no_hp_ayah',
        'status_ayah',
        'nama_ibu',
        'nik_ibu',
        'tanggal_lahir_ibu',
        'tempat_lahir_ibu',
        'pendidikan_ibu',
        'pekerjaan_ibu',
        'penghasilan_ibu',
        'no_hp_ibu',
        'status_ibu',
        'alamat',
        'nama_wali',
        'nik_wali',
        'tanggal_lahir_wali',
        'tempat_lahir_wali',
        'pendidikan_wali',
        'pekerjaan_wali',
        'penghasilan_wali',
        'no_hp_wali',
        'alamat_wali'
    ];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class);
    }
}
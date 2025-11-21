<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wawancara extends Model
{
    use HasFactory;

    protected $table = 'wawancara';

    protected $fillable = [
        'pendaftar_id',
        'pewawancara_id',
        'tanggal_wawancara',
        'waktu_wawancara',
        'nilai_wawancara',
        'catatan_wawancara',
        'status'
    ];

    protected $casts = [
        'tanggal_wawancara' => 'date',
        'nilai_wawancara' => 'decimal:2',
    ];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class);
    }

    public function pewawancara()
    {
        return $this->belongsTo(User::class, 'pewawancara_id');
    }
}

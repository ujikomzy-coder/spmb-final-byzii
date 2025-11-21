<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatStatus extends Model
{
    use HasFactory;

    protected $table = 'riwayat_status';

    protected $fillable = [
        'pendaftar_id',
        'status_lama',
        'status_baru',
        'keterangan',
        'admin_id'
    ];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
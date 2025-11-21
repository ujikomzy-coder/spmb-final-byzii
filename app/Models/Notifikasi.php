<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    use HasFactory;

    protected $table = 'notifikasi';

    protected $fillable = [
        'user_id',
        'tipe_notifikasi',
        'judul',
        'pesan',
        'data',
        'status_baca',
        'tanggal_kirim',
        'read_at'
    ];

    protected $casts = [
        'data' => 'array',
        'tanggal_kirim' => 'datetime',
        'read_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeUnread($query)
    {
        return $query->where('status_baca', 'BELUM_DIBACA');
    }

    public function scopeRead($query)
    {
        return $query->where('status_baca', 'SUDAH_DIBACA');
    }

    public function markAsRead()
    {
        $this->update([
            'status_baca' => 'SUDAH_DIBACA',
            'read_at' => now()
        ]);
    }
}
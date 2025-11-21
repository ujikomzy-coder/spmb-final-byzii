<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    protected $fillable = [
        'pendaftar_id',
        'kode_invoice',
        'metode_pembayaran',
        'jumlah_bayar',
        'bukti_pembayaran',
        'status_pembayaran',
        'tanggal_bayar',
        'tanggal_expired',
        'tanggal_verifikasi',
        'verified_by',
        'keterangan'
    ];

    protected $casts = [
        'tanggal_bayar' => 'datetime',
        'tanggal_expired' => 'datetime',
        'tanggal_verifikasi' => 'datetime',
        'jumlah_bayar' => 'decimal:2'
    ];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class);
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public static function generateUniqueInvoice()
    {
        do {
            $invoice = 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
        } while (self::where('kode_invoice', $invoice)->exists());

        return $invoice;
    }

    public function isExpired()
    {
        return $this->tanggal_expired && $this->tanggal_expired->isPast();
    }

    public function isPending()
    {
        return $this->status_pembayaran === 'PENDING';
    }

    public function isVerified()
    {
        return $this->status_pembayaran === 'VERIFIED';
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'PENDING' => ['class' => 'bg-warning', 'text' => 'Menunggu'],
            'MENUNGGU_VERIFIKASI' => ['class' => 'bg-info', 'text' => 'Menunggu Verifikasi'],
            'VERIFIED' => ['class' => 'bg-success', 'text' => 'Terverifikasi'],
            'REJECTED' => ['class' => 'bg-danger', 'text' => 'Ditolak'],
        ];

        return $badges[$this->status_pembayaran] ?? ['class' => 'bg-secondary', 'text' => 'Unknown'];
    }
}
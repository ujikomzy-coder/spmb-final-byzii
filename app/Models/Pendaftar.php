<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftar extends Model
{
    use HasFactory;

    protected $table = 'pendaftar';

    protected $fillable = [
        'user_id',
        'nomor_pendaftaran',
        'status',
        'tanggal_submit',
        'tanggal_verifikasi',
        'data_diri',
        'jurusan_id',
        'nilai_rata',
        'catatan_penolakan',
        'latitude',
        'longitude',
        'verified_by',
        'verified_at',
        'keterangan_verifikasi',
        'keterangan_penerimaan'
    ];

    protected $casts = [
        'data_diri' => 'array',
        'tanggal_submit' => 'datetime',
        'tanggal_verifikasi' => 'datetime',
        'verified_at' => 'datetime',
        'nilai_rata' => 'decimal:2',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }

    public function berkasPendaftar()
    {
        return $this->hasMany(BerkasPendaftar::class);
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class, 'user_id', 'user_id');
    }

    public function dataSiswa()
    {
        return $this->hasOne(DataSiswa::class);
    }

    public function dataOrangTua()
    {   
        return $this->hasOne(DataOrtu::class);
    }
    
    public function dataOrtu()
    {   
        return $this->hasOne(DataOrtu::class);
    }

    public function asalSekolah()
    {
        return $this->hasOne(AsalSekolah::class);
    }

    public function jadwalUjian()
    {
        return $this->belongsToMany(JadwalUjian::class, 'peserta_ujian')
                    ->withPivot('nomor_peserta', 'status_kehadiran', 'nilai_ujian', 'catatan')
                    ->withTimestamps();
    }

    public function pesertaUjian()
    {
        return $this->hasMany(PesertaUjian::class);
    }

    public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }

    public function wawancara()
    {
        return $this->hasMany(Wawancara::class);
    }

    public function prestasi()
    {
        return $this->hasMany(Prestasi::class);
    }

    public function komentar()
    {
        return $this->hasMany(Komentar::class);
    }

    public function riwayatStatus()
    {
        return $this->hasMany(RiwayatStatus::class)->orderBy('created_at', 'desc');
    }

    public function pengumuman()
    {
        return $this->belongsToMany(Pengumuman::class, 'pengumuman_pendaftar')
                    ->withPivot('is_read', 'read_at')
                    ->withTimestamps();
    }

    public function logAktivitas()
    {
        return $this->morphMany(LogAktivitas::class, 'target');
    }

    // Scopes
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByJurusan($query, $jurusanId)
    {
        return $query->where('jurusan_id', $jurusanId);
    }

    // Accessors
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'SUBMIT' => ['class' => 'bg-yellow-500', 'text' => 'Menunggu Verifikasi'],
            'TERVERIFIKASI' => ['class' => 'bg-green-500', 'text' => 'Terverifikasi'],
            'ADM_APPROVE' => ['class' => 'bg-blue-500', 'text' => 'Lolos Administrasi'],
            'ADM_REJECT' => ['class' => 'bg-red-500', 'text' => 'Ditolak Administrasi'],
            'PAYMENT_PENDING' => ['class' => 'bg-orange-500', 'text' => 'Menunggu Pembayaran'],
            'PAYMENT_VERIFIED' => ['class' => 'bg-green-500', 'text' => 'Pembayaran Terverifikasi'],
            'ACCEPTED' => ['class' => 'bg-emerald-600', 'text' => 'Diterima'],
            'REJECTED' => ['class' => 'bg-red-600', 'text' => 'Ditolak'],
            'ADM_PASS' => ['class' => 'bg-blue-500', 'text' => 'Verifikasi Diterima'],
            'PAID' => ['class' => 'bg-green-500', 'text' => 'Pembayaran Lunas'],
            'LULUS' => ['class' => 'bg-emerald-600', 'text' => 'Selesai - Peserta Didik Baru'],
            'TIDAK_LULUS' => ['class' => 'bg-red-600', 'text' => 'Tidak Diterima']
        ];

        return $badges[$this->status] ?? ['class' => 'bg-gray-500', 'text' => 'Unknown'];
    }

    // Methods
    public static function generateNomorPendaftaran()
    {
        $year = date('Y');
        $month = date('m');
        $lastNumber = self::whereYear('created_at', $year)
                         ->whereMonth('created_at', $month)
                         ->count() + 1;
        
        return sprintf('%s%s%04d', $year, $month, $lastNumber);
    }

    public function isVerified()
    {
        return in_array($this->status, ['ADM_PASS', 'PAID', 'LULUS']);
    }

    public function isPaid()
    {
        return in_array($this->status, ['PAID', 'LULUS', 'TIDAK_LULUS']);
    }

    public function canPay()
    {
        return in_array($this->status, ['ADM_PASS', 'ADM_APPROVE', 'PAYMENT_PENDING']);
    }
}
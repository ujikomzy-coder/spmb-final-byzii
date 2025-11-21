<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'jurusan',
        'status',
        'keterangan',
        'profile_photo',
        'otp_code',
        'otp_expires_at',
        'is_verified',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'otp_expires_at' => 'datetime',
            'is_verified' => 'boolean',
        ];
    }

    // Relationships
    public function pendaftar()
    {
        return $this->hasOne(Pendaftar::class);
    }

    public function logAktivitas()
    {
        return $this->hasMany(LogAktivitas::class);
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class);
    }

    public function pembayaranVerified()
    {
        return $this->hasMany(Pembayaran::class, 'verified_by');
    }

    public function nilaiVerified()
    {
        return $this->hasMany(Nilai::class, 'verified_by');
    }

    public function wawancaraDilakukan()
    {
        return $this->hasMany(Wawancara::class, 'pewawancara_id');
    }

    public function verifikasiBerkas()
    {
        return $this->hasMany(VerifikasiBerkas::class, 'verifikator_id');
    }

    public function pengumumanDibuat()
    {
        return $this->hasMany(Pengumuman::class, 'created_by');
    }

    public function komentarDibuat()
    {
        return $this->hasMany(Komentar::class);
    }

    public function statusDiubah()
    {
        return $this->hasMany(RiwayatStatus::class, 'changed_by');
    }

    // Helper methods
    public function isAdmin()
    {
        return in_array($this->role, ['admin', 'verifikator', 'keuangan', 'kepsek']);
    }

    public function isPendaftar()
    {
        return $this->role === 'student';
    }
}

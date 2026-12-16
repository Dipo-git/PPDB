<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'phone',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSiswa(): bool
    {
        return $this->role === 'siswa';
    }

    public function pendaftaran(): HasOne
    {
        return $this->hasOne(Pendaftaran::class);
    }

    public function getOrCreatePendaftaran(): Pendaftaran
    {
        if ($this->pendaftaran) {
            // Ensure pembayaran exists
            if (!$this->pendaftaran->pembayaran) {
                Pembayaran::firstOrCreate(
                    ['pendaftaran_id' => $this->pendaftaran->id],
                    [
                        'invoice_number' => 'INV-' . $this->pendaftaran->no_pendaftaran,
                        'nominal' => 150000,
                        'metode_pembayaran' => 'transfer_bank',
                        'status' => 'belum_bayar',
                    ]
                );
            }
            // Ensure seleksi exists
            if (!$this->pendaftaran->seleksi) {
                Seleksi::firstOrCreate(
                    ['pendaftaran_id' => $this->pendaftaran->id],
                    [
                        'status_kehadiran' => 'terjadwal',
                        'hasil' => 'menunggu',
                    ]
                );
            }
            return $this->pendaftaran;
        }

        do {
            $noPendaftaran = 'PPDB-' . date('Y') . '-' . str_pad(mt_rand(1000, 9999), 4, '0', STR_PAD_LEFT);
        } while (Pendaftaran::where('no_pendaftaran', $noPendaftaran)->exists());

        $pendaftaran = Pendaftaran::create([
            'user_id' => $this->id,
            'no_pendaftaran' => $noPendaftaran,
            'status_pendaftaran' => 'draft',
            'tanggal_daftar' => now()->toDateString(),
        ]);

        Pembayaran::create([
            'pendaftaran_id' => $pendaftaran->id,
            'invoice_number' => 'INV-' . $noPendaftaran,
            'nominal' => 150000,
            'metode_pembayaran' => 'transfer_bank',
            'status' => 'belum_bayar',
        ]);

        Seleksi::create([
            'pendaftaran_id' => $pendaftaran->id,
            'status_kehadiran' => 'terjadwal',
            'hasil' => 'menunggu',
        ]);

        return $pendaftaran;
    }
}

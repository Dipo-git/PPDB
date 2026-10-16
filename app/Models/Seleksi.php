<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Seleksi extends Model
{
    use HasFactory;

    protected $table = 'seleksi';

    protected $fillable = [
        'pendaftaran_id',
        'jadwal_ujian',
        'ruangan',
        'sesi',
        'status_kehadiran',
        'nilai_akademik',
        'nilai_wawancara',
        'nilai_akhir',
        'hasil',
        'catatan',
    ];

    protected $casts = [
        'jadwal_ujian' => 'datetime',
        'nilai_akademik' => 'decimal:2',
        'nilai_wawancara' => 'decimal:2',
        'nilai_akhir' => 'decimal:2',
    ];

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kunjungan extends Model
{
    protected $fillable = [
        'mahasiswa_id',
        'nim_snapshot',
        'nama_snapshot',
        'program_studi_snapshot',
        'tanggal_kunjungan',
        'jam_kunjungan',
    ];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class);
    }
}


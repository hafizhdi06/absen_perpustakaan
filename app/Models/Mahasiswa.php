<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';

    protected $fillable = [
        'nim',
        'nama',
        'program_studi',
    ];

    public function kunjungans(): HasMany
    {
        return $this->hasMany(Kunjungan::class);
    }
}


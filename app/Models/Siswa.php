<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Siswa extends Model
{
    protected $fillable = [
        'nis',
        'nama',
        'jenis_kelamin',
        'kelas',
        'jurusan',
        'alamat',
        'no_telp',
        'kelas_id',
    ];

    public function kelasData(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
}

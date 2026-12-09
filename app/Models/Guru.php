<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $fillable = ['nip', 'nama_guru', 'mata_pelajaran_id', 'status'];

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class);
    }
}


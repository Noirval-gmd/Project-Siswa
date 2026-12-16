<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ekstrakurikuler extends Model
{
    protected $fillable = ['nama_ekskul'];

    public function siswas() { return $this->belongsToMany(Siswa::class, 'ekstrakurikuler_siswa'); }
}

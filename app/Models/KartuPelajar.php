<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KartuPelajar extends Model
{
    protected $fillable = ['siswa_id', 'nomor_kartu'];
    public function siswa() { return $this->belongsTo(Siswa::class); }
}

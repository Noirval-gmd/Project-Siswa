<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Siswa extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'kelas_id', 'nomor_induk', 'nama_lengkap', 'jenis_kelamin',
        'tempat_lahir', 'tanggal_lahir', 'alamat', 'nomor_telepon', 'email',
    ];

    public function kelas() { return $this->belongsTo(Kelas::class, 'kelas_id'); }
    public function kartuPelajar() { return $this->hasOne(KartuPelajar::class); }
    public function ekstrakurikulers() { return $this->belongsToMany(Ekstrakurikuler::class, 'ekstrakurikuler_siswa'); }
}

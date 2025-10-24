<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penduduk extends Model
{
    use HasFactory;

    // Nama tabel
    protected $table = 'penduduk';

    // Kolom yang bisa diisi massal
    protected $fillable = [
        'nama',
        'nik',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'pekerjaan',
        'alamat',
        'rt_id',
        'rw_id',
    ];

    // Relasi ke tabel RT
    public function rt()
    {
        return $this->belongsTo(Rt::class, 'rt_id');
    }

    // Relasi ke tabel RW
    public function rw()
    {
        return $this->belongsTo(Rw::class, 'rw_id');
    }

    // Accessor untuk umur otomatis (jika tanggal lahir diisi)
    public function getUmurAttribute()
    {
        if (!$this->tanggal_lahir) {
            return null;
        }

        return \Carbon\Carbon::parse($this->tanggal_lahir)->age;
    }
}

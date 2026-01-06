<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanKerja extends Model
{
    protected $table = 'laporan_kerja';
    protected $fillable = [
        'user_id',
        'tanggal',
        'lokasi',
        'jenis_pekerjaan',
        'deskripsi',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

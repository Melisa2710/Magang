<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengambilanMaterial extends Model
{
    protected $table = 'pengambilan_material';
    protected $fillable = [
        'user_id',
        'tanggal',
        'nama_material',
        'jumlah',
        'gudang',
        'keterangan'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

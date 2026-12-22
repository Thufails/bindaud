<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AkunLain extends Model
{
    protected $table = 'akun_lain';
    protected $primaryKey = 'kd_akun_lain';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kd_akun_lain',
        'nama_akun_lain',
        'keterangan',
        'aktif',   // ← tambah
    ];
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Akun extends Model
{
    protected $table = 'akun';
    protected $primaryKey = 'kd_akun';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kd_akun', 'nama_akun', 'induk', 'keterangan',
        'urutan', 'operasi', 'group_akun', 'aktif',
    ];

    public function parent()
    {
        return $this->belongsTo(Akun::class, 'induk', 'kd_akun');
    }

    public function children()
    {
        return $this->hasMany(Akun::class, 'induk', 'kd_akun');
    }

    public function scopeAktif($query)
    {
        return $query->where('aktif', 'Y');
    }

    public function scopeLeaf($query)
    {
        return $query->whereNotExists(function ($q) {
            $q->selectRaw(1)
              ->from('akun as child')
              ->whereColumn('child.induk', 'akun.kd_akun');
        });
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entitas extends Model
{
    protected $table = 'entitas';
    protected $primaryKey = 'kd_entitas';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kd_entitas', 'nama_entitas', 'induk', 'keterangan',
    ];

    public function parent()
    {
        return $this->belongsTo(Entitas::class, 'induk', 'kd_entitas');
    }

    public function children()
    {
        return $this->hasMany(Entitas::class, 'induk', 'kd_entitas');
    }

    /**
     * Kumpulkan semua kd_entitas dalam satu grup (induk + seluruh anak-cucu).
     * Menggunakan relasi children() secara rekursif.
     */
    public static function getGroupIds(string $kdInduk): array
    {
        $ids = [$kdInduk];
        $entitas = self::with('children')->find($kdInduk);

        if ($entitas) {
            foreach ($entitas->children as $child) {
                $ids = array_merge($ids, self::getGroupIds($child->kd_entitas));
            }
        }

        return array_values(array_unique($ids));
    }
}
<?php
// app/Models/Komplain.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Komplain extends Model
{
    protected $table = 'komplain';
    protected $primaryKey = 'kd_komplain';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'kd_user', 'tanggal', 'uraian', 'kategori',
        'prioritas', 'bulan', 'tahun', 'status', 'sumber',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'status'  => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kd_user', 'id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ((int) $this->status) {
            0 => 'Open',
            1 => 'Proses',
            2 => 'Selesai',
            3 => 'Batal',
            default => 'Tidak diketahui',
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ((int) $this->status) {
            0 => 'bg-red-100 text-red-700',
            1 => 'bg-yellow-100 text-yellow-700',
            2 => 'bg-green-100 text-green-700',
            3 => 'bg-gray-100 text-gray-700',
            default => 'bg-gray-100 text-gray-700',
        };
    }

    public function getPrioritasBadgeAttribute(): string
    {
        return match (strtolower($this->prioritas)) {
            'rendah' => 'bg-gray-100 text-gray-700',
            'sedang' => 'bg-blue-100 text-blue-700',
            'tinggi' => 'bg-orange-100 text-orange-700',
            'kritis' => 'bg-red-100 text-red-700',
            default  => 'bg-gray-100 text-gray-700',
        };
    }
}
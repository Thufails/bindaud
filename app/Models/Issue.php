<?php
// app/Models/Issue.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Issue extends Model
{
    protected $table = 'issue';
    protected $primaryKey = 'kd_issue';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'kd_user',
        'tanggal',
        'uraian',
        'bulan',
        'tahun',
        'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'status'  => 'integer',
    ];

    /**
     * Relasi ke User (pembuat issue).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kd_user', 'id');
    }

    /**
     * Label status untuk tampilan.
     */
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

    /**
     * Warna badge status (Tailwind).
     */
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

    /**
     * Scope: filter status.
     */
    public function scopeStatus($query, $status)
    {
        if ($status !== null && $status !== '') {
            return $query->where('status', (int) $status);
        }
        return $query;
    }
}
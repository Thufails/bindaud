<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualan';

    protected $fillable = [
        'no_transaksi', 'tanggal', 'kd_entitas', 'kd_produk',
        'qty', 'harga_satuan', 'total', 'keterangan', 'created_by',
    ];

    protected $casts = [
        'tanggal'      => 'date',
        'qty'          => 'decimal:2',
        'harga_satuan' => 'decimal:2',
        'total'        => 'decimal:2',
    ];

    public function entitas()
    {
        return $this->belongsTo(Entitas::class, 'kd_entitas', 'kd_entitas');
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'kd_produk', 'kd_produk');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Generate nomor transaksi otomatis: PJ-YYYYMMDD-XXXX
     */
    public static function generateNoTransaksi(string $tanggal): string
    {
        $prefix = 'PJ-' . date('Ymd', strtotime($tanggal)) . '-';
        $last = static::where('no_transaksi', 'like', $prefix . '%')
            ->orderByDesc('no_transaksi')
            ->value('no_transaksi');

        $urut = $last ? ((int) substr($last, -4)) + 1 : 1;
        return $prefix . str_pad($urut, 4, '0', STR_PAD_LEFT);
    }
}
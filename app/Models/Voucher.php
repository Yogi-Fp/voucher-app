<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $nama_voucher
 * @property float|string $harga
 * @property string|null $keterangan
 * @property bool $is_active
 * @property string $harga_formatted
 * @mixin \Eloquent
 */
class Voucher extends Model
{
    use HasFactory;
    protected $fillable = [
        'nama_voucher',
        'harga',
        'keterangan',
        'is_active',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    protected $appends = ['harga_formatted'];

    public function penjualan()
    {
        return $this->hasMany(Penjualan::class);
    }

    public function getHargaFormattedAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->harga, 0, ',', '.');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
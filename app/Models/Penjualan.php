<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $voucher_id
 * @property string $nama_voucher_snapshot
 * @property float|string $harga_saat_dijual
 * @property int $jumlah
 * @property float|string $total
 * @property Carbon|null $tanggal
 * @property string|null $jam
 * @property string|null $catatan
 * @property string $harga_formatted
 * @property string $total_formatted
 * @property string $tanggal_formatted
 * @mixin \Eloquent
 */
class Penjualan extends Model
{
    use HasFactory;

    protected $table = 'penjualan';

    protected $fillable = [
        'voucher_id',
        'nama_voucher_snapshot',
        'harga_saat_dijual',
        'jumlah',
        'total',
        'tanggal',
        'jam',
        'catatan',
    ];

    protected $casts = [
        'harga_saat_dijual' => 'decimal:2',
        'total' => 'decimal:2',
        'tanggal' => 'date',
    ];

    /**
     * @property Carbon|null $tanggal
     */

    public function voucher()
    {
        return $this->belongsTo(Voucher::class);
    }

    public function getHargaFormattedAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->harga_saat_dijual, 0, ',', '.');
    }

    public function getTotalFormattedAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->total, 0, ',', '.');
    }

    public function getTanggalFormattedAttribute(): string
    {
        return $this->tanggal ? $this->tanggal->format('d-m-Y') : '-';
    }

    public function getJamFormattedAttribute(): string
    {
        return $this->jam ? substr($this->jam, 0, 5) : '-';
    }

    // Scope filter by date range
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('tanggal', [$startDate, $endDate]);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('tanggal', today());
    }

    public function scopeThisMonth($query)
    {
        return $query->whereYear('tanggal', now()->year)
                     ->whereMonth('tanggal', now()->month);
    }

    public function scopeThisYear($query)
    {
        return $query->whereYear('tanggal', now()->year);
    }
}
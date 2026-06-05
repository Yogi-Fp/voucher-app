<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Voucher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    private function voucherQuery()
    {
        return Voucher::where(function ($q) {
            $q->where('nama_voucher', 'like', 'AXIS%')
              ->orWhere('nama_voucher', 'like', 'Telkomsel%')
              ->orWhere('nama_voucher', 'like', 'Indosat%')
              ->orWhere('nama_voucher', 'like', 'XL%')
              ->orWhere('nama_voucher', 'like', 'Kartu%');
        });
    }

    private function productQuery()
    {
        return Voucher::where(function ($q) {
            $q->where('nama_voucher', 'not like', 'AXIS%')
              ->where('nama_voucher', 'not like', 'Telkomsel%')
              ->where('nama_voucher', 'not like', 'Indosat%')
              ->where('nama_voucher', 'not like', 'XL%')
              ->where('nama_voucher', 'not like', 'Kartu%');
        });
    }
    public function index()
    {
        $summary = [
            'total_vouchers'      => $this->voucherQuery()->count(),
            'total_products'      => $this->productQuery()->count(),
            'active_vouchers'     => $this->voucherQuery()->where('is_active', true)->count(),
            'active_products'     => $this->productQuery()->where('is_active', true)->count(),
            'total_transaksi'     => Penjualan::count(),
            'total_pendapatan'    => Penjualan::sum('total'),
        ];

        return view('dashboard', compact('summary'));
    }

    public function stats(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'total_vouchers'   => $this->voucherQuery()->count(),
                'total_products'   => $this->productQuery()->count(),
                'active_vouchers'  => $this->voucherQuery()->where('is_active', true)->count(),
                'active_products'  => $this->productQuery()->where('is_active', true)->count(),
                'total_transaksi'  => Penjualan::count(),
                'total_pendapatan' => Penjualan::sum('total'),
            ],
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\VoucherRequest;
use App\Models\Voucher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $vouchers = Voucher::when($search, function ($q) use ($search) {
                $q->where('nama_voucher', 'like', "%{$search}%");
            })
            ->orderByRaw("CASE
                WHEN lower(nama_voucher) LIKE 'axis%' THEN 1
                WHEN lower(nama_voucher) LIKE 'telkomsel%' THEN 2
                WHEN lower(nama_voucher) LIKE 'indosat%' THEN 3
                WHEN lower(nama_voucher) LIKE 'xl%' THEN 4
                WHEN lower(nama_voucher) LIKE 'kartu%' THEN 5
                ELSE 6 END")
            ->orderBy('nama_voucher')
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $vouchers,
                'html' => view('vouchers._table', compact('vouchers'))->render(),
            ]);
        }

        return view('vouchers.index', compact('vouchers', 'search'));
    }

    public function store(VoucherRequest $request): JsonResponse
    {
        $voucher = Voucher::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => "Voucher '{$voucher->nama_voucher}' berhasil ditambahkan.",
            'data' => $voucher,
        ]);
    }

    public function show(Voucher $voucher): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $voucher,
        ]);
    }

    public function update(VoucherRequest $request, Voucher $voucher): JsonResponse
    {
        $voucher->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => "Voucher '{$voucher->nama_voucher}' berhasil diperbarui.",
            'data' => $voucher,
        ]);
    }

    public function destroy(Voucher $voucher): JsonResponse
    {
        // Cek apakah voucher punya transaksi
        if ($voucher->penjualan()->exists()) {
            return response()->json([
                'success' => false,
                'message' => "Voucher '{$voucher->nama_voucher}' tidak dapat dihapus karena memiliki riwayat transaksi.",
            ], 422);
        }

        $nama = $voucher->nama_voucher;
        $voucher->delete();

        return response()->json([
            'success' => true,
            'message' => "Voucher '{$nama}' berhasil dihapus.",
        ]);
    }

    // AJAX: get harga voucher
    public function getHarga(Voucher $voucher): JsonResponse
    {
        return response()->json([
            'success' => true,
            'harga' => $voucher->harga,
            'harga_formatted' => $voucher->harga_formatted,
        ]);
    }

    // AJAX: live search
    public function search(Request $request): JsonResponse
    {
        $q = $request->get('q', '');
        $vouchers = Voucher::active()
            ->where('nama_voucher', 'like', "%{$q}%")
            ->orderBy('harga')
            ->limit(10)
            ->get(['id', 'nama_voucher', 'harga']);

        return response()->json([
            'success' => true,
            'data' => $vouchers,
        ]);
    }
}
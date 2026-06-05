<?php

namespace App\Http\Controllers;

use App\Http\Requests\VoucherRequest;
use App\Models\Voucher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $products = Voucher::when($search, function ($q) use ($search) {
                $q->where('nama_voucher', 'like', "%{$search}%");
            })
            ->where(function ($q) {
                $q->where('nama_voucher', 'not like', 'AXIS%')
                  ->where('nama_voucher', 'not like', 'Telkomsel%')
                  ->where('nama_voucher', 'not like', 'Indosat%')
                  ->where('nama_voucher', 'not like', 'XL%')
                  ->where('nama_voucher', 'not like', 'Kartu%');
            })
            ->orderBy('nama_voucher')
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $products,
                'html' => view('vouchers._table', ['vouchers' => $products, 'resource' => 'products'])->render(),
            ]);
        }

        return view('products.index', compact('products', 'search'));
    }

    public function store(VoucherRequest $request): JsonResponse
    {
        $product = Voucher::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => "Produk '{$product->nama_voucher}' berhasil ditambahkan.",
            'data' => $product,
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
            'message' => "Produk '{$voucher->nama_voucher}' berhasil diperbarui.",
            'data' => $voucher,
        ]);
    }

    public function destroy(Voucher $voucher): JsonResponse
    {
        if ($voucher->penjualan()->exists()) {
            return response()->json([
                'success' => false,
                'message' => "Produk '{$voucher->nama_voucher}' tidak dapat dihapus karena memiliki riwayat transaksi.",
            ], 422);
        }

        $nama = $voucher->nama_voucher;
        $voucher->delete();

        return response()->json([
            'success' => true,
            'message' => "Produk '{$nama}' berhasil dihapus.",
        ]);
    }
}
<?php

namespace App\Http\Controllers;

use App\Http\Requests\PenjualanRequest;
use App\Models\Penjualan;
use App\Models\Voucher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    public function index(Request $request)
    {
        $search     = $request->get('search', '');
        $startDate  = $request->get('start_date', '');
        $endDate    = $request->get('end_date', '');

        $query = Penjualan::with('voucher')
            ->when($search, function ($q) use ($search) {
                $q->where(function ($q2) use ($search) {
                    $q2->where('nama_voucher_snapshot', 'like', "%{$search}%")
                       ->orWhereHas('voucher', fn($q3) => $q3->where('nama_voucher', 'like', "%{$search}%"));
                });
            })
            ->when($startDate, fn($q) => $q->whereDate('tanggal', '>=', $startDate))
            ->when($endDate,   fn($q) => $q->whereDate('tanggal', '<=', $endDate))
            ->orderByDesc('tanggal')
            ->orderByDesc('jam');

        $penjualan = $query->paginate(15)->withQueryString();

        return view('penjualan.index', compact('penjualan', 'search', 'startDate', 'endDate'));
    }

    public function store(PenjualanRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $penjualanItems = [];
        $createdCount = 0;

        if (!empty($validated['items'])) {
            foreach ($validated['items'] as $item) {
                $voucher = Voucher::findOrFail($item['voucher_id']);
                $data = [
                    'voucher_id'            => $voucher->id,
                    'nama_voucher_snapshot' => $voucher->nama_voucher,
                    'harga_saat_dijual'     => $voucher->harga,
                    'jumlah'                => $item['jumlah'],
                    'total'                 => $voucher->harga * $item['jumlah'],
                    'tanggal'               => $validated['tanggal'],
                    'jam'                   => $validated['jam'],
                    'catatan'               => $validated['catatan'] ?? null,
                ];

                $penjualanItems[] = Penjualan::create($data);
                $createdCount++;
            }
        } else {
            $voucher = Voucher::findOrFail($validated['voucher_id']);
            $data = array_merge($validated, [
                'nama_voucher_snapshot' => $voucher->nama_voucher,
                'harga_saat_dijual'     => $voucher->harga,
                'total'                 => $voucher->harga * $validated['jumlah'],
            ]);
            $penjualanItems[] = Penjualan::create($data);
            $createdCount = 1;
        }

        return response()->json([
            'success' => true,
            'message' => "{$createdCount} item penjualan berhasil dicatat.",
            'data' => $penjualanItems,
        ]);
    }

    public function show(Penjualan $penjualan): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $penjualan->load('voucher'),
        ]);
    }

    public function update(PenjualanRequest $request, Penjualan $penjualan): JsonResponse
    {
        $validated = $request->validated();
        $voucher = Voucher::findOrFail($validated['voucher_id']);

        $data = $validated;
        $data['nama_voucher_snapshot'] = $voucher->nama_voucher;
        $data['harga_saat_dijual']     = $voucher->harga;
        $data['total']                 = $voucher->harga * $data['jumlah'];

        $penjualan->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil diperbarui.',
            'data' => $penjualan->fresh()->load('voucher'),
        ]);
    }

    public function destroy(Penjualan $penjualan): JsonResponse
    {
        $penjualan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil dihapus.',
        ]);
    }
}
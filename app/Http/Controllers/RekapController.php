<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->get('start_date', now()->subDays(7)->format('Y-m-d'));
        $endDate   = $request->get('end_date', now()->format('Y-m-d'));

        $rekap = Penjualan::select(
                'tanggal',
                DB::raw('COUNT(*) as jumlah_transaksi'),
                DB::raw('SUM(jumlah) as total_voucher'),
                DB::raw('SUM(total) as total_pendapatan')
            )
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        return view('rekap.index', compact('rekap', 'startDate', 'endDate'));
    }

    public function filter(Request $request)
    {
        return redirect()->route('rekap.index', $request->only(['start_date', 'end_date']));
    }

    public function detail($tanggal)
    {
        $detail = Penjualan::where('tanggal', $tanggal)
            ->orderByDesc('jam')
            ->get();

        return view('rekap.detail', compact('detail', 'tanggal'));
    }

    public function destroy($tanggal)
    {
        $count = Penjualan::where('tanggal', $tanggal)->delete();

        return redirect()->route('rekap.index')
            ->with('success', "Rekap tanggal {$tanggal} berhasil dihapus ({$count} transaksi).");
    }
}

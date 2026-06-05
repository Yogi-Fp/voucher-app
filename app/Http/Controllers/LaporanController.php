<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function bulanan(Request $request)
    {
        $tahun  = $request->get('tahun', now()->year);
        $bulan  = $request->get('bulan', now()->month);

        $startDate = \Carbon\Carbon::create($tahun, $bulan, 1)->startOfMonth()->toDateString();
        $endDate   = \Carbon\Carbon::create($tahun, $bulan, 1)->endOfMonth()->toDateString();

        $transaksi = Penjualan::with('voucher')
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->orderBy('tanggal')->orderBy('jam')
            ->get();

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

        $voucherStats = Penjualan::select(
                'nama_voucher_snapshot',
                DB::raw('SUM(jumlah) as total_terjual'),
                DB::raw('SUM(total) as total_pendapatan')
            )
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->groupBy('nama_voucher_snapshot')
            ->orderByDesc('total_terjual')
            ->get();

        $summary = [
            'total_transaksi'       => $transaksi->count(),
            'total_voucher_terjual' => $transaksi->sum('jumlah'),
            'total_pendapatan'      => $transaksi->sum('total'),
        ];

        $tahunList  = range(now()->year, now()->year - 3);
        $bulanList  = [
            1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',
            7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
        ];

        return view('laporan.bulanan', compact(
            'transaksi', 'rekap', 'voucherStats', 'summary',
            'tahun', 'bulan', 'tahunList', 'bulanList', 'startDate', 'endDate'
        ));
    }

    public function tahunan(Request $request)
    {
        $tahun = $request->get('tahun', now()->year);

        $rekap = Penjualan::select(
                DB::raw('MONTH(tanggal) as bulan'),
                DB::raw('COUNT(*) as jumlah_transaksi'),
                DB::raw('SUM(jumlah) as total_voucher'),
                DB::raw('SUM(total) as total_pendapatan')
            )
            ->whereYear('tanggal', $tahun)
            ->groupBy(DB::raw('MONTH(tanggal)'))
            ->orderBy(DB::raw('MONTH(tanggal)'))
            ->get();

        $voucherStats = Penjualan::select(
                'nama_voucher_snapshot',
                DB::raw('SUM(jumlah) as total_terjual'),
                DB::raw('SUM(total) as total_pendapatan')
            )
            ->whereYear('tanggal', $tahun)
            ->groupBy('nama_voucher_snapshot')
            ->orderByDesc('total_terjual')
            ->get();

        $summary = Penjualan::whereYear('tanggal', $tahun)
            ->selectRaw('COUNT(*) as total_transaksi, SUM(jumlah) as total_voucher, SUM(total) as total_pendapatan')
            ->first();

        $tahunList = range(now()->year, now()->year - 5);

        $bulanNames = [
            1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'Mei',6=>'Jun',
            7=>'Jul',8=>'Ags',9=>'Sep',10=>'Okt',11=>'Nov',12=>'Des'
        ];

        return view('laporan.tahunan', compact('rekap', 'voucherStats', 'summary', 'tahun', 'tahunList', 'bulanNames'));
    }
}
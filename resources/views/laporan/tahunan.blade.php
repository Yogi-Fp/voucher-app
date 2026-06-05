@extends('layouts.app')

@section('title', 'Laporan Tahunan')
@section('page-title', 'Laporan Tahunan')

@section('content')
<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-header">Filter Tahunan</div>
        <div class="card-body">
            <form method="GET" action="{{ route('laporan.tahunan') }}" class="row g-3 align-items-end">
                <div class="col-sm-8">
                    <label class="form-label">Pilih Tahun</label>
                    <select name="tahun" class="form-select">
                        @foreach($tahunList as $tahunItem)
                            <option value="{{ $tahunItem }}" {{ $tahunItem == $tahun ? 'selected' : '' }}>{{ $tahunItem }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-4 text-end">
                    <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row gy-4">
        <div class="col-lg-4">
            <div class="stat-card">
                <div class="stat-label">Total Transaksi</div>
                <div class="stat-value">{{ number_format($summary->total_transaksi ?? 0) }}</div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="stat-card">
                <div class="stat-label">Total Voucher</div>
                <div class="stat-value">{{ number_format($summary->total_voucher ?? 0) }}</div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="stat-card">
                <div class="stat-label">Total Pendapatan</div>
                <div class="stat-value money">Rp {{ number_format($summary->total_pendapatan ?? 0, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">Rekap Bulanan</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Bulan</th>
                            <th>Jumlah Transaksi</th>
                            <th>Total Voucher</th>
                            <th>Total Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rekap as $item)
                            <tr>
                                <td>{{ $bulanNames[$item->bulan] ?? $item->bulan }}</td>
                                <td>{{ number_format($item->jumlah_transaksi) }}</td>
                                <td>{{ number_format($item->total_voucher) }}</td>
                                <td class="money">Rp {{ number_format($item->total_pendapatan, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4">Tidak ada data untuk tahun ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">Voucher Terlaris Tahun Ini</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nama Voucher</th>
                            <th>Total Terjual</th>
                            <th>Total Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($voucherStats as $item)
                            <tr>
                                <td>{{ $item->nama_voucher_snapshot }}</td>
                                <td>{{ number_format($item->total_terjual) }}</td>
                                <td class="money">Rp {{ number_format($item->total_pendapatan, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-4">Tidak ada data voucher.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

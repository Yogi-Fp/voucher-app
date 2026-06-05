@extends('layouts.app')

@section('title', 'Riwayat Penjualan')
@section('page-title', 'Riwayat Penjualan')

@section('content')
<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-header">Filter Penjualan</div>
        <div class="card-body">
            <form method="GET" action="{{ route('penjualan.index') }}" class="row g-3">
                <div class="col-12 col-sm-4">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
                </div>
                <div class="col-12 col-sm-4">
                    <label class="form-label">Tanggal Akhir</label>
                    <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
                </div>
                <div class="col-12 col-sm-4">
                    <label class="form-label">Cari</label>
                    <input type="text" name="search" class="form-control" placeholder="Cari Produk" value="{{ $search }}">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel me-2"></i>Terapkan Filter
                    </button>
                    @if($startDate || $endDate || $search)
                        <a href="{{ route('penjualan.index') }}" class="btn btn-outline-secondary ms-2">
                            <i class="bi bi-arrow-clockwise me-2"></i>Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Daftar Penjualan</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Voucher</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($penjualan as $item)
                            <tr>
                                <td>{{ $item->tanggal_formatted }}</td>
                                <td>{{ $item->getJamFormattedAttribute() }}</td>
                                <td>{{ $item->nama_voucher_snapshot }}</td>
                                <td>{{ $item->harga_formatted }}</td>
                                <td>{{ number_format($item->jumlah) }}</td>
                                <td>{{ $item->total_formatted }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">Tidak ada data penjualan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-between align-items-center">
            <div>{{ $penjualan->total() }} transaksi ditemukan.</div>
            <div>{{ $penjualan->links() }}</div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row gy-4">
        <div class="col-12 col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <div class="stat-label">Total Voucher</div>
                        <div class="stat-value">{{ number_format($summary['total_vouchers']) }}</div>
                    </div>
                    <div class="stat-icon text-white bg-primary bg-opacity-10 rounded-3">
                        <i class="bi bi-tags"></i>
                    </div>
                </div>
                <div class="text-secondary">Semua voucher tersimpan.</div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <div class="stat-label">Voucher Aktif</div>
                        <div class="stat-value">{{ number_format($summary['active_vouchers']) }}</div>
                    </div>
                    <div class="stat-icon text-white bg-success bg-opacity-10 rounded-3">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                </div>
                <div class="text-secondary">Voucher yang dapat digunakan.</div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <div class="stat-label">Produk Aktif</div>
                        <div class="stat-value">{{ number_format($summary['active_products']) }}</div>
                    </div>
                    <div class="stat-icon text-white bg-info bg-opacity-10 rounded-3">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
                <div class="text-secondary">Produk non-voucher pulsa aktif.</div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <div class="stat-label">Total Produk</div>
                        <div class="stat-value">{{ number_format($summary['total_products']) }}</div>
                    </div>
                    <div class="stat-icon text-white bg-secondary bg-opacity-10 rounded-3">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
                <div class="text-secondary">Produk non-voucher pulsa.</div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <div class="stat-label">Total Transaksi</div>
                        <div class="stat-value">{{ number_format($summary['total_transaksi']) }}</div>
                    </div>
                    <div class="stat-icon text-white bg-warning bg-opacity-10 rounded-3">
                        <i class="bi bi-receipt"></i>
                    </div>
                </div>
                <div class="text-secondary">Transaksi penjualan voucher.</div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <div class="stat-label">Pendapatan</div>
                        <div class="stat-value money">Rp {{ number_format($summary['total_pendapatan'], 0, ',', '.') }}</div>
                    </div>
                    <div class="stat-icon text-white bg-info bg-opacity-10 rounded-3">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                </div>
                <div class="text-secondary">Total nilai penjualan.</div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">Selamat datang di VoucherPOS</div>
        <div class="card-body">
            <p>Gunakan menu sidebar untuk menambahkan penjualan, melihat riwayat, dan membuat laporan.</p>
            <div class="row">
                <div class="col-sm-6 col-lg-4 mb-3">
                    <a href="{{ route('penjualan.index') }}" class="btn btn-outline-primary w-100">Riwayat Penjualan</a>
                </div>
                <div class="col-sm-6 col-lg-4 mb-3">
                    <a href="{{ route('vouchers.index') }}" class="btn btn-outline-primary w-100">Master Voucher</a>
                </div>
                <div class="col-sm-6 col-lg-4 mb-3">
                    <a href="{{ route('rekap.index') }}" class="btn btn-outline-primary w-100">Laporan Harian</a>
                </div>
                <div class="col-sm-6 col-lg-4 mb-3">
                    <a href="{{ route('laporan.bulanan') }}" class="btn btn-outline-primary w-100">Laporan Bulanan</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

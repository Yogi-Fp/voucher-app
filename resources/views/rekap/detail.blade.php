@extends('layouts.app')

@section('title', 'Detail Rekap')
@section('page-title', 'Detail Rekap')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-1">Detail Rekap {{ \Carbon\Carbon::parse($tanggal)->format('d-m-Y') }}</h3>
            <div class="text-muted">Riwayat transaksi per tanggal.</div>
        </div>
        <button type="button" class="btn btn-outline-secondary" onclick="downloadPNG('#rekapReceipt', 'rekap_{{ $tanggal }}')">
            <i class="bi bi-download me-1"></i> Unduh PNG
        </button>
    </div>

    <div id="rekapReceipt" class="receipt-card mb-4 px-4 py-4">
        @php
            $printedAt = now()->format('H:i d-m-Y');
            $grandTotal = $detail->sum('total');
            $transactionCount = $detail->count();
        @endphp

        <div class="text-center mb-3">
            <div class="receipt-title">INDOMARET</div>
            <div class="receipt-subtitle">Struk Rekap VoucherPOS</div>
            <small>{{ \Carbon\Carbon::parse($tanggal)->format('d-m-Y') }} • {{ $printedAt }}</small>
        </div>

        <div class="receipt-divider mb-3"></div>

        <div class="table-responsive">
            <table class="table table-borderless mb-0 small">
                <thead>
                    <tr class="text-secondary small text-uppercase">
                        <th>Jam</th>
                        <th>Item</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($detail as $item)
                        <tr class="border-bottom">
                            <td>{{ $item->getJamFormattedAttribute() }}</td>
                            <td>
                                <div class="fw-semibold">{{ $item->nama_voucher_snapshot }}</div>
                                <small class="text-muted">{{ $item->jumlah }} x {{ $item->harga_formatted }}</small>
                            </td>
                            <td class="text-end">{{ $item->total_formatted }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-4">Tidak ada transaksi untuk tanggal ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="receipt-divider my-3"></div>

        <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="text-muted small">Jumlah Transaksi</div>
            <div class="receipt-total">{{ number_format($transactionCount) }}</div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="text-muted small">Grand Total</div>
            <div class="receipt-total">Rp {{ number_format($grandTotal, 0, ',', '.') }}</div>
        </div>

        <div class="receipt-divider mb-3"></div>
        <div class="text-center text-muted small">Terima kasih telah menggunakan VoucherPOS.</div>
        <div class="text-center text-muted small">Struk ini dilindungi dan hanya untuk keperluan internal.</div>
    </div>

    <div class="mb-4">
        <a href="{{ route('rekap.index') }}" class="btn btn-outline-primary">Kembali ke Rekap</a>
    </div>

    <div class="card">
        <div class="card-header">Rincian Transaksi</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Jam</th>
                            <th>Voucher</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($detail as $item)
                            <tr>
                                <td>{{ $item->getJamFormattedAttribute() }}</td>
                                <td>{{ $item->nama_voucher_snapshot }}</td>
                                <td>{{ $item->harga_formatted }}</td>
                                <td>{{ number_format($item->jumlah) }}</td>
                                <td>{{ $item->total_formatted }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">Tidak ada transaksi untuk tanggal ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

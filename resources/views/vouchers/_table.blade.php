<div class="table-responsive">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>Nama Voucher</th>
                <th>Harga</th>
                <th>Status</th>
                <th>Dibuat</th>
                <th class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @php
                $resource = $resource ?? 'vouchers';
                $currentGroup = null;
                $getGroup = fn($name) => match (true) {
                    str_starts_with(strtolower($name), 'axis') => 'AXIS',
                    str_starts_with(strtolower($name), 'telkomsel') => 'TELKOMSEL',
                    str_starts_with(strtolower($name), 'indosat') => 'INDOSAT',
                    str_starts_with(strtolower($name), 'xl') => 'XL',
                    str_starts_with(strtolower($name), 'kartu') => 'KARTU',
                    default => 'PRODUK LAIN',
                };
            @endphp
            @forelse($vouchers as $voucher)
                @php
                    $group = $getGroup($voucher->nama_voucher);
                @endphp
                @if($group !== $currentGroup)
                    <tr style="background-color: rgba(99,102,241,.08) !important;">
                        <td colspan="5" class="fw-semibold text-uppercase small" style="color: #64748b !important;">{{ $group }}</td>
                    </tr>
                    @php $currentGroup = $group; @endphp
                @endif
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $voucher->nama_voucher }}</div>
                        <div class="text-muted small">{{ $voucher->keterangan }}</div>
                    </td>
                    <td>{{ $voucher->harga_formatted }}</td>
                    <td>
                        <span class="badge {{ $voucher->is_active ? 'bg-success' : 'bg-secondary' }}">
                            {{ $voucher->is_active ? 'Aktif' : 'Tidak Aktif' }}
                        </span>
                    </td>
                    <td>{{ $voucher->created_at?->format('d-m-Y') ?? '-' }}</td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-outline-secondary btn-edit-resource"
                                data-resource="{{ $resource }}" data-id="{{ $voucher->id }}">
                            Edit
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger btn-delete-resource"
                                data-resource="{{ $resource }}" data-id="{{ $voucher->id }}">
                            Hapus
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-4">Tidak ada item untuk ditampilkan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

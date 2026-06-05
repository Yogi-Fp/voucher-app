@extends('layouts.app')

@section('title', 'Master Voucher')
@section('page-title', 'Master Voucher')

@section('content')
<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-header">Daftar Voucher</div>
        <div class="card-body">
                <div class="d-flex flex-column flex-md-row gap-3 justify-content-between align-items-start mb-4">
                    <div>
                        <p class="mb-2">Kelola voucher dan produk operator di sini.</p>
                    </div>
                    <button type="button" class="btn btn-primary" id="btnTambahVoucher" data-resource="vouchers">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Voucher
                    </button>
                </div>
            <form method="GET" action="{{ route('vouchers.index') }}" class="row g-3">
                <div class="col-12 col-sm-6">
                    <label class="form-label">Cari Voucher</label>
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Masukkan nama voucher" value="{{ $search }}">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
                @if($search)
                    <div class="col-12 col-sm-6 d-flex align-items-end">
                        <a href="{{ route('vouchers.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-arrow-clockwise me-2"></i>Reset
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>

  

    <div class="card">
        <div class="card-body p-0">
            @include('vouchers._table', ['vouchers' => $vouchers, 'resource' => 'vouchers'])
        </div>
        <div class="card-footer">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <div class="text-muted small">{{ $vouchers->total() }} voucher ditemukan.</div>
                @if ($vouchers->hasPages())
                    <div class="btn-group">
                        <a href="{{ $vouchers->previousPageUrl() }}" class="btn btn-sm btn-outline-primary {{ $vouchers->onFirstPage() ? 'disabled' : '' }}">
                            <i class="bi bi-chevron-left"></i>
                            Sebelumnya
                        </a>
                        <span class="btn btn-sm btn-outline-secondary disabled">
                            Halaman {{ $vouchers->currentPage() }} / {{ $vouchers->lastPage() }}
                        </span>
                        <a href="{{ $vouchers->nextPageUrl() }}" class="btn btn-sm btn-outline-primary {{ $vouchers->hasMorePages() ? '' : 'disabled' }}">
                            Berikutnya
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@include('shared.manage-resource-modal', ['resource' => 'vouchers', 'resourceLabel' => 'Voucher'])

@push('scripts')
<script>
    const voucherModal = new bootstrap.Modal(document.getElementById('modalManageResource'));
    const voucherResourceType = 'vouchers';

    document.getElementById('btnTambahVoucher')?.addEventListener('click', () => {
        openResourceModal(voucherResourceType, 'Tambah Voucher');
    });

    document.querySelectorAll('.btn-edit-resource[data-resource="vouchers"]').forEach(btn => {
        btn.addEventListener('click', () => openResourceModal(voucherResourceType, 'Edit Voucher', btn.dataset.id));
    });

    document.querySelectorAll('.btn-delete-resource[data-resource="vouchers"]').forEach(btn => {
        btn.addEventListener('click', () => deleteResource(voucherResourceType, btn.dataset.id));
    });

    function openResourceModal(resource, title, id = null) {
        document.getElementById('resourceActionLabel').textContent = title;
        document.getElementById('resourceType').value = resource;
        document.getElementById('resourceId').value = id || '';
        document.getElementById('nama_voucher').value = '';
        document.getElementById('harga').value = '';
        document.getElementById('keterangan').value = '';
        document.getElementById('is_active').checked = true;

        if (id) {
            apiCall(`/${resource}/${id}`, 'GET').then(res => {
                if (res.success) {
                    document.getElementById('nama_voucher').value = res.data.nama_voucher;
                    document.getElementById('harga').value = res.data.harga;
                    document.getElementById('keterangan').value = res.data.keterangan || '';
                    document.getElementById('is_active').checked = res.data.is_active;
                }
            });
        }
        voucherModal.show();
    }

    document.getElementById('btnSaveResource')?.addEventListener('click', async () => {
        const resource = document.getElementById('resourceType').value;
        const id = document.getElementById('resourceId').value;
        const url = id ? `/${resource}/${id}` : `/${resource}`;
        const method = id ? 'PUT' : 'POST';

        const payload = {
            nama_voucher: document.getElementById('nama_voucher').value.trim(),
            harga: parseFloat(document.getElementById('harga').value) || 0,
            keterangan: document.getElementById('keterangan').value.trim(),
            is_active: document.getElementById('is_active').checked ? 1 : 0,
        };

        const res = await apiCall(url, method, payload);
        if (res.success) {
            showToast(res.message);
            voucherModal.hide();
            setTimeout(() => location.reload(), 600);
        } else {
            showToast(res.message || 'Terjadi kesalahan.', 'error');
        }
    });

    async function deleteResource(resource, id) {
        if (!confirm('Hapus item ini?')) return;
        const res = await apiCall(`/${resource}/${id}`, 'DELETE');
        if (res.success) {
            showToast(res.message);
            setTimeout(() => location.reload(), 600);
        } else {
            showToast(res.message || 'Gagal menghapus.', 'error');
        }
    }
</script>
@endpush
@endsection

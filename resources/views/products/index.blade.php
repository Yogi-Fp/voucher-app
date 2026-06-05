@extends('layouts.app')

@section('title', 'Produk Lain')
@section('page-title', 'Produk Lain')

@section('content')
<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-header">Daftar Produk Lain</div>
        <div class="card-body">
            <div class="d-flex flex-column flex-md-row gap-3 justify-content-between align-items-start mb-4">
                <div>
                    <p class="mb-2">Kelola produk non-voucher seperti minuman dan snack di sini.</p>
                </div>
                <button type="button" class="btn btn-primary" id="btnTambahProduk" data-resource="products">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Produk
                </button>
            </div>
            <form method="GET" action="{{ route('products.index') }}" class="row g-3">
                <div class="col-12 col-sm-6">
                    <label class="form-label">Cari Produk</label>
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Masukkan nama produk" value="{{ $search }}">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
                @if($search)
                    <div class="col-12 col-sm-6 d-flex align-items-end">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-arrow-clockwise me-2"></i>Reset
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @include('vouchers._table', ['vouchers' => $products, 'resource' => 'products'])
        </div>
        <div class="card-footer">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <div class="text-muted small">{{ $products->total() }} produk ditemukan.</div>
                @if ($products->hasPages())
                    <div class="btn-group">
                        <a href="{{ $products->previousPageUrl() }}" class="btn btn-sm btn-outline-primary {{ $products->onFirstPage() ? 'disabled' : '' }}">
                            <i class="bi bi-chevron-left"></i>
                            Sebelumnya
                        </a>
                        <span class="btn btn-sm btn-outline-secondary disabled">
                            Halaman {{ $products->currentPage() }} / {{ $products->lastPage() }}
                        </span>
                        <a href="{{ $products->nextPageUrl() }}" class="btn btn-sm btn-outline-primary {{ $products->hasMorePages() ? '' : 'disabled' }}">
                            Berikutnya
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@include('shared.manage-resource-modal', ['resource' => 'products', 'resourceLabel' => 'Produk'])

@push('scripts')
<script>
    const productModal = new bootstrap.Modal(document.getElementById('modalManageResource'));
    const productForm = document.getElementById('formManageResource');
    const productResourceType = 'products';

    document.getElementById('btnTambahProduk')?.addEventListener('click', () => {
        openResourceModal(productResourceType, 'Tambah Produk');
    });

    document.querySelectorAll('.btn-edit-resource[data-resource="products"]').forEach(btn => {
        btn.addEventListener('click', () => openResourceModal(productResourceType, 'Edit Produk', btn.dataset.id));
    });

    document.querySelectorAll('.btn-delete-resource[data-resource="products"]').forEach(btn => {
        btn.addEventListener('click', () => deleteResource(productResourceType, btn.dataset.id));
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
        productModal.show();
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
            productModal.hide();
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

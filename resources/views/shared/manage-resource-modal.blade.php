<div class="modal fade" id="modalManageResource" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px;border:1px solid var(--bs-border-color);">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="resourceActionLabel">
                    <i class="bi bi-plus-circle me-2 text-primary"></i>Tambah {{ $resourceLabel ?? 'Item' }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form id="formManageResource" novalidate>
                    <input type="hidden" id="resourceId" name="id">
                    <input type="hidden" id="resourceType" name="resource" value="{{ $resource }}">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama {{ $resourceLabel ?? 'Item' }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_voucher" name="nama_voucher" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Harga <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="harga" name="harga" min="0" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Status</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" id="is_active" checked>
                                <label class="form-check-label" for="is_active">Aktif</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btnSaveResource">
                    <i class="bi bi-check2 me-1"></i> Simpan
                </button>
            </div>
        </div>
    </div>
</div>
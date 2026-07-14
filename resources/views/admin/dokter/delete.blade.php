{{-- resources/views/admin/dokter/delete.blade.php --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center py-4">
                <div class="delete-icon mb-3"><i class="bi bi-exclamation-triangle"></i></div>
                <h5 class="mb-2">Hapus Jadwal?</h5>
                <p class="text-muted small mb-0">
                    Jadwal <strong id="deleteJadwalNama"></strong> akan dihapus permanen dan tidak dapat dikembalikan.
                </p>
            </div>
            <div class="modal-footer justify-content-center border-0 pb-4">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="btnConfirmDelete">
                    <span class="btn-text">Ya, Hapus</span>
                    <span class="spinner-border spinner-border-sm d-none" id="btnDeleteSpinner"></span>
                </button>
            </div>
        </div>
    </div>
</div>
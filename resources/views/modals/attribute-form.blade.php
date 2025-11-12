<div class="modal fade" id="attributeModal" tabindex="-1">
    <div class="modal-dialog" style="max-width: 500px;">
        <div class="modal-content">
            <form id="formAttribute">
                @csrf
                <input type="hidden" id="attribute_id" name="id">
                <div class="modal-header" style="background-color: #f7f7f8; color: #000; border-bottom: 1px solid #e5e5e5; padding: 16px 20px;;">
                    <h5 class="modal-title">Tambah Atribut</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="attribute_name" class="form-label">Nama Atribut</label>
                        <input type="text" name="name" id="attribute_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="attribute_stock" class="form-label">Stok</label>
                        <input type="number" name="stock" id="attribute_stock" class="form-control" min="0" required>
                    </div>
                </div>
                <div class="modal-footer" style="background-color: #f7f7f8; color: #000; border-bottom: 1px solid #e5e5e5; padding: 16px 20px;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="productModal" tabindex="-1">
    <div class="modal-dialog" style="max-width: 600px;">
        <div class="modal-content">
            <form id="formProduct">
                @csrf
                <input type="hidden" id="product_id" name="id">
                <div class="modal-header" style="background-color: #f7f7f8; color: #000; border-bottom: 1px solid #e5e5e5; padding: 16px 20px;">
                    <h5 class="modal-title"></i>Tambah Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="product_name" class="form-label">Nama Produk</label>
                        <input type="text" name="name" id="product_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="product_stock" class="form-label">Stok Awal</label>
                        <input type="number" name="stock" id="product_stock" class="form-control" min="0" required>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <label class="form-label">Atribut yang Digunakan</label>
                            <div id="attributeSelector" class="d-flex flex-wrap gap-2 mt-2">
                                @foreach ($attributes as $a)
                                    <button type="button" class="btn btn-outline-secondary toggle-attribute" data-id="{{ $a->id }}">
                                        {{ $a->name }}
                                    </button>
                                @endforeach
                            </div>
                        <input type="hidden" name="selected_attributes" id="selected_attributes">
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
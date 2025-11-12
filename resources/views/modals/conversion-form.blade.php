<div class="modal fade" id="modalAddConversion" tabindex="-1">
    <div class="modal-dialog" style="max-width: 600px;">
        <div class="modal-content">
            <form id="formAddConversion">
                @csrf
                <div class="modal-header" style="background-color: #f7f7f8; color: #000; border-bottom: 1px solid #e5e5e5; padding: 16px 20px;">
                    <h5 class="modal-title">Tambah Konversi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="product_id" class="form-label">Produk</label>
                        <select name="product_id" class="form-control" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $p)
                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="quantity" class="form-label">Jumlah Ditambahkan</label>
                        <input type="number" name="quantity" class="form-control" min="1" required>
                    </div>

                    <hr>
                    <div class="mb-3">
                        <label class="form-label">Atribut yang Digunakan</label>
                        @foreach($attributes as $a)
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <span>{{ $a->name }}</span>
                                <input type="number" class="form-control form-control-sm used-attr"
                                       data-id="{{ $a->id }}" placeholder="0" min="0" style="width:100px;">
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer" style="background-color: #f7f7f8; color: #000; border-bottom: 1px solid #e5e5e5; padding: 16px 20px;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Proses</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- EDIT KONVERSI --}}
<div class="modal fade" id="modalEditConversion" tabindex="-1">
    <div class="modal-dialog" style="max-width: 600px;">
        <div class="modal-content">
            <form id="formEditConversion" data-id="">
                @csrf
                @method('PUT')
                <div class="modal-header" style="background-color: #f7f7f8; color: #000; border-bottom: 1px solid #e5e5e5; padding: 16px 20px;">
                    <h5 class="modal-title">Edit Konversi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Produk</label>
                        <select id="editProductId" name="product_id" class="form-select">
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Jumlah</label>
                        <input type="number" id="editQuantity" name="quantity" class="form-control" min="1">
                    </div>
                    <div class="mb-3">
                        <label>Atribut</label>
                        @foreach($attributes as $attribute)
                            <div class="input-group mb-2">
                                <span class="input-group-text">{{ $attribute->name }}</span>
                                <input type="number" class="form-control used-attr-edit" 
                                       data-id="{{ $attribute->id }}" 
                                       name="used_attributes[{{ $attribute->id }}]" 
                                       value="0" min="0">
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

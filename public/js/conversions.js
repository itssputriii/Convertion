$(document).ready(function(){

    function showAlert(msg, type){
        $('#alert-container').html(`
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${msg}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);
    }

    $('#conversionSearch').on('keyup', function(){
        let filter = $(this).val().toLowerCase();
        $('#conversionTable tbody tr').each(function(){
            $(this).toggle($(this).text().toLowerCase().includes(filter));
        });
    });

    $('#btnSearch').on('click', function(){
        let filter = $('#conversionSearch').val().toLowerCase();
        $('#conversionTable tbody tr').each(function(){
            $(this).toggle($(this).text().toLowerCase().includes(filter));
        });
    });

    $.ajaxSetup({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}
    });

    // Delete
    $(document).on('click', '.btnDeleteProduct, .btnDeleteAttribute, .btn-delete', function(){
        const id = $(this).data('id');
        const itemName = $(this).data('name') || 'item ini';
        const row = $(this).closest('tr');
        let url = '';

        if($(this).hasClass('btnDeleteProduct')) url = `/products/${id}`;
        else if($(this).hasClass('btnDeleteAttribute')) url = `/attributes/${id}`;
        else if($(this).hasClass('btn-delete')) url = `/conversions/${id}`;
        if(!url) return;

        Swal.fire({
            icon: 'warning',
            title: 'Yakin ingin menghapus?',
            text: `Data "${itemName}" akan hilang permanen!`,
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if(result.isConfirmed){
                $.ajax({
                    url: url,
                    type: 'DELETE',
                    success: function(res){
                        if(row) row.remove();
                        showAlert(res.message || 'Berhasil dihapus','success');
                    },
                    error: function(xhr){
                        console.log(xhr.responseText);
                        showAlert('Gagal menghapus data!','danger');
                    }
                });
            }
        });
    });

    let selectedAttributes = [];

    $(document).on('click', '.toggle-attribute', function() {
        const id = $(this).data('id');

        $(this).toggleClass('btn-secondary').toggleClass('btn-outline-secondary');

        if (selectedAttributes.includes(id)) {
            selectedAttributes = selectedAttributes.filter(a => a != id);
        } else {
            selectedAttributes.push(id);
        }   

        $('#selected_attributes').val(selectedAttributes.join(',')); 
    });

    // Add Product
    $('#formProduct').on('submit', function(e){
        e.preventDefault();
        const btn = $('#saveProductBtn');
        btn.prop('disabled', true);
        $('#loadingSpinner').removeClass('d-none');

        const id = $('#product_id').val();
        const url = id ? `/products/${id}` : '/products';
        let formData = $(this).serializeArray();

        if(id) formData.push({name: '_method', value: 'PUT'});
        selectedAttributes.forEach(attrId => {
            formData.push({name: 'stock_attributes[]', value: attrId});
        });

    $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        success: function(res){
            showAlert(res.message,'success');
            $('#productModal').modal('hide');
            $('#formProduct')[0].reset();
            selectedAttributes = [];
            $('.toggle-attribute').removeClass('btn-secondary').addClass('btn-outline-secondary');
            location.reload();
        },
        error: function(xhr){
            if(xhr.status === 422){
                let errors = xhr.responseJSON.errors;
                for(let key in errors){
                    showAlert(errors[key][0], 'danger');
                }
            } else {
                showAlert('Gagal menyimpan produk!','danger');
            }
        },
        complete: function(){
            btn.prop('disabled', false);
                $('#loadingSpinner').addClass('d-none');
            }
        });
    });

    // Edit Product
    $(document).on('click', '.btnEditProduct', function(){
        const id = $(this).data('id');
        const name = $(this).data('name');
        const stock = $(this).data('stock');
        const attributes = $(this).data('attributes'); 

        $('#product_id').val(id);
        $('#product_name').val(name);
        $('#product_stock').val(stock);

        $('.toggle-attribute').removeClass('btn-secondary').addClass('btn-outline-secondary');

        selectedAttributes = attributes || [];
        selectedAttributes.forEach(attrId => {
            $(`.toggle-attribute[data-id="${attrId}"]`).removeClass('btn-outline-secondary').addClass('btn-secondary');
        });

        $('#selected_attributes').val(selectedAttributes.join(','));

        $('.modal-title').text('Edit Produk');
        $('#productModal').modal('show');
    });

    // Attiribute Crud
    $('#formAttribute').on('submit', function(e){
        e.preventDefault();
        const btn = $('#saveAttributeBtn');
        btn.prop('disabled', true);

        const id = $('#attribute_id').val();
        const url = id ? `/attributes/${id}` : '/attributes';
        let formData = $(this).serializeArray();
        if(id) formData.push({name: '_method', value: 'PUT'});

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            success: function(res){
                showAlert(res.message,'success');
                $('#attributeModal').modal('hide');
                $('#formAttribute')[0].reset();
                location.reload();
            },
            error: function(xhr){
                if(xhr.status === 422){
                    let errors = xhr.responseJSON.errors;
                    for(let key in errors){
                        showAlert(errors[key][0], 'danger');
                    }
                } else {
                    showAlert('Gagal menyimpan atribut!','danger');
                }
                console.log(xhr.responseText);
            },
            complete: function(){
                btn.prop('disabled', false);
            }
        });
    });

    $(document).on('click', '.btnEditAttribute', function(){
   
    const id = $(this).data('id');
    const name = $(this).data('name');
    const stock = $(this).data('stock');

    $('#attribute_id').val(id);
    $('#attribute_name').val(name);
    $('#attribute_stock').val(stock);

        $('.modal-title').text('Edit Atribut');
        $('#attributeModal').modal('show');
    });

    // Add Konversi
    $('#formAddConversion').on('submit', function(e){
        e.preventDefault();

        let formData = $(this).serializeArray();
        let usedAttributes = {};

        $('.used-attr').each(function(){
            let id = $(this).data('id');
            let val = parseInt($(this).val()) || 0;
            if(val > 0) usedAttributes[id] = val;
        });

        formData.push({name:'used_attributes', value: JSON.stringify(usedAttributes)});
        formData.push({name:'_token', value:$('meta[name="csrf-token"]').attr('content')});

        $.ajax({
            url: '/conversions',
            type: 'POST',
            data: formData,
            success: function(res){
                if(res.success){
                    $('#conversionTable tbody').prepend(res.new_row);
                    $('#modalAddConversion').modal('hide');
                    $('#formAddConversion')[0].reset();
                    showAlert(res.message, 'success');
                } else showAlert(res.message, 'danger');
            },
            error: function(xhr){
                console.log(xhr.responseText);
                showAlert('Gagal menambah konversi!', 'danger');
            }
        });
    });

    // Edit Konversi
    $(document).on('click', '.btn-edit', function(){
        let id = $(this).data('id');
        $('#formEditConversion').attr('data-id', id);

        $.get(`/conversions/${id}/edit`, function(res){
            let row = $(`#conversion-${id}`);
            $('#editProductId').val(row.data('product'));
            $('#editQuantity').val(row.data('quantity'));

            $('.used-attr-edit').each(function(){
                let attrId = $(this).data('id');
                $(this).val(res.used_attributes[attrId] || 0);
            });

            $('#modalEditConversion').modal('show');
        });
    });

    // Update Konversi
    $('#formEditConversion').on('submit', function(e){
        e.preventDefault();

        let id = $(this).attr('data-id');
        let formData = $(this).serializeArray();

        formData.push({name:'_method', value:'PUT'});
        formData.push({name:'_token', value:$('meta[name="csrf-token"]').attr('content')});

        let usedAttributes = {};
        $('.used-attr-edit').each(function(){
            let attrId = $(this).data('id');
            let val = parseInt($(this).val()) || 0;
            if(val > 0) usedAttributes[attrId] = val;
        });

        formData.push({name:'used_attributes', value: JSON.stringify(usedAttributes)});

        $.ajax({
            url: `/conversions/${id}`,
            type: 'POST',
            data: formData,
            success: function(res){
                if(res.success){
                    $(`#conversion-${id}`).replaceWith(res.updated_row);
                    $('#modalEditConversion').modal('hide');
                    showAlert(res.message, 'success');
                } else showAlert(res.message, 'danger');
            },
            error: function(xhr){
                console.log(xhr.responseText);
                showAlert('Gagal update konversi!', 'danger');
            }
        });
    });

    // Delete konversi
    $(document).on('click', '.btnDeleteProduct, .btnDeleteAttribute, .btn-delete', function(){
        const id = $(this).data('id');
        const itemName = $(this).data('name') || 'item ini';
        const row = $(this).closest('tr');
        let url = '';

        if($(this).hasClass('btnDeleteProduct')) url = `/products/${id}`;
        else if($(this).hasClass('btnDeleteAttribute')) url = `/attributes/${id}`;
        else if($(this).hasClass('btn-delete')) url = `/conversions/${id}`;
        if(!url) return;

        Swal.fire({
            icon: 'warning',
            title: 'Yakin ingin menghapus?',
            text: `Data "${itemName}" akan hilang permanen!`,
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#8B4513', 
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if(result.isConfirmed){
                $.ajax({
                    url: url,
                    type: 'DELETE',
                    data: {_token: $('meta[name="csrf-token"]').attr('content')},
                    success: function(res){
                        if(row) row.remove();
                        showAlert(res.message || 'Berhasil dihapus', 'success');
                    },
                    error: function(xhr){
                        console.log(xhr.responseText);
                        showAlert('Gagal menghapus data!', 'danger');
                    }
                });
            }
        });
    });

    // Proses Konversi
    $(document).on('click', '.btn-process', function(){
        let conversionId = $(this).data('id');
        let usedAttributes = {};

        $(`#conversion-${conversionId} .used-attr-process`).each(function(){
            let idAttr = $(this).data('id');
            let val = parseInt($(this).val()) || 0;
            if(val > 0) usedAttributes[idAttr] = val;
        });

        let quantity = parseInt($(`#conversion-${conversionId} .quantity-process`).val()) || 0;

        $.ajax({
            url: '/conversion-process',
            type: 'POST',
            data: {
                conversion_id: conversionId,
                quantity_made: quantity,
                used_attributes: usedAttributes,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(res){
                if(res.success){
                    $(`#conversion-${conversionId}`).replaceWith(res.new_row);
                    showAlert(res.message, 'success');
                } else showAlert(res.message, 'danger');
            },
            error: function(xhr){
                console.log(xhr.responseText);
                showAlert('Gagal melakukan proses konversi!', 'danger');
            }
        });
    });

    // Reset Modal After Close
    $('.modal').on('hidden.bs.modal', function() {
        $(this).find('form')[0]?.reset();
        $(this).find('input[type=hidden]').val('');
        $(this).find('.toggle-attribute').removeClass('btn-secondary').addClass('btn-outline-secondary');
    });

});

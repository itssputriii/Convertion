<tr id="conversion-{{ $conversion->id }}" data-id="{{ $conversion->id }}" data-product="{{ $conversion->product_id }}" data-quantity="{{ $conversion->quantity_needed }}">
    <td>{{ $conversion->product->name }}</td>
    <td>{{ $conversion->quantity_needed }}</td>
    <td>
        {{-- <button class="btn btn-sm btn-primary btn-process" data-id="{{ $conversion->id }}">Proses</button> --}}
        <button class="btn btn-sm btn-secondary btn-edit" data-id="{{ $conversion->id }}"><i class="bi bi-pencil"></i> </button>
        <button class="btn btn-sm btn-danger btn-delete" 
        data-id="{{ $conversion->id }}" 
        data-name="{{ $conversion->product->name }}">
    <i class="bi bi-trash"></i>
</button>

    </td>
</tr>

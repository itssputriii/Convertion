@extends('layouts.app')

@section('conversions')
<meta name="csrf-token" content="{{ csrf_token() }}">
<div class="container mt-4">
    <div id="alert-container"></div>
        {{-- Tabel Product --}}
        <div class="col-12 mb-4">
            <div class="card shadow-sm">
                <div class="card-header" style="background-color: #f7f7f8; color: #000; border-bottom: 1px solid #e5e5e5; padding: 16px 20px;">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Products</h5>
                        <button class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#productModal">
                            <i class="bi bi-plus-lg"></i> Tambah
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead style="background-color: #5d4037; color: white;">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nama</th>
                                    <th width="15%">Stok</th>
                                    <th width="20%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="productTableBody">
                                @foreach ($products as $p)
                                    <tr data-id="{{ $p->id }}">
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $p->name }}</td>
                                        <td><span class="badge" style="background-color: #8d6e63;">{{ $p->stock }}</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-secondary btnEditProduct"
                                                    data-id="{{ $p->id }}"
                                                    data-name="{{ $p->name }}"
                                                    data-stock="{{ $p->stock }}"
                                                    data-attributes='@json($p->stock_attributes->pluck("id"))'>
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-danger btnDeleteProduct" data-id="{{ $p->id }}">
                                                <i class="bi bi-trash"></i> 
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel Atribut --}}
        <div class="col-12 mb-4">
            <div class="card shadow-sm">
                <div class="card-header" style="background-color: #f7f7f8; color: #000; border-bottom: 1px solid #e5e5e5; padding: 16px 20px;">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Attributes</h5>
                        <button class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#attributeModal">
                            <i class="bi bi-plus-lg"></i> Tambah
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead style="background-color: #5d4037; color: white;">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nama</th>
                                    <th width="15%">Stok</th>
                                    <th width="20%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="attributeTableBody">
                                @foreach ($attributes as $a)
                                    <tr data-id="{{ $a->id }}">
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $a->name }}</td>
                                        <td><span class="badge" style="background-color: #8d6e63;">{{ $a->stock }}</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-secondary btnEditAttribute"
                                                    data-id="{{ $a->id }}"
                                                    data-name="{{ $a->name }}"
                                                    data-stock="{{ $a->stock }}">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-danger btnDeleteAttribute" data-id="{{ $a->id }}">
                                                <i class="bi bi-trash"></i> 
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel Konversi --}}
      <div class="col-12 mb-4">
        <div class="card shadow-sm">
            <div class="card-header" style="background-color: #f7f7f8; color: #000; border-bottom: 1px solid #e5e5e5; padding: 16px 20px;">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Daftar Konversi</h5>
                        <div class="d-flex align-items-center gap-2">
                            <div style="max-width: 200px;">
                                <div class="input-group input-group-sm">
                                    <input type="text" id="conversionSearch" class="form-control form-control-sm" placeholder="Cari...">
                                        <button class="btn btn-sm btn-secondary">
                                            <i class="bi bi-search"></i>
                                        </button>
                                </div>
                            </div>
                        <button class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#modalAddConversion">
                            <i class="bi bi-plus-lg"></i> Tambah Konversi
                        </button>
                    </div>
                </div>
            </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="conversionTable">
                            <thead style="background-color: #5d4037; color: white;">
                                <tr>
                                    <th>Produk</th>
                                    <th width="15%">Jumlah</th>
                                    <th width="20%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($conversions as $conversion)
                                    @include('partials.conversion_row', ['conversion'=>$conversion])
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
</div>

@include('modals.product-form')
@include('modals.attribute-form')
@include('modals.conversion-form')

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/conversions.js') }}"></script>
    
    <style>
        .table tbody tr:nth-of-type(odd) {
            background-color: rgba(245, 245, 220, 0.3);
        }
        
        .table tbody tr:hover {
            background-color: rgba(93, 64, 55, 0.1);
        }
    </style>
@endpush
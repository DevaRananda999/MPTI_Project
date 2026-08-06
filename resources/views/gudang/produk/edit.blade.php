@extends('layouts.app')
@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('gudang.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('gudang.produk.index') }}">Produk</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h6 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Produk</h6></div>
            <div class="card-body">
                <form action="{{ route('gudang.produk.update', $id) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama" class="form-label">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama', $product['nama'] ?? '') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select" id="kategori" name="kategori" required>
                                @foreach($categories as $catId => $cat)
                                    <option value="{{ $cat['nama'] ?? $catId }}" {{ ($product['kategori'] ?? '') == ($cat['nama'] ?? $catId) ? 'selected' : '' }}>{{ $cat['nama'] ?? $catId }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Harga Beli</label>
                            <div class="input-group"><span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" name="harga_beli" value="{{ old('harga_beli', $product['harga_beli'] ?? 0) }}" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Harga Jual</label>
                            <div class="input-group"><span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" name="harga_jual" value="{{ old('harga_jual', $product['harga_jual'] ?? 0) }}" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" class="form-control" name="stok" value="{{ old('stok', $product['stok'] ?? 0) }}" min="0" required>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Satuan</label>
                            <input type="text" class="form-control" name="satuan" value="{{ old('satuan', $product['satuan'] ?? 'pcs') }}" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Barcode</label>
                            <input type="text" class="form-control" name="barcode" value="{{ old('barcode', $product['barcode'] ?? '') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Foto (kosongkan jika tidak diubah)</label>
                            <input type="file" class="form-control" name="foto" accept="image/*">
                            @if(!empty($product['foto']))
                                <img src="{{ $product['foto'] }}" alt="" class="mt-2" style="width:80px; height:80px; object-fit:cover; border-radius:8px;">
                            @endif
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" rows="3">{{ old('deskripsi', $product['deskripsi'] ?? '') }}</textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary-gradient"><i class="bi bi-check-lg me-1"></i> Update</button>
                        <a href="{{ route('gudang.produk.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

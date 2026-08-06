@extends('layouts.app')
@section('title', 'Detail Produk')
@section('page-title', $product['nama'] ?? 'Detail Produk')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('owner.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('owner.produk.index') }}">Produk</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-body text-center">
                @if(!empty($product['foto']))
                    <img src="{{ $product['foto'] }}" alt="{{ $product['nama'] }}" class="img-fluid rounded-xl mb-3" style="max-height: 300px; object-fit: cover;">
                @else
                    <div class="bg-light rounded-xl d-flex align-items-center justify-content-center mx-auto mb-3" style="width:200px; height:200px;">
                        <i class="bi bi-image text-muted" style="font-size:3rem;"></i>
                    </div>
                @endif
                <h5 class="fw-bold">{{ $product['nama'] ?? '-' }}</h5>
                <span class="badge bg-primary">{{ $product['kategori'] ?? '-' }}</span>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <table class="table table-borderless" style="font-size:0.9rem;">
                    <tr><th style="width:140px;" class="text-muted">Harga Beli</th><td>Rp {{ number_format($product['harga_beli'] ?? 0, 0, ',', '.') }}</td></tr>
                    <tr><th class="text-muted">Harga Jual</th><td class="fw-bold text-primary">Rp {{ number_format($product['harga_jual'] ?? 0, 0, ',', '.') }}</td></tr>
                    <tr><th class="text-muted">Stok</th><td><span class="badge {{ ($product['stok'] ?? 0) <= 10 ? 'bg-danger' : 'bg-success' }}">{{ $product['stok'] ?? 0 }} {{ $product['satuan'] ?? 'pcs' }}</span></td></tr>
                    <tr><th class="text-muted">Barcode</th><td>{{ $product['barcode'] ?? '-' }}</td></tr>
                    <tr><th class="text-muted">Deskripsi</th><td>{{ $product['deskripsi'] ?? '-' }}</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

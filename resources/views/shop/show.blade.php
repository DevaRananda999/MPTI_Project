@extends('layouts.shop')
@section('title', ($product['nama'] ?? 'Detail Produk') . ' - Toko Nurbaya')

@section('content')
<nav aria-label="breadcrumb"><ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('shop.index') }}">Beranda</a></li>
    <li class="breadcrumb-item active">{{ $product['nama'] ?? 'Produk' }}</li>
</ol></nav>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-body text-center p-4">
                @if(!empty($product['foto']))
                    <img src="{{ $product['foto'] }}" alt="{{ $product['nama'] }}" class="img-fluid rounded-xl" style="max-height:380px; object-fit:cover;">
                @else
                    <div class="bg-light rounded-xl d-flex align-items-center justify-content-center mx-auto" style="width:100%; height:300px;">
                        <i class="bi bi-image text-muted" style="font-size:4rem;"></i>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body p-4">
                <span class="badge bg-primary mb-2">{{ $product['kategori'] ?? '' }}</span>
                <h2 class="fw-bold mb-2">{{ $product['nama'] ?? '-' }}</h2>
                <div class="mb-3" style="font-size:1.6rem; font-weight:800; color:var(--primary);">
                    Rp {{ number_format($product['harga_jual'] ?? 0, 0, ',', '.') }}
                </div>

                <div class="mb-3">
                    @if(($product['stok'] ?? 0) > 0)
                        <span class="badge bg-success-subtle text-success px-3 py-2"><i class="bi bi-check-circle me-1"></i>Tersedia: {{ $product['stok'] }} {{ $product['satuan'] ?? 'pcs' }}</span>
                    @else
                        <span class="badge bg-danger-subtle text-danger px-3 py-2"><i class="bi bi-x-circle me-1"></i>Stok Habis</span>
                    @endif
                </div>

                @if(!empty($product['deskripsi']))
                    <p class="text-muted mb-4">{{ $product['deskripsi'] }}</p>
                @endif

                @if(session('user') && ($product['stok'] ?? 0) > 0)
                    <form action="{{ route('shop.cart.add') }}" method="POST" class="d-flex gap-2 align-items-end">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $id }}">
                        <div>
                            <label class="form-label">Jumlah</label>
                            <input type="number" name="qty" class="form-control" value="1" min="1" max="{{ $product['stok'] ?? 1 }}" style="width:100px;">
                        </div>
                        <button type="submit" class="btn btn-primary-gradient btn-lg">
                            <i class="bi bi-cart-plus me-1"></i> Tambah ke Keranjang
                        </button>
                    </form>
                @elseif(!session('user'))
                    <a href="{{ route('login') }}" class="btn btn-primary-gradient btn-lg"><i class="bi bi-box-arrow-in-right me-1"></i> Login untuk Beli</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

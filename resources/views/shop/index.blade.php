@extends('layouts.shop')
@section('title', 'Belanja - Toko Sembako Nurbaya')

@section('hero')
<div class="container">
    <div class="shop-hero">
        <h1><i class="bi bi-shop me-2"></i>Toko Sembako Nurbaya</h1>
        <p>Belanja kebutuhan sembako berkualitas dengan harga terjangkau</p>
    </div>
</div>
@endsection

@section('content')
<style>
.shop-hero {
    background: linear-gradient(135deg, rgba(16, 185, 129, 0.9) 0%, rgba(59, 130, 246, 0.9) 100%);
    border-radius: 16px;
    padding: 1.25rem 1.5rem;
    margin-top: 1rem;
    margin-bottom: 1.2rem;
    text-align: center;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
}
.shop-hero h1 {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
    color: #FFFFFF !important;
}
.shop-hero p {
    font-size: 0.9rem;
    margin-bottom: 0;
    color: rgba(255, 255, 255, 0.95) !important;
}

.category-filter-wrapper {
    overflow-x: auto;
    white-space: nowrap;
    -webkit-overflow-scrolling: touch;
    padding-bottom: 10px;
    margin-bottom: 1.25rem;
}
.category-filter-wrapper::-webkit-scrollbar {
    height: 5px;
}
.category-filter-wrapper::-webkit-scrollbar-track {
    background: rgba(15, 23, 42, 0.6);
    border-radius: 10px;
}
.category-filter-wrapper::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.2);
    border-radius: 10px;
}
.category-filter-wrapper::-webkit-scrollbar-thumb:hover {
    background: #10B981;
}

.category-chip {
    display: inline-flex;
    align-items: center;
    padding: 0.45rem 1.15rem;
    font-size: 0.85rem;
    font-weight: 600;
    border-radius: 50px;
    background: #1E293B !important;
    color: #FFFFFF !important;
    border: 1px solid rgba(255, 255, 255, 0.18) !important;
    text-decoration: none;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    margin-right: 0.5rem;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
}
.category-chip:hover {
    background: #334155 !important;
    border-color: #10B981 !important;
    color: #10B981 !important;
    transform: translateY(-2px);
}
.category-chip.active {
    background: linear-gradient(135deg, #10B981 0%, #3B82F6 100%) !important;
    color: #FFFFFF !important;
    border-color: transparent !important;
    box-shadow: 0 0 15px rgba(16, 185, 129, 0.5) !important;
}
</style>

{{-- Mobile Search --}}
<div class="d-md-none mb-3">
    <form action="{{ route('shop.index') }}" method="GET">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" name="search" class="form-control" placeholder="Cari produk..." value="{{ $search }}">
        </div>
    </form>
</div>

{{-- Category Filter --}}
<div class="category-filter-wrapper">
    <a href="{{ route('shop.index') }}" class="category-chip {{ !$category ? 'active' : '' }}">Semua</a>
    @foreach($categories as $catId => $cat)
        <a href="{{ route('shop.index', ['kategori' => $cat['nama'] ?? $catId]) }}" class="category-chip {{ $category == ($cat['nama'] ?? $catId) ? 'active' : '' }}">
            {{ $cat['nama'] ?? $catId }}
        </a>
    @endforeach
</div>

@if($search)
    <p class="text-muted mb-3">Hasil pencarian untuk: <strong>"{{ $search }}"</strong></p>
@endif

{{-- Product Grid --}}
<div class="row g-3">
    @forelse($products['data'] as $id => $product)
        <div class="col-xl-3 col-lg-4 col-md-4 col-6">
            <div class="product-card h-100">
                <a href="{{ route('shop.produk.show', $id) }}">
                    <div class="product-card-img">
                        @if(!empty($product['foto']))
                            <img src="{{ $product['foto'] }}" alt="{{ $product['nama'] ?? '' }}">
                        @else
                            <div class="d-flex align-items-center justify-content-center h-100" style="background:var(--gray-100);">
                                <i class="bi bi-image text-muted" style="font-size:2.5rem;"></i>
                            </div>
                        @endif
                    </div>
                </a>
                <div class="product-card-body">
                    <div class="product-card-category">{{ $product['kategori'] ?? '' }}</div>
                    <a href="{{ route('shop.produk.show', $id) }}" class="text-decoration-none">
                        <div class="product-card-title">{{ $product['nama'] ?? '-' }}</div>
                    </a>
                    <div class="product-card-price">Rp {{ number_format($product['harga_jual'] ?? 0, 0, ',', '.') }}</div>
                    <div class="product-card-stock mt-1">
                        @if(($product['stok'] ?? 0) > 0)
                            <i class="bi bi-check-circle-fill text-success"></i> Stok: {{ $product['stok'] }} {{ $product['satuan'] ?? '' }}
                        @else
                            <i class="bi bi-x-circle-fill text-danger"></i> Stok Habis
                        @endif
                    </div>
                </div>
                <div class="product-card-actions">
                    @if(session('user') && ($product['stok'] ?? 0) > 0)
                        <form action="{{ route('shop.cart.add') }}" method="POST" class="w-100">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $id }}">
                            <button type="submit" class="btn btn-primary-gradient btn-sm w-100">
                                <i class="bi bi-cart-plus me-1"></i> Tambah
                            </button>
                        </form>
                    @elseif(!session('user'))
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm w-100">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login untuk Beli
                        </a>
                    @else
                        <button class="btn btn-outline-secondary btn-sm w-100" disabled>Stok Habis</button>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="empty-state">
                <div class="empty-state-icon"><i class="bi bi-search"></i></div>
                <div class="empty-state-title">Produk tidak ditemukan</div>
                <div class="empty-state-text">Coba kata kunci atau kategori lain.</div>
            </div>
        </div>
    @endforelse
</div>

{{-- Pagination --}}
@if(($products['total_pages'] ?? 1) > 1)
    <nav class="mt-4 d-flex justify-content-center">
        <ul class="pagination">
            @if($products['has_prev'])<li class="page-item"><a class="page-link" href="?page={{ $products['current_page'] - 1 }}&search={{ $search }}&kategori={{ $category }}">&laquo;</a></li>@endif
            @for($i = 1; $i <= $products['total_pages']; $i++)
                <li class="page-item {{ $i == $products['current_page'] ? 'active' : '' }}"><a class="page-link" href="?page={{ $i }}&search={{ $search }}&kategori={{ $category }}">{{ $i }}</a></li>
            @endfor
            @if($products['has_next'])<li class="page-item"><a class="page-link" href="?page={{ $products['current_page'] + 1 }}&search={{ $search }}&kategori={{ $category }}">&raquo;</a></li>@endif
        </ul>
    </nav>
@endif
@endsection

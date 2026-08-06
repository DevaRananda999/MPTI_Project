@extends('layouts.shop')
@section('title', 'Keranjang Belanja')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom border-secondary border-opacity-25">
    <h4 class="fw-bold text-white mb-0"><i class="bi bi-cart3 me-2 text-primary"></i>Keranjang Belanja</h4>
    <a href="{{ route('shop.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Lanjut Belanja
    </a>
</div>

@if(!empty($cartItems))
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header bg-dark border-bottom border-secondary border-opacity-25 py-3">
                    <h6 class="mb-0 fw-bold text-white"><i class="bi bi-bag-check me-2 text-primary"></i>Daftar Barang dalam Keranjang</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th class="text-center" style="width:140px;">Jumlah</th>
                                    <th class="text-end">Subtotal</th>
                                    <th class="text-center" style="width:60px;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cartItems as $productId => $item)
                                    <tr>
                                        <td>
                                            <span class="fw-bold text-white fs-6 d-block">{{ $item['nama'] ?? '-' }}</span>
                                        </td>
                                        <td class="text-light">Rp {{ number_format($item['harga'] ?? 0, 0, ',', '.') }}</td>
                                        <td>
                                            <form action="{{ route('shop.cart.update', $productId) }}" method="POST" class="d-flex align-items-center justify-content-center">
                                                @csrf @method('PATCH')
                                                <div class="d-inline-flex align-items-center rounded-pill p-1" style="background: #0F172A; border: 1px solid rgba(255,255,255,0.25);">
                                                    <button type="button" class="btn btn-sm text-white fw-bold p-0 rounded-circle border-0" style="width:28px; height:28px; background: rgba(255,255,255,0.1); display:flex; align-items:center; justify-content:center;" onclick="let inp = this.nextElementSibling; inp.value = Math.max(1, parseInt(inp.value) - 1); inp.form.submit();">-</button>
                                                    <input type="number" name="qty" class="form-control form-control-sm text-center bg-transparent text-white border-0 fw-bold px-1" value="{{ $item['qty'] ?? 1 }}" min="1" style="width:42px; box-shadow:none;" onchange="this.form.submit()">
                                                    <button type="button" class="btn btn-sm text-white fw-bold p-0 rounded-circle border-0" style="width:28px; height:28px; background: rgba(255,255,255,0.1); display:flex; align-items:center; justify-content:center;" onclick="let inp = this.previousElementSibling; inp.value = parseInt(inp.value) + 1; inp.form.submit();">+</button>
                                                </div>
                                            </form>
                                        </td>
                                        <td class="text-end fw-bold text-emerald">
                                            Rp {{ number_format(($item['harga'] ?? 0) * ($item['qty'] ?? 1), 0, ',', '.') }}
                                        </td>
                                        <td class="text-center">
                                            <form action="{{ route('shop.cart.remove', $productId) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger border-0 text-danger rounded-circle p-2" title="Hapus Barang">
                                                    <i class="bi bi-trash3 fs-6"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-lg" style="border: 1px solid rgba(16, 185, 129, 0.3);">
                <div class="card-header bg-dark py-3">
                    <h6 class="fw-bold text-white mb-0"><i class="bi bi-receipt me-2 text-warning"></i>Ringkasan Belanja</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Total Jumlah Barang</span>
                        <span class="fw-bold text-white">{{ array_sum(array_column($cartItems, 'qty')) }} barang</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Biaya Pengiriman</span>
                        <span class="fw-bold text-emerald">Gratis / COD</span>
                    </div>
                    <hr class="my-3 border-secondary opacity-25">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-bold text-white fs-6">Total Pembayaran</span>
                        <span class="fw-bold text-emerald fs-4">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <a href="{{ route('shop.checkout') }}" class="btn btn-crypto w-100 py-2.5 fw-bold shadow-lg text-center d-block mb-2">
                        <i class="bi bi-credit-card me-2"></i> Lanjut ke Checkout
                    </a>
                </div>
            </div>
        </div>
    </div>
@else
    <div class="card p-5 text-center my-4" style="background:#1E293B; border-radius:20px;">
        <div class="mb-3"><i class="bi bi-cart-x text-muted" style="font-size: 3.5rem;"></i></div>
        <h5 class="fw-bold text-white mb-2">Keranjang Belanja Anda Kosong</h5>
        <p class="text-muted mb-4">Belum ada produk sembako yang dimasukkan ke dalam keranjang.</p>
        <div>
            <a href="{{ route('shop.index') }}" class="btn btn-crypto px-4 py-2.5 fw-bold"><i class="bi bi-shop me-2"></i> Mulai Belanja Sekarang</a>
        </div>
    </div>
@endif
@endsection

@extends('layouts.shop')
@section('title', 'Checkout')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom border-secondary border-opacity-25">
    <h4 class="fw-bold text-white mb-0"><i class="bi bi-credit-card me-2 text-primary"></i>Formulir Checkout Pesanan</h4>
    <a href="{{ route('shop.cart') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Keranjang
    </a>
</div>

<form action="{{ route('shop.checkout.process') }}" method="POST">
    @csrf
    <div class="row g-4">
        {{-- Left Form Column --}}
        <div class="col-lg-7">
            {{-- Card 1: Delivery Info --}}
            <div class="card mb-4">
                <div class="card-header bg-dark py-3">
                    <h6 class="mb-0 fw-bold text-white"><i class="bi bi-person-lines-fill me-2 text-primary"></i>Informasi Penerima & Alamat Pengiriman</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Penerima <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" name="nama" value="{{ old('nama', $customer['nama'] ?? session('user.nama', '')) }}" required placeholder="Nama lengkap penerima">
                        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No. Telepon / WhatsApp <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('telepon') is-invalid @enderror" name="telepon" value="{{ old('telepon', $customer['telepon'] ?? '') }}" required placeholder="Contoh: 081234567890">
                        @error('telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat Lengkap Pengiriman <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('alamat') is-invalid @enderror" name="alamat" rows="3" required placeholder="Jalan, No. Rumah, RT/RW, Kelurahan, Kecamatan, Kota">{{ old('alamat', $customer['alamat'] ?? '') }}</textarea>
                        @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            {{-- Card 2: Payment Method --}}
            <div class="card mb-4">
                <div class="card-header bg-dark py-3">
                    <h6 class="mb-0 fw-bold text-white"><i class="bi bi-wallet2 me-2 text-warning"></i>Pilih Metode Pembayaran</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @php
                            $payments = [
                                'cod' => ['title' => 'Cash on Delivery (COD)', 'desc' => 'Bayar tunai di tempat saat barang sampai', 'icon' => 'bi-cash-coin', 'color' => '#10B981'],
                                'transfer_bca' => ['title' => 'Transfer BCA', 'desc' => 'Transfer via ATM / m-BCA', 'icon' => 'bi-bank', 'color' => '#3B82F6'],
                                'transfer_bri' => ['title' => 'Transfer BRI', 'desc' => 'Transfer via ATM / BRImo', 'icon' => 'bi-building-fill', 'color' => '#06B6D4'],
                                'transfer_mandiri' => ['title' => 'Transfer Mandiri', 'desc' => 'Transfer via Livin by Mandiri', 'icon' => 'bi-credit-card-2-front-fill', 'color' => '#F59E0B'],
                                'ewallet' => ['title' => 'E-Wallet (Gopay / OVO / Dana / ShopeePay)', 'desc' => 'Bayar praktis dengan Scan QRIS / E-Wallet', 'icon' => 'bi-qr-code-scan', 'color' => '#A855F7'],
                            ];
                            $selectedPay = old('metode_pembayaran', 'cod');
                        @endphp

                        @foreach($payments as $val => $info)
                            <div class="col-12">
                                <label class="p-3 rounded-3 d-flex align-items-center justify-content-between w-100 cursor-pointer" style="background:#0F172A; border:1px solid rgba(255,255,255,0.15); cursor:pointer;">
                                    <div class="d-flex align-items-center gap-3">
                                        <input class="form-check-input flex-shrink-0" type="radio" name="metode_pembayaran" value="{{ $val }}" {{ $selectedPay == $val ? 'checked' : '' }} style="width:20px; height:20px;">
                                        <div>
                                            <div class="fw-bold text-white fs-6">{{ $info['title'] }}</div>
                                            <small class="text-muted d-block" style="font-size:0.78rem;">{{ $info['desc'] }}</small>
                                        </div>
                                    </div>
                                    <i class="bi {{ $info['icon'] }} fs-4" style="color: {{ $info['color'] }};"></i>
                                </label>
                            </div>
                        @endforeach
                    </div>
                    @error('metode_pembayaran')<div class="text-danger mt-2" style="font-size:0.8rem;">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        {{-- Right Summary Column --}}
        <div class="col-lg-5">
            <div class="card shadow-lg" style="border:1px solid rgba(16, 185, 129, 0.3); position:sticky; top:90px;">
                <div class="card-header bg-dark py-3">
                    <h6 class="mb-0 fw-bold text-white"><i class="bi bi-receipt-cutoff me-2 text-emerald"></i>Ringkasan Pesanan</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3 pb-3 border-bottom border-secondary border-opacity-25" style="max-height:220px; overflow-y:auto;">
                        @foreach($cartItems as $productId => $item)
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <span class="fw-semibold text-white d-block" style="font-size:0.88rem;">{{ $item['nama'] ?? '-' }}</span>
                                    <small class="text-muted" style="font-size:0.75rem;">Qty: {{ $item['qty'] ?? 1 }}x</small>
                                </div>
                                <span class="fw-bold text-white" style="font-size:0.88rem;">
                                    Rp {{ number_format(($item['harga'] ?? 0) * ($item['qty'] ?? 1), 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal Produk</span>
                        <span class="fw-semibold text-white">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Biaya Pengiriman</span>
                        <span class="fw-bold text-emerald">Gratis</span>
                    </div>
                    <input type="hidden" name="ongkir" value="0">
                    <hr class="my-3 border-secondary opacity-25">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-bold text-white fs-6">Total Pembayaran</span>
                        <span class="fw-bold text-emerald fs-4">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <button type="submit" class="btn btn-crypto w-100 py-3 fw-bold shadow-lg text-center fs-6">
                        <i class="bi bi-bag-check-fill me-2"></i> Buat Pesanan Sekarang
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

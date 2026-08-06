@extends('layouts.shop')
@section('title', 'Riwayat Pesanan Saya')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom border-secondary border-opacity-25">
    <h4 class="fw-bold text-white mb-0"><i class="bi bi-journal-text me-2 text-primary"></i>Riwayat Pesanan Saya</h4>
    <a href="{{ route('shop.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
        <i class="bi bi-shop me-1"></i> Belanja Lagi
    </a>
</div>

@if(!empty($orders))
    <div class="row g-3">
        @foreach($orders as $id => $order)
            <div class="col-12">
                <div class="card shadow-md" style="border: 1px solid rgba(255, 255, 255, 0.12); border-radius: 16px; overflow: hidden;">
                    <div class="card-header bg-dark py-3 px-4 d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-3">
                            <span class="fw-bold text-white fs-6">#{{ $order['order_id'] ?? $id }}</span>
                            <span class="badge bg-secondary bg-opacity-25 text-light px-2.5 py-1 rounded-pill small">
                                <i class="bi bi-clock me-1"></i>{{ isset($order['tanggal']) ? \Carbon\Carbon::parse($order['tanggal'])->format('d M Y, H:i') : '-' }}
                            </span>
                        </div>
                        <span class="badge-status {{ $order['status'] ?? 'pending' }} px-3 py-1.5 fs-6">
                            {{ ucfirst($order['status'] ?? 'pending') }}
                        </span>
                    </div>
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-7 mb-3 mb-md-0">
                                <div class="text-muted small mb-1">Items Dipesan:</div>
                                <div class="fw-semibold text-white mb-2" style="font-size:0.95rem;">
                                    @php
                                        $itemNames = [];
                                        if (!empty($order['items']) && is_array($order['items'])) {
                                            foreach ($order['items'] as $it) {
                                                if (is_array($it)) {
                                                    $name = $it['nama_produk'] ?? $it['nama'] ?? null;
                                                    if ($name) $itemNames[] = $name;
                                                }
                                            }
                                        }
                                    @endphp
                                    @if(!empty($itemNames))
                                        {{ implode(', ', array_slice($itemNames, 0, 3)) }}
                                        @if(count($itemNames) > 3) <span class="text-muted">(+{{ count($itemNames) - 3 }} lainnya)</span> @endif
                                    @else
                                        Pesanan Sembako
                                    @endif
                                </div>
                                <div class="d-flex align-items-center gap-3 text-muted small">
                                    <span><i class="bi bi-credit-card me-1 text-primary"></i> {{ ucfirst(str_replace('_', ' ', $order['metode_pembayaran'] ?? '-')) }}</span>
                                    <span><i class="bi bi-geo-alt me-1 text-danger"></i> {{ Str::limit($order['alamat'] ?? '-', 35) }}</span>
                                </div>
                            </div>
                            <div class="col-md-5 text-md-end border-top border-md-0 pt-3 pt-md-0 border-secondary border-opacity-25">
                                <div class="small text-muted mb-1">Total Pembayaran</div>
                                <div class="fw-bold text-emerald fs-4 mb-2">Rp {{ number_format($order['total'] ?? 0, 0, ',', '.') }}</div>
                                <a href="{{ route('shop.pesanan.show', $id) }}" class="btn btn-crypto px-4 py-2 fw-semibold shadow-sm">
                                    <i class="bi bi-eye-fill me-1.5"></i> Lihat Detail Pesanan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="card p-5 text-center my-4" style="background:#1E293B; border-radius:20px;">
        <div class="mb-3"><i class="bi bi-journal-x text-muted" style="font-size: 3.5rem;"></i></div>
        <h5 class="fw-bold text-white mb-2">Belum Ada Riwayat Pesanan</h5>
        <p class="text-muted mb-4">Anda belum pernah membuat pesanan di Toko Sembako Nurbaya.</p>
        <div>
            <a href="{{ route('shop.index') }}" class="btn btn-crypto px-4 py-2.5 fw-bold"><i class="bi bi-shop me-2"></i> Mulai Belanja Sekarang</a>
        </div>
    </div>
@endif
@endsection

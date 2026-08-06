@extends('layouts.app')
@section('title', 'Dashboard Gudang')
@section('page-title', 'Dashboard Gudang')
@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="stats-card animate-fade-in"><div class="stats-card-icon primary"><i class="bi bi-box-seam-fill"></i></div><div class="stats-card-value">{{ number_format($total_produk) }}</div><div class="stats-card-label">Total Produk</div></div></div>
    <div class="col-md-3"><div class="stats-card animate-fade-in delay-1"><div class="stats-card-icon success"><i class="bi bi-arrow-down-circle"></i></div><div class="stats-card-value">{{ $barang_masuk_hari_ini }}</div><div class="stats-card-label">Barang Masuk Hari Ini</div></div></div>
    <div class="col-md-3"><div class="stats-card animate-fade-in delay-2"><div class="stats-card-icon danger"><i class="bi bi-arrow-up-circle"></i></div><div class="stats-card-value">{{ $barang_keluar_hari_ini }}</div><div class="stats-card-label">Barang Keluar Hari Ini</div></div></div>
    <div class="col-md-3"><div class="stats-card animate-fade-in delay-3"><div class="stats-card-icon warning"><i class="bi bi-exclamation-triangle"></i></div><div class="stats-card-value">{{ count($stok_hampir_habis) }}</div><div class="stats-card-label">Stok Hampir Habis</div></div></div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card h-100"><div class="card-header fw-bold"><i class="bi bi-exclamation-triangle text-warning me-2"></i>Stok Hampir Habis</div>
            <div class="card-body p-0">
                @forelse($stok_hampir_habis as $id => $p)
                    <div class="d-flex justify-content-between px-3 py-2 border-bottom" style="font-size:0.85rem;">
                        <div><div class="fw-semibold">{{ $p['nama'] ?? '-' }}</div><div class="text-muted" style="font-size:0.75rem;">{{ $p['kategori'] ?? '' }}</div></div>
                        <span class="badge bg-danger rounded-pill align-self-center">{{ $p['stok'] ?? 0 }}</span>
                    </div>
                @empty
                    <div class="text-center text-muted py-4"><i class="bi bi-check-circle text-success fs-4 d-block mb-2"></i>Semua stok aman</div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100"><div class="card-header fw-bold"><i class="bi bi-clock-history me-2"></i>Riwayat Stok Terbaru</div>
            <div class="card-body p-0">
                @forelse($riwayat_stok as $h)
                    <div class="d-flex justify-content-between px-3 py-2 border-bottom" style="font-size:0.85rem;">
                        <div>
                            <span class="badge {{ ($h['jenis'] ?? '') === 'masuk' ? 'bg-success' : 'bg-danger' }} me-1">{{ ucfirst($h['jenis'] ?? '') }}</span>
                            <span class="fw-semibold">{{ $h['produk'] ?? '-' }}</span> &mdash; {{ $h['jumlah'] ?? 0 }}
                        </div>
                        <span class="text-muted" style="font-size:0.75rem;">{{ isset($h['tanggal']) ? \Carbon\Carbon::parse($h['tanggal'])->format('d M H:i') : '' }}</span>
                    </div>
                @empty
                    <div class="text-center text-muted py-4">Belum ada riwayat</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

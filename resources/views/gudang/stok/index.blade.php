@extends('layouts.app')
@section('title', 'Kelola Stok')
@section('page-title', 'Kelola Stok')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('gudang.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Stok</li>
@endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stats-card"><div class="stats-card-icon success"><i class="bi bi-arrow-down-circle"></i></div>
            <div class="stats-card-value">{{ $summary['masuk_hari_ini'] ?? 0 }}</div>
            <div class="stats-card-label">Barang Masuk Hari Ini</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card"><div class="stats-card-icon danger"><i class="bi bi-arrow-up-circle"></i></div>
            <div class="stats-card-value">{{ $summary['keluar_hari_ini'] ?? 0 }}</div>
            <div class="stats-card-label">Barang Keluar Hari Ini</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card"><div class="stats-card-icon warning"><i class="bi bi-exclamation-triangle"></i></div>
            <div class="stats-card-value">{{ $summary['low_stock_count'] ?? 0 }}</div>
            <div class="stats-card-label">Stok Hampir Habis</div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h6 class="mb-0 fw-bold text-success"><i class="bi bi-arrow-down-circle me-2"></i>Barang Masuk</h6></div>
            <div class="card-body">
                <form action="{{ route('gudang.stok.masuk') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Pilih Produk</label>
                        <select name="product_id" class="form-select" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $id => $p)
                                <option value="{{ $id }}">{{ $p['nama'] ?? $id }} (Stok: {{ $p['stok'] ?? 0 }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" min="1" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100"><i class="bi bi-plus-lg me-1"></i> Catat Barang Masuk</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h6 class="mb-0 fw-bold text-danger"><i class="bi bi-arrow-up-circle me-2"></i>Barang Keluar</h6></div>
            <div class="card-body">
                <form action="{{ route('gudang.stok.keluar') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Pilih Produk</label>
                        <select name="product_id" class="form-select" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $id => $p)
                                <option value="{{ $id }}">{{ $p['nama'] ?? $id }} (Stok: {{ $p['stok'] ?? 0 }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" min="1" required>
                    </div>
                    <button type="submit" class="btn btn-danger w-100"><i class="bi bi-dash-lg me-1"></i> Catat Barang Keluar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('gudang.stok.riwayat') }}" class="btn btn-outline-primary"><i class="bi bi-clock-history me-1"></i> Lihat Riwayat Stok</a>
</div>

@if(!empty($lowStock))
<div class="card">
    <div class="card-header"><h6 class="mb-0 fw-bold text-danger"><i class="bi bi-exclamation-triangle me-2"></i>Produk Stok Rendah (&le; 10)</h6></div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Produk</th><th>Kategori</th><th>Stok</th><th>Satuan</th></tr></thead>
                <tbody>
                    @foreach($lowStock as $id => $p)
                        <tr>
                            <td class="fw-semibold">{{ $p['nama'] ?? '-' }}</td>
                            <td>{{ $p['kategori'] ?? '-' }}</td>
                            <td><span class="badge bg-danger">{{ $p['stok'] ?? 0 }}</span></td>
                            <td>{{ $p['satuan'] ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif
@endsection

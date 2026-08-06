@extends('layouts.app')
@section('title', 'Dashboard Admin POS')
@section('page-title', 'Dashboard Operasional POS Toko Nurbaya')

@section('content')
{{-- 1. QUICK ACTIONS BAR --}}
<div class="card mb-4 p-3 shadow-md" style="background: linear-gradient(135deg, #1E293B 0%, #0F172A 100%); border: 1px solid rgba(255,255,255,0.12); border-radius: 20px;">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
        <h6 class="fw-bold text-white mb-0"><i class="bi bi-lightning-charge-fill me-2 text-warning"></i>Quick Action Menu (Akses Cepat)</h6>
        <span class="badge bg-primary bg-opacity-25 text-primary border border-primary border-opacity-25 px-3 py-1 rounded-pill small">System Active</span>
    </div>
    <div class="row g-2">
        <div class="col-6 col-sm-4 col-md-3 col-xl-auto flex-grow-1">
            <a href="{{ route('owner.produk.create') }}" class="btn btn-dark w-100 py-2 text-start d-flex align-items-center gap-2 rounded-3 border border-secondary border-opacity-25 text-white hover-glow">
                <i class="bi bi-plus-circle-fill text-emerald fs-5"></i>
                <span class="small fw-semibold">Tambah Produk</span>
            </a>
        </div>
        <div class="col-6 col-sm-4 col-md-3 col-xl-auto flex-grow-1">
            <a href="{{ route('owner.kategori.index') }}" class="btn btn-dark w-100 py-2 text-start d-flex align-items-center gap-2 rounded-3 border border-secondary border-opacity-25 text-white hover-glow">
                <i class="bi bi-tag-fill text-info fs-5"></i>
                <span class="small fw-semibold">Tambah Kategori</span>
            </a>
        </div>
        <div class="col-6 col-sm-4 col-md-3 col-xl-auto flex-grow-1">
            <a href="{{ route('owner.stok.index') }}" class="btn btn-dark w-100 py-2 text-start d-flex align-items-center gap-2 rounded-3 border border-secondary border-opacity-25 text-white hover-glow">
                <i class="bi bi-boxes text-warning fs-5"></i>
                <span class="small fw-semibold">Kelola Stok</span>
            </a>
        </div>
        <div class="col-6 col-sm-4 col-md-3 col-xl-auto flex-grow-1">
            <a href="{{ route('owner.pelanggan.index') }}" class="btn btn-dark w-100 py-2 text-start d-flex align-items-center gap-2 rounded-3 border border-secondary border-opacity-25 text-white hover-glow">
                <i class="bi bi-person-plus-fill text-primary fs-5"></i>
                <span class="small fw-semibold">Tambah Pelanggan</span>
            </a>
        </div>
        <div class="col-6 col-sm-4 col-md-3 col-xl-auto flex-grow-1">
            <a href="{{ route('owner.pesanan.index') }}" class="btn btn-dark w-100 py-2 text-start d-flex align-items-center gap-2 rounded-3 border border-secondary border-opacity-25 text-white hover-glow">
                <i class="bi bi-cash-stack text-success fs-5"></i>
                <span class="small fw-semibold">Kasir & Pesanan</span>
            </a>
        </div>
        <div class="col-6 col-sm-4 col-md-3 col-xl-auto flex-grow-1">
            <a href="{{ route('owner.laporan.index') }}" class="btn btn-dark w-100 py-2 text-start d-flex align-items-center gap-2 rounded-3 border border-secondary border-opacity-25 text-white hover-glow">
                <i class="bi bi-printer-fill text-purple fs-5" style="color:#A855F7;"></i>
                <span class="small fw-semibold">Cetak Laporan</span>
            </a>
        </div>
    </div>
</div>

{{-- 2. 12 STATISTIK CARDS GRID --}}
<h6 class="fw-bold text-white mb-3"><i class="bi bi-speedometer2 me-2 text-primary"></i>Ringkasan Statistik POS</h6>
<div class="row g-3 mb-4">
    {{-- Card 1: Total Produk --}}
    <div class="col-xl-3 col-lg-4 col-md-6 col-12">
        <div class="stats-card p-3 shadow-md" style="background:#1E293B; border-radius:20px; border:1px solid rgba(255,255,255,0.1); transition:all 0.3s ease;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold d-block">📦 Total Produk</span>
                    <h3 class="fw-bold text-white mb-0 mt-1">{{ number_format($total_produk) }}</h3>
                </div>
                <div class="d-flex align-items-center justify-content-center rounded-3" style="width:52px; height:52px; background:linear-gradient(135deg, rgba(59,130,246,0.2), rgba(37,99,235,0.4)); border:1px solid rgba(59,130,246,0.3);">
                    <i class="bi bi-box-seam-fill fs-3 text-primary"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Card 2: Total Kategori --}}
    <div class="col-xl-3 col-lg-4 col-md-6 col-12">
        <div class="stats-card p-3 shadow-md" style="background:#1E293B; border-radius:20px; border:1px solid rgba(255,255,255,0.1); transition:all 0.3s ease;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold d-block">🗂 Total Kategori</span>
                    <h3 class="fw-bold text-white mb-0 mt-1">{{ number_format($total_kategori ?? 8) }}</h3>
                </div>
                <div class="d-flex align-items-center justify-content-center rounded-3" style="width:52px; height:52px; background:linear-gradient(135deg, rgba(6,182,212,0.2), rgba(14,165,233,0.4)); border:1px solid rgba(6,182,212,0.3);">
                    <i class="bi bi-tags-fill fs-3" style="color:#06B6D4;"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Card 3: Total Pelanggan --}}
    <div class="col-xl-3 col-lg-4 col-md-6 col-12">
        <div class="stats-card p-3 shadow-md" style="background:#1E293B; border-radius:20px; border:1px solid rgba(255,255,255,0.1); transition:all 0.3s ease;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold d-block">👥 Total Pelanggan</span>
                    <h3 class="fw-bold text-white mb-0 mt-1">{{ number_format($total_pelanggan) }}</h3>
                </div>
                <div class="d-flex align-items-center justify-content-center rounded-3" style="width:52px; height:52px; background:linear-gradient(135deg, rgba(16,185,129,0.2), rgba(5,150,105,0.4)); border:1px solid rgba(16,185,129,0.3);">
                    <i class="bi bi-people-fill fs-3 text-emerald"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Card 4: Total Supplier --}}
    <div class="col-xl-3 col-lg-4 col-md-6 col-12">
        <div class="stats-card p-3 shadow-md" style="background:#1E293B; border-radius:20px; border:1px solid rgba(255,255,255,0.1); transition:all 0.3s ease;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold d-block">🚚 Total Supplier</span>
                    <h3 class="fw-bold text-white mb-0 mt-1">{{ number_format($total_supplier ?? 8) }}</h3>
                </div>
                <div class="d-flex align-items-center justify-content-center rounded-3" style="width:52px; height:52px; background:linear-gradient(135deg, rgba(168,85,247,0.2), rgba(147,51,234,0.4)); border:1px solid rgba(168,85,247,0.3);">
                    <i class="bi bi-truck fs-3" style="color:#A855F7;"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Card 5: Total Pesanan --}}
    <div class="col-xl-3 col-lg-4 col-md-6 col-12">
        <div class="stats-card p-3 shadow-md" style="background:#1E293B; border-radius:20px; border:1px solid rgba(255,255,255,0.1); transition:all 0.3s ease;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold d-block">📑 Total Pesanan</span>
                    <h3 class="fw-bold text-white mb-0 mt-1">{{ number_format($total_pesanan ?? 0) }}</h3>
                </div>
                <div class="d-flex align-items-center justify-content-center rounded-3" style="width:52px; height:52px; background:linear-gradient(135deg, rgba(245,158,11,0.2), rgba(217,119,6,0.4)); border:1px solid rgba(245,158,11,0.3);">
                    <i class="bi bi-receipt fs-3 text-warning"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Card 6: Penjualan Hari Ini --}}
    <div class="col-xl-3 col-lg-4 col-md-6 col-12">
        <div class="stats-card p-3 shadow-md" style="background:#1E293B; border-radius:20px; border:1px solid rgba(255,255,255,0.1); transition:all 0.3s ease;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold d-block">💰 Penjualan Hari Ini</span>
                    <h4 class="fw-bold text-emerald mb-0 mt-1">Rp {{ number_format($penjualan_hari_ini, 0, ',', '.') }}</h4>
                </div>
                <div class="d-flex align-items-center justify-content-center rounded-3" style="width:52px; height:52px; background:linear-gradient(135deg, rgba(16,185,129,0.25), rgba(5,150,105,0.45)); border:1px solid rgba(16,185,129,0.4);">
                    <i class="bi bi-cash-stack fs-3 text-emerald"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Card 7: Penjualan Bulan Ini --}}
    <div class="col-xl-3 col-lg-4 col-md-6 col-12">
        <div class="stats-card p-3 shadow-md" style="background:#1E293B; border-radius:20px; border:1px solid rgba(255,255,255,0.1); transition:all 0.3s ease;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold d-block">📈 Penjualan Bulan Ini</span>
                    <h4 class="fw-bold text-primary mb-0 mt-1">Rp {{ number_format($penjualan_bulan_ini, 0, ',', '.') }}</h4>
                </div>
                <div class="d-flex align-items-center justify-content-center rounded-3" style="width:52px; height:52px; background:linear-gradient(135deg, rgba(59,130,246,0.25), rgba(37,99,235,0.45)); border:1px solid rgba(59,130,246,0.4);">
                    <i class="bi bi-graph-up-arrow fs-3 text-primary"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Card 8: Total Pendapatan --}}
    <div class="col-xl-3 col-lg-4 col-md-6 col-12">
        <div class="stats-card p-3 shadow-md" style="background:#1E293B; border-radius:20px; border:1px solid rgba(255,255,255,0.1); transition:all 0.3s ease;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold d-block">💵 Total Pendapatan</span>
                    <h4 class="fw-bold text-white mb-0 mt-1">Rp {{ number_format($total_pendapatan, 0, ',', '.') }}</h4>
                </div>
                <div class="d-flex align-items-center justify-content-center rounded-3" style="width:52px; height:52px; background:linear-gradient(135deg, rgba(16,185,129,0.25), rgba(59,130,246,0.25)); border:1px solid rgba(16,185,129,0.3);">
                    <i class="bi bi-wallet2 fs-3 text-emerald"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Card 9: Pengeluaran / COGS --}}
    <div class="col-xl-3 col-lg-4 col-md-6 col-12">
        <div class="stats-card p-3 shadow-md" style="background:#1E293B; border-radius:20px; border:1px solid rgba(255,255,255,0.1); transition:all 0.3s ease;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold d-block">📉 Estimasi Pengeluaran</span>
                    <h4 class="fw-bold text-warning mb-0 mt-1">Rp {{ number_format($pengeluaran ?? 0, 0, ',', '.') }}</h4>
                </div>
                <div class="d-flex align-items-center justify-content-center rounded-3" style="width:52px; height:52px; background:linear-gradient(135deg, rgba(245,158,11,0.2), rgba(217,119,6,0.4)); border:1px solid rgba(245,158,11,0.3);">
                    <i class="bi bi-graph-down-arrow fs-3 text-warning"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Card 10: Laba Bersih --}}
    <div class="col-xl-3 col-lg-4 col-md-6 col-12">
        <div class="stats-card p-3 shadow-md" style="background:#1E293B; border-radius:20px; border:1px solid rgba(255,255,255,0.1); transition:all 0.3s ease;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold d-block">💲 Estimasi Laba Bersih</span>
                    <h4 class="fw-bold text-emerald mb-0 mt-1">Rp {{ number_format($laba_bersih ?? 0, 0, ',', '.') }}</h4>
                </div>
                <div class="d-flex align-items-center justify-content-center rounded-3" style="width:52px; height:52px; background:linear-gradient(135deg, rgba(16,185,129,0.3), rgba(5,150,105,0.5)); border:1px solid rgba(16,185,129,0.4);">
                    <i class="bi bi-currency-dollar fs-3 text-emerald"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Card 11: Barang Hampir Habis --}}
    <div class="col-xl-3 col-lg-4 col-md-6 col-12">
        <div class="stats-card p-3 shadow-md" style="background:#1E293B; border-radius:20px; border:1px solid rgba(255,255,255,0.1); transition:all 0.3s ease;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold d-block">⚠ Barang Hampir Habis</span>
                    <h3 class="fw-bold text-warning mb-0 mt-1">{{ count($barang_hampir_habis) }} <span class="fs-6 fw-normal text-muted">produk</span></h3>
                </div>
                <div class="d-flex align-items-center justify-content-center rounded-3" style="width:52px; height:52px; background:linear-gradient(135deg, rgba(245,158,11,0.25), rgba(217,119,6,0.4)); border:1px solid rgba(245,158,11,0.4);">
                    <i class="bi bi-exclamation-triangle-fill fs-3 text-warning"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Card 12: Barang Habis --}}
    <div class="col-xl-3 col-lg-4 col-md-6 col-12">
        <div class="stats-card p-3 shadow-md" style="background:#1E293B; border-radius:20px; border:1px solid rgba(255,255,255,0.1); transition:all 0.3s ease;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold d-block">❌ Barang Habis (Stok 0)</span>
                    <h3 class="fw-bold text-danger mb-0 mt-1">{{ $barang_habis_count ?? 0 }} <span class="fs-6 fw-normal text-muted">produk</span></h3>
                </div>
                <div class="d-flex align-items-center justify-content-center rounded-3" style="width:52px; height:52px; background:linear-gradient(135deg, rgba(239,68,68,0.25), rgba(185,28,28,0.45)); border:1px solid rgba(239,68,68,0.4);">
                    <i class="bi bi-x-circle-fill fs-3 text-danger"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 3. CHARTS SECTION --}}
<div class="row g-4 mb-4">
    {{-- Left Chart: Sales Trend --}}
    <div class="col-lg-8">
        <div class="card h-100 shadow-md" style="background:#1E293B; border-radius:20px; border:1px solid rgba(255,255,255,0.12);">
            <div class="card-header bg-dark py-3 px-4 d-flex justify-content-between align-items-center border-bottom border-secondary border-opacity-25">
                <div>
                    <h6 class="mb-0 fw-bold text-white"><i class="bi bi-graph-up me-2 text-primary"></i>Grafik Trend Penjualan</h6>
                    <small class="text-muted" style="font-size:0.75rem;">Visualisasi omzet penjualan harian dan bulanan</small>
                </div>
                <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-primary active rounded-start-pill px-3" onclick="showChart('daily')">Harian</button>
                    <button class="btn btn-outline-primary rounded-end-pill px-3" onclick="showChart('monthly')">Bulanan</button>
                </div>
            </div>
            <div class="card-body p-4">
                <div style="height: 300px; position: relative;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Right Chart: Category Distribution --}}
    <div class="col-lg-4">
        <div class="card h-100 shadow-md" style="background:#1E293B; border-radius:20px; border:1px solid rgba(255,255,255,0.12);">
            <div class="card-header bg-dark py-3 px-4 border-bottom border-secondary border-opacity-25">
                <h6 class="mb-0 fw-bold text-white"><i class="bi bi-pie-chart-fill me-2 text-warning"></i>Distribusi Kategori Produk</h6>
                <small class="text-muted" style="font-size:0.75rem;">Top 5 Kategori Terbanyak</small>
            </div>
            <div class="card-body p-4 d-flex align-items-center justify-content-center">
                <div style="height: 260px; width: 100%; position: relative;">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 4. RECENT ORDERS & LOW STOCK TABLES --}}
<div class="row g-4 mb-4">
    {{-- Recent Orders Table --}}
    <div class="col-lg-7">
        <div class="card h-100 shadow-md" style="background:#1E293B; border-radius:20px; border:1px solid rgba(255,255,255,0.12);">
            <div class="card-header bg-dark py-3 px-4 d-flex justify-content-between align-items-center border-bottom border-secondary border-opacity-25">
                <h6 class="mb-0 fw-bold text-white"><i class="bi bi-receipt-cutoff me-2 text-primary"></i>Pesanan Terbaru</h6>
                <a href="{{ route('owner.pesanan.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Invoice No</th>
                                <th>Pelanggan</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pesanan_terbaru as $id => $order)
                                <tr>
                                    <td>
                                        <a href="{{ route('owner.pesanan.show', $id) }}" class="fw-bold text-primary text-decoration-none">
                                            #{{ $order['order_id'] ?? $id }}
                                        </a>
                                    </td>
                                    <td class="text-white fw-medium">{{ $order['customer_nama'] ?? $order['nama'] ?? 'Pelanggan' }}</td>
                                    <td class="text-muted small">{{ isset($order['tanggal']) ? \Carbon\Carbon::parse($order['tanggal'])->format('d M, H:i') : '-' }}</td>
                                    <td>
                                        <span class="badge-status {{ $order['status'] ?? 'pending' }}">
                                            {{ ucfirst($order['status'] ?? 'pending') }}
                                        </span>
                                    </td>
                                    <td class="text-end fw-bold text-emerald">Rp {{ number_format($order['total'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada transaksi pesanan</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Stock Alert Widget --}}
    <div class="col-lg-5">
        <div class="card h-100 shadow-md" style="background:#1E293B; border-radius:20px; border:1px solid rgba(255,255,255,0.12);">
            <div class="card-header bg-dark py-3 px-4 d-flex justify-content-between align-items-center border-bottom border-secondary border-opacity-25">
                <h6 class="mb-0 fw-bold text-white"><i class="bi bi-exclamation-circle-fill me-2 text-warning"></i>Peringatan Stok Barang</h6>
                <a href="{{ route('owner.stok.index') }}" class="btn btn-sm btn-outline-warning rounded-pill px-3">
                    Restock Stok
                </a>
            </div>
            <div class="card-body p-0">
                @if(!empty($barang_hampir_habis) || !empty($barang_habis_list))
                    <div class="list-group list-group-flush border-0">
                        @foreach(array_slice(($barang_hampir_habis + ($barang_habis_list ?? [])), 0, 6, true) as $id => $item)
                            @php $stok = (int)($item['stok'] ?? 0); @endphp
                            <div class="list-group-item bg-transparent px-4 py-3 border-bottom border-secondary border-opacity-25 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold text-white" style="font-size:0.9rem;">{{ $item['nama'] ?? '-' }}</div>
                                    <small class="text-muted" style="font-size:0.75rem;">Kategori: {{ $item['kategori'] ?? 'Sembako' }}</small>
                                </div>
                                <div class="text-end">
                                    @if($stok <= 0)
                                        <span class="badge bg-danger rounded-pill px-3 py-1 fw-bold">Habis (0)</span>
                                    @else
                                        <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold">Sisa: {{ $stok }} {{ $item['satuan'] ?? 'pcs' }}</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-check-circle-fill text-emerald fs-1 d-block mb-2"></i>
                        <h6 class="fw-bold text-white">Semua Stok Sembako Safe</h6>
                        <small>Tidak ada produk yang perlu di-restock saat ini.</small>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- 5. RECENT ACTIVITY LOG WIDGET --}}
<div class="card mb-4 shadow-md" style="background:#1E293B; border-radius:20px; border:1px solid rgba(255,255,255,0.12);">
    <div class="card-header bg-dark py-3 px-4 d-flex justify-content-between align-items-center border-bottom border-secondary border-opacity-25">
        <h6 class="mb-0 fw-bold text-white"><i class="bi bi-clock-history me-2 text-info"></i>Aktivitas Sistem Terbaru (Audit Log)</h6>
        <a href="{{ route('owner.activity-log.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Lihat Audit Log Lengkap</a>
    </div>
    <div class="card-body p-4">
        @if(!empty($recent_activities))
            <div class="row g-3">
                @foreach($recent_activities as $act)
                    <div class="col-md-6 col-lg-4">
                        <div class="p-3 rounded-3 d-flex gap-3 align-items-center" style="background:#0F172A; border:1px solid rgba(255,255,255,0.08);">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 fw-bold text-white" style="width:40px; height:40px; background:linear-gradient(135deg, #3B82F6 0%, #10B981 100%);">
                                <i class="bi bi-activity"></i>
                            </div>
                            <div class="overflow-hidden">
                                <div class="fw-bold text-white text-truncate" style="font-size:0.88rem;">{{ $act['deskripsi'] ?? $act['aksi'] ?? 'Aktivitas Pengguna' }}</div>
                                <small class="text-muted d-block" style="font-size:0.75rem;">
                                    <i class="bi bi-person me-1"></i>{{ $act['user_nama'] ?? $act['user'] ?? 'System Admin' }} &bull; {{ isset($act['created_at']) ? \Carbon\Carbon::parse($act['created_at'])->diffForHumans() : '-' }}
                                </small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-muted small mb-0 text-center py-2">Belum ada catatan aktivitas terbaru.</p>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    const dailyData = @json($grafik_harian ?? ['labels' => [], 'data' => []]);
    const monthlyData = @json($grafik_bulanan ?? ['labels' => [], 'data' => []]);
    const categoryData = @json($grafik_kategori ?? ['labels' => [], 'data' => []]);

    let salesChart;
    let categoryChart;

    // 1. Sales Trend Line Chart
    function createSalesChart(labels, data, label) {
        const ctx = document.getElementById('salesChart').getContext('2d');
        if (salesChart) salesChart.destroy();

        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(16, 185, 129, 0.4)');
        gradient.addColorStop(1, 'rgba(16, 185, 129, 0.0)');

        salesChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: label,
                    data: data,
                    borderColor: '#10B981',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointBackgroundColor: '#3B82F6',
                    pointBorderColor: '#FFFFFF',
                    pointBorderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1E293B',
                        titleColor: '#FFFFFF',
                        bodyColor: '#10B981',
                        borderColor: 'rgba(255,255,255,0.2)',
                        borderWidth: 1,
                        callbacks: {
                            label: (ctx) => 'Rp ' + new Intl.NumberFormat('id-ID').format(ctx.parsed.y)
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#94A3B8',
                            callback: (v) => 'Rp ' + new Intl.NumberFormat('id-ID').format(v),
                            font: { size: 11 }
                        },
                        grid: { color: 'rgba(255,255,255,0.06)' }
                    },
                    x: {
                        ticks: { color: '#94A3B8', font: { size: 11 } },
                        grid: { display: false }
                    }
                }
            }
        });
    }

    function showChart(type) {
        document.querySelectorAll('.btn-group .btn').forEach(b => b.classList.remove('active'));
        event.target.classList.add('active');

        if (type === 'daily') {
            createSalesChart(dailyData.labels, dailyData.data, 'Penjualan Harian (Rp)');
        } else {
            createSalesChart(monthlyData.labels, monthlyData.data, 'Penjualan Bulanan (Rp)');
        }
    }

    // 2. Category Doughnut Chart
    function createCategoryChart() {
        const ctx = document.getElementById('categoryChart').getContext('2d');
        if (categoryChart) categoryChart.destroy();

        categoryChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: categoryData.labels.length ? categoryData.labels : ['Beras', 'Minyak', 'Mie', 'Susu', 'Lainnya'],
                datasets: [{
                    data: categoryData.data.length ? categoryData.data : [15, 12, 10, 8, 5],
                    backgroundColor: ['#10B981', '#3B82F6', '#F59E0B', '#A855F7', '#06B6D4'],
                    borderWidth: 2,
                    borderColor: '#1E293B'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: '#CBD5E1', font: { size: 11 }, padding: 12 }
                    }
                },
                cutout: '70%'
            }
        });
    }

    createSalesChart(dailyData.labels, dailyData.data, 'Penjualan Harian (Rp)');
    createCategoryChart();
</script>
@endpush

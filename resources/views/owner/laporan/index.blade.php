@extends('layouts.app')
@section('title', 'Laporan Penjualan')
@section('page-title', 'Laporan Penjualan')
@section('content')
<div class="card mb-4">
    <div class="card-body">
        <form action="" method="GET" class="d-flex gap-2 align-items-end flex-wrap">
            <div><label class="form-label">Dari Tanggal</label><input type="date" name="start_date" class="form-control" value="{{ $startDate }}"></div>
            <div><label class="form-label">Sampai Tanggal</label><input type="date" name="end_date" class="form-control" value="{{ $endDate }}"></div>
            <button type="submit" class="btn btn-primary-gradient"><i class="bi bi-funnel me-1"></i>Filter</button>
            <a href="{{ route('owner.laporan.export-pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-outline-danger"><i class="bi bi-file-pdf me-1"></i>Export PDF</a>
            <a href="{{ route('owner.laporan.export-excel', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-outline-success"><i class="bi bi-file-earmark-excel me-1"></i>Export Excel</a>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="stats-card"><div class="stats-card-icon primary"><i class="bi bi-receipt"></i></div><div class="stats-card-value">{{ $report['total_pesanan'] }}</div><div class="stats-card-label">Total Pesanan</div></div></div>
    <div class="col-md-4"><div class="stats-card"><div class="stats-card-icon success"><i class="bi bi-cash-stack"></i></div><div class="stats-card-value">Rp {{ number_format($report['total_penjualan'], 0, ',', '.') }}</div><div class="stats-card-label">Total Penjualan</div></div></div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-6"><div class="card"><div class="card-header fw-bold">Grafik Harian (7 Hari Terakhir)</div><div class="card-body"><canvas id="dailyChart" height="250"></canvas></div></div></div>
    <div class="col-lg-6"><div class="card"><div class="card-header fw-bold">Grafik Bulanan</div><div class="card-body"><canvas id="monthlyChart" height="250"></canvas></div></div></div>
</div>

<div class="card">
    <div class="card-header fw-bold">Detail Pesanan</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>No</th><th>Order ID</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th>Status</th></tr></thead>
                <tbody>
                    @php $no = 1; @endphp
                    @forelse($report['orders'] as $o)
                        <tr><td>{{ $no++ }}</td><td class="fw-semibold">{{ $o['order_id'] ?? '' }}</td><td>{{ $o['customer_nama'] ?? '-' }}</td><td>{{ isset($o['tanggal']) ? \Carbon\Carbon::parse($o['tanggal'])->format('d M Y') : '-' }}</td><td class="fw-semibold">Rp {{ number_format($o['total'] ?? 0, 0, ',', '.') }}</td><td><span class="badge-status {{ $o['status'] ?? '' }}">{{ ucfirst($o['status'] ?? '') }}</span></td></tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data untuk periode ini</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    new Chart(document.getElementById('dailyChart'), { type:'bar', data:{labels:@json($dailyChart['labels']),datasets:[{label:'Penjualan',data:@json($dailyChart['data']),backgroundColor:'rgba(79,70,229,0.7)',borderRadius:8}]}, options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{callback:v=>'Rp '+new Intl.NumberFormat('id-ID').format(v)}}}} });
    new Chart(document.getElementById('monthlyChart'), { type:'line', data:{labels:@json($monthlyChart['labels']),datasets:[{label:'Penjualan',data:@json($monthlyChart['data']),borderColor:'#10b981',backgroundColor:'rgba(16,185,129,0.1)',fill:true,tension:0.4,borderWidth:3}]}, options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{callback:v=>'Rp '+new Intl.NumberFormat('id-ID').format(v)}}}} });
</script>
@endpush

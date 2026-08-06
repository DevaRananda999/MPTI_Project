@extends('layouts.app')
@section('title', 'Kelola Pesanan')
@section('page-title', 'Kelola Pesanan Toko')

@section('content')
<style>
.status-nav-wrapper {
    overflow-x: auto;
    white-space: nowrap;
    padding-bottom: 8px;
    margin-bottom: 1.5rem;
    -ms-overflow-style: none;
    scrollbar-width: none;
}
.status-nav-wrapper::-webkit-scrollbar {
    display: none;
}
.status-tab {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 0.5rem 1.2rem;
    font-size: 0.88rem;
    font-weight: 600;
    border-radius: 50px;
    background: #1E293B !important;
    color: #FFFFFF !important;
    border: 1px solid rgba(255, 255, 255, 0.18) !important;
    text-decoration: none;
    transition: all 0.25s ease;
    margin-right: 0.4rem;
}
.status-tab:hover {
    background: #334155 !important;
    border-color: #10B981 !important;
    color: #10B981 !important;
    transform: translateY(-1px);
}
.status-tab.active {
    background: linear-gradient(135deg, #10B981 0%, #3B82F6 100%) !important;
    color: #ffffff !important;
    border-color: transparent !important;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4) !important;
.status-tab .badge-count {
    background: rgba(255, 255, 255, 0.15) !important;
    color: #FFFFFF !important;
    border-radius: 50px !important;
    padding: 2px 9px !important;
    font-size: 0.75rem !important;
    font-weight: 700 !important;
    margin-left: 4px !important;
    display: inline-block !important;
    line-height: 1.2 !important;
}
.status-tab.active .badge-count {
    background: rgba(255, 255, 255, 0.3) !important;
    color: #ffffff !important;
}
</style>

{{-- Status Filter Tabs --}}
<div class="status-nav-wrapper">
    <a href="{{ route('owner.pesanan.index') }}" class="status-tab {{ !$status ? 'active' : '' }}">
        <i class="bi bi-grid-fill"></i> Semua Pesanan <span class="badge-count">{{ $counts['all'] ?? 0 }}</span>
    </a>
    <a href="{{ route('owner.pesanan.index', ['status' => 'pending']) }}" class="status-tab {{ $status === 'pending' ? 'active' : '' }}">
        <i class="bi bi-clock-history"></i> Pending (Menunggu) <span class="badge-count">{{ $counts['pending'] ?? 0 }}</span>
    </a>
    <a href="{{ route('owner.pesanan.index', ['status' => 'confirmed']) }}" class="status-tab {{ $status === 'confirmed' ? 'active' : '' }}">
        <i class="bi bi-check-circle"></i> Dikonfirmasi <span class="badge-count">{{ $counts['confirmed'] ?? 0 }}</span>
    </a>
    <a href="{{ route('owner.pesanan.index', ['status' => 'processing']) }}" class="status-tab {{ $status === 'processing' ? 'active' : '' }}">
        <i class="bi bi-box-seam"></i> Diproses <span class="badge-count">{{ $counts['processing'] ?? 0 }}</span>
    </a>
    <a href="{{ route('owner.pesanan.index', ['status' => 'shipped']) }}" class="status-tab {{ $status === 'shipped' ? 'active' : '' }}">
        <i class="bi bi-truck"></i> Dikirim <span class="badge-count">{{ $counts['shipped'] ?? 0 }}</span>
    </a>
    <a href="{{ route('owner.pesanan.index', ['status' => 'completed']) }}" class="status-tab {{ $status === 'completed' ? 'active' : '' }}">
        <i class="bi bi-check2-all"></i> Selesai <span class="badge-count">{{ $counts['completed'] ?? 0 }}</span>
    </a>
    <a href="{{ route('owner.pesanan.index', ['status' => 'cancelled']) }}" class="status-tab {{ $status === 'cancelled' ? 'active' : '' }}">
        <i class="bi bi-x-circle"></i> Dibatalkan <span class="badge-count">{{ $counts['cancelled'] ?? 0 }}</span>
    </a>
</div>

{{-- Order Table --}}
<div class="table-wrapper">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Total Pembayaran</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th class="text-end">Aksi / Ubah Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders['data'] as $id => $o)
                    <tr>
                        <td>
                            <span class="fw-bold text-white">#{{ $o['order_id'] ?? $id }}</span>
                        </td>
                        <td>
                            <div class="fw-bold text-white">{{ $o['customer_nama'] ?? '-' }}</div>
                            <small class="text-muted" style="font-size:0.75rem;">{{ $o['telepon'] ?? '' }}</small>
                        </td>
                        <td>
                            <small class="text-light">{{ isset($o['tanggal']) ? \Carbon\Carbon::parse($o['tanggal'])->format('d M Y, H:i') : '-' }}</small>
                        </td>
                        <td class="fw-bold text-white">
                            Rp {{ number_format($o['total'] ?? 0, 0, ',', '.') }}
                        </td>
                        <td>
                            <span class="badge bg-dark text-white border border-secondary fw-normal">
                                {{ ucfirst(str_replace('_', ' ', $o['metode_pembayaran'] ?? '-')) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge-status {{ $o['status'] ?? 'pending' }}">
                                {{ ucfirst($o['status'] ?? 'pending') }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                {{-- Detail Button --}}
                                <a href="{{ route('owner.pesanan.show', $id) }}" class="btn btn-sm btn-outline-secondary btn-icon" title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </a>

                                {{-- Quick Action Form --}}
                                <form action="{{ route('owner.pesanan.status', $id) }}" method="POST" class="d-inline-block">
                                    @csrf @method('PATCH')
                                    <select name="status" class="form-select form-select-sm" style="width: auto; font-size: 0.8rem;" onchange="this.form.submit()">
                                        <option value="pending" {{ ($o['status'] ?? '') == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="confirmed" {{ ($o['status'] ?? '') == 'confirmed' ? 'selected' : '' }}>Konfirmasi</option>
                                        <option value="processing" {{ ($o['status'] ?? '') == 'processing' ? 'selected' : '' }}>Proses</option>
                                        <option value="shipped" {{ ($o['status'] ?? '') == 'shipped' ? 'selected' : '' }}>Kirim</option>
                                        <option value="completed" {{ ($o['status'] ?? '') == 'completed' ? 'selected' : '' }}>Selesai</option>
                                        <option value="cancelled" {{ ($o['status'] ?? '') == 'cancelled' ? 'selected' : '' }}>Batal</option>
                                    </select>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state py-5">
                                <div class="empty-state-icon mb-2"><i class="bi bi-inbox text-muted" style="font-size:2.5rem;"></i></div>
                                <div class="empty-state-title fw-bold">Tidak ada pesanan</div>
                                <div class="empty-state-text text-muted">Belum ada pesanan dengan status ini.</div>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

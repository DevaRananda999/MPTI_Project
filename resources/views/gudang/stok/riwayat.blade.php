@extends('layouts.app')
@section('title', 'Riwayat Stok')
@section('page-title', 'Riwayat Stok')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('gudang.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('gudang.stok.index') }}">Stok</a></li>
    <li class="breadcrumb-item active">Riwayat</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <form action="" method="GET" class="d-flex gap-2">
        <select name="jenis" class="form-select" style="width:160px;" onchange="this.form.submit()">
            <option value="">Semua Jenis</option>
            <option value="masuk" {{ $type == 'masuk' ? 'selected' : '' }}>Barang Masuk</option>
            <option value="keluar" {{ $type == 'keluar' ? 'selected' : '' }}>Barang Keluar</option>
        </select>
    </form>
</div>

<div class="table-wrapper">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>No</th><th>Produk</th><th>Jenis</th><th>Jumlah</th><th>Stok Sebelum</th><th>Stok Sesudah</th><th>User</th><th>Tanggal</th></tr></thead>
            <tbody>
                @php $no = 1; @endphp
                @forelse($history as $id => $h)
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td class="fw-semibold">{{ $h['produk'] ?? '-' }}</td>
                        <td>
                            @if(($h['jenis'] ?? '') === 'masuk')
                                <span class="badge bg-success"><i class="bi bi-arrow-down me-1"></i>Masuk</span>
                            @else
                                <span class="badge bg-danger"><i class="bi bi-arrow-up me-1"></i>Keluar</span>
                            @endif
                        </td>
                        <td>{{ $h['jumlah'] ?? 0 }}</td>
                        <td>{{ $h['stok_sebelum'] ?? '-' }}</td>
                        <td>{{ $h['stok_sesudah'] ?? '-' }}</td>
                        <td>{{ $h['user'] ?? '-' }}</td>
                        <td>{{ isset($h['tanggal']) ? \Carbon\Carbon::parse($h['tanggal'])->format('d M Y H:i') : '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8"><div class="empty-state"><div class="empty-state-icon"><i class="bi bi-clock-history"></i></div><div class="empty-state-title">Belum ada riwayat stok</div></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

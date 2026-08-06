@extends('layouts.app')
@section('title', 'Detail Pesanan')
@section('page-title', 'Detail Pesanan #' . ($order['order_id'] ?? $id))

@section('content')
{{-- Top Navigation & Actions --}}
<div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom border-secondary border-opacity-25">
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('owner.pesanan.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Pesanan
        </a>
        <span class="fs-5 fw-bold text-white mb-0">Pesanan #{{ $order['order_id'] ?? $id }}</span>
    </div>
    <div>
        <span class="badge-status {{ $order['status'] ?? 'pending' }} px-3 py-2 fs-6">
            <i class="bi bi-info-circle me-1"></i> {{ ucfirst($order['status'] ?? 'pending') }}
        </span>
    </div>
</div>

<div class="row g-4">
    {{-- Left Main Column --}}
    <div class="col-lg-7">
        {{-- Card 1: Information --}}
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-white"><i class="bi bi-receipt me-2 text-primary"></i>Rincian Informasi Pesanan</h6>
                <small class="text-muted">{{ isset($order['tanggal']) ? \Carbon\Carbon::parse($order['tanggal'])->format('d M Y, H:i WIB') : '-' }}</small>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background: #0F172A; border: 1px solid rgba(255,255,255,0.08);">
                            <small class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size:0.72rem;">Order ID</small>
                            <span class="fw-bold text-white fs-6">#{{ $order['order_id'] ?? $id }}</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background: #0F172A; border: 1px solid rgba(255,255,255,0.08);">
                            <small class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size:0.72rem;">Metode Pembayaran</small>
                            <span class="fw-bold text-emerald fs-6">{{ ucfirst(str_replace('_', ' ', $order['metode_pembayaran'] ?? '-')) }}</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background: #0F172A; border: 1px solid rgba(255,255,255,0.08);">
                            <small class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size:0.72rem;">Nama Pelanggan</small>
                            <span class="fw-bold text-white fs-6">{{ $order['customer_nama'] ?? '-' }}</span>
                            @if(!empty($order['telepon']))
                                <small class="text-muted d-block mt-1"><i class="bi bi-telephone me-1"></i>{{ $order['telepon'] }}</small>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background: #0F172A; border: 1px solid rgba(255,255,255,0.08);">
                            <small class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size:0.72rem;">Alamat Pengiriman</small>
                            <span class="fw-medium text-white fs-6">{{ $order['alamat'] ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 2: Items Table --}}
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0 fw-bold text-white"><i class="bi bi-box-seam me-2 text-primary"></i>Daftar Barang Dipesan</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th class="text-end">Harga</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(($order['items'] ?? []) as $item)
                                <tr>
                                    <td>
                                        <span class="fw-semibold text-white d-block">{{ $item['nama_produk'] ?? '-' }}</span>
                                    </td>
                                    <td class="text-end text-light">Rp {{ number_format($item['harga'] ?? 0, 0, ',', '.') }}</td>
                                    <td class="text-center"><span class="badge bg-secondary rounded-pill px-3">{{ $item['qty'] ?? 0 }}</span></td>
                                    <td class="text-end fw-bold text-white">Rp {{ number_format($item['subtotal'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot style="background: #0F172A;">
                            <tr>
                                <td colspan="3" class="text-end text-muted fw-semibold py-2">Subtotal Produk</td>
                                <td class="text-end fw-semibold text-white py-2">Rp {{ number_format($order['subtotal'] ?? 0, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end text-muted fw-semibold py-2">Biaya Pengiriman</td>
                                <td class="text-end fw-semibold text-white py-2">Rp {{ number_format($order['ongkir'] ?? 0, 0, ',', '.') }}</td>
                            </tr>
                            <tr class="border-top border-secondary">
                                <td colspan="3" class="text-end text-white fw-bold py-3 fs-6">Total Pembayaran</td>
                                <td class="text-end fw-bold text-emerald py-3 fs-5">Rp {{ number_format($order['total'] ?? 0, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Right Column --}}
    <div class="col-lg-5">
        {{-- Card 3: Kelola Status --}}
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0 fw-bold text-white"><i class="bi bi-gear-fill me-2 text-warning"></i>Kelola Status Pesanan</h6>
            </div>
            <div class="card-body">
                @php $st = $order['status'] ?? 'pending'; @endphp
                
                {{-- Quick Workflow Action Buttons --}}
                <div class="mb-4">
                    <label class="form-label small text-muted d-block mb-2">Aksi Cepat Status:</label>
                    @if($st === 'pending')
                        <form action="{{ route('owner.pesanan.status', $id) }}" method="POST">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="confirmed">
                            <button type="submit" class="btn btn-success w-100 py-2.5 fw-bold shadow-sm">
                                <i class="bi bi-check-circle me-1"></i> Setujui & Konfirmasi Pembayaran
                            </button>
                        </form>
                    @elseif($st === 'confirmed')
                        <form action="{{ route('owner.pesanan.status', $id) }}" method="POST">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="processing">
                            <button type="submit" class="btn btn-primary w-100 py-2.5 fw-bold shadow-sm">
                                <i class="bi bi-box-seam me-1"></i> Proses Pesanan (Kemas)
                            </button>
                        </form>
                    @elseif($st === 'processing')
                        <form action="{{ route('owner.pesanan.status', $id) }}" method="POST">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="shipped">
                            <button type="submit" class="btn btn-info text-white w-100 py-2.5 fw-bold shadow-sm">
                                <i class="bi bi-truck me-1"></i> Kirim Pesanan (Dalam Pengiriman)
                            </button>
                        </form>
                    @elseif($st === 'shipped')
                        <form action="{{ route('owner.pesanan.status', $id) }}" method="POST">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="completed">
                            <button type="submit" class="btn btn-success w-100 py-2.5 fw-bold shadow-sm">
                                <i class="bi bi-check2-all me-1"></i> Tandai Selesai
                            </button>
                        </form>
                    @else
                        <div class="alert alert-secondary mb-0 border-0 bg-dark text-light py-2 px-3 text-center" style="font-size:0.85rem;">
                            Status saat ini: <strong class="text-white">{{ ucfirst($st) }}</strong>
                        </div>
                    @endif
                </div>

                <hr class="my-3 border-secondary opacity-25">

                {{-- Manual Status Selector --}}
                <label class="form-label small text-muted mb-2">Ubah Status Manual:</label>
                <form action="{{ route('owner.pesanan.status', $id) }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="d-flex gap-2">
                        <select name="status" class="form-select">
                            @foreach(['pending' => 'Pending (Menunggu)', 'confirmed' => 'Dikonfirmasi', 'processing' => 'Diproses', 'shipped' => 'Dikirim', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $val => $lbl)
                                <option value="{{ $val }}" {{ $st == $val ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-outline-primary px-3 fw-semibold">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Card 4: Bukti Bayar --}}
        @if(!empty($order['bukti_bayar']))
            <div class="card mb-4">
                <div class="card-header"><h6 class="mb-0 fw-bold text-white"><i class="bi bi-image me-2 text-info"></i>Bukti Pembayaran</h6></div>
                <div class="card-body text-center">
                    <img src="{{ $order['bukti_bayar'] }}" alt="Bukti Bayar" class="img-fluid rounded-3 border border-secondary border-opacity-25" style="max-height:300px;">
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

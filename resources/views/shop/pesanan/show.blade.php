@extends('layouts.shop')
@section('title', 'Detail Pesanan #' . ($order['order_id'] ?? $id))

@section('content')
{{-- Top Navigation & Actions --}}
<div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom border-secondary border-opacity-25">
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('shop.pesanan.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Pesanan Saya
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
        {{-- Card 1: Information Grid --}}
        <div class="card mb-4">
            <div class="card-header bg-dark py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-white"><i class="bi bi-receipt me-2 text-primary"></i>Informasi Pesanan</h6>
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
                            <small class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size:0.72rem;">Waktu Pemesanan</small>
                            <span class="fw-bold text-white fs-6">{{ isset($order['tanggal']) ? \Carbon\Carbon::parse($order['tanggal'])->format('d M Y, H:i') : '-' }}</span>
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
            <div class="card-header bg-dark py-3">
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
        {{-- Card 3: Action Buttons for Customer --}}
        @if(($order['status'] ?? '') === 'shipped' || ($order['status'] ?? '') === 'processing')
            <div class="card mb-4 border-emerald" style="border: 1px solid rgba(16,185,129,0.4);">
                <div class="card-body text-center p-4">
                    <div class="mb-2"><i class="bi bi-box-seam text-emerald" style="font-size:2.5rem;"></i></div>
                    <h6 class="fw-bold text-white mb-2">Apakah Pesanan Sudah Diterima?</h6>
                    <p class="small text-muted mb-3">Klik tombol konfirmasi di bawah ini jika barang sudah Anda terima dengan kondisi baik.</p>
                    <form action="{{ route('shop.pesanan.status', $id) }}" method="POST">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="completed">
                        <button type="submit" class="btn btn-crypto w-100 py-2.5 fw-bold shadow-lg">
                            <i class="bi bi-check-circle-fill me-2"></i> Konfirmasi Pesanan Diterima
                        </button>
                    </form>
                </div>
            </div>
        @elseif(($order['status'] ?? '') === 'pending')
            <div class="card mb-4 border-danger border-opacity-25">
                <div class="card-body">
                    <form action="{{ route('shop.pesanan.status', $id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="cancelled">
                        <button type="submit" class="btn btn-outline-danger w-100 py-2 fw-semibold">
                            <i class="bi bi-x-circle me-1"></i> Batalkan Pesanan
                        </button>
                    </form>
                </div>
            </div>
        @endif

        {{-- Card 4: Upload Bukti Bayar --}}
        @if(in_array($order['status'] ?? '', ['pending', 'confirmed']) && ($order['metode_pembayaran'] ?? '') !== 'cod')
            <div class="card mb-4">
                <div class="card-header bg-dark py-3"><h6 class="mb-0 fw-bold text-white"><i class="bi bi-upload me-2 text-primary"></i>Upload Bukti Pembayaran</h6></div>
                <div class="card-body">
                    <form action="{{ route('shop.pesanan.bukti', $id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small text-muted">Pilih Foto Bukti Transfer/Bayar:</label>
                            <input type="file" name="bukti_bayar" class="form-control" accept="image/*" required>
                        </div>
                        <button type="submit" class="btn btn-crypto w-100 fw-bold py-2"><i class="bi bi-cloud-arrow-up me-2"></i>Upload Bukti</button>
                    </form>
                </div>
            </div>
        @endif

        @if(!empty($order['bukti_bayar']))
            <div class="card mb-4">
                <div class="card-header bg-dark py-3"><h6 class="mb-0 fw-bold text-white"><i class="bi bi-image me-2 text-info"></i>Bukti Pembayaran</h6></div>
                <div class="card-body text-center">
                    <img src="{{ $order['bukti_bayar'] }}" alt="Bukti" class="img-fluid rounded-3 border border-secondary border-opacity-25" style="max-height:280px;">
                </div>
            </div>
        @endif

        {{-- Card 5: Status Timeline Tracker --}}
        <div class="card mb-4">
            <div class="card-header bg-dark py-3"><h6 class="mb-0 fw-bold text-white"><i class="bi bi-clock-history me-2 text-warning"></i>Pelacakan Status Pesanan</h6></div>
            <div class="card-body p-4">
                @php 
                    $statusOrder = [
                        'pending' => 'Pesanan Dibuat (Menunggu)',
                        'confirmed' => 'Pesanan Dikonfirmasi Pembayaran',
                        'processing' => 'Pesanan Sedang Dikemas',
                        'shipped' => 'Pesanan Dalam Pengiriman',
                        'completed' => 'Pesanan Selesai Diterima'
                    ]; 
                    $keys = array_keys($statusOrder);
                    $currentIdx = array_search($order['status'] ?? 'pending', $keys);
                    if ($currentIdx === false) $currentIdx = 0;
                @endphp

                @foreach($statusOrder as $sKey => $sLabel)
                    @php $stepIdx = array_search($sKey, $keys); @endphp
                    <div class="d-flex gap-3 mb-3 position-relative">
                        <div class="d-flex flex-column align-items-center">
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold fs-6" 
                                 style="width:32px; height:32px; {{ $stepIdx <= $currentIdx ? 'background:linear-gradient(135deg, #10B981 0%, #3B82F6 100%); color:#FFFFFF; box-shadow: 0 0 10px rgba(16,185,129,0.4);' : 'background:#0F172A; color:#64748B; border:1px solid rgba(255,255,255,0.1);' }}">
                                @if($stepIdx < $currentIdx) 
                                    <i class="bi bi-check-lg"></i> 
                                @else 
                                    {{ $stepIdx + 1 }} 
                                @endif
                            </div>
                            @if(!$loop->last)
                                <div style="width:2px; height:24px; margin-top:4px; {{ $stepIdx < $currentIdx ? 'background:#10B981;' : 'background:rgba(255,255,255,0.1);' }}"></div>
                            @endif
                        </div>
                        <div class="pt-1">
                            <div class="{{ $stepIdx <= $currentIdx ? 'fw-bold text-white' : 'text-muted' }}" style="font-size:0.88rem;">{{ $sLabel }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

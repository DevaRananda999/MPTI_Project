@extends('layouts.shop')
@section('title', 'Edit Profil Pelanggan')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom border-secondary border-opacity-25">
    <h4 class="fw-bold text-white mb-0"><i class="bi bi-person-circle me-2 text-primary"></i>Profil Pelanggan</h4>
    <a href="{{ route('shop.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Toko
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
        <div class="card shadow-lg" style="border: 1px solid rgba(255,255,255,0.15);">
            <div class="card-body p-4 p-md-5">
                {{-- User Avatar Header --}}
                <div class="text-center mb-4 pb-3 border-bottom border-secondary border-opacity-25">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle fw-bold text-white fs-3"
                         style="width:72px; height:72px; background:linear-gradient(135deg, #10B981 0%, #3B82F6 100%); box-shadow: 0 0 20px rgba(16,185,129,0.4);">
                        {{ strtoupper(substr(session('user.nama', 'P'), 0, 1)) }}
                    </div>
                    <h5 class="fw-bold text-white mb-1">{{ session('user.nama', 'Pelanggan') }}</h5>
                    <span class="badge bg-dark border border-secondary text-emerald px-3 py-1 rounded-pill small">{{ session('user.email', '') }}</span>
                </div>

                <form action="{{ route('shop.profil.update') }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" name="nama" value="{{ old('nama', $customer['nama'] ?? session('user.nama', '')) }}" required placeholder="Nama lengkap Anda">
                        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat Email</label>
                        <input type="email" class="form-control bg-dark text-muted border-secondary opacity-75" value="{{ session('user.email', '') }}" disabled>
                        <small class="text-muted d-block mt-1" style="font-size:0.75rem;"><i class="bi bi-info-circle me-1"></i>Email terdaftar tidak dapat diubah</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">No. Telepon / WhatsApp</label>
                        <input type="text" class="form-control" name="telepon" value="{{ old('telepon', $customer['telepon'] ?? '') }}" placeholder="Contoh: 081234567890">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Alamat Pengiriman Utama</label>
                        <textarea class="form-control" name="alamat" rows="3" placeholder="Alamat rumah atau toko untuk pengiriman sembako">{{ old('alamat', $customer['alamat'] ?? '') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-crypto w-100 py-3 fw-bold shadow-lg">
                        <i class="bi bi-check-circle-fill me-2"></i> Simpan Perubahan Profil
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

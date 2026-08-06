@extends('layouts.app')
@section('title', 'Setting Toko')
@section('page-title', 'Setting Toko')
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
    <div class="card"><div class="card-header"><h6 class="mb-0 fw-bold"><i class="bi bi-gear me-2"></i>Pengaturan Toko</h6></div>
        <div class="card-body">
            <form action="{{ route('owner.setting.update') }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="mb-3"><label class="form-label">Nama Toko</label><input type="text" class="form-control" name="nama_toko" value="{{ $settings['nama_toko'] ?? '' }}" required></div>
                <div class="mb-3"><label class="form-label">Alamat</label><textarea class="form-control" name="alamat" rows="2">{{ $settings['alamat'] ?? '' }}</textarea></div>
                <div class="mb-3"><label class="form-label">No. Telepon</label><input type="text" class="form-control" name="telepon" value="{{ $settings['telepon'] ?? '' }}"></div>
                <div class="mb-3"><label class="form-label">Logo</label><input type="file" class="form-control" name="logo" accept="image/*">
                    @if(!empty($settings['logo']))<img src="{{ $settings['logo'] }}" class="mt-2" style="height:60px;">@endif
                </div>
                <div class="mb-4"><label class="form-label">Footer</label><input type="text" class="form-control" name="footer" value="{{ $settings['footer'] ?? '' }}"></div>
                <button type="submit" class="btn btn-primary-gradient"><i class="bi bi-check-lg me-1"></i>Simpan Pengaturan</button>
            </form>
        </div>
    </div>
</div></div>
@endsection

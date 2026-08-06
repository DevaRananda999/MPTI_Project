@extends('layouts.app')
@section('title', 'Kelola Kategori')
@section('page-title', 'Kelola Kategori')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('gudang.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Kategori</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header"><h6 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2"></i>Tambah Kategori</h6></div>
            <div class="card-body">
                <form action="{{ route('gudang.kategori.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Kategori</label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" required>
                        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary-gradient w-100"><i class="bi bi-check-lg me-1"></i> Simpan</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="table-wrapper">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead><tr><th>No</th><th>Nama Kategori</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @forelse($categories['data'] as $id => $cat)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td class="fw-semibold">{{ $cat['nama'] ?? '-' }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <button class="btn btn-sm btn-outline-primary btn-icon" data-bs-toggle="modal" data-bs-target="#editModal{{ $id }}"><i class="bi bi-pencil-square"></i></button>
                                        <button class="btn btn-sm btn-outline-danger btn-icon" onclick="confirmDelete('delete-cat-{{ $id }}', '{{ $cat['nama'] ?? '' }}')"><i class="bi bi-trash3"></i></button>
                                        <form id="delete-cat-{{ $id }}" action="{{ route('gudang.kategori.destroy', $id) }}" method="POST" class="d-none">@csrf @method('DELETE')</form>
                                    </div>

                                    {{-- Edit Modal --}}
                                    <div class="modal fade" id="editModal{{ $id }}" tabindex="-1">
                                        <div class="modal-dialog"><div class="modal-content">
                                            <div class="modal-header"><h6 class="modal-title fw-bold">Edit Kategori</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                            <form action="{{ route('gudang.kategori.update', $id) }}" method="POST">
                                                @csrf @method('PUT')
                                                <div class="modal-body">
                                                    <label class="form-label">Nama Kategori</label>
                                                    <input type="text" class="form-control" name="nama" value="{{ $cat['nama'] ?? '' }}" required>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary-gradient">Update</button>
                                                </div>
                                            </form>
                                        </div></div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3">
                                <div class="empty-state"><div class="empty-state-icon"><i class="bi bi-tags"></i></div>
                                <div class="empty-state-title">Belum ada kategori</div></div>
                            </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

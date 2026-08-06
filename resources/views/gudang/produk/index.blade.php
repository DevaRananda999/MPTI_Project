@extends('layouts.app')
@section('title', 'Kelola Produk')
@section('page-title', 'Kelola Produk')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('gudang.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Produk</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <form action="{{ route('gudang.produk.index') }}" method="GET" class="d-flex gap-2 flex-wrap">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" name="search" class="form-control search-realtime" placeholder="Cari produk..." value="{{ $search }}" style="width: 250px;">
        </div>
        <select name="kategori" class="form-select" style="width: 180px;" onchange="this.form.submit()">
            <option value="">Semua Kategori</option>
            @foreach($categories as $catId => $cat)
                <option value="{{ $cat['nama'] ?? $catId }}" {{ $category == ($cat['nama'] ?? $catId) ? 'selected' : '' }}>{{ $cat['nama'] ?? $catId }}</option>
            @endforeach
        </select>
    </form>
    <a href="{{ route('gudang.produk.create') }}" class="btn btn-primary-gradient">
        <i class="bi bi-plus-lg me-1"></i> Tambah Produk
    </a>
</div>

<div class="table-wrapper">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th>Satuan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $no = ($products['current_page'] - 1) * $products['per_page'] + 1; @endphp
                @forelse($products['data'] as $id => $product)
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td>
                            @if(!empty($product['foto']))
                                <img src="{{ $product['foto'] }}" alt="" style="width:40px; height:40px; object-fit:cover; border-radius:8px;">
                            @else
                                <div style="width:40px; height:40px; border-radius:8px; background: var(--gray-200); display:flex; align-items:center; justify-content:center;">
                                    <i class="bi bi-image text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $product['nama'] ?? '-' }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $product['kategori'] ?? '-' }}</span></td>
                        <td>Rp {{ number_format($product['harga_beli'] ?? 0, 0, ',', '.') }}</td>
                        <td class="fw-semibold text-primary">Rp {{ number_format($product['harga_jual'] ?? 0, 0, ',', '.') }}</td>
                        <td>
                            @if(($product['stok'] ?? 0) <= 10)
                                <span class="badge bg-danger">{{ $product['stok'] ?? 0 }}</span>
                            @else
                                <span class="badge bg-success">{{ $product['stok'] ?? 0 }}</span>
                            @endif
                        </td>
                        <td>{{ $product['satuan'] ?? '-' }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('gudang.produk.edit', $id) }}" class="btn btn-sm btn-outline-primary btn-icon" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <button class="btn btn-sm btn-outline-danger btn-icon" onclick="confirmDelete('delete-{{ $id }}', '{{ $product['nama'] ?? '' }}')" title="Hapus">
                                    <i class="bi bi-trash3"></i>
                                </button>
                                <form id="delete-{{ $id }}" action="{{ route('gudang.produk.destroy', $id) }}" method="POST" class="d-none">@csrf @method('DELETE')</form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9">
                            <div class="empty-state">
                                <div class="empty-state-icon"><i class="bi bi-box-seam"></i></div>
                                <div class="empty-state-title">Belum ada produk</div>
                                <div class="empty-state-text">Klik "Tambah Produk" untuk menambahkan produk baru.</div>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pagination --}}
@if($products['total_pages'] > 1)
    <nav class="mt-3 d-flex justify-content-between align-items-center">
        <div style="font-size:0.8rem; color: var(--gray-500);">
            Menampilkan {{ count($products['data']) }} dari {{ $products['total'] }} data
        </div>
        <ul class="pagination mb-0">
            @if($products['has_prev'])
                <li class="page-item"><a class="page-link" href="?page={{ $products['current_page'] - 1 }}&search={{ $search }}&kategori={{ $category }}">&laquo;</a></li>
            @endif
            @for($i = 1; $i <= $products['total_pages']; $i++)
                <li class="page-item {{ $i == $products['current_page'] ? 'active' : '' }}">
                    <a class="page-link" href="?page={{ $i }}&search={{ $search }}&kategori={{ $category }}">{{ $i }}</a>
                </li>
            @endfor
            @if($products['has_next'])
                <li class="page-item"><a class="page-link" href="?page={{ $products['current_page'] + 1 }}&search={{ $search }}&kategori={{ $category }}">&raquo;</a></li>
            @endif
        </ul>
    </nav>
@endif
@endsection

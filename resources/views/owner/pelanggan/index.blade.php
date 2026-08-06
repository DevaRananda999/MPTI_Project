@extends('layouts.app')
@section('title', 'Kelola Pelanggan')
@section('page-title', 'Kelola Pelanggan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <form action="{{ route('owner.pelanggan.index') }}" method="GET">
        <div class="search-box"><i class="bi bi-search"></i>
            <input type="text" name="search" class="form-control search-realtime" placeholder="Cari pelanggan..." value="{{ $search }}" style="width:250px;">
        </div>
    </form>
</div>
<div class="table-wrapper">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>No</th><th>Nama</th><th>Email</th><th>Telepon</th><th>Alamat</th><th>Aksi</th></tr></thead>
            <tbody>
                @php $no = ($customers['current_page'] - 1) * $customers['per_page'] + 1; @endphp
                @forelse($customers['data'] as $id => $c)
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td class="fw-semibold">{{ $c['nama'] ?? '-' }}</td>
                        <td>{{ $c['email'] ?? '-' }}</td>
                        <td>{{ $c['telepon'] ?? '-' }}</td>
                        <td style="max-width:200px;">{{ \Illuminate\Support\Str::limit($c['alamat'] ?? '-', 50) }}</td>
                        <td>
                            <button class="btn btn-sm btn-outline-danger btn-icon" onclick="confirmDelete('del-cust-{{ $id }}', '{{ $c['nama'] ?? '' }}')"><i class="bi bi-trash3"></i></button>
                            <form id="del-cust-{{ $id }}" action="{{ route('owner.pelanggan.destroy', $id) }}" method="POST" class="d-none">@csrf @method('DELETE')</form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="empty-state"><div class="empty-state-icon"><i class="bi bi-people"></i></div><div class="empty-state-title">Belum ada pelanggan</div></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

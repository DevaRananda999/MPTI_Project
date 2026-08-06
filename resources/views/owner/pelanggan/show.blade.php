@extends('layouts.app')
@section('title', 'Detail Pelanggan')
@section('page-title', 'Detail Pelanggan')
@section('content')
<div class="card"><div class="card-body">
    <table class="table table-borderless"><tbody>
        <tr><th class="text-muted" style="width:120px;">Nama</th><td class="fw-semibold">{{ $customer['nama'] ?? '-' }}</td></tr>
        <tr><th class="text-muted">Email</th><td>{{ $customer['email'] ?? '-' }}</td></tr>
        <tr><th class="text-muted">Telepon</th><td>{{ $customer['telepon'] ?? '-' }}</td></tr>
        <tr><th class="text-muted">Alamat</th><td>{{ $customer['alamat'] ?? '-' }}</td></tr>
    </tbody></table>
</div></div>
@endsection

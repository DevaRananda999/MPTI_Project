@extends('layouts.app')
@section('title', 'Activity Log')
@section('page-title', 'Activity Log')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h6 class="text-muted mb-0">Riwayat aktivitas pengguna sistem</h6>
    <form action="{{ route('owner.activity-log.clear') }}" method="POST" id="clear-log">@csrf @method('DELETE')
        <button type="button" class="btn btn-outline-danger btn-sm" onclick="confirmAction('clear-log','Hapus Semua Log?','Semua log aktivitas akan dihapus permanen.','Ya, Hapus Semua')"><i class="bi bi-trash3 me-1"></i>Hapus Semua</button>
    </form>
</div>
<div class="card"><div class="card-body p-0">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>User</th><th>Aksi</th><th>Detail</th><th>Waktu</th></tr></thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td class="fw-semibold">{{ $log['user_name'] ?? '-' }}</td>
                        <td><span class="badge bg-primary">{{ $log['action'] ?? '-' }}</span></td>
                        <td>{{ $log['detail'] ?? '-' }}</td>
                        <td class="text-muted" style="font-size:0.8rem;">{{ isset($log['timestamp']) ? \Carbon\Carbon::parse($log['timestamp'])->format('d M Y H:i') : '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada log aktivitas</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div></div>
@endsection

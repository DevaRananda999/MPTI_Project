<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #333; margin: 0; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 3px solid #4f46e5; padding-bottom: 15px; }
        .header h1 { font-size: 18px; margin: 0 0 4px 0; color: #4f46e5; }
        .header p { margin: 2px 0; color: #666; font-size: 10px; }
        .summary { display: flex; margin-bottom: 20px; }
        .summary-box { background: #f3f4f6; padding: 10px 15px; border-radius: 6px; margin-right: 10px; display: inline-block; }
        .summary-box .label { font-size: 9px; color: #666; text-transform: uppercase; }
        .summary-box .value { font-size: 14px; font-weight: bold; color: #4f46e5; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background: #4f46e5; color: #fff; padding: 8px 10px; text-align: left; font-size: 10px; text-transform: uppercase; }
        td { padding: 7px 10px; border-bottom: 1px solid #e5e7eb; font-size: 10px; }
        tr:nth-child(even) td { background: #f9fafb; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        .footer { text-align: center; margin-top: 30px; padding-top: 15px; border-top: 1px solid #e5e7eb; font-size: 9px; color: #999; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 9px; font-weight: bold; }
        .badge-completed { background: #d1fae5; color: #065f46; }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-cancelled { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $settings['nama_toko'] ?? 'Toko Sembako Nurbaya' }}</h1>
        <p>{{ $settings['alamat'] ?? '' }}</p>
        <p>{{ $settings['telepon'] ?? '' }}</p>
        <p style="margin-top: 8px; font-size: 12px; font-weight: bold;">LAPORAN PENJUALAN</p>
        <p>Periode: {{ $report['start_date'] ?? '' }} s/d {{ $report['end_date'] ?? '' }}</p>
    </div>

    <div style="margin-bottom: 20px;">
        <table style="width: auto; margin: 0;">
            <tr>
                <td style="border: none; padding: 4px 20px 4px 0;"><strong>Total Pesanan:</strong></td>
                <td style="border: none; padding: 4px 0;">{{ $report['total_pesanan'] ?? 0 }}</td>
            </tr>
            <tr>
                <td style="border: none; padding: 4px 20px 4px 0;"><strong>Total Penjualan:</strong></td>
                <td style="border: none; padding: 4px 0; font-weight: bold; color: #4f46e5;">Rp {{ number_format($report['total_penjualan'] ?? 0, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Order ID</th>
                <th>Pelanggan</th>
                <th>Tanggal</th>
                <th class="text-right">Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @forelse($report['orders'] as $order)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $order['order_id'] ?? '' }}</td>
                    <td>{{ $order['customer_nama'] ?? '-' }}</td>
                    <td>{{ $order['tanggal'] ?? '-' }}</td>
                    <td class="text-right fw-bold">Rp {{ number_format($order['total'] ?? 0, 0, ',', '.') }}</td>
                    <td>
                        @php $status = $order['status'] ?? 'pending'; @endphp
                        <span class="badge badge-{{ $status }}">{{ ucfirst($status) }}</span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align: center; color: #999;">Tidak ada data</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="text-right fw-bold" style="border-top: 2px solid #4f46e5;">TOTAL</td>
                <td class="text-right fw-bold" style="border-top: 2px solid #4f46e5; font-size: 12px; color: #4f46e5;">Rp {{ number_format($report['total_penjualan'] ?? 0, 0, ',', '.') }}</td>
                <td style="border-top: 2px solid #4f46e5;"></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ now()->format('d M Y H:i:s') }}</p>
        <p>{{ $settings['footer'] ?? 'Toko Sembako Nurbaya - Sistem Informasi Penjualan' }}</p>
    </div>
</body>
</html>

<?php

declare(strict_types=1);

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use App\Services\SettingService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    protected ReportService $reportService;
    protected SettingService $settingService;

    public function __construct(ReportService $reportService, SettingService $settingService)
    {
        $this->reportService = $reportService;
        $this->settingService = $settingService;
    }

    public function index(Request $request)
    {
        $startDate = $request->get('start_date', date('Y-m-01'));
        $endDate = $request->get('end_date', date('Y-m-d'));
        $report = $this->reportService->getSalesReport($startDate, $endDate);
        $dailyChart = $this->reportService->getDailyChart(7);
        $monthlyChart = $this->reportService->getMonthlyChart(6);
        $yearlyChart = $this->reportService->getYearlyChart(3);

        return view('owner.laporan.index', compact('report', 'dailyChart', 'monthlyChart', 'yearlyChart', 'startDate', 'endDate'));
    }

    public function exportPdf(Request $request)
    {
        $startDate = $request->get('start_date', date('Y-m-01'));
        $endDate = $request->get('end_date', date('Y-m-d'));
        $report = $this->reportService->getSalesReport($startDate, $endDate);
        $settings = $this->settingService->getSettings();

        $pdf = Pdf::loadView('exports.laporan-pdf', compact('report', 'settings'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download("laporan-penjualan-{$startDate}-{$endDate}.pdf");
    }

    public function exportExcel(Request $request)
    {
        $startDate = $request->get('start_date', date('Y-m-01'));
        $endDate = $request->get('end_date', date('Y-m-d'));
        $report = $this->reportService->getSalesReport($startDate, $endDate);

        // Generate CSV as Excel alternative
        $filename = "laporan-penjualan-{$startDate}-{$endDate}.csv";
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($report) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No', 'Order ID', 'Pelanggan', 'Tanggal', 'Total', 'Status']);

            $no = 1;
            foreach ($report['orders'] as $order) {
                fputcsv($file, [
                    $no++,
                    $order['order_id'] ?? '',
                    $order['customer_nama'] ?? '',
                    $order['tanggal'] ?? '',
                    $order['total'] ?? 0,
                    $order['status'] ?? '',
                ]);
            }

            fputcsv($file, []);
            fputcsv($file, ['', '', '', 'TOTAL', $report['total_penjualan']]);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

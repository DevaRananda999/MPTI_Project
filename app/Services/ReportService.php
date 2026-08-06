<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\OrderRepository;
use App\Repositories\ProductRepository;

class ReportService
{
    protected OrderRepository $orderRepo;
    protected ProductRepository $productRepo;

    public function __construct(OrderRepository $orderRepo, ProductRepository $productRepo)
    {
        $this->orderRepo = $orderRepo;
        $this->productRepo = $productRepo;
    }

    /**
     * Get sales report for a date range.
     */
    public function getSalesReport(string $startDate, string $endDate): array
    {
        $orders = $this->orderRepo->getByDateRange($startDate, $endDate);
        $completedOrders = array_filter($orders, fn($o) => in_array($o['status'] ?? '', ['completed', 'confirmed', 'processing', 'shipped']));

        $totalPenjualan = 0;
        $totalPesanan = count($completedOrders);

        foreach ($completedOrders as $order) {
            $totalPenjualan += (int)($order['total'] ?? 0);
        }

        return [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'total_pesanan' => $totalPesanan,
            'total_penjualan' => $totalPenjualan,
            'orders' => $completedOrders,
        ];
    }

    /**
     * Get daily sales data for charts.
     */
    public function getDailyChart(int $days = 7): array
    {
        $labels = [];
        $data = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-{$i} days"));
            $labels[] = date('d M', strtotime($date));

            $orders = $this->orderRepo->getByDateRange($date, $date);
            $total = 0;
            foreach ($orders as $o) {
                if (in_array($o['status'] ?? '', ['completed', 'confirmed', 'processing', 'shipped'])) {
                    $total += (int)($o['total'] ?? 0);
                }
            }
            $data[] = $total;
        }

        return ['labels' => $labels, 'data' => $data];
    }

    /**
     * Get monthly sales data for charts.
     */
    public function getMonthlyChart(int $months = 12): array
    {
        $labels = [];
        $data = [];
        $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        for ($i = $months - 1; $i >= 0; $i--) {
            $startDate = date('Y-m-01', strtotime("-{$i} months"));
            $endDate = date('Y-m-t', strtotime("-{$i} months"));
            $month = (int)date('n', strtotime($startDate));
            $year = date('Y', strtotime($startDate));

            $labels[] = $monthNames[$month - 1] . ' ' . $year;

            $orders = $this->orderRepo->getByDateRange($startDate, $endDate);
            $total = 0;
            foreach ($orders as $o) {
                if (in_array($o['status'] ?? '', ['completed', 'confirmed', 'processing', 'shipped'])) {
                    $total += (int)($o['total'] ?? 0);
                }
            }
            $data[] = $total;
        }

        return ['labels' => $labels, 'data' => $data];
    }

    /**
     * Get yearly sales data.
     */
    public function getYearlyChart(int $years = 3): array
    {
        $labels = [];
        $data = [];

        for ($i = $years - 1; $i >= 0; $i--) {
            $year = (int)date('Y') - $i;
            $labels[] = (string)$year;

            $startDate = "{$year}-01-01";
            $endDate = "{$year}-12-31";
            $orders = $this->orderRepo->getByDateRange($startDate, $endDate);
            $total = 0;
            foreach ($orders as $o) {
                if (in_array($o['status'] ?? '', ['completed', 'confirmed', 'processing', 'shipped'])) {
                    $total += (int)($o['total'] ?? 0);
                }
            }
            $data[] = $total;
        }

        return ['labels' => $labels, 'data' => $data];
    }

    /**
     * Get today's total sales.
     */
    public function getTodaySales(): int
    {
        $today = date('Y-m-d');
        $orders = $this->orderRepo->getByDateRange($today, $today);
        $total = 0;
        foreach ($orders as $o) {
            if (in_array($o['status'] ?? '', ['completed', 'confirmed', 'processing', 'shipped'])) {
                $total += (int)($o['total'] ?? 0);
            }
        }
        return $total;
    }

    /**
     * Get this month's total sales.
     */
    public function getMonthSales(): int
    {
        $startDate = date('Y-m-01');
        $endDate = date('Y-m-t');
        $orders = $this->orderRepo->getByDateRange($startDate, $endDate);
        $total = 0;
        foreach ($orders as $o) {
            if (in_array($o['status'] ?? '', ['completed', 'confirmed', 'processing', 'shipped'])) {
                $total += (int)($o['total'] ?? 0);
            }
        }
        return $total;
    }

    /**
     * Get total revenue (all time).
     */
    public function getTotalRevenue(): int
    {
        $orders = $this->orderRepo->getAll();
        $total = 0;
        foreach ($orders as $o) {
            if (in_array($o['status'] ?? '', ['completed', 'confirmed', 'processing', 'shipped'])) {
                $total += (int)($o['total'] ?? 0);
            }
        }
        return $total;
    }
}

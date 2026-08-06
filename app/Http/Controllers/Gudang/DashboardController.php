<?php

declare(strict_types=1);

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;

class DashboardController extends Controller
{
    protected DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function index()
    {
        $data = $this->dashboardService->getGudangDashboard();
        return view('gudang.dashboard', $data);
    }
}

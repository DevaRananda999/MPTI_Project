<?php

declare(strict_types=1);

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Repositories\ActivityLogRepository;

class ActivityLogController extends Controller
{
    protected ActivityLogRepository $logRepo;

    public function __construct(ActivityLogRepository $logRepo)
    {
        $this->logRepo = $logRepo;
    }

    public function index()
    {
        $logs = $this->logRepo->getRecent(100);
        return view('owner.activity-log.index', compact('logs'));
    }

    public function clear()
    {
        $this->logRepo->clearAll();
        return back()->with('success', 'Log aktivitas berhasil dihapus!');
    }
}

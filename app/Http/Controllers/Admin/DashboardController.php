<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\FinanceService;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected $financeService;

    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
    }

    public function index()
    {
        $metrics = $this->financeService->getDashboardMetrics();
        $financeStats = $this->financeService->getStats();
        
        $aboutToExpireMembers = Member::where('status', 'active')
            ->whereBetween('expiry_date', [Carbon::today(), Carbon::today()->addDays(2)])
            ->orderBy('expiry_date')
            ->get();

        $expiredMembers = Member::where('expiry_date', '<', Carbon::today())
            ->orderBy('expiry_date', 'desc')
            ->get();
        
        return view('admin.dashboard', compact('metrics', 'financeStats', 'aboutToExpireMembers', 'expiredMembers'));
    }

    public function revenue()
    {
        $financeStats = $this->financeService->getStats();
        $metrics = $this->financeService->getDashboardMetrics();
        
        return view('admin.revenue', compact('financeStats', 'metrics'));
    }
}

<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Expense;
use App\Models\Member;
use Carbon\Carbon;

class FinanceService
{
    /**
     * Get revenue statistics for a given period.
     */
    public function getStats($startDate = null, $endDate = null)
    {
        $startDate = $startDate ?? Carbon::now()->startOfMonth();
        $endDate = $endDate ?? Carbon::now()->endOfMonth();

        $totalFees = Payment::whereBetween('payment_date', [$startDate, $endDate])->sum('amount');
        $totalExpenses = Expense::whereBetween('expense_date', [$startDate, $endDate])->sum('amount');

        return [
            'total_fees' => $totalFees,
            'total_expenses' => $totalExpenses,
            'revenue' => $totalFees - $totalExpenses,
            'period' => $startDate->format('M Y'),
        ];
    }

    /**
     * Get overall metrics for the dashboard.
     */
    public function getDashboardMetrics()
    {
        return [
            'active_members' => Member::where('status', 'active')->count(),
            'expired_members' => Member::where('status', 'expired')->count(),
            'fees_due' => Member::where('balance', '<', 0)->sum('balance'),
            'monthly_revenue' => $this->getStats()['revenue'],
        ];
    }
}

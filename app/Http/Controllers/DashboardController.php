<?php

namespace App\Http\Controllers;

use App\Models\AssistantSettlement;
use App\Models\DailyAcReport;
use App\Models\DailyExpense;
use App\Models\DailyStock;
use App\Models\SalesAssistant;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $todayStockValue = DailyStock::where('stock_date', $today)->sum('total_value');
        $todayExpenses = DailyExpense::where('expense_date', $today)->sum('amount');
        $activeAssistants = SalesAssistant::where('is_active', true)->count();

        $todaySettlements = AssistantSettlement::with('salesAssistant')
            ->where('settlement_date', $today)
            ->get();

        $shortages = $todaySettlements->where('status', 'shortage');

        $todayReport = DailyAcReport::where('report_date', $today)->first();

        $recentReports = DailyAcReport::orderBy('report_date', 'desc')
            ->limit(7)
            ->get();

        return view('dashboard.index', compact(
            'todayStockValue',
            'todayExpenses',
            'activeAssistants',
            'todaySettlements',
            'shortages',
            'todayReport',
            'recentReports'
        ));
    }
}

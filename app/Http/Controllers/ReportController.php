<?php

namespace App\Http\Controllers;

use App\Models\AssistantSettlement;
use App\Models\DailyAcReport;
use App\Models\DailyExpense;
use App\Models\DailyStock;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function daily(Request $request)
    {
        $date = $request->input('date', Carbon::today()->toDateString());

        $report = DailyAcReport::where('report_date', $date)->first();
        $stocks = DailyStock::with('lotteryType')->where('stock_date', $date)->get();
        $settlements = AssistantSettlement::with('salesAssistant')
            ->where('settlement_date', $date)->get();
        $expenses = DailyExpense::with('category')
            ->where('expense_date', $date)->get();

        return view('reports.daily', compact('date', 'report', 'stocks', 'settlements', 'expenses'));
    }

    public function monthly(Request $request)
    {
        $month = $request->input('month', Carbon::now()->format('Y-m'));
        $startDate = Carbon::parse($month)->startOfMonth();
        $endDate = Carbon::parse($month)->endOfMonth();

        $reports = DailyAcReport::whereBetween('report_date', [$startDate, $endDate])
            ->orderBy('report_date')
            ->get();

        $totalCash = $reports->sum('cash_total');
        $totalWinnings = $reports->sum('total_winnings');
        $totalBankDeposits = $reports->sum('bank_deposits');
        $totalExpenses = $reports->sum('total_expenses');
        $totalTicketsSold = $reports->sum('total_tickets_sold_value');
        $totalGrand = $reports->sum('grand_total');

        return view('reports.monthly', compact(
            'month',
            'reports',
            'totalCash',
            'totalWinnings',
            'totalBankDeposits',
            'totalExpenses',
            'totalTicketsSold',
            'totalGrand'
        ));
    }

    public function assistantPerformance(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::today()->toDateString());

        $settlements = AssistantSettlement::with('salesAssistant')
            ->whereBetween('settlement_date', [$startDate, $endDate])
            ->get()
            ->groupBy('sales_assistant_id');

        $performance = $settlements->map(function ($group) {
            return [
                'assistant' => $group->first()->salesAssistant,
                'total_issued' => $group->sum('total_issued_value'),
                'total_returned' => $group->sum('total_returned'),
                'total_cash' => $group->sum('cash_returned'),
                'total_winnings' => $group->sum('winnings_returned'),
                'total_balance' => $group->sum('balance'),
                'shortage_count' => $group->where('status', 'shortage')->count(),
                'days_worked' => $group->count(),
            ];
        });

        return view('reports.assistant_performance', compact('performance', 'startDate', 'endDate'));
    }
}

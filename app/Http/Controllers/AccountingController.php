<?php

namespace App\Http\Controllers;

use App\Models\AssistantSettlement;
use App\Models\DailyAcReport;
use App\Models\DailyExpense;
use App\Models\TicketDistribution;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountingController extends Controller
{
    public function index(Request $request)
    {
        $reports = DailyAcReport::orderBy('report_date', 'desc')->paginate(20);
        return view('accounting.index', compact('reports'));
    }

    public function create(Request $request)
    {
        $date = $request->input('date', Carbon::today()->toDateString());

        // Auto-populate values from existing data for the date
        $totalTicketsSoldValue = TicketDistribution::where('distribution_date', $date)
            ->sum('total_value');

        $totalWinnings = AssistantSettlement::where('settlement_date', $date)
            ->sum('winnings_returned');

        $totalExpenses = DailyExpense::where('expense_date', $date)
            ->sum('amount');

        $existingReport = DailyAcReport::where('report_date', $date)->first();

        return view('accounting.create', compact(
            'date',
            'totalTicketsSoldValue',
            'totalWinnings',
            'totalExpenses',
            'existingReport'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'report_date' => ['required', 'date', 'unique:daily_ac_reports,report_date'],
            'cash_5000_count' => ['required', 'integer', 'min:0'],
            'cash_2000_count' => ['required', 'integer', 'min:0'],
            'cash_1000_count' => ['required', 'integer', 'min:0'],
            'cash_500_count' => ['required', 'integer', 'min:0'],
            'cash_100_count' => ['required', 'integer', 'min:0'],
            'cash_50_count' => ['required', 'integer', 'min:0'],
            'cash_20_count' => ['required', 'integer', 'min:0'],
            'cash_10_count' => ['required', 'integer', 'min:0'],
            'coins_total' => ['required', 'numeric', 'min:0'],
            'total_winnings' => ['required', 'numeric', 'min:0'],
            'bank_deposits' => ['required', 'numeric', 'min:0'],
            'total_expenses' => ['required', 'numeric', 'min:0'],
            'total_tickets_sold_value' => ['required', 'numeric', 'min:0'],
        ]);

        $report = new DailyAcReport($validated);
        $report->created_by = Auth::id();
        $report->notes = $request->input('notes');
        $report->calculateTotals();
        $report->save();

        return redirect()->route('accounting.show', $report)
            ->with('success', 'Daily AC Report created successfully.');
    }

    public function show(DailyAcReport $report)
    {
        $report->load(['createdBy', 'updatedBy']);

        // Get settlements for this date
        $settlements = AssistantSettlement::with('salesAssistant')
            ->where('settlement_date', $report->report_date)
            ->get();

        // Get expenses for this date
        $expenses = DailyExpense::with('category')
            ->where('expense_date', $report->report_date)
            ->get();

        return view('accounting.show', compact('report', 'settlements', 'expenses'));
    }

    public function edit(DailyAcReport $report)
    {
        if ($report->is_finalized) {
            return redirect()->route('accounting.show', $report)
                ->with('error', 'This report has been finalized and cannot be edited.');
        }

        return view('accounting.edit', compact('report'));
    }

    public function update(Request $request, DailyAcReport $report)
    {
        if ($report->is_finalized) {
            return redirect()->route('accounting.show', $report)
                ->with('error', 'This report has been finalized and cannot be edited.');
        }

        $validated = $request->validate([
            'cash_5000_count' => ['required', 'integer', 'min:0'],
            'cash_2000_count' => ['required', 'integer', 'min:0'],
            'cash_1000_count' => ['required', 'integer', 'min:0'],
            'cash_500_count' => ['required', 'integer', 'min:0'],
            'cash_100_count' => ['required', 'integer', 'min:0'],
            'cash_50_count' => ['required', 'integer', 'min:0'],
            'cash_20_count' => ['required', 'integer', 'min:0'],
            'cash_10_count' => ['required', 'integer', 'min:0'],
            'coins_total' => ['required', 'numeric', 'min:0'],
            'total_winnings' => ['required', 'numeric', 'min:0'],
            'bank_deposits' => ['required', 'numeric', 'min:0'],
            'total_expenses' => ['required', 'numeric', 'min:0'],
            'total_tickets_sold_value' => ['required', 'numeric', 'min:0'],
        ]);

        $report->fill($validated);
        $report->updated_by = Auth::id();
        $report->notes = $request->input('notes');
        $report->calculateTotals();
        $report->save();

        return redirect()->route('accounting.show', $report)
            ->with('success', 'Daily AC Report updated successfully.');
    }

    public function finalize(DailyAcReport $report)
    {
        $report->update([
            'is_finalized' => true,
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('accounting.show', $report)
            ->with('success', 'Report finalized successfully.');
    }
}

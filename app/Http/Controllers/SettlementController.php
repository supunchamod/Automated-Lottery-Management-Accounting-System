<?php

namespace App\Http\Controllers;

use App\Models\AssistantSettlement;
use App\Models\SalesAssistant;
use App\Models\TicketDistribution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettlementController extends Controller
{
    public function index(Request $request)
    {
        $query = AssistantSettlement::with('salesAssistant');

        if ($request->filled('date')) {
            $query->where('settlement_date', $request->date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $settlements = $query->orderBy('settlement_date', 'desc')->paginate(20);
        return view('assistants.settlements', compact('settlements'));
    }

    public function create(Request $request)
    {
        $assistants = SalesAssistant::where('is_active', true)->get();
        $selectedAssistant = null;
        $totalIssuedValue = 0;

        if ($request->filled('assistant_id') && $request->filled('date')) {
            $selectedAssistant = SalesAssistant::find($request->assistant_id);
            $totalIssuedValue = TicketDistribution::where('sales_assistant_id', $request->assistant_id)
                ->where('distribution_date', $request->date)
                ->sum('total_value');
        }

        return view('assistants.settlement_create', compact(
            'assistants',
            'selectedAssistant',
            'totalIssuedValue'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'settlement_date' => ['required', 'date'],
            'sales_assistant_id' => ['required', 'exists:sales_assistants,id'],
            'total_issued_value' => ['required', 'numeric', 'min:0'],
            'cash_returned' => ['required', 'numeric', 'min:0'],
            'winnings_returned' => ['required', 'numeric', 'min:0'],
        ]);

        AssistantSettlement::create([
            ...$validated,
            'notes' => $request->input('notes'),
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('settlements.index')
            ->with('success', 'Settlement recorded successfully.');
    }

    public function edit(AssistantSettlement $settlement)
    {
        $assistants = SalesAssistant::where('is_active', true)->get();
        return view('assistants.settlement_edit', compact('settlement', 'assistants'));
    }

    public function update(Request $request, AssistantSettlement $settlement)
    {
        $validated = $request->validate([
            'cash_returned' => ['required', 'numeric', 'min:0'],
            'winnings_returned' => ['required', 'numeric', 'min:0'],
        ]);

        $settlement->update([
            ...$validated,
            'notes' => $request->input('notes'),
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('settlements.index')
            ->with('success', 'Settlement updated successfully.');
    }

    /**
     * Get total issued value for an assistant on a given date (AJAX).
     */
    public function getIssuedValue(Request $request)
    {
        $totalIssuedValue = TicketDistribution::where('sales_assistant_id', $request->assistant_id)
            ->where('distribution_date', $request->date)
            ->sum('total_value');

        return response()->json(['total_issued_value' => $totalIssuedValue]);
    }
}

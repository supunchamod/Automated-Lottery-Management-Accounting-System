<?php

namespace App\Http\Controllers;

use App\Models\LotteryType;
use App\Models\SalesAssistant;
use App\Models\TicketDistribution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DistributionController extends Controller
{
    public function index(Request $request)
    {
        $query = TicketDistribution::with(['salesAssistant', 'lotteryType']);

        if ($request->filled('date')) {
            $query->where('distribution_date', $request->date);
        }

        if ($request->filled('assistant_id')) {
            $query->where('sales_assistant_id', $request->assistant_id);
        }

        $distributions = $query->orderBy('distribution_date', 'desc')->paginate(20);
        $assistants = SalesAssistant::where('is_active', true)->get();
        $lotteryTypes = LotteryType::where('is_active', true)->get();

        return view('inventory.distributions', compact('distributions', 'assistants', 'lotteryTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'distribution_date' => ['required', 'date'],
            'sales_assistant_id' => ['required', 'exists:sales_assistants,id'],
            'lottery_type_id' => ['required', 'exists:lottery_types,id'],
            'quantity_issued' => ['required', 'integer', 'min:1'],
        ]);

        $lotteryType = LotteryType::findOrFail($validated['lottery_type_id']);

        TicketDistribution::create([
            ...$validated,
            'face_value' => $lotteryType->face_value,
            'total_value' => $validated['quantity_issued'] * $lotteryType->face_value,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('distributions.index')
            ->with('success', 'Tickets distributed successfully.');
    }

    public function destroy(TicketDistribution $distribution)
    {
        $distribution->delete();

        return redirect()->route('distributions.index')
            ->with('success', 'Distribution record deleted.');
    }
}

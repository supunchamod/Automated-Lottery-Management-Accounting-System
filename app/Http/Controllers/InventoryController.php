<?php

namespace App\Http\Controllers;

use App\Models\DailyStock;
use App\Models\LotteryType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = DailyStock::with('lotteryType');

        if ($request->filled('date')) {
            $query->where('stock_date', $request->date);
        }

        if ($request->filled('lottery_type_id')) {
            $query->where('lottery_type_id', $request->lottery_type_id);
        }

        $stocks = $query->orderBy('stock_date', 'desc')->paginate(20);
        $lotteryTypes = LotteryType::where('is_active', true)->get();

        return view('inventory.index', compact('stocks', 'lotteryTypes'));
    }

    public function create()
    {
        $lotteryTypes = LotteryType::where('is_active', true)->get();
        return view('inventory.create', compact('lotteryTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'stock_date' => ['required', 'date'],
            'lottery_type_id' => ['required', 'exists:lottery_types,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $lotteryType = LotteryType::findOrFail($validated['lottery_type_id']);

        DailyStock::create([
            'stock_date' => $validated['stock_date'],
            'lottery_type_id' => $validated['lottery_type_id'],
            'quantity' => $validated['quantity'],
            'face_value' => $lotteryType->face_value,
            'total_value' => $validated['quantity'] * $lotteryType->face_value,
            'notes' => $request->input('notes'),
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('inventory.index')
            ->with('success', 'Stock entry added successfully.');
    }

    public function edit(DailyStock $stock)
    {
        $lotteryTypes = LotteryType::where('is_active', true)->get();
        return view('inventory.edit', compact('stock', 'lotteryTypes'));
    }

    public function update(Request $request, DailyStock $stock)
    {
        $validated = $request->validate([
            'stock_date' => ['required', 'date'],
            'lottery_type_id' => ['required', 'exists:lottery_types,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $lotteryType = LotteryType::findOrFail($validated['lottery_type_id']);

        $stock->update([
            'stock_date' => $validated['stock_date'],
            'lottery_type_id' => $validated['lottery_type_id'],
            'quantity' => $validated['quantity'],
            'face_value' => $lotteryType->face_value,
            'total_value' => $validated['quantity'] * $lotteryType->face_value,
            'notes' => $request->input('notes'),
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('inventory.index')
            ->with('success', 'Stock entry updated successfully.');
    }

    public function destroy(DailyStock $stock)
    {
        $stock->delete();

        return redirect()->route('inventory.index')
            ->with('success', 'Stock entry deleted successfully.');
    }

    // Lottery Types Management
    public function lotteryTypes()
    {
        $lotteryTypes = LotteryType::orderBy('category')->orderBy('name')->paginate(20);
        return view('inventory.lottery_types', compact('lotteryTypes'));
    }

    public function storeLotteryType(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:NLB,DLB'],
            'face_value' => ['required', 'numeric', 'min:0.01'],
            'description' => ['nullable', 'string'],
        ]);

        LotteryType::create([
            ...$validated,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('inventory.lottery-types')
            ->with('success', 'Lottery type added successfully.');
    }

    public function updateLotteryType(Request $request, LotteryType $lotteryType)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:NLB,DLB'],
            'face_value' => ['required', 'numeric', 'min:0.01'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        $lotteryType->update([
            ...$validated,
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('inventory.lottery-types')
            ->with('success', 'Lottery type updated successfully.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\SalesAssistant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssistantController extends Controller
{
    public function index()
    {
        $assistants = SalesAssistant::orderBy('name')->paginate(20);
        return view('assistants.index', compact('assistants'));
    }

    public function create()
    {
        return view('assistants.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'nic' => ['nullable', 'string', 'max:20', 'unique:sales_assistants,nic'],
            'address' => ['nullable', 'string'],
        ]);

        SalesAssistant::create([
            ...$validated,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('assistants.index')
            ->with('success', 'Sales assistant added successfully.');
    }

    public function edit(SalesAssistant $assistant)
    {
        return view('assistants.edit', compact('assistant'));
    }

    public function update(Request $request, SalesAssistant $assistant)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'nic' => ['nullable', 'string', 'max:20', 'unique:sales_assistants,nic,' . $assistant->id],
            'address' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        $assistant->update([
            ...$validated,
            'is_active' => $request->boolean('is_active', true),
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('assistants.index')
            ->with('success', 'Sales assistant updated successfully.');
    }

    public function destroy(SalesAssistant $assistant)
    {
        $assistant->update(['is_active' => false, 'updated_by' => Auth::id()]);

        return redirect()->route('assistants.index')
            ->with('success', 'Sales assistant deactivated.');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lead;
use Illuminate\Support\Facades\Auth;

class LeadController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $leads = $user->role === 'admin'
            ? Lead::all()
            : Lead::where('assigned_to', $user->id)->get();
//die("111");
        return view('leads.index', compact('leads'));
    }

    public function create()
    {
        return view('leads.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required']);

        Lead::create([
            'name' => $request->name,
            'amount' => $request->amount,
            'phone' => $request->phone,
            'serviceType' => $request->serviceType,
            'assigned_to' => Auth::id(),
        ]);

        return redirect()->route('leads.index')->with('success', 'Lead added successfully.');
    }

    public function edit(Lead $lead)
    {
        if (Auth::user()->role === 'staff' && $lead->assigned_to !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        return view('leads.edit', compact('lead'));
    }

    public function update(Request $request, Lead $lead)
    {
        if (Auth::user()->role === 'staff' && $lead->assigned_to !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $lead->update($request->all());

        return redirect()->route('leads.index')->with('success', 'Lead updated successfully.');
    }

    public function destroy(Lead $lead)
    {
        if (Auth::user()->role !== 'admin') abort(403, 'Unauthorized');

        $lead->delete();
        return redirect()->route('leads.index')->with('success', 'Lead deleted successfully.');
    }
}

<?php

namespace App\Http\Controllers;
use App\Models\Invoice;
use App\Models\Lead;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('lead')->get();
        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        $leads = Lead::where('assigned_to', Auth::id())->get();
        return view('invoices.create', compact('leads'));
    }
public function store(Request $request)
    {
        $request->validate([
            'lead_id' => 'required|exists:leads,id',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date|after_or_equal:today',
        ]);

        $invoice = Invoice::create([
            'lead_id' => $request->lead_id,
            'amount' => $request->amount,
            'paid_amount' => 0,
            'balance' => $request->amount,
            'due_date' => $request->due_date,
            'status' => 'pending',
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('invoices.index')->with('success', 'Invoice generated successfully.');
    }
}

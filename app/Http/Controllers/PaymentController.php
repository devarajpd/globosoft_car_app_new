<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Invoice;

class PaymentController extends Controller
{
    public function create($invoice_id)
    {
        $invoice = Invoice::findOrFail($invoice_id);
        return view('payments.create', compact('invoice'));
    }

    public function store(Request $request, $invoice_id)
    {
        $invoice = Invoice::findOrFail($invoice_id);

        $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_mode' => 'required|in:Cash,Bank Transfer,UPI',
        ]);

        Payment::create([
            'invoice_id' => $invoice->id,
            'amount' => $request->amount,
            'payment_mode' => $request->payment_mode,
            'payment_date' => now(),
        ]);

        $invoice->updatePaymentStatus();

        return redirect()->route('invoices.index')->with('success', 'Payment recorded successfully.');
    }

    public function show($invoice_id)
    {
        $invoice = Invoice::with('payments')->findOrFail($invoice_id);
        return view('payments.show', compact('invoice'));
    }
}
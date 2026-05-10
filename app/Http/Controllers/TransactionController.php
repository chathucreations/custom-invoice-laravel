<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function store(Request $request, Invoice $invoice)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01|max:' . ($invoice->total - $invoice->paid_amount),
            'payment_date' => 'required|date',
            'payment_method' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $transaction = Transaction::create([
            'invoice_id' => $invoice->id,
            'amount' => $request->amount,
            'payment_date' => $request->payment_date,
            'payment_method' => $request->payment_method,
            'notes' => $request->notes,
        ]);

        $invoice->paid_amount += $request->amount;
        $invoice->updateStatus();

        return redirect()->route('invoices.show', $invoice)->with('success', 'Payment recorded successfully.');
    }

    public function update(Request $request, Invoice $invoice, Transaction $transaction)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $oldAmount = $transaction->amount;
        $transaction->update([
            'amount' => $request->amount,
            'payment_date' => $request->payment_date,
            'payment_method' => $request->payment_method,
            'notes' => $request->notes,
        ]);

        $invoice->paid_amount = $invoice->paid_amount - $oldAmount + $request->amount;
        $invoice->updateStatus();

        return redirect()->route('invoices.show', $invoice)->with('success', 'Payment updated successfully.');
    }

    public function destroy(Invoice $invoice, Transaction $transaction)
    {
        $invoice->paid_amount -= $transaction->amount;
        if ($invoice->paid_amount < 0) {
            $invoice->paid_amount = 0;
        }
        $invoice->updateStatus();

        $transaction->delete();

        return redirect()->route('invoices.show', $invoice)->with('success', 'Payment deleted successfully.');
    }
}

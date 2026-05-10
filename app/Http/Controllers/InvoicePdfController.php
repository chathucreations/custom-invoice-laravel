<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\CompanySetting;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoicePdfController extends Controller
{
    public function download(Invoice $invoice)
    {
        $invoice->load('customer', 'items', 'transactions');
        $company = CompanySetting::first();

        $pdf = Pdf::loadView('invoices.pdf', compact('invoice', 'company'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('invoice-' . $invoice->invoice_number . '.pdf');
    }

    public function preview(Invoice $invoice)
    {
        $invoice->load('customer', 'items', 'transactions');
        $company = CompanySetting::first();

        $pdf = Pdf::loadView('invoices.pdf', compact('invoice', 'company'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream('invoice-' . $invoice->invoice_number . '.pdf');
    }
}

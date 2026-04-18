<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Client;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('client')->latest()->get();
        $clients = Client::all();
        return view('billing.index', compact('invoices', 'clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date|after:today',
        ]);

        $invoiceNumber = 'INV-' . strtoupper(uniqid());

        Invoice::create([
            'client_id' => $request->client_id,
            'invoice_number' => $invoiceNumber,
            'amount' => $request->amount,
            'due_date' => $request->due_date,
            'status' => 'unpaid'
        ]);

        return redirect()->route('billing.index')->with('success', 'Invoice generated: ' . $invoiceNumber);
    }

    public function update(Request $request, Invoice $billing)
    {
        $request->validate([
            'status' => 'required|in:unpaid,paid,pending,cancelled'
        ]);

        $billing->update(['status' => $request->status]);

        return redirect()->route('billing.index')->with('success', 'Invoice status updated.');
    }

    public function download(Invoice $invoice)
    {
        $invoice->load('client');
        $pdf = Pdf::loadView('billing.pdf', compact('invoice'));
        return $pdf->download($invoice->invoice_number . '.pdf');
    }

    public function destroy(Invoice $billing)
    {
        $billing->delete();
        return redirect()->route('billing.index')->with('success', 'Invoice deleted.');
    }
}

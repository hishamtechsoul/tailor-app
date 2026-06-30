<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the invoices.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $query = Invoice::with(['order.customer', 'order.rackLocation']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('order.customer', function ($custQ) use ($search) {
                    $custQ->where('name', 'like', '%' . $search . '%')
                        ->orWhere('phone', 'like', '%' . $search . '%');
                })->orWhereHas('order', function ($orderQ) use ($search) {
                    $orderQ->where('order_number', 'like', '%' . $search . '%');
                });
            });
        }

        $invoices = $query->latest()->paginate(10);

        return view('invoices.index', compact('invoices', 'search'));
    }

    /**
     * Display the specified invoice details.
     */
    public function show(Invoice $invoice)
    {
        $invoice->load(['order.customer', 'order.rackLocation', 'order.tailor', 'order.service']);
        return view('invoices.show', compact('invoice'));
    }

    /**
     * Download or stream the invoice PDF.
     */
    public function downloadPdf(Request $request, Invoice $invoice)
    {
        // Require valid signature for guest/public access
        if (!$request->user() && !$request->hasValidSignature()) {
            abort(403, 'Invalid or expired invoice link.');
        }

        $invoice->load(['order.customer', 'order.rackLocation', 'order.tailor', 'order.service']);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('invoices.pdf', compact('invoice'));
        return $pdf->stream('invoice-' . $invoice->order->order_number . '.pdf');
    }

    /**
     * Remove the specified invoice from storage.
     */
    public function destroy(Invoice $invoice)
    {
        $invoice->delete();

        return redirect()
            ->route('invoices.index')
            ->with('success', 'Invoice deleted successfully.');
    }
}

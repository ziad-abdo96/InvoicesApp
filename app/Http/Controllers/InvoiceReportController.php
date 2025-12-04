<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function search(Request $request)
    {
        // Validate the request input
        $validated = $request->validate([
            'invoice_start_date' => 'required|date',
            'invoice_end_date' => 'required|date|after_or_equal:invoice_start_date',
            'status' => 'nullable|in:paid,unpaid,partial',
        ]);

        // Fetch invoices based on the filter criteria
        $invoices = Invoice::with('product')
            ->whereBetween('invoice_date', [$request->invoice_start_date, $request->invoice_end_date])
            ->when($request->status, function ($query) use ($request) {
                return $query->where('status', $request->status);
            })
            ->paginate(10); // Paginate results to avoid long lists
            // Redirect back to the reports.index page
            return view('reports.index', compact('invoices'));
    }
}

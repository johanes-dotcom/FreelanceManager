<?php

namespace App\Http\Controllers\Api;

use App\Models\Invoice;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the invoices.
     */
    public function index(Request $request)
    {
        $query = Invoice::whereHas('project.client', function ($q) {
            $q->where('user_id', Auth::id());
        })->with('project.client');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        $invoices = $query->orderBy('created_at', 'desc')->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $invoices,
        ]);
    }

    /**
     * Store a newly created invoice.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:unpaid,paid,overdue',
            'due_date' => 'required|date',
        ]);

        Project::whereHas('client', function ($q) {
            $q->where('user_id', Auth::id());
        })->findOrFail($validated['project_id']);

        $validated['invoice_number'] = Invoice::generateInvoiceNumber();
        $invoice = Invoice::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Invoice created successfully',
            'data' => $invoice,
        ], 201);
    }

    /**
     * Display the specified invoice.
     */
    public function show(Invoice $invoice)
    {
        $this->authorizeInvoice($invoice);
        $invoice->load(['project.client']);

        return response()->json([
            'success' => true,
            'data' => $invoice,
        ]);
    }

    /**
     * Update the specified invoice.
     */
    public function update(Request $request, Invoice $invoice)
    {
        $this->authorizeInvoice($invoice);

        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:unpaid,paid,overdue',
            'due_date' => 'required|date',
        ]);

        Project::whereHas('client', function ($q) {
            $q->where('user_id', Auth::id());
        })->findOrFail($validated['project_id']);

        $invoice->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Invoice updated successfully',
            'data' => $invoice,
        ]);
    }

    /**
     * Remove the specified invoice.
     */
    public function destroy(Invoice $invoice)
    {
        $this->authorizeInvoice($invoice);
        $invoice->delete();

        return response()->json([
            'success' => true,
            'message' => 'Invoice deleted successfully',
        ]);
    }

    /**
     * Mark invoice as paid.
     */
    public function markAsPaid(Invoice $invoice)
    {
        $this->authorizeInvoice($invoice);
        $invoice->update(['status' => Invoice::STATUS_PAID]);

        return response()->json([
            'success' => true,
            'message' => 'Invoice marked as paid',
            'data' => $invoice,
        ]);
    }

    private function authorizeInvoice(Invoice $invoice): void
    {
        if ($invoice->project->client->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}


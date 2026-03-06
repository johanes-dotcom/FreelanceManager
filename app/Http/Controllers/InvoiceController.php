<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the invoices.
     */
    public function index(Request $request)
    {
        $query = Invoice::whereHas('project.client', function ($q) {
            $q->where('user_id', Auth::id());
        })->with('project.client');

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Filter by project
        if ($request->has('project_id') && $request->project_id) {
            $query->where('project_id', $request->project_id);
        }

        $invoices = $query->orderBy('created_at', 'desc')->paginate(10);
        $projects = Project::whereHas('client', function ($q) {
            $q->where('user_id', Auth::id());
        })->get();

        return view('invoices.index', compact('invoices', 'projects'));
    }

    /**
     * Show the form for creating a new invoice.
     */
    public function create()
    {
        $projects = Project::whereHas('client', function ($q) {
            $q->where('user_id', Auth::id());
        })->get();

        return view('invoices.create', compact('projects'));
    }

    /**
     * Store a newly created invoice in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:unpaid,paid,overdue',
            'due_date' => 'required|date',
        ]);

        // Verify project belongs to user
        $project = Project::whereHas('client', function ($q) {
            $q->where('user_id', Auth::id());
        })->findOrFail($validated['project_id']);

        // Generate unique invoice number
        $validated['invoice_number'] = Invoice::generateInvoiceNumber();

        Invoice::create($validated);

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice created successfully!');
    }

    /**
     * Display the specified invoice.
     */
    public function show(Invoice $invoice)
    {
        $this->authorizeInvoice($invoice);

        $invoice->load(['project.client']);

        return view('invoices.show', compact('invoice'));
    }

    /**
     * Show the form for editing the specified invoice.
     */
    public function edit(Invoice $invoice)
    {
        $this->authorizeInvoice($invoice);

        $projects = Project::whereHas('client', function ($q) {
            $q->where('user_id', Auth::id());
        })->get();

        return view('invoices.edit', compact('invoice', 'projects'));
    }

    /**
     * Update the specified invoice in storage.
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

        // Verify project belongs to user
        Project::whereHas('client', function ($q) {
            $q->where('user_id', Auth::id());
        })->findOrFail($validated['project_id']);

        $invoice->update($validated);

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice updated successfully!');
    }

    /**
     * Remove the specified invoice from storage.
     */
    public function destroy(Invoice $invoice)
    {
        $this->authorizeInvoice($invoice);

        $invoice->delete();

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice deleted successfully!');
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
            'message' => 'Invoice marked as paid!',
        ]);
    }

    /**
     * Authorize that the invoice belongs to the authenticated user.
     */
    private function authorizeInvoice(Invoice $invoice): void
    {
        if ($invoice->project->client->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}


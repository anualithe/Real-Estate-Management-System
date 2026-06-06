<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Property;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * Display a listing of transactions with search and filtering.
     */
    public function index(Request $request)
    {
        $query = Transaction::with(['client', 'property']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('client', function ($subQ) use ($search) {
                    $subQ->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                })->orWhereHas('property', function ($subQ) use ($search) {
                    $subQ->where('title', 'like', "%{$search}%")
                         ->orWhere('property_code', 'like', "%{$search}%");
                })->orWhere('notes', 'like', "%{$search}%");
            });
        }

        // Filter by transaction type
        if ($request->filled('transaction_type')) {
            $query->where('transaction_type', $request->transaction_type);
        }

        // Filter by payment status
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->where('transaction_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('transaction_date', '<=', $request->date_to);
        }

        $transactions = $query->latest()->paginate(10)->withQueryString();

        return view('transactions.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new transaction.
     */
    public function create()
    {
        $clients = Client::all();
        $properties = Property::where('status', 'Available')->get();

        return view('transactions.create', compact('clients', 'properties'));
    }

    /**
     * Store a newly created transaction in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,client_id',
            'property_id' => 'required|exists:properties,property_id',
            'transaction_type' => 'required|in:Sale,Rental',
            'amount' => 'required|numeric|min:0',
            'transaction_date' => 'required|date',
            'payment_status' => 'required|in:Paid,Pending',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Check if property is already sold
        $property = Property::findOrFail($validated['property_id']);
        if ($property->status !== 'Available') {
            return back()->withErrors(['property_id' => 'This property is already ' . $property->status . '.'])->withInput();
        }

        DB::transaction(function () use ($validated, $property) {
            // Create the transaction
            Transaction::create($validated);

            // Update property status based on transaction type
            if ($validated['transaction_type'] === 'Sale') {
                $property->update(['status' => 'Sold']);
            } elseif ($validated['transaction_type'] === 'Rental') {
                $property->update(['status' => 'Rented']);
            }
        });

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction created successfully.');
    }

    /**
     * Display the specified transaction.
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['client', 'property']);
        return view('transactions.show', compact('transaction'));
    }

    /**
     * Show the form for editing the specified transaction.
     */
    public function edit(Transaction $transaction)
    {
        $clients = Client::all();
        $properties = Property::all();

        return view('transactions.edit', compact('transaction', 'clients', 'properties'));
    }

    /**
     * Update the specified transaction in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,client_id',
            'property_id' => 'required|exists:properties,property_id',
            'transaction_type' => 'required|in:Sale,Rental',
            'amount' => 'required|numeric|min:0',
            'transaction_date' => 'required|date',
            'payment_status' => 'required|in:Paid,Pending',
            'notes' => 'nullable|string|max:1000',
        ]);

        $transaction->update($validated);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction updated successfully.');
    }

    /**
     * Remove the specified transaction from storage.
     */
    public function destroy(Transaction $transaction)
    {
        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction deleted successfully.');
    }

    /**
     * Search transactions via AJAX.
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        $transactions = Transaction::with(['client', 'property'])
            ->whereHas('client', function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%");
            })
            ->orWhereHas('property', function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('property_code', 'like', "%{$query}%");
            })
            ->limit(10)
            ->get();

        return response()->json($transactions);
    }
}

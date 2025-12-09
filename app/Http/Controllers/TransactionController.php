<?php

namespace App\Http\Controllers;

use App\Models\MasterCoa;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transactions = Transaction::all();
        return Inertia::render('transaction/Index', compact('transactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $masterCoas = MasterCoa::with("category")->get();
        return Inertia::render('transaction/Create', compact('masterCoas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'coa_code' => 'required|string|regex:/^\d+$/|size:3|exists:master_coas,code',
            'description' => 'required|string',
            'debit' => 'numeric',
            'credit' => 'numeric',
        ]);

        $masterCoa = MasterCoa::find($validated['coa_code']);
        $snapshots = [
            'coa_name_snapshot' => $masterCoa->name,
            'category_name_snapshot' => $masterCoa->category->name,
            'date' => now()->format('Y-m-d'),
        ];

        $transaction = Transaction::create([...$validated, ...$snapshots]);

        return redirect()
            ->route("transactions.index")
            ->with(
                "success",
                "Berhasil membuat transaksi baru dengan id {$transaction->id}"
            );
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        return Inertia::render('transaction/Show', compact('transaction'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $transactions = $request->user()->transactions()->with('category')->latest()->get();

        if ($request->wantsJson()) {
            return response()->json($transactions);
        }

        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $categories = \App\Models\Category::all();
        return view('transactions.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:0.01',
            'date' => 'required|date',
            'note' => 'nullable|string',
            'type' => 'required|in:expense,income',
        ]);

        $transaction = $request->user()->transactions()->create($validated);

        if ($request->wantsJson()) {
            return response()->json($transaction->load('category'), 201);
        }

        return redirect()->route('dashboard')->with('success', 'Transaction added successfully!');
    }

    public function show(Request $request, Transaction $transaction)
    {
        if ($transaction->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json($transaction->load('category'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        if ($transaction->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'category_id' => 'sometimes|exists:categories,id',
            'amount' => 'sometimes|numeric|min:0.01',
            'date' => 'sometimes|date',
            'note' => 'nullable|string',
            'type' => 'sometimes|in:expense,income',
        ]);

        $transaction->update($validated);
        return response()->json($transaction->load('category'));
    }

    public function destroy(Request $request, Transaction $transaction)
    {
        if ($transaction->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $transaction->delete();
        return response()->json(null, 204);
    }
}

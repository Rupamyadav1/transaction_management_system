<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transactions = Transaction::where('user_id', Auth::id())->with('users')->paginate(10);
        return view('user.transaction.index', compact('transactions'));
    }

    public function create()
    {
        return view('user.transaction.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'type' => 'required|in:credit,debit',
            'amount' => 'required|numeric|min:1',
        ]);

        $user = Auth::user();

        $transaction = new Transaction;
        $transaction->title = $request->title;
        $transaction->description = $request->description;
        $transaction->type = $request->type;
        $transaction->amount = $request->amount;
        $transaction->balance_before = $user->current_balance;
        $transaction->user_id = $user->id;
        $transaction->status = 'pending';   // initially pending

        if ($request->type == 'debit' && $user->current_balance < $request->amount) {

            $transaction->status = 'failed';
            $transaction->balance_after = $user->current_balance;
            $transaction->save();

            return redirect()->route('transaction.index')->with('error', 'Insufficient balance');
        }

        // Process Transaction
        if ($request->type == 'credit') {
            $user->increment('current_balance', $request->amount);
        } else {
            $user->decrement('current_balance', $request->amount);
        }

        $transaction->balance_after = $user->fresh()->current_balance;
        $transaction->status = 'completed';
        $transaction->save();

        return redirect()->route('transaction.index')
            ->with('success', 'Transaction completed successfully');
    }

    public function show(string $id) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}


?>
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
{
    $totalUsers = User::where('role',1)->count();

    $totalTransactions = Transaction::count();

    $totalAmount = Transaction::where('status', 'completed')
                        ->sum('amount');

    return view('dashboard', compact(
        'totalUsers',
        'totalTransactions',
        'totalAmount'
    ));
}
}

?>
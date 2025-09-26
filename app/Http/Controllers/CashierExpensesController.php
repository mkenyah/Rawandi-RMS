<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;

class CashierExpensesController extends Controller
{
    // Show all expenses
    public function index()
    {
        $expenses = Expense::with('user')->orderBy('created_at', 'desc')->get();
        return view('cashier.cashier_expenses', compact('expenses'));
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    // List all expenses
    public function index()
    {
        $expenses = Expense::latest()->get();
        return view('admin.show_expenses', compact('expenses'));
    }

    // Show the create form
    public function create()
    {
        return view('admin.create_expenses');
    }

    // Store the expense
    public function store(Request $request)
    {
        $request->validate([
            'expense_type' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'expense_date' => 'required|date',
        ]);

        Expense::create([
            'user_id' => Auth::id(),
            'expense_type' => $request->expense_type,
            'amount' => $request->amount,
            'description' => $request->description,
            'expense_date' => $request->expense_date,
        ]);

        return redirect()->route('expenses.index')->with('success', 'Expense added successfully!');
    }

    // Show edit form
    public function edit($id)
    {
        $expense = Expense::findOrFail($id);
        return view('admin.edit_expenses', compact('expense'));
    }

    // Update expense
    public function update(Request $request, $id)
    {
        $request->validate([
            'expense_type' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'expense_date' => 'required|date',
        ]);

        $expense = Expense::findOrFail($id);
        $expense->update([
            'expense_type' => $request->expense_type,
            'amount' => $request->amount,
            'description' => $request->description,
            'expense_date' => $request->expense_date,
        ]);

        return redirect()->route('expenses.index')->with('success', 'Expense updated successfully!');
    }

    // Delete expense
    public function destroy($id)
    {
        $expense = Expense::findOrFail($id);
        $expense->delete();

        return redirect()->route('expenses.index')->with('success', 'Expense deleted successfully!');
    }
}

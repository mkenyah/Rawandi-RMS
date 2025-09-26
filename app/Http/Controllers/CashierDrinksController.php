<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Drink;

class CashierDrinksController extends Controller
{
    // Display all drinks
    public function index()
    {
        $drinks = Drink::orderBy('created_at', 'desc')->get();
        return view('cashier.cashier_drinks', compact('drinks'));
    }
}

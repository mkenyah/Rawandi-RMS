<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class CashierOrdersController extends Controller
{
    public function index()
    {
        // Fetch orders with related items
        $orders = Order::with('items')->latest()->get();

        // Calculate total price for footer
        $totalPrice = $orders->sum('total_price');

        return view('cashier.cashier_orders', compact('orders', 'totalPrice'));
    }
}

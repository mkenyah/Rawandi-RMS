<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Drink;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CashierChartController extends Controller
{
    public function index()
    {
        // Area Chart: Orders Value per Month
        $areaLabels = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        $areaData = [];
        foreach (range(1, 12) as $m) {
            $areaData[] = Order::whereMonth('created_at', $m)->sum('total_price');
        }

        // Bar Chart: Top 10 Customers
        $topCustomers = Order::select('customer_name', DB::raw('COUNT(*) as order_count'))
            ->groupBy('customer_name')
            ->orderByDesc('order_count')
            ->limit(10)
            ->get();
        $customers = $topCustomers->pluck('customer_name');
        $ordersPerCustomer = $topCustomers->pluck('order_count');

        // Donut Chart: Orders by Status
        $categories = ['pending', 'served', 'paid', 'cancelled'];
        $pieData = [];
        foreach ($categories as $status) {
            $pieData[] = Order::where('status', $status)->count();
        }

        // Expenses Chart: Expenses by Type
        $expenses = Expense::select('expense_type', DB::raw('SUM(amount) as total'))
            ->groupBy('expense_type')
            ->get();
        $expenseTypes = $expenses->pluck('expense_type');
        $expenseTotals = $expenses->pluck('total');

        // Profit Chart: Monthly Profit (Orders - Expenses)
        $profitLabels = $areaLabels;
        $profitData = [];
        foreach (range(1, 12) as $m) {
            $income = Order::whereMonth('created_at', $m)->sum('total_price');
            $costs = Expense::whereMonth('expense_date', $m)->sum('amount');
            $profitData[] = $income - $costs;
        }

        // Drinks Stock
        $drinks = Drink::all();
        $drinkNames = $drinks->pluck('name');
        $drinkQuantities = $drinks->pluck('quantity');

        return view('cashier.cashier_charts', compact(
            'areaLabels','areaData',
            'customers','ordersPerCustomer',
            'categories','pieData',
            'expenseTypes','expenseTotals',
            'profitLabels','profitData',
            'drinkNames','drinkQuantities'
        ));
    }
}

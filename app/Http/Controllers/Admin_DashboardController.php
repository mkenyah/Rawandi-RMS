<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Table;
use App\Models\MenuItem;
use App\Models\Expense;
use App\Models\Order;
use Carbon\Carbon;

class Admin_DashboardController extends Controller
{
    public function admin_dashboard(Request $request)
    {
        $usersCount     = User::count();
        $tablesCount    = Table::count();
        $menuItemsCount = MenuItem::count();

        // ✅ Expenses
        $todayExpenses     = Expense::whereDate('created_at', Carbon::today())->sum('amount');
        $yesterdayExpenses = Expense::whereDate('created_at', Carbon::yesterday())->sum('amount');
        $lastWeekExpenses  = Expense::whereBetween('created_at', [Carbon::now()->subWeek(), Carbon::now()])->sum('amount');

        // ✅ Earnings
        $todayEarnings = Order::where('status', 'paid')
            ->whereDate('created_at', Carbon::today())
            ->sum('total_price');

        $yesterdayEarnings = Order::where('status', 'paid')
            ->whereDate('created_at', Carbon::yesterday())
            ->sum('total_price');

        // ✅ Sales
        $todaySales = Order::where('status', 'paid')
            ->whereDate('created_at', Carbon::today())
            ->count();

        $yesterdaySales = Order::where('status', 'paid')
            ->whereDate('created_at', Carbon::yesterday())
            ->count();

        // ✅ Completed Orders (paid OR served)
        $completedOrders = Order::whereIn('status', ['paid', 'served'])
            ->whereDate('created_at', Carbon::today())
            ->count();

        $yesterdayCompleted = Order::whereIn('status', ['paid', 'served'])
            ->whereDate('created_at', Carbon::yesterday())
            ->count();

        // ✅ Pending Orders
        $pendingOrders = Order::where('status', 'pending')
            ->whereDate('created_at', Carbon::today())
            ->count();

        $yesterdayPending = Order::where('status', 'pending')
            ->whereDate('created_at', Carbon::yesterday())
            ->count();

        // 🔹 Growth calculation helper
        $growth = function ($today, $yesterday) {
            if ($yesterday == 0) {
                return $today > 0 ? 100 : 0;
            }
            return round((($today - $yesterday) / $yesterday) * 100, 2);
        };

        $expensesChange   = $growth($todayExpenses, $yesterdayExpenses);
        $earningsChange   = $growth($todayEarnings, $yesterdayEarnings);
        $salesChange      = $growth($todaySales, $yesterdaySales);
        $completedChange  = $growth($completedOrders, $yesterdayCompleted);
        $pendingChange    = $growth($pendingOrders, $yesterdayPending);

        // ✅ Fetch all orders with items + product
        $orders = Order::with(['items.product'])
            ->latest()
            ->get();

            // ✅ Top 5 sold products
$topProducts = \App\Models\OrderItem::selectRaw('item_id, item_type, SUM(quantity) as total_sold')
    ->with('product')
    ->groupBy('item_id', 'item_type')
    ->orderByDesc('total_sold')
    ->take(5)
    ->get();

    

       return view('admin.admin_dashboard', compact(
    'usersCount',
    'tablesCount',
    'menuItemsCount',
    'todayExpenses',
    'lastWeekExpenses',
    'todayEarnings',
    'todaySales',
    'completedOrders',
    'pendingOrders',
    'expensesChange',
    'earningsChange',
    'salesChange',
    'completedChange',
    'pendingChange',
    'orders',
    'topProducts' // 🔹 added
));

    }

    public function getTopProducts(Request $request)
{
    $period = $request->get('period', 'month');

    $query = \App\Models\OrderItem::selectRaw('item_id, item_type, SUM(quantity) as total_sold')
        ->with('product')
        ->groupBy('item_id', 'item_type');

    // 🔹 Apply date filters
    if ($period === 'today') {
        $query->whereDate('created_at', Carbon::today());
    } elseif ($period === 'week') {
        $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
    } elseif ($period === 'month') {
        $query->whereMonth('created_at', Carbon::now()->month);
    } elseif ($period === 'year') {
        $query->whereYear('created_at', Carbon::now()->year);
    }

    $topProducts = $query->orderByDesc('total_sold')->take(5)->get();

    return response()->json($topProducts);
}

public function getMonthlyRecap(Request $request)
{
    $period = $request->get('period', 'month');

    $query = Order::selectRaw('DATE(created_at) as date, SUM(total_price) as total_sales')
        ->where('status', 'paid');

    if ($period === 'today') {
        $query->whereDate('created_at', Carbon::today());
    } elseif ($period === 'week') {
        $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
    } elseif ($period === 'month') {
        $query->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]);
    } elseif ($period === 'year') {
        $query->whereYear('created_at', Carbon::now()->year);
    }

    $data = $query->groupBy('date')
        ->orderBy('date')
        ->get();

    return response()->json($data);
}


}

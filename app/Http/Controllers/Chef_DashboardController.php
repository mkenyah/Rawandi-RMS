<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class Chef_DashboardController extends Controller
{
    // Show Chef Dashboard
    public function index(Request $request)
    {
        $period = $request->get('period', 'month'); // default = month

        $startDate = match ($period) {
            'today' => now()->startOfDay(),
            'week'  => now()->startOfWeek(),
            'month' => now()->startOfMonth(),
            'year'  => now()->startOfYear(),
            default => now()->startOfMonth(),
        };
        $endDate = now();

        // Fetch oldest orders first (FIFO) with items + products
        $orders = Order::with(['items.product'])->oldest()->paginate(10);

        // Order counts by status
        $pendingOrders   = Order::where('status', 'pending')->count();
        $servedOrders    = Order::where('status', 'served')->count();
        $paidOrders      = Order::where('status', 'paid')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();

        // Most sold foods
        $soldFoods = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->leftJoin('menu_items', function ($join) {
                $join->on('menu_items.id', '=', 'order_items.item_id')
                     ->where('order_items.item_type', '=', 'menu');
            })
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->selectRaw("menu_items.name as food_name, SUM(order_items.quantity) as total_sold")
            ->groupBy('food_name')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        return view('chef.chef_dashboard', compact(
            'orders',
            'pendingOrders',
            'servedOrders',
            'paidOrders',
            'cancelledOrders',
            'soldFoods',
            'period'
        ));
    }

    // Update order status
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,served,paid,cancelled',
        ]);

        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return redirect()->back()->with('success', 'Order status updated successfully!');
    }

    // Top sold products (AJAX for charts)
    public function topSoldProducts(Request $request)
    {
        $period = $request->get('period', 'month');

        $startDate = match ($period) {
            'today' => now()->startOfDay(),
            'week'  => now()->startOfWeek(),
            'month' => now()->startOfMonth(),
            'year'  => now()->startOfYear(),
            default => now()->startOfMonth(),
        };

        $endDate = now();

        $products = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->leftJoin('menu_items', function ($join) {
                $join->on('menu_items.id', '=', 'order_items.item_id')
                     ->where('order_items.item_type', '=', 'menu');
            })
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->selectRaw("menu_items.name as food_name, SUM(order_items.quantity) as total_sold")
            ->groupBy('food_name')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        return response()->json($products);
    }

    // Orders stats for bar graph (daily, weekly, monthly, yearly)
    public function getOrderStats(Request $request)
    {
        $period = $request->get('period', 'month');

        $startDate = match ($period) {
            'today' => now()->startOfDay(),
            'week'  => now()->startOfWeek(),
            'month' => now()->startOfMonth(),
            'year'  => now()->startOfYear(),
            default => now()->startOfMonth(),
        };

        $query = DB::table('orders')->whereBetween('created_at', [$startDate, now()]);

        if ($period === 'year') {
            // Group by month for yearly recap
            $orders = $query
                ->selectRaw("DATE_FORMAT(created_at, '%b') as label, COUNT(*) as total")
                ->groupBy('label')
                ->orderByRaw("MIN(created_at)")
                ->get();
        } else {
            // Group by day
            $orders = $query
                ->selectRaw("DATE(created_at) as label, COUNT(*) as total")
                ->groupBy('label')
                ->orderBy('label', 'asc')
                ->get();
        }

        return response()->json([
            'labels' => $orders->pluck('label'),
            'orders' => $orders->pluck('total'),
        ]);
    }

    // Top dishes for side chart (AJAX)
    public function getTopDishes()
    {
        $topDishes = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select('products.name', DB::raw('SUM(order_items.quantity) as total'))
            ->groupBy('products.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        return response()->json([
            'labels' => $topDishes->pluck('name'),
            'counts' => $topDishes->pluck('total'),
        ]);
    }
}

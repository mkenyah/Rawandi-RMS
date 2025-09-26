<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChartController extends Controller
{
    public function index()
    {
        // Area Chart: Total order value per month
        $areaLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $areaData = [];

        foreach ($areaLabels as $month) {
            $areaData[] = Order::whereMonth('created_at', date('m', strtotime($month)))
                ->sum('total_price');
        }

        // ✅ Top 10 customers by order count
        $topCustomers = Order::select('customer_name', DB::raw('COUNT(*) as order_count'))
            ->groupBy('customer_name')
            ->orderByDesc('order_count')
            ->limit(10)
            ->get();

        $customers = $topCustomers->pluck('customer_name');
        $ordersPerCustomer = $topCustomers->pluck('order_count');

        // Donut Chart: Orders by status
        $categories = ['pending', 'served', 'paid', 'cancelled'];
        $pieData = [];

        foreach ($categories as $status) {
            $pieData[] = Order::where('status', $status)->count();
        }

        return view('admin.admin_charts', compact(
            'areaLabels', 'areaData',
            'customers', 'ordersPerCustomer',
            'categories', 'pieData'
        ));
    }
}

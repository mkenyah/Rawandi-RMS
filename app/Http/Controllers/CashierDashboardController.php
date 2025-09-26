<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\MenuItem;
use App\Models\Drink;
use App\Models\Table;

class CashierDashboardController extends Controller
{
    /** Dashboard Index */
    public function index(Request $request)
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

        $tables    = Table::all();
        $menuItems = MenuItem::all();
        $drinks    = Drink::all();

        $orders = Order::with('items')
            ->where('status', '!=', 'paid')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        // --- Dashboard card values ---
        $monthlyEarnings = Order::where('status', 'paid')
            ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('total_price');

        $totalSales = Order::where('status', 'paid')
            ->whereBetween('created_at', [now()->startOfYear(), now()->endOfYear()])
            ->count();

        $newCustomers = Order::whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->distinct('customer_name')
            ->count('customer_name');

        $pendingOrders   = Order::where('status', 'pending')->count();
        $servedOrders    = Order::where('status', 'served')->count();
        $paidOrders      = Order::where('status', 'paid')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();

        $totalRevenue = Order::where('status', 'paid')->sum('total_price');

        // --- Top foods query ---
        $foods = DB::table('order_items as oi')
            ->join('orders as o', 'o.id', '=', 'oi.order_id')
            ->join('menu_items as m', function ($join) {
                $join->on('m.id', '=', 'oi.item_id')
                     ->where('oi.item_type', '=', 'menu');
            })
            ->whereBetween('o.created_at', [$startDate, $endDate])
            ->select(
                'm.name as food_name',
                DB::raw('SUM(oi.quantity) as total_qty'),
                DB::raw("ROUND((SUM(oi.quantity) * 100.0) / 
                    (SELECT COALESCE(SUM(quantity),1) 
                     FROM order_items 
                     JOIN orders ON orders.id = order_items.order_id 
                     WHERE order_items.item_type = 'menu' 
                       AND orders.created_at BETWEEN '$startDate' AND '$endDate'), 2) as percentage_share")
            )
            ->groupBy('m.name')
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get();

        return view('cashier.cashier_dashboard', compact(
            'tables', 'menuItems', 'drinks', 'orders', 'foods', 'period',
            'monthlyEarnings', 'totalSales', 'newCustomers',
            'pendingOrders', 'servedOrders', 'paidOrders',
            'cancelledOrders', 'totalRevenue'
        ));
    }

    /** Store a new order */
    public function store(Request $request)
    {
        $request->validate([
            'order_type' => 'required|in:menu,custom',
            'customer_name' => 'required|string|max:255',
            'table_id' => 'required|exists:tables,id',
            'menu_item' => 'nullable|exists:menu_items,id',
            'menu_quantity' => 'nullable|integer|min:1',
            'menu_drink' => 'nullable|exists:drinks,id',
            'menu_drink_quantity' => 'nullable|integer|min:1',
            'custom_price' => 'nullable|numeric|min:0',
            'custom_quantity' => 'nullable|integer|min:1',
            'custom_drink' => 'nullable|exists:drinks,id',
            'custom_drink_quantity' => 'nullable|integer|min:1',
        ]);

        $order = Order::create([
            'table_id' => $request->table_id,
            'user_id' => auth()->id(),
            'customer_name' => $request->customer_name,
            'type' => $request->order_type,
            'status' => 'pending',
            'total_price' => 0,
        ]);

        $totalPrice = 0;

        if ($request->order_type === 'menu') {
            if ($request->menu_item) {
                $menu = MenuItem::findOrFail($request->menu_item);
                $qty = $request->menu_quantity ?? 1;

                OrderItem::create([
                    'order_id' => $order->id,
                    'item_type' => 'menu',
                    'item_id' => $menu->id,
                    'description' => $menu->name,
                    'quantity' => $qty,
                    'price' => $menu->price,
                ]);

                $totalPrice += $menu->price * $qty;
            }

            if ($request->menu_drink) {
                $drink = Drink::findOrFail($request->menu_drink);
                $drinkQty = $request->menu_drink_quantity ?? 1;

                if ($drink->quantity < $drinkQty) {
                    return redirect()->back()->with('error', 'Not enough stock for drink.');
                }
                $drink->decrement('quantity', $drinkQty);

                OrderItem::create([
                    'order_id' => $order->id,
                    'item_type' => 'drink',
                    'item_id' => $drink->id,
                    'description' => $drink->name,
                    'quantity' => $drinkQty,
                    'price' => $drink->price,
                ]);

                $totalPrice += $drink->price * $drinkQty;
            }
        } else { // custom
            $qty = $request->custom_quantity ?? 1;
            $price = $request->custom_price ?? 0;

            OrderItem::create([
                'order_id' => $order->id,
                'item_type' => 'custom',
                'item_id' => null,
                'description' => $request->new_custom_description,
                'quantity' => $qty,
                'price' => $price,
            ]);

            $totalPrice += $price * $qty;

            if ($request->custom_drink) {
                $drink = Drink::findOrFail($request->custom_drink);
                $drinkQty = $request->custom_drink_quantity ?? 1;

                if ($drink->quantity < $drinkQty) {
                    return redirect()->back()->with('error', 'Not enough stock for drink.');
                }
                $drink->decrement('quantity', $drinkQty);

                OrderItem::create([
                    'order_id' => $order->id,
                    'item_type' => 'drink',
                    'item_id' => $drink->id,
                    'description' => $drink->name,
                    'quantity' => $drinkQty,
                    'price' => $drink->price,
                ]);

                $totalPrice += $drink->price * $drinkQty;
            }
        }

        $order->update(['total_price' => $totalPrice]);

        // Auto-download receipt for pending order
        return $this->generateReceipt($order, 'pending');
    }

    /** Cancel order and restore stock */
    public function cancel($id)
    {
        $order = Order::with('items')->findOrFail($id);

        if ($order->status === 'cancelled') {
            return redirect()->back()->with('info', 'Order already cancelled.');
        }

        // ✅ restore drinks
        foreach ($order->items as $item) {
            if ($item->item_type === 'drink' && $item->item_id) {
                $drink = Drink::find($item->item_id);
                if ($drink) {
                    $drink->increment('quantity', $item->quantity);
                }
            }
        }

        $order->update(['status' => 'cancelled']);

        return redirect()->back()->with('success', 'Order cancelled and stock restored.');
    }

    /** Live orders (JSON for polling frontend) */
    public function liveOrders()
    {
        $orders = Order::with('items')
            ->where('status', '!=', 'paid')
            ->latest()
            ->take(20)
            ->get();

        $orders->transform(function ($order) {
            $order->items->transform(function ($item) {
                return [
                    'id'        => $item->id,
                    'item_name' => $item->item_name,
                    'quantity'  => $item->quantity,
                    'price'     => $item->price,
                ];
            });
            return $order;
        });

        return response()->json($orders);
    }

    /** Show order details in JSON */
    public function showJson(Order $order)
    {
        try {
            $order->load(['items.menuItem', 'items.drink']);

            return response()->json([
                'id'            => $order->id,
                'customer_name' => $order->customer_name,
                'table_id'      => $order->table_id,
                'total_price'   => (float) $order->total_price,
                'status'        => $order->status,
                'items' => $order->items->map(function ($it) {
                    return [
                        'id'         => $it->id,
                        'item_type'  => $it->item_type,
                        'item_id'    => $it->item_id,
                        'name'       => $it->custom_name ?? $it->item_name,
                        'quantity'   => (int) $it->quantity,
                        'price'      => (float) $it->price,
                        'custom_name'=> $it->custom_name,
                        'description'=> $it->description,
                    ];
                })->values(),
            ]);
        } catch (\Throwable $e) {
            Log::error('JSON fetch failed: ' . $e->getMessage());
            return response()->json([
                'error'   => 'Failed to fetch order',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /** Pay for an order */
    public function pay(Request $request, Order $order)
    {
        $request->validate([
            'payment_method' => 'required|in:cash,mpesa',
        ]);

        if ($request->payment_method === 'cash') {
            $request->validate([
                'amount_received' => 'required|numeric|min:' . $order->total_price,
            ]);
            $order->update(['status' => 'paid']);
            // Auto-download receipt for paid order
            return $this->generateReceipt($order, 'paid');
        }

        if ($request->payment_method === 'mpesa') {
            Log::info("MPESA request placeholder for order {$order->id}");
            // existing mpesa flow
        }

        return redirect()->back()->with('success', "Payment successful via {$request->payment_method}");
    }

    // show payment form — route-model binding gives you $order
    public function showPayment(Order $order)
    {
        if ($order->status === 'paid') {
            return redirect()->route('cashier.dashboard')
                ->with('info', 'Order already paid.');
        }

        $totalPrice = $order->total_price;

        return view('cashier.payment', compact('order', 'totalPrice'));
    }

    /** Show edit order form */
    public function edit($id)
    {
        $order  = Order::with('items')->findOrFail($id);

        if (in_array($order->status, ['served', 'paid', 'cancelled'])) {
            return redirect()->route('orders.index')
                             ->with('error', 'You cannot edit orders that are served, paid, or cancelled.');
        }

        $tables    = Table::all();
        $menuItems = MenuItem::all();
        $drinks    = Drink::all();

        return view('cashier.edit_orders', compact('order', 'tables', 'menuItems', 'drinks'));
    }

    /** Update order */
    public function updateOrder(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $order = Order::findOrFail($id);
            $order->update([
                'table_id'     => $request->table_id,
                'status'       => $request->status ?? $order->status,
                'total_price'  => $request->total_price,
            ]);

            $submittedItemIds = [];

            if ($request->has('items')) {
                foreach ($request->items as $itemData) {
                    if (!empty($itemData['id'])) {
                        $orderItem = OrderItem::findOrFail($itemData['id']);
                        $orderItem->update([
                            'item_id'   => $itemData['item_id'] ?? null,
                            'item_name' => $itemData['item_type'] === 'custom'
                                            ? ($itemData['item_name'] ?? 'Unknown Item')
                                            : ($itemData['item_name'] ?? null),
                            'quantity'  => $itemData['quantity'],
                            'price'     => $itemData['price'],
                            'item_type' => $itemData['item_type'],
                        ]);
                        $submittedItemIds[] = $orderItem->id;
                    } else {
                        $newItem = OrderItem::create([
                            'order_id'  => $order->id,
                            'item_id'   => $itemData['item_id'] ?? null,
                            'item_name' => $itemData['item_type'] === 'custom'
                                            ? ($itemData['item_name'] ?? 'Unknown Item')
                                            : ($itemData['item_name'] ?? null),
                            'quantity'  => $itemData['quantity'],
                            'price'     => $itemData['price'],
                            'item_type' => $itemData['item_type'],
                        ]);
                        $submittedItemIds[] = $newItem->id;
                    }
                }
            }

            OrderItem::where('order_id', $order->id)
                ->whereNotIn('id', $submittedItemIds)
                ->delete();

            DB::commit();

            return redirect()->route('cashier.dashboard')->with('success', 'Order updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating order: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to update order. Please try again.');
        }
    }

    /** Generate Receipt */
    private function generateReceipt(Order $order, $status)
    {
        $order->load('items', 'user', 'table');

        $data = [
            'order'   => $order,
            'cashier' => $order->user->name ?? 'Unknown',
            'status'  => strtoupper($status),
        ];

        $pdf = Pdf::loadView('receipts.order', $data);

        return $pdf->download("receipt_order_{$order->id}.pdf");
    }

    /** Manual reprint */
    public function printReceipt(Order $order, $status = null)
    {
        $status = $status ?? $order->status;
        return $this->generateReceipt($order, $status);
    }
}

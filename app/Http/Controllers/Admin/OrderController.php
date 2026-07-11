<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('cashier')
            ->withCount('items')
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $orders = $query->paginate(15);

        $stats = [
            'today' => Order::whereDate('created_at', today())->count(),
            'todayRevenue' => Order::whereDate('created_at', today())
                ->where('status', 'paid')->sum('total'),
            'monthRevenue' => Order::whereMonth('created_at', now()->month)
                ->where('status', 'paid')->sum('total'),
            'totalOrders' => Order::count(),
        ];

        return inertia('Admin/Orders/Index', [
            'orders' => $orders,
            'stats' => $stats,
            'filters' => $request->only(['status', 'date']),
        ]);
    }

    public function show(Order $order)
    {
        $order->load(['items.menu', 'cashier']);

        return inertia('Admin/Orders/Show', [
            'order' => $order,
        ]);
    }
}

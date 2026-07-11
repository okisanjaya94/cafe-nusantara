<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Category;
use App\Models\Menu;
use App\Models\CafeProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class POSController extends Controller
{
    public function index()
    {
        $profile = CafeProfile::first();
        $categories = Category::where('is_active', true)->get();
        $menus = Menu::where('is_active', true)
            ->with('category')
            ->latest()
            ->get();
        $recentOrders = Order::with('items')
            ->whereDate('created_at', today())
            ->latest()
            ->take(10)
            ->get();
        $lastOrder = session('last_order');

        return inertia('Cashier/POS', [
            'profile' => $profile,
            'categories' => $categories,
            'menus' => $menus,
            'recentOrders' => $recentOrders,
            'lastOrder' => $lastOrder,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'nullable|string|max:255',
            'table_number' => 'nullable|string|max:20',
            'notes' => 'nullable|string|max:500',
            'payment_method' => 'required|in:cash,qris,other',
            'paid_amount' => 'required|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $orderNumber = 'ORD-' . now()->format('Ymd') . '-' . str_pad(
            Order::whereDate('created_at', today())->count() + 1, 3, '0', STR_PAD_LEFT
        );

        $total = 0;
        $items = [];

        foreach ($validated['items'] as $item) {
            $menu = Menu::findOrFail($item['menu_id']);
            $subtotal = $menu->price * $item['quantity'];
            $total += $subtotal;

            $items[] = new OrderItem([
                'menu_id' => $menu->id,
                'menu_name' => $menu->name,
                'quantity' => $item['quantity'],
                'price' => $menu->price,
                'subtotal' => $subtotal,
            ]);
        }

        $paid = (float) $validated['paid_amount'];
        $change = max(0, $paid - $total);

        $order = DB::transaction(function () use ($orderNumber, $validated, $total, $paid, $change, $items) {
            $order = Order::create([
                'order_number' => $orderNumber,
                'customer_name' => $validated['customer_name'] ?? null,
                'table_number' => $validated['table_number'] ?? null,
                'status' => 'paid',
                'payment_method' => $validated['payment_method'],
                'total' => $total,
                'paid_amount' => $paid,
                'change_amount' => $change,
                'notes' => $validated['notes'] ?? null,
                'cashier_id' => auth()->id(),
            ]);

            $order->items()->saveMany($items);

            return $order;
        });

        session()->flash('last_order', [
            'order_number' => $order->order_number,
            'total' => $order->total,
            'payment_method' => $order->payment_method,
            'paid_amount' => $order->paid_amount,
            'change_amount' => $order->change_amount,
            'items' => $order->items->map(fn($i) => [
                'menu_name' => $i->menu_name,
                'quantity' => $i->quantity,
                'price' => $i->price,
                'subtotal' => $i->subtotal,
            ]),
            'customer_name' => $order->customer_name,
            'created_at' => $order->created_at->format('H:i'),
        ]);

        return redirect()->route('cashier.pos');
    }

    public function void(Order $order)
    {
        if ($order->cashier_id !== auth()->id() && auth()->user()->role !== 'admin') {
            return redirect()->route('cashier.pos')
                ->with('error', 'Tidak punya izin untuk void pesanan ini.');
        }

        if (!in_array($order->status, ['paid', 'pending'])) {
            return redirect()->route('cashier.pos')
                ->with('error', 'Pesanan tidak bisa dibatalkan.');
        }

        $order->update(['status' => 'cancelled']);

        return redirect()->route('cashier.pos')
            ->with('success', "Pesanan #{$order->order_number} dibatalkan.");
    }
}

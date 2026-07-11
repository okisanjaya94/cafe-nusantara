<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Menu;
use App\Models\Order;
use App\Models\CafeProfile;

class DashboardController extends Controller
{
    public function index()
    {
        $todayRevenue = Order::whereDate('created_at', today())
            ->where('status', 'paid')->sum('total');

        $monthRevenue = Order::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->where('status', 'paid')->sum('total');

        return inertia('Admin/Dashboard', [
            'stats' => [
                'totalMenus' => Menu::count(),
                'totalBlogs' => Blog::count(),
                'publishedBlogs' => Blog::where('is_published', true)->count(),
                'profileComplete' => CafeProfile::exists(),
                'todayOrders' => Order::whereDate('created_at', today())->count(),
                'todayRevenue' => $todayRevenue,
                'monthRevenue' => $monthRevenue,
                'totalOrders' => Order::count(),
            ],
        ]);
    }
}

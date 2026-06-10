<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('admin/Dashboard', [
            'stats' => [
                'products' => Product::count(),
                'categories' => Category::count(),
                'orders' => Order::count(),
                'customers' => Customer::count(),
                'pendingOrders' => Order::where('status', 'pending')->count(),
                'users' => User::count(),
                'banners' => Banner::count(),
            ],
            'recentOrders' => Order::with('items')
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}

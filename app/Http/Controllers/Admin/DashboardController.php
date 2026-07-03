<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'categories' => Category::count(),
            'products' => Product::count(),
            'suppliers' => Supplier::count(),
            'orders' => Order::count(),
            'users' => User::count(),
            'revenue' => Order::whereIn('status', ['paid', 'processing', 'shipped', 'completed'])->sum('grand_total'),
        ];

        $latestOrders = Order::query()->with('user')->latest()->limit(6)->get();
        $latestProducts = Product::query()->with(['category', 'supplier'])->latest()->limit(6)->get();
        $lowStockProducts = Product::query()->where('stock', '<=', 5)->orderBy('stock')->limit(8)->get();

        return view('admin.dashboard.index', compact('stats', 'latestOrders', 'latestProducts', 'lowStockProducts'));
    }
}

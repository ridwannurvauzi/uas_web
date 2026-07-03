<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'categories' => Category::count(),
            'products' => Product::count(),
            'suppliers' => Supplier::count(),
            'orders' => Order::count(),
            'transactions' => Order::count(),
            'buyers' => User::where('role', 'buyer')->count(),
            'users' => User::count(),
        ];

        $latestOrders = Order::latest()->take(5)->get();

        return view('admin.dashboard.index', compact('stats', 'latestOrders'));
    }
}
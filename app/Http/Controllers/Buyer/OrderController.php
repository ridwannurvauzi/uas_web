<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::query()
            ->where('user_id', Auth::id())
            ->withCount('items')
            ->latest()
            ->paginate(10);

        return view('buyer.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        abort_unless($order->user_id === Auth::id(), 403);

        $order->load('items.product');

        return view('buyer.orders.show', compact('order'));
    }

    public function receipt(Order $order): View
    {
        abort_unless($order->user_id === Auth::id(), 403);

        $order->load('items');

        return view('buyer.orders.receipt', compact('order'));
    }
}

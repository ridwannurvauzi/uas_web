<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()->orderBy('name')->get();

        $products = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where(function ($inner) use ($request) {
                    $inner->where('name', 'like', '%'.$request->q.'%')
                        ->orWhere('description', 'like', '%'.$request->q.'%');
                });
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->whereHas('category', fn ($category) => $category->where('slug', $request->category));
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('store.home', compact('products', 'categories'));
    }

    public function show(Product $product): View
    {
        abort_if(! $product->is_active, 404);

        $product->load('category');

        $related = Product::query()
            ->where('is_active', true)
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->limit(4)
            ->get();

        return view('store.show', compact('product', 'related'));
    }

    public function dashboard(): View
    {
        $user = Auth::user();
        $orders = Order::query()->where('user_id', $user->id)->latest()->limit(5)->get();
        $orderCount = Order::query()->where('user_id', $user->id)->count();
        $cartCount = array_sum(session('cart', []));

        return view('store.dashboard', compact('orders', 'orderCount', 'cartCount'));
    }
}

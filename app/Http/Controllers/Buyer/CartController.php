<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        [$items, $subtotal] = $this->cartItems();

        return view('cart.index', compact('items', 'subtotal'));
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        abort_if(! $product->is_active, 404);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        if ($product->stock < 1) {
            return back()->with('error', 'Stok produk habis.');
        }

        $cart = session('cart', []);
        $currentQty = $cart[$product->id] ?? 0;
        $newQty = min($currentQty + (int) $data['quantity'], $product->stock);
        $cart[$product->id] = $newQty;

        session(['cart' => $cart]);

        return back()->with('success', 'Produk berhasil masuk keranjang.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $cart = session('cart', []);
        $cart[$product->id] = min((int) $data['quantity'], max($product->stock, 1));
        session(['cart' => $cart]);

        return back()->with('success', 'Jumlah produk diperbarui.');
    }

    public function remove(Product $product): RedirectResponse
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function clear(): RedirectResponse
    {
        session()->forget('cart');

        return back()->with('success', 'Keranjang dikosongkan.');
    }

    private function cartItems(): array
    {
        $cart = session('cart', []);
        $products = Product::query()->whereIn('id', array_keys($cart))->get()->keyBy('id');

        $items = collect($cart)->map(function ($quantity, $productId) use ($products) {
            $product = $products->get((int) $productId);
            if (! $product) {
                return null;
            }

            return [
                'product' => $product,
                'quantity' => (int) $quantity,
                'total' => (float) $product->price * (int) $quantity,
            ];
        })->filter()->values();

        return [$items, $items->sum('total')];
    }
}

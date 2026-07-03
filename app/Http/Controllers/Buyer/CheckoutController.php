<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function show(): View|RedirectResponse
    {
        [$items, $subtotal] = $this->cartItems();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $shippingCost = 10000;
        $grandTotal = $subtotal + $shippingCost;

        return view('checkout.show', compact('items', 'subtotal', 'shippingCost', 'grandTotal'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'buyer_name' => ['required', 'string', 'max:120'],
            'buyer_phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:600'],
            'payment_method' => ['required', 'in:transfer,cod,ewallet'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        [$items, $subtotal] = $this->cartItems();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        foreach ($items as $item) {
            if ($item['quantity'] > $item['product']->stock) {
                return redirect()->route('cart.index')->with('error', 'Stok '.$item['product']->name.' tidak cukup.');
            }
        }

        $shippingCost = 10000;

        $order = DB::transaction(function () use ($data, $items, $subtotal, $shippingCost) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'ORD-'.now()->format('YmdHis').'-'.random_int(100, 999),
                'status' => $data['payment_method'] === 'cod' ? 'processing' : 'pending',
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'grand_total' => $subtotal + $shippingCost,
                'payment_method' => $data['payment_method'],
                'buyer_name' => $data['buyer_name'],
                'buyer_phone' => $data['buyer_phone'],
                'shipping_address' => $data['shipping_address'],
                'note' => $data['note'] ?? null,
            ]);

            foreach ($items as $item) {
                $product = Product::query()->lockForUpdate()->findOrFail($item['product']->id);
                $product->decrement('stock', $item['quantity']);

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $item['quantity'],
                    'total' => $item['total'],
                ]);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('buyer.orders.show', $order)->with('success', 'Checkout berhasil. Pesanan berhasil dibuat.');
    }

    private function cartItems(): array
    {
        $cart = session('cart', []);
        $products = Product::query()->whereIn('id', array_keys($cart))->get()->keyBy('id');

        $items = collect($cart)->map(function ($quantity, $productId) use ($products) {
            $product = $products->get((int) $productId);
            if (! $product || ! $product->is_active) {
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

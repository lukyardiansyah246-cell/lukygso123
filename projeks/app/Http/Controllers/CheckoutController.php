<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function store(Request $request, Product $product, MidtransService $midtrans)
    {
        abort_unless($product->status === 'Aktif', 404);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:' . max($product->stock, 1)],
        ], [
            'quantity.max' => 'Jumlah melebihi stok yang tersedia.',
        ]);

        if ($product->stock < 1) {
            return back()->withErrors(['quantity' => 'Stok produk habis.']);
        }

        $qty = (int) $data['quantity'];

        $order = DB::transaction(function () use ($request, $product, $qty) {
            $order = Order::create([
                'user_id'    => $request->user()->id,
                'order_code' => 'GG-' . now()->format('ymdHis') . Str::upper(Str::random(4)),
                'total'      => $product->price * $qty,
            ]);

            $order->items()->create([
                'product_id' => $product->id,
                'name'       => $product->name,
                'price'      => $product->price,
                'quantity'   => $qty,
                'subtotal'   => $product->price * $qty,
            ]);

            return $order;
        });

        $order->update(['snap_token' => $midtrans->createSnapToken($order)]);

        return redirect()->route('checkout.show', $order);
    }

    public function show(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        if ($order->status !== 'pending') {
            return redirect()->route('orders.show', $order);
        }

        $order->load('items');

        return view('checkout.show', compact('order'));
    }
}
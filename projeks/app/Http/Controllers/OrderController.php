<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('items')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order, MidtransService $midtrans)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        if ($order->status === 'pending') {
            $midtrans->sync($order);
            $order->refresh();
        }

        $order->load('items');

        return view('orders.show', compact('order'));
    }
}
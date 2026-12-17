<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\Request;

class MidtransController extends Controller
{
    public function notification(Request $request, MidtransService $midtrans)
    {
        $p = $request->all();

        $expected = hash('sha512',
            ($p['order_id'] ?? '') .
            ($p['status_code'] ?? '') .
            ($p['gross_amount'] ?? '') .
            config('midtrans.server_key')
        );

        if (! hash_equals($expected, $p['signature_key'] ?? '')) {
            return response()->json(['message' => 'Signature tidak valid'], 403);
        }

        $order = Order::where('order_code', $p['order_id'])->first();

        if (! $order) {
            return response()->json(['message' => 'Order tidak ditemukan'], 404);
        }

        $midtrans->applyStatus(
            $order,
            $p['transaction_status'],
            $p['fraud_status'] ?? null,
            $p['payment_type'] ?? null,
        );

        return response()->json(['message' => 'OK']);
    }
}
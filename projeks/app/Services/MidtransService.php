<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    public function createSnapToken(Order $order): string
    {
        $order->loadMissing('items', 'user');

        $params = [
            'transaction_details' => [
                'order_id'     => $order->order_code,
                'gross_amount' => (int) $order->total,
            ],
            'item_details' => $order->items->map(fn ($i) => [
                'id'       => (string) $i->product_id,
                'price'    => (int) $i->price,
                'quantity' => (int) $i->quantity,
                'name'     => mb_substr($i->name, 0, 50),
            ])->all(),
            'customer_details' => [
                'first_name' => $order->user->name,
                'email'      => $order->user->email,
            ],
        ];

        return Snap::getSnapToken($params);
    }

    public function applyStatus(Order $order, string $transactionStatus, ?string $fraudStatus = null, ?string $paymentType = null): void
    {
        // Order yang sudah dibayar tidak boleh diturunkan statusnya
        if ($order->status === 'paid') {
            return;
        }

        $status = match ($transactionStatus) {
            'capture'          => $fraudStatus === 'challenge' ? 'pending' : 'paid',
            'settlement'       => 'paid',
            'pending'          => 'pending',
            'deny', 'failure'  => 'failed',
            'cancel'           => 'cancelled',
            'expire'           => 'expired',
            default            => $order->status,
        };

        DB::transaction(function () use ($order, $status, $paymentType) {
            if ($status === 'paid') {
                foreach ($order->items as $item) {
                    if ($item->product_id) {
                        Product::where('id', $item->product_id)
                            ->decrement('stock', $item->quantity);
                    }
                }
                $order->paid_at = now();
            }

            $order->status       = $status;
            $order->payment_type = $paymentType ?? $order->payment_type;
            $order->save();
        });
    }

    /** Cek status langsung ke Midtrans (berguna di localhost tanpa webhook) */
    public function sync(Order $order): void
    {
        try {
            $s = Transaction::status($order->order_code);
            $s = (object) $s;
        } catch (\Throwable $e) {
            return; // transaksi belum dibuat di Midtrans / koneksi gagal
        }

        $this->applyStatus(
            $order,
            $s->transaction_status ?? 'pending',
            $s->fraud_status ?? null,
            $s->payment_type ?? null,
        );
    }
}
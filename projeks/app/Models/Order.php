<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'order_code', 'total', 'status',
        'snap_token', 'payment_type', 'paid_at',
    ];

    protected $casts = ['paid_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'paid'      => 'Dibayar',
            'pending'   => 'Menunggu Pembayaran',
            'failed'    => 'Gagal',
            'expired'   => 'Kedaluwarsa',
            'cancelled' => 'Dibatalkan',
            default     => ucfirst($this->status),
        };
    }
}
@extends('layouts.app')

@section('content')
<div class="container">
    <a href="{{ route('orders.index') }}">&larr; Kembali</a>
    <h2>Detail Transaksi</h2>

    <p>Kode: <strong>{{ $order->order_code }}</strong></p>
    <p>Status: <strong>{{ $order->status_label }}</strong></p>
    <p>Metode: {{ $order->payment_type ? str_replace('_', ' ', $order->payment_type) : '-' }}</p>
    <p>Dibayar pada: {{ $order->paid_at?->format('d M Y H:i') ?? '-' }}</p>

    <table>
        <thead><tr><th>Produk</th><th>Harga</th><th>Jml</th><th>Subtotal</th></tr></thead>
        <tbody>
        @foreach($order->items as $item)
            <tr>
                <td>{{ $item->name }}</td>
                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td>{{ $item->quantity }}</td>
                <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <h3>Total: Rp {{ number_format($order->total, 0, ',', '.') }}</h3>

    @if($order->status === 'pending')
        <a href="{{ route('checkout.show', $order) }}">Lanjutkan Pembayaran</a>
    @endif
</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Riwayat Transaksi</h2>

    @if(session('success')) <p>{{ session('success') }}</p> @endif

    <table>
        <thead>
            <tr><th>Kode</th><th>Tanggal</th><th>Produk</th><th>Total</th><th>Status</th><th></th></tr>
        </thead>
        <tbody>
        @forelse($orders as $order)
            <tr>
                <td>{{ $order->order_code }}</td>
                <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                <td>{{ $order->items->pluck('name')->join(', ') }}</td>
                <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                <td>{{ $order->status_label }}</td>
                <td>
                    @if($order->status === 'pending')
                        <a href="{{ route('checkout.show', $order) }}">Bayar</a>
                    @endif
                    <a href="{{ route('orders.show', $order) }}">Detail</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">Belum ada transaksi.</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $orders->links() }}
</div>
@endsection
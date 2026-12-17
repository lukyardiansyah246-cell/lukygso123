@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Ringkasan Pesanan</h2>
    <p>Kode: <strong>{{ $order->order_code }}</strong></p>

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

    <button id="pay-button">Bayar Sekarang</button>
</div>

<script src="{{ config('midtrans.is_production')
    ? 'https://app.midtrans.com/snap/snap.js'
    : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
    data-client-key="{{ config('midtrans.client_key') }}"></script>

<script>
document.getElementById('pay-button').addEventListener('click', function () {
    const toHistory = () => window.location.href = "{{ route('orders.show', $order) }}";

    window.snap.pay('{{ $order->snap_token }}', {
        onSuccess: toHistory,
        onPending: toHistory,
        onError: function () { alert('Pembayaran gagal, silakan coba lagi.'); },
        onClose: function () {}
    });
});
</script>
@endsection
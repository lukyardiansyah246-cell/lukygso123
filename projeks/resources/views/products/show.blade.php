@extends('layouts.dashboard')

@section('title', $product->name)
@section('page-heading', 'Detail Produk')

@push('styles')
    @include('products._styles')
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1>Detail Produk</h1>
        </div>
        <div class="actions">
            <a href="{{ route('products.edit', $product) }}" class="btn">Edit</a>
            <a href="{{ route('products.index') }}" class="btn btn-light">← Kembali</a>
        </div>
    </div>

    <div class="detail-card">
        <div class="detail-image">
            @if ($product->image_url)
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
            @else
                🌿
            @endif
        </div>

        <div class="detail-info">
            <span class="badge">{{ $product->category ?? 'Tanpa kategori' }}</span>
            <h2>{{ $product->name }}</h2>
            <div class="detail-price">{{ $product->formatted_price }}</div>
            <p>{{ $product->description ?: 'Belum ada deskripsi.' }}</p>

            <div class="detail-meta">
                Stok: <strong>{{ $product->stock }}</strong><br>
                Dibuat: {{ $product->created_at->format('d M Y, H:i') }}<br>
                Diperbarui: {{ $product->updated_at->format('d M Y, H:i') }}
            </div>
        </div>
    </div>
@endsection
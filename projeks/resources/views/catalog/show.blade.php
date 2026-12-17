
@extends('layouts.app')

@section('title', $product->name . ' | GoGreen')

@section('content')

<section class="section">
    <div class="container">

        {{-- Tombol kembali --}}
        <a href="{{ route('home') }}#produk" class="product-link">
            ← Kembali ke produk
        </a>

        {{-- Detail produk --}}
        <div style="
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(300px, 1fr));
            gap:2.5rem;
            margin-top:1.5rem;
            align-items:start;
        ">

            {{-- Gambar utama produk --}}
            <div>
                <div style="
                    width:100%;
                    aspect-ratio:4/3;
                    overflow:hidden;
                    border-radius:16px;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    background:#f0f9e9;
                ">
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                             alt="{{ $product->name }}"
                             style="
                                width:100%;
                                height:100%;
                                object-fit:cover;
                                display:block;
                             ">
                    @else
                        <span style="font-size:4rem;">🌱</span>
                    @endif
                </div>
            </div>

            {{-- Informasi produk --}}
            <div>

                @if ($product->category)
                    <span class="eyebrow">
                        {{ strtoupper($product->category) }}
                    </span>
                @endif

                <h1>{{ $product->name }}</h1>

                <h2>
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </h2>

                <p>
                    {{ $product->stock > 0
                        ? 'Stok tersedia: ' . $product->stock
                        : 'Stok habis' }}
                </p>

                <p>
                    {{ $product->description ?: 'Belum ada deskripsi produk.' }}
                </p>

                {{-- FORM CHECKOUT --}}
                @auth
                    @if (auth()->user()->role === 'pembeli')

                        @if ($product->stock > 0)

                            <form method="POST"
                                  action="{{ route('checkout.store', $product) }}"
                                  style="margin-top:1.5rem;">

                                @csrf

                                <label for="quantity">
                                    Jumlah
                                </label>

                                <input
                                    type="number"
                                    id="quantity"
                                    name="quantity"
                                    value="{{ old('quantity', 1) }}"
                                    min="1"
                                    max="{{ $product->stock }}"
                                    required
                                    style="
                                        display:block;
                                        width:100%;
                                        max-width:150px;
                                        padding:12px;
                                        margin:8px 0 15px;
                                        border:1px solid #ddd;
                                        border-radius:8px;
                                    "
                                >

                                @error('quantity')
                                    <p style="color:red;">
                                        {{ $message }}
                                    </p>
                                @enderror

                                <button type="submit"
                                        class="btn btn-primary">
                                    Checkout →
                                </button>

                            </form>

                        @else

                            <button type="button"
                                    class="btn btn-primary"
                                    disabled
                                    style="opacity:.5; cursor:not-allowed;">
                                Stok Habis
                            </button>

                        @endif

                    @elseif (auth()->user()->role === 'admin')

                        <a href="{{ route('dashboard') }}"
                           class="btn btn-primary">
                            Kembali ke Dashboard →
                        </a>

                    @endif

                @else

                    <a href="{{ route('login') }}"
                       class="btn btn-primary">
                        Login dulu untuk membeli →
                    </a>

                @endauth

            </div>

        </div>

        {{-- Produk lainnya --}}
        @if ($related->isNotEmpty())

            <div class="section-heading" style="margin-top:3rem;">
                <h2>Produk Lainnya</h2>
            </div>

            <div class="product-grid">

                @foreach ($related as $item)

                    <article class="product-card">

                        {{-- Gambar produk lainnya --}}
                        <div class="product-art" style="
                            width:100%;
                            aspect-ratio:4/3;
                            overflow:hidden;
                            display:flex;
                            align-items:center;
                            justify-content:center;
                        ">

                            @if ($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}"
                                     alt="{{ $item->name }}"
                                     style="
                                        width:100%;
                                        height:100%;
                                        object-fit:cover;
                                        display:block;
                                     ">
                            @else
                                🌱
                            @endif

                        </div>

                        {{-- Informasi produk lainnya --}}
                        <div class="product-info">

                            <h3>{{ $item->name }}</h3>

                            <strong>
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </strong>

                            <a href="{{ route('catalog.show', $item) }}"
                               class="product-link">
                                Lihat Detail →
                            </a>

                        </div>

                    </article>

                @endforeach

            </div>

        @endif

    </div>
</section>

@endsection

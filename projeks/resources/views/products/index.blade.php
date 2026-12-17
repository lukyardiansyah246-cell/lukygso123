@extends('layouts.dashboard')

@section('title', 'Produk')
@section('page-heading', 'Produk')

@push('styles')
    @include('products._styles')
@endpush

@section('content')
    <div class="page-head">
        <form action="{{ route('products.index') }}" method="GET" class="search-form" style="margin-bottom:0;">
            <input type="text" name="q" value="{{ request('q') }}"
                   placeholder="Cari nama atau kategori...">
            <button type="submit" class="btn btn-light">Cari</button>
            @if (request('q'))
                <a href="{{ route('products.index') }}" class="btn btn-light">Reset</a>
            @endif
        </form>

        <a href="{{ route('products.create') }}" class="btn">
            ＋ Tambah Produk
        </a>
    </div>

    <div class="panel">
        <h3>Daftar Produk</h3>
        <p class="panel-description">
            Kelola semua produk ramah lingkungan GoGreen di sini.
        </p>

        @if (isset($products) && $products->count() > 0)
            <div class="table-wrap">
                <table class="product-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>
                                    <div class="product-cell">
                                        <div class="product-thumb">
                                            @if ($product->image_url)
                                                <img src="{{ $product->image_url }}"
                                                     alt="{{ $product->name }}">
                                            @else
                                                🌿
                                            @endif
                                        </div>
                                        <div>
                                            <strong>{{ $product->name }}</strong>
                                            <small style="display:block;margin-top:3px;color:var(--muted);">
                                                {{ \Illuminate\Support\Str::limit($product->description ?? '', 45) }}
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $product->category ?? '-' }}</td>
                                <td>{{ $product->formatted_price }}</td>
                                <td>{{ $product->stock }}</td>
                                <td>
                                    @if ($product->stock === 0)
                                        <span class="badge badge-out">Habis</span>
                                    @elseif ($product->stock <= 5)
                                        <span class="badge badge-low">Menipis</span>
                                    @else
                                        <span class="badge">Tersedia</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('products.show', $product) }}"
                                           class="btn btn-light btn-sm">Detail</a>
                                        <a href="{{ route('products.edit', $product) }}"
                                           class="btn btn-light btn-sm">Edit</a>
                                        <form action="{{ route('products.destroy', $product) }}"
                                              method="POST"
                                              style="margin:0;"
                                              onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($products->hasPages())
                <div class="pagination-simple">
                    <a href="{{ $products->previousPageUrl() ?? '#' }}" class="btn btn-light btn-sm"
                       aria-disabled="{{ $products->onFirstPage() ? 'true' : 'false' }}">← Sebelumnya</a>

                    <span>Halaman {{ $products->currentPage() }} dari {{ $products->lastPage() }}</span>

                    <a href="{{ $products->nextPageUrl() ?? '#' }}" class="btn btn-light btn-sm"
                       aria-disabled="{{ $products->hasMorePages() ? 'false' : 'true' }}">Berikutnya →</a>
                </div>
            @endif
        @else
            <div class="empty-state">
                <div class="icon">🪴</div>
                <p>
                    {{ request('q') ? 'Produk tidak ditemukan.' : 'Belum ada produk.' }}
                </p>
            </div>
        @endif
    </div>
@endsection
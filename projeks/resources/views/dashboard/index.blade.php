
@extends('layouts.dashboard')

@section('title', 'Dashboard GoGreen')
@section('page-heading', 'Dashboard')

@php
    // Menghindari error jika data produk belum dikirim controller
    $products = $products ?? collect();

    $totalProduk = $products->count();
    $produkTerbaru = $products->take(5);
@endphp

@push('styles')
<style>
    .dashboard-content {
        padding: 10px 0;
        color: #26352b;
    }

    .welcome-box {
        background: linear-gradient(120deg, #176b3a, #299653);
        color: white;
        padding: 28px;
        border-radius: 18px;
        margin-bottom: 25px;
        position: relative;
        overflow: hidden;
    }

    .welcome-box h2 {
        font-size: 25px;
        margin: 0 0 10px;
        font-weight: 700;
    }

    .welcome-box p {
        margin: 0;
        font-size: 14px;
        line-height: 1.7;
        opacity: .9;
    }

    .welcome-icon {
        position: absolute;
        right: 35px;
        top: 15px;
        font-size: 85px;
        opacity: .17;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: white;
        border-radius: 15px;
        padding: 22px;
        box-shadow: 0 3px 15px rgba(0,0,0,.045);
        border: 1px solid #edf1ed;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .stat-icon {
        width: 52px;
        height: 52px;
        border-radius: 13px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 24px;
        flex-shrink: 0;
    }

    .green-icon {
        background: #e4f5e9;
    }

    .blue-icon {
        background: #e5f0ff;
    }

    .orange-icon {
        background: #fff0dc;
    }

    .stat-info h3 {
        font-size: 25px;
        margin: 0;
        color: #203b2a;
    }

    .stat-info p {
        font-size: 13px;
        color: #87918a;
        margin: 5px 0 0;
    }

    .content-panel {
        background: white;
        border: 1px solid #edf1ed;
        border-radius: 15px;
        padding: 22px;
        box-shadow: 0 3px 15px rgba(0,0,0,.035);
        margin-bottom: 25px;
    }

    .panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .panel-header h3 {
        font-size: 18px;
        color: #263b2d;
        margin: 0;
    }

    .panel-header p {
        color: #929b94;
        font-size: 13px;
        margin: 5px 0 0;
    }

    .btn-add {
        background: #208449;
        color: white;
        text-decoration: none;
        padding: 10px 16px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
        white-space: nowrap;
    }

    .btn-add:hover {
        background: #146b36;
        color: white;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .product-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 550px;
    }

    .product-table th {
        background: #f5f9f5;
        color: #65766a;
        padding: 13px;
        font-size: 12px;
        text-align: left;
        font-weight: 600;
    }

    .product-table td {
        padding: 15px 13px;
        border-bottom: 1px solid #edf1ed;
        font-size: 13px;
        color: #526057;
    }

    .product-table tr:last-child td {
        border-bottom: none;
    }

    .product-name {
        font-weight: 600;
        color: #254632;
    }

    .category-badge {
        display: inline-block;
        background: #e8f5eb;
        color: #247641;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
    }

    .status-badge {
        display: inline-block;
        background: #e8f5eb;
        color: #247641;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
    }

    .empty-state {
        text-align: center;
        padding: 40px 15px;
        color: #87918a;
    }

    .empty-state .empty-icon {
        font-size: 45px;
        margin-bottom: 10px;
    }

    .empty-state h4 {
        color: #385642;
        margin-bottom: 7px;
    }

    .quick-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }

    .quick-card {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 18px;
        border: 1px solid #edf1ed;
        border-radius: 12px;
        text-decoration: none;
        transition: .2s;
        color: #31523b;
    }

    .quick-card:hover {
        border-color: #54a76c;
        background: #f7fcf8;
        transform: translateY(-2px);
        color: #176b3a;
    }

    .quick-icon {
        width: 45px;
        height: 45px;
        border-radius: 11px;
        background: #e8f5eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        flex-shrink: 0;
    }

    .quick-card h4 {
        margin: 0 0 5px;
        font-size: 14px;
    }

    .quick-card p {
        margin: 0;
        color: #929b94;
        font-size: 12px;
    }

    @media(max-width: 900px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 600px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .quick-grid {
            grid-template-columns: 1fr;
        }

        .welcome-box {
            padding: 22px;
        }

        .welcome-box h2 {
            font-size: 21px;
        }

        .welcome-icon {
            right: 15px;
            font-size: 60px;
        }

        .panel-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')

<div class="dashboard-content">

    {{-- WELCOME --}}
    <div class="welcome-box">
        <div class="welcome-icon">🌿</div>

        <h2>Selamat Datang di GoGreen!</h2>

        <p>
            Kelola produk ramah lingkungan dengan mudah.
            Mari bersama-sama menciptakan lingkungan yang lebih hijau,
            bersih, dan berkelanjutan.
        </p>
    </div>

    {{-- STATISTIK --}}
    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-icon green-icon">📦</div>
            <div class="stat-info">
                <h3>{{ $totalProduk }}</h3>
                <p>Total Seluruh Produk</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon blue-icon">🌱</div>
            <div class="stat-info">
                <h3>{{ $produkTerbaru->count() }}</h3>
                <p>Produk Terbaru Ditampilkan</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange-icon">🌍</div>
            <div class="stat-info">
                <h3>GoGreen</h3>
                <p>Platform Ramah Lingkungan</p>
            </div>
        </div>

    </div>

    {{-- DAFTAR PRODUK --}}
    <div class="content-panel">

        <div class="panel-header">
            <div>
                <h3>Daftar Produk Terbaru</h3>
                <p>Informasi produk ramah lingkungan yang tersedia.</p>
            </div>

            <a href="{{ route('products.index') }}" class="btn-add">
                Lihat Semua Produk →
            </a>
        </div>

        @if($produkTerbaru->count() > 0)

            <div class="table-wrapper">
                <table class="product-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($produkTerbaru as $index => $product)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td class="product-name">
                                    {{ data_get($product, 'nama_produk',
                                        data_get($product, 'nama',
                                        data_get($product, 'name', 'Produk'))) }}
                                </td>

                                <td>
                                    <span class="category-badge">
                                        {{ data_get($product, 'kategori',
                                            data_get($product, 'category', '-')) }}
                                    </span>
                                </td>

                                <td>
                                    Rp {{ number_format((float) data_get($product, 'harga',
                                        data_get($product, 'price', 0)), 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ data_get($product, 'stok',
                                        data_get($product, 'stock', '-')) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @else

            <div class="empty-state">
                <div class="empty-icon">📦</div>
                <h4>Belum Ada Produk</h4>
                <p>Silakan tambahkan produk pertama kamu.</p>

                <br>

                <a href="{{ route('products.index') }}" class="btn-add">
                    Tambahkan Produk
                </a>
            </div>

        @endif

    </div>

    {{-- MENU CEPAT --}}
    <div class="content-panel">

        <div class="panel-header">
            <div>
                <h3>Menu Cepat</h3>
                <p>Akses fitur pengelolaan GoGreen dengan mudah.</p>
            </div>
        </div>

        <div class="quick-grid">

            <a href="{{ route('products.index') }}" class="quick-card">
                <div class="quick-icon">📦</div>
                <div>
                    <h4>Kelola Produk</h4>
                    <p>Lihat dan kelola semua produk.</p>
                </div>
            </a>

            <a href="{{ route('products.create') }}" class="quick-card">
                <div class="quick-icon">➕</div>
                <div>
                    <h4>Tambah Produk</h4>
                    <p>Masukkan produk baru ke sistem.</p>
                </div>
            </a>

        </div>

    </div>

</div>

@endsection

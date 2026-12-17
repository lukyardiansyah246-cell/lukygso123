@extends('layouts.dashboard')

@section('title', 'Edit Produk')
@section('page-heading', 'Edit Produk')

@push('styles')
    @include('products._styles')
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1>Edit Produk</h1>
            <p>Perbarui data produk "{{ $product->name }}".</p>
        </div>
    </div>

    <div class="form-card">
        <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('products._form', ['product' => $product])

            <div class="form-actions">
                <button type="submit" class="btn">Perbarui Produk</button>
                <a href="{{ route('products.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
@endsection
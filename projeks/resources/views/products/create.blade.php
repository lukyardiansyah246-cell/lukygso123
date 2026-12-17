@extends('layouts.dashboard')

@section('title', 'Tambah Produk')
@section('page-heading', 'Tambah Produk')

@push('styles')
    @include('products._styles')
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1>Tambah Produk</h1>
            <p>Isi data produk baru di bawah ini.</p>
        </div>
    </div>

    <div class="form-card">
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('products._form')

            <div class="form-actions">
                <button type="submit" class="btn">Simpan Produk</button>
                <a href="{{ route('products.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
@endsection

<div class="form-group">
    <label for="status">Status Produk</label>

    <select name="status" id="status">
        <option value="Aktif">Aktif</option>
        <option value="Nonaktif">Nonaktif</option>
    </select>

    @error('status')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>
@php $product = $product ?? null; @endphp

<div class="form-grid">
    <div class="form-group full">
        <label for="name">Nama Produk</label>
        <input type="text" id="name" name="name"
               value="{{ old('name', $product->name ?? '') }}"
               placeholder="Contoh: Botol Minum Stainless">
        @error('name') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="category">Kategori</label>
        <input type="text" id="category" name="category"
               value="{{ old('category', $product->category ?? '') }}"
               placeholder="Contoh: Peralatan Rumah">
        @error('category') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="price">Harga (Rp)</label>
        <input type="number" id="price" name="price" min="0"
               value="{{ old('price', $product->price ?? '') }}"
               placeholder="50000">
        @error('price') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="stock">Stok</label>
        <input type="number" id="stock" name="stock" min="0"
               value="{{ old('stock', $product->stock ?? 0) }}">
        @error('stock') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="image">Gambar Produk</label>
        <input type="file" id="image" name="image" accept="image/*">
        <span class="hint">JPG, PNG, atau WEBP. Maksimal 2 MB.</span>
        @error('image') <span class="error">{{ $message }}</span> @enderror
    </div>

    @if ($product && $product->image_url)
        <div class="form-group full">
            <label>Gambar Saat Ini</label>
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="current-image">
        </div>
    @endif

    <div class="form-group full">
        <label for="description">Deskripsi</label>
        <textarea id="description" name="description"
                  placeholder="Ceritakan tentang produk ini...">{{ old('description', $product->description ?? '') }}</textarea>
        @error('description') <span class="error">{{ $message }}</span> @enderror
    </div>
</div>

@extends('layouts.app')

@section('title', 'GoGreen | Hidup Hijau, Masa Depan Cerah')

@section('content')

<section class="hero">
    <div class="container hero-grid">

        <div class="hero-content">
            <span class="eyebrow">🌍 MULAI HIDUP LEBIH HIJAU</span>

            <h1>
                Langkah Kecil,<br>
                <span>Dampak Besar</span><br>
                untuk Bumi.
            </h1>

            <p class="hero-description">
                Temukan produk ramah lingkungan, pelajari kebiasaan
                berkelanjutan, dan jadilah bagian dari perubahan untuk
                masa depan bumi yang lebih hijau.
            </p>

            <div class="hero-actions">
                <a href="{{ route('login') }}" class="btn btn-primary">
                    Mulai Sekarang →
                </a>

                <a href="#produk" class="btn btn-outline">
                    Jelajahi Produk
                </a>
            </div>

            <p class="hero-note">
                ♻️ Kurangi sampah &nbsp; 🌱 Tanam kebaikan &nbsp; 💚 Jaga bumi
            </p>
        </div>

        <div class="hero-visual">
            <div class="floating-card floating-one">
                🌱 Hidup Berkelanjutan
                <small>Dimulai dari diri sendiri</small>
            </div>

            <div class="plant-card">
                <div class="plant-emoji" aria-label="Tanaman hijau">🪴</div>
            </div>

            <div class="floating-card floating-two">
                ♻️ Go Green!
                <small>Setiap aksi berarti</small>
            </div>
        </div>

    </div>
</section>

<section class="section" id="tentang">
    <div class="container">

        <div class="section-heading">
            <span class="eyebrow">KENALI GO GREEN</span>
            <h2>Bumi Lebih Baik Dimulai dari Kita</h2>
            <p>
                GoGreen membantu kamu mengenal pilihan sederhana yang
                lebih ramah lingkungan dalam kehidupan sehari-hari.
            </p>
        </div>

        <div class="benefit-grid">

            <article class="benefit-card">
                <div class="benefit-icon">🌿</div>
                <h3>Hidup Ramah Lingkungan</h3>
                <p>
                    Biasakan penggunaan barang yang dapat dipakai kembali
                    dan kurangi sampah sekali pakai.
                </p>
            </article>

            <article class="benefit-card">
                <div class="benefit-icon">♻️</div>
                <h3>Kurangi Sampah</h3>
                <p>
                    Pelajari cara memilah sampah dan memanfaatkan kembali
                    barang yang masih layak digunakan.
                </p>
            </article>

            <article class="benefit-card">
                <div class="benefit-icon">🌍</div>
                <h3>Jaga Masa Depan</h3>
                <p>
                    Mulai dari kebiasaan kecil untuk membantu menjaga
                    lingkungan tetap bersih dan sehat.
                </p>
            </article>

        </div>
    </div>
</section>

<section class="section" id="produk" style="background:#f0f9e9;">
    <div class="container">

        <div class="section-heading">
            <span class="eyebrow">PILIHAN RAMAH LINGKUNGAN</span>
            <h2>Produk Pilihan GoGreen</h2>
            <p>
                Kenali beberapa contoh produk yang bisa menjadi alternatif
                untuk mengurangi penggunaan barang sekali pakai.
            </p>
        </div>

        <div class="product-grid">

    @forelse ($products as $product)
        <article class="product-card">
            <div class="product-art" style="width:100%; aspect-ratio:4/3; overflow:hidden; display:flex; align-items:center; justify-content:center;">
    @if ($product->image)
        <img src="{{ asset('storage/' . $product->image) }}"
             alt="{{ $product->name }}"
             style="width:100%; height:100%; object-fit:cover; display:block;">
    @else
        🌱
    @endif
</div>

            <div class="product-info">
                @if ($product->category)
                    <small>{{ $product->category }}</small>
                @endif

                <h3>{{ $product->name }}</h3>

                <p>{{ \Illuminate\Support\Str::limit($product->description, 90) }}</p>

                <strong>Rp {{ number_format($product->price, 0, ',', '.') }}</strong>

                <a href="{{ route('catalog.show', $product) }}" class="product-link">
                    Lihat Detail →
                </a>
            </div>
        </article>
    @empty
        <p style="grid-column:1/-1; text-align:center;">
            Belum ada produk yang tersedia.
        </p>
    @endforelse

</div>

    </div>
</section>

<section class="section" id="kontak">
    <div class="container">
        <div class="cta">
            <span class="eyebrow">SAATNYA BERAKSI</span>
            <h2>Siap Menjadi Bagian dari Perubahan?</h2>
            <p>
                Buat akun GoGreen dan mulai perjalananmu menuju gaya
                hidup yang lebih peduli terhadap lingkungan.
            </p>

            <a href="{{ route('register') }}" class="btn btn-primary">
                Buat Akun Gratis →
            </a>
        </div>
    </div>
</section>

@endsection

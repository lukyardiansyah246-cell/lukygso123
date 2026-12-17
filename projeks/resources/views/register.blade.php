
@extends('layouts.app')

@section('title', 'Daftar | GoGreen')

@section('content')
<section class="auth-section">
    <div class="auth-card">
        <div class="auth-logo">🌱</div>

        <h1>Buat Akun</h1>
        <p class="auth-subtitle">
            Bergabunglah untuk memulai gaya hidup yang lebih ramah lingkungan.
        </p>

        @if ($errors->any())
            <div class="form-message error">
                <ul style="padding-left: 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            id="registerForm"
            action="{{ route('register.store') }}"
            method="POST">

            @csrf

            <div class="input-group">
                <label for="nama">Nama Lengkap</label>
                <input
                    type="text"
                    id="nama"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    autocomplete="name"
                    maxlength="100"
                    required>
            </div>

            <div class="input-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    autocomplete="email"
                    required>
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <div class="password-wrap">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        minlength="8"
                        autocomplete="new-password"
                        required>

                    <button
                        type="button"
                        class="password-toggle"
                        data-password-toggle="password">
                        Lihat
                    </button>
                </div>
            </div>

            <div class="input-group">
                <label for="konfirmasi">Konfirmasi Password</label>
                <div class="password-wrap">
                    <input
                        type="password"
                        id="konfirmasi"
                        name="password_confirmation"
                        placeholder="Ulangi password"
                        minlength="8"
                        autocomplete="new-password"
                        required>

                    <button
                        type="button"
                        class="password-toggle"
                        data-password-toggle="konfirmasi">
                        Lihat
                    </button>
                </div>
            </div>

            <label class="terms">
                <input type="checkbox" id="terms" required>
                <span>
                    Saya menyetujui
                    <a href="#syarat" class="text-link">
                        Syarat &amp; Ketentuan
                    </a>
                    yang berlaku.
                </span>
            </label>

            <button type="submit" class="auth-submit">
                DAFTAR SEKARANG →
            </button>
        </form>

        <p class="auth-bottom">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-link">
                Masuk di sini
            </a>
        </p>

        <p class="auth-bottom">
            <a href="{{ route('home') }}" class="text-link">
                ← Kembali ke beranda
            </a>
        </p>
    </div>
</section>

<script>
    const registerForm = document.getElementById('registerForm');

    registerForm.addEventListener('submit', function (event) {
        const password = document.getElementById('password');
        const confirmation = document.getElementById('konfirmasi');
        const terms = document.getElementById('terms');

        if (password.value !== confirmation.value) {
            event.preventDefault();
            alert('Konfirmasi password tidak cocok.');
            confirmation.focus();
            return;
        }

        if (!terms.checked) {
            event.preventDefault();
            alert('Silakan setujui Syarat & Ketentuan.');
        }

        // Jika valid, browser mengirim form ke Laravel.
        // Validasi server tetap menjadi pemeriksaan utama.
    });
</script>
@endsection

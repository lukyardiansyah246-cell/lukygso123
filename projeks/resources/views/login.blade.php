
@extends('layouts.app')

@section('title', 'Masuk | GoGreen')

@section('content')
<section class="auth-section">
    <div class="auth-card">
        <div class="auth-logo">🌿</div>

        <h1>Selamat Datang!</h1>
        <p class="auth-subtitle">
            Masuk ke akun GoGreen dan lanjutkan aksi baikmu untuk bumi.
        </p>

        @if (session('success'))
            <div class="form-message success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="form-message error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST">
            @csrf

            <div class="input-group">
                <label for="email">Alamat Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    autocomplete="email"
                    required
                    autofocus>
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <div class="password-wrap">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required>

                    <button
                        type="button"
                        class="password-toggle"
                        data-password-toggle="password">
                        Lihat
                    </button>
                </div>
            </div>

            <label class="terms">
                <input type="checkbox" name="remember" value="1">
                <span>Ingat saya di perangkat ini</span>
            </label>

            <button type="submit" class="auth-submit">
                MASUK SEKARANG →
            </button>
        </form>

        <p class="auth-bottom">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-link">
                Daftar di sini
            </a>
        </p>

        <p class="auth-bottom">
            <a href="{{ route('home') }}" class="text-link">
                ← Kembali ke beranda
            </a>
        </p>
    </div>
</section>
@endsection

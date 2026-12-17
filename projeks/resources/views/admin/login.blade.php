@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Login Admin</h2>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ route('admin.login.store') }}">
        @csrf

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
        @error('email') <p style="color:red">{{ $message }}</p> @enderror

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
        @error('password') <p style="color:red">{{ $message }}</p> @enderror

        <label>
            <input type="checkbox" name="remember"> Ingat saya
        </label>

        <button type="submit">Masuk sebagai Admin</button>
    </form>

    <p><a href="{{ route('login') }}">Bukan admin? Login sebagai pembeli</a></p>
</div>
@endsection
@extends('layouts.public')

@section('title', 'Masuk Admin')

@section('content')
<section class="login-section">
    <div class="login-card">
        <a class="login-back" href="{{ route('menus.public.index') }}">← Kembali ke menu</a>
        <div class="login-icon">M</div>
        <span class="eyebrow">AREA ADMIN</span>
        <h1 class="h3 fw-bold mt-2">Selamat datang kembali</h1>
        <p class="text-muted mb-4">Masuk untuk mengelola menu restoran.</p>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('login.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="username" class="form-label fw-semibold">Username</label>
                <input id="username" name="username" type="text" value="{{ old('username') }}" class="form-control form-control-lg @error('username') is-invalid @enderror" autocomplete="username" required autofocus>
                @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Password</label>
                <input id="password" name="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" autocomplete="current-password" required>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-dark btn-lg w-100">Masuk ke Dashboard</button>
        </form>
    </div>
</section>
@endsection

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Menu Rasa') | Menu Rasa</title>
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body class="@yield('body-class', 'public-body')">
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold brand-mark" href="{{ route('home') }}">
                <span class="brand-icon">M</span> Menu Rasa
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <div class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
                    <a class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}" href="{{ route('profile') }}" @if (request()->routeIs('profile')) aria-current="page" @endif>Profil</a>
                    <a class="nav-link {{ request()->routeIs('menus.public.*') ? 'active' : '' }}" href="{{ route('menus.public.index') }}" @if (request()->routeIs('menus.public.*')) aria-current="page" @endif>Menu</a>
                    <a class="btn btn-dark btn-sm px-3" href="{{ route('login') }}">Masuk Admin</a>
                </div>
            </div>
        </div>
    </nav>

    @if (session('success'))
        <div class="container pt-3">
            <div class="alert alert-success alert-dismissible fade show mb-0" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    @unless (request()->routeIs('home'))
        <footer class="site-footer">
            <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
                <span class="fw-semibold">Menu Rasa <span class="text-muted fw-normal">· Masakan Nusantara, untuk dinikmati bersama.</span></span>
                <span class="text-muted">© {{ date('Y') }} Menu Rasa</span>
            </div>
        </footer>
    @endunless

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>

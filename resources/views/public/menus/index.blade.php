@extends('layouts.public')

@section('title', 'Daftar Menu')

@section('content')
<section class="menu-hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="eyebrow">HANGAT, SEGAR, PENUH RASA</span>
                <h1 class="display-4 fw-bold mt-3 mb-3">Temukan sajian<br><span class="text-accent">favoritmu.</span></h1>
                <p class="lead text-secondary mb-0">Dari hidangan rumahan hingga pencuci mulut istimewa, selalu ada yang cocok untuk menemani harimu.</p>
            </div>
            <div class="col-lg-5 d-flex justify-content-start justify-content-lg-end mt-3 mt-lg-0">
                <figure class="menu-hero-photo">
                    <img src="{{ asset('images/food/hero-meal.jpg') }}" alt="Hidangan Nusantara tersaji untuk dinikmati bersama">
                    <figcaption><span>DIRACIK SEGAR</span><span>MENU RASA · 01</span></figcaption>
                </figure>
            </div>
        </div>
    </div>
</section>

<section class="container menu-section">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
        <div>
            <span class="eyebrow">DIBUAT DENGAN HATI</span>
            <h2 class="h2 fw-bold mt-2 mb-0">Menu pilihan</h2>
        </div>
        <form class="menu-search" action="{{ route('menus.public.index') }}" method="GET" role="search">
            @if ($selectedCategory)
                <input type="hidden" name="kategori" value="{{ $selectedCategory }}">
            @endif
            <label class="visually-hidden" for="menu-search">Cari menu</label>
            <input id="menu-search" class="form-control" type="search" name="q" value="{{ $search }}" placeholder="Cari nama menu...">
            <button class="btn btn-dark" type="submit">Cari</button>
        </form>
    </div>

    <div class="category-pills mb-4">
        <a class="category-pill {{ $selectedCategory === '' ? 'active' : '' }}" href="{{ route('menus.public.index', array_filter(['q' => $search])) }}">Semua menu</a>
        @foreach ($categories as $category)
            <a class="category-pill {{ $selectedCategory === $category ? 'active' : '' }}" href="{{ route('menus.public.index', array_filter(['kategori' => $category, 'q' => $search])) }}">{{ $category }}</a>
        @endforeach
    </div>

    @if ($menus->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">⌕</div>
            <h3 class="h5 fw-bold">Menu belum ditemukan</h3>
            <p class="text-muted mb-3">Coba kata kunci atau kategori yang berbeda.</p>
            <a class="btn btn-outline-dark" href="{{ route('menus.public.index') }}">Tampilkan semua menu</a>
        </div>
    @else
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
            @foreach ($menus as $menu)
                <div class="col">
                    <article class="menu-card h-100">
                        <a class="menu-card-image" href="{{ route('menus.public.show', $menu) }}" aria-label="Lihat {{ $menu->nama_menu }}">
                            <img src="{{ $menu->photoUrl() }}" alt="{{ $menu->nama_menu }}" loading="lazy">
                            <span class="badge category-badge">{{ $menu->kategori }}</span>
                        </a>
                        <div class="menu-card-body">
                            <div class="d-flex justify-content-between gap-3 align-items-start">
                                <h3 class="h5 fw-bold mb-2">{{ $menu->nama_menu }}</h3>
                                <span class="menu-price">Rp{{ number_format((float) $menu->harga, 0, ',', '.') }}</span>
                            </div>
                            <p class="text-muted mb-3">{{ \Illuminate\Support\Str::limit($menu->deskripsi ?: 'Sajian favorit dengan bahan pilihan.', 92) }}</p>
                            <a class="menu-card-link" href="{{ route('menus.public.show', $menu) }}">Lihat detail <span aria-hidden="true">→</span></a>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection

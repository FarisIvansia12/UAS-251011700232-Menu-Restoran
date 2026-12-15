@extends('layouts.public')

@section('title', $menu->nama_menu)

@section('content')
<section class="container detail-section">
    <a class="text-decoration-none text-muted fw-semibold small" href="{{ route('menus.public.index') }}">← Kembali ke semua menu</a>
    <div class="row g-5 align-items-center mt-2">
        <div class="col-lg-6">
            <div class="detail-image">
                <img src="{{ $menu->photoUrl() }}" alt="{{ $menu->nama_menu }}">
            </div>
        </div>
        <div class="col-lg-6">
            <span class="badge category-badge-static">{{ $menu->kategori }}</span>
            <h1 class="display-5 fw-bold mt-3">{{ $menu->nama_menu }}</h1>
            <p class="detail-price">Rp{{ number_format((float) $menu->harga, 0, ',', '.') }}</p>
            <div class="detail-description">{{ $menu->deskripsi ?: 'Sajian favorit dengan bahan pilihan, dibuat segar untuk menemani harimu.' }}</div>
            <a href="{{ route('menus.public.index') }}" class="btn btn-dark mt-4 px-4">Jelajahi menu lainnya</a>
        </div>
    </div>
</section>
@endsection

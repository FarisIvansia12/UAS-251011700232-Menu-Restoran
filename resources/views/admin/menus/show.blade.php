@extends('layouts.admin')

@section('title', 'Detail Menu')
@section('heading', 'Detail Menu')
@section('subheading', 'Informasi lengkap menu restoran.')
@section('heading-actions')
    <a class="btn btn-dark" href="{{ route('admin.menus.edit', $menu) }}">Edit Menu</a>
@endsection

@section('content')
<div class="admin-card">
    <div class="admin-card-body p-3 p-lg-4">
        <div class="row g-4 align-items-center">
            <div class="col-lg-5">
                <img class="admin-thumb" src="{{ $menu->photoUrl() }}" alt="{{ $menu->nama_menu }}">
            </div>
            <div class="col-lg-7">
                <div class="detail-label">Nama menu</div>
                <h2 class="h3 fw-bold mt-1 mb-4">{{ $menu->nama_menu }}</h2>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="detail-label">Kategori</div>
                        <div class="detail-value"><span class="badge text-bg-light border">{{ $menu->kategori }}</span></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="detail-label">Harga</div>
                        <div class="detail-value fw-bold text-success">Rp{{ number_format((float) $menu->harga, 0, ',', '.') }}</div>
                    </div>
                </div>
                <div class="detail-label">Deskripsi</div>
                <p class="detail-value mt-1" style="white-space: pre-line">{{ $menu->deskripsi ?: 'Belum ada deskripsi.' }}</p>
                <div class="small text-muted">Ditambahkan {{ $menu->created_at->format('d M Y, H:i') }}</div>
                <div class="d-flex gap-2 mt-4">
                    <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary">Kembali</a>
                    <a href="{{ route('menus.public.show', $menu) }}" class="btn btn-outline-dark">Lihat halaman publik</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

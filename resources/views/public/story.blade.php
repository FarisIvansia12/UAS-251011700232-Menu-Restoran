@extends('layouts.public')

@section('title', 'Cerita dari Dapur')
@section('body-class', 'home-body')

@section('content')
<section class="story-page-intro">
    <div class="container story-page-grid">
        <div class="story-page-copy">
            <p class="home-kicker"><span></span> CERITA DARI DAPUR · 01</p>
            <h1>Yang sederhana,<br><em>dibuat sungguh-sungguh.</em></h1>
            <p>Kami percaya makan enak tidak perlu banyak gaya. Cukup bahan yang baik, bumbu yang pas, dan hidangan yang datang selagi hangat.</p>
            <p>Dari nasi yang baru matang sampai lauk panggang yang dibumbui perlahan, semuanya dibuat untuk satu hal: bikin orang betah duduk lebih lama di meja.</p>
            <div class="home-actions">
                <a class="home-button" href="{{ route('menus.public.index') }}">Jelajahi menu <span aria-hidden="true">↗</span></a>
                <a class="home-story-link" href="{{ route('home') }}">Kembali ke beranda <span aria-hidden="true">↗</span></a>
            </div>
        </div>
        <figure class="story-page-photo">
            <img src="{{ asset('images/food/ayam-bakar.jpg') }}" alt="Sajian panggang dengan bumbu dan sambal">
            <figcaption><span>MASAK DENGAN WAKTU</span><span>MENU RASA · 01</span></figcaption>
        </figure>
    </div>
</section>

<section class="home-table story-table">
    <div class="container">
        <div class="home-table-heading">
            <div>
                <p class="home-kicker"><span></span> 02 / DIHIDANGKAN HARIAN</p>
                <h2>Kenal rasanya.<br><em>Ingat suasananya.</em></h2>
            </div>
            <p class="story-table-note">Hidangan yang akrab, bahan yang dikenal, dan resep yang tidak perlu dibuat rumit.</p>
        </div>

        <div class="home-food-grid">
            <figure class="home-food-card home-food-rice">
                <img src="{{ asset('images/food/nasi-goreng.jpg') }}" alt="Sepiring nasi goreng dengan sayuran segar" loading="lazy">
                <figcaption><span>01</span><span>NASI · HANGAT DARI DAPUR</span></figcaption>
            </figure>
            <figure class="home-food-card home-food-grill">
                <img src="{{ asset('images/food/hero-meal.jpg') }}" alt="Beberapa hidangan tersaji untuk dinikmati bersama" loading="lazy">
                <figcaption><span>02</span><span>MEJA · SELALU ADA TEMPAT</span></figcaption>
            </figure>
            <figure class="home-food-card home-food-dessert">
                <img src="{{ asset('images/food/dessert.jpg') }}" alt="Potongan dessert berlapis krim dan cokelat" loading="lazy">
                <figcaption><span>03</span><span>MANIS · SEBELUM PULANG</span></figcaption>
            </figure>
        </div>
    </div>
</section>

<section class="story-page-end">
    <div class="container d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
        <p class="mb-0">Sekarang tinggal pilih apa yang ingin disantap.</p>
        <a class="home-button" href="{{ route('menus.public.index') }}">Lihat daftar menu <span aria-hidden="true">↗</span></a>
    </div>
</section>
@endsection
